<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Services\SalesOrderService;
use App\Services\ShipmentService;
use App\Services\InvoiceService;

class InvoiceNumberingConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S7: Gapless invoice numbering
     * Two shipments of NOVA-GJ are invoiced -> INV/NGJ/2026-27/00001 and 00002 (no gaps, no duplicates).
     * The first NOVA-DL invoice is INV/NDL/2026-27/00001 (separate sequence per company).
     */
    public function test_scenario_s7_gapless_invoice_numbering_and_company_sequences(): void
    {
        $salesGj = User::where('email', 'sales.gj@nova.test')->first();
        $whGj = User::where('email', 'wh.gj@nova.test')->first();
        $accGj = User::where('email', 'accounts.gj@nova.test')->first();

        $salesDl = User::where('email', 'sales.dl@nova.test')->first();
        $whDl = User::where('email', 'wh.dl@nova.test')->first();
        $adminDl = User::where('email', 'admin.dl@nova.test')->first();

        $cGj = Customer::where('code', 'C001')->first();
        $cDl = Customer::where('code', 'C004')->first();
        $product = Product::where('sku', 'P001')->first();

        $whAmd = Warehouse::where('code', 'WH-AMD')->first();
        $whDel = Warehouse::where('code', 'WH-DEL')->first();

        $orderService = app(SalesOrderService::class);
        $shipmentService = app(ShipmentService::class);
        $invoiceService = app(InvoiceService::class);

        // 1. Create two separate orders & shipments for NOVA-GJ
        $orderGj1 = $orderService->createOrder($salesGj, [
            'customer_id' => $cGj->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [['product_id' => $product->id, 'ordered_qty' => 10]],
        ]);

        $orderGj2 = $orderService->createOrder($salesGj, [
            'customer_id' => $cGj->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [['product_id' => $product->id, 'ordered_qty' => 15]],
        ]);

        $shipmentGj1 = $shipmentService->createShipment(
            $orderGj1,
            $whAmd,
            $whGj,
            [['sales_order_item_id' => $orderGj1->items->first()->id, 'ship_qty' => 10]]
        );

        $shipmentGj2 = $shipmentService->createShipment(
            $orderGj2,
            $whAmd,
            $whGj,
            [['sales_order_item_id' => $orderGj2->items->first()->id, 'ship_qty' => 15]]
        );

        // Generate Invoice 1 & 2 for NOVA-GJ
        $invGj1 = $invoiceService->generateInvoiceForShipment($shipmentGj1, $accGj);
        $invGj2 = $invoiceService->generateInvoiceForShipment($shipmentGj2, $accGj);

        $this->assertEquals('INV/NGJ/2026-27/00001', $invGj1->invoice_number);
        $this->assertEquals(1, $invGj1->sequence_number);

        $this->assertEquals('INV/NGJ/2026-27/00002', $invGj2->invoice_number);
        $this->assertEquals(2, $invGj2->sequence_number);

        // 2. Create order & shipment for NOVA-DL
        $orderDl = $orderService->createOrder($salesDl, [
            'customer_id' => $cDl->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [['product_id' => $product->id, 'ordered_qty' => 20]],
        ]);

        $shipmentDl = $shipmentService->createShipment(
            $orderDl,
            $whDel,
            $whDl,
            [['sales_order_item_id' => $orderDl->items->first()->id, 'ship_qty' => 20]]
        );

        // Generate Invoice for NOVA-DL (Admin DL has accounts capability)
        $invDl = $invoiceService->generateInvoiceForShipment($shipmentDl, $adminDl);

        // Must start its own sequence: INV/NDL/2026-27/00001
        $this->assertEquals('INV/NDL/2026-27/00001', $invDl->invoice_number);
        $this->assertEquals(1, $invDl->sequence_number);
    }
}
