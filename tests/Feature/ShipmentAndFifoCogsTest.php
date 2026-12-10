<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\FifoCostLayer;
use App\Services\SalesOrderService;
use App\Services\ShipmentService;
use App\Services\InvoiceService;
use App\Services\InventoryService;

class ShipmentAndFifoCogsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S1: Complete Order -> Reservation -> Shipment -> FIFO COGS -> Invoice -> Gross Margin
     *
     * C001 (GOLD, Gujarat) orders 120 x P001.
     * Price: GOLD 92.00 -> slab >= 100 = 5% -> 87.40. Taxable 10,488.00.
     * GST intra-state: CGST 9% (943.92) + SGST 9% (943.92) = 12,375.84.
     * Reservation: all 120 from WH-AMD (preferred).
     * Ship 120:
     * - FIFO COGS: 100 @ 50 + 20 @ 55 = 6,100.00.
     * - Layer 1 remaining = 0; Layer 2 remaining = 80.
     * - Gross margin = 10,488.00 - 6,100.00 = 4,388.00.
     * - Invoice number: INV/NGJ/2026-27/00001.
     */
    public function test_scenario_s1_full_lifecycle_shipment_fifo_cogs_and_invoice(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $warehouseUser = User::where('email', 'wh.gj@nova.test')->first();
        $accountsUser = User::where('email', 'accounts.gj@nova.test')->first();

        $customer = Customer::where('code', 'C001')->first();
        $product = Product::where('sku', 'P001')->first();
        $whAmd = Warehouse::where('code', 'WH-AMD')->first();

        $orderService = app(SalesOrderService::class);
        $shipmentService = app(ShipmentService::class);
        $invoiceService = app(InvoiceService::class);
        $inventoryService = app(InventoryService::class);

        // 1. Create and confirm order
        $order = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 120],
            ],
        ]);

        $this->assertEquals('CONFIRMED', $order->status);
        $line = $order->items->first();
        $this->assertEquals(120.0, (float)$line->reserved_qty);

        // 2. Dispatch shipment of 120 units from WH-AMD
        $shipment = $shipmentService->createShipment(
            $order,
            $whAmd,
            $warehouseUser,
            [
                [
                    'sales_order_item_id' => $line->id,
                    'ship_qty' => 120,
                ]
            ],
            '2026-11-23',
            'Dispatched per Scenario S1'
        );

        $this->assertEquals('DISPATCHED', $shipment->status);
        $this->assertStringStartsWith('SHP/NGJ/2026-27/', $shipment->shipment_number);
        $this->assertStringStartsWith('DC/NGJ/2026-27/', $shipment->delivery_challan_number);

        // Verify FIFO COGS: 100 @ 50 + 20 @ 55 = 6,100.00
        $this->assertEquals(6100.00, (float)$shipment->total_cogs);

        $shipItem = $shipment->items->first();
        $this->assertEquals(120.0, (float)$shipItem->shipped_qty);
        $this->assertEquals(6100.00, (float)$shipItem->total_cogs);

        // Check consumption records: 2 layers consumed
        $consumptions = $shipItem->fifoConsumptions;
        $this->assertCount(2, $consumptions);

        $c1 = $consumptions->first();
        $this->assertEquals(100.0, (float)$c1->qty);
        $this->assertEquals(50.0000, (float)$c1->unit_cost);
        $this->assertEquals(5000.00, (float)$c1->total_cost);

        $c2 = $consumptions->last();
        $this->assertEquals(20.0, (float)$c2->qty);
        $this->assertEquals(55.0000, (float)$c2->unit_cost);
        $this->assertEquals(1100.00, (float)$c2->total_cost);

        // Check remaining FIFO cost layers in WH-AMD
        $layer1 = FifoCostLayer::where('warehouse_id', $whAmd->id)
            ->where('product_id', $product->id)
            ->whereDate('inward_date', '2026-10-01')
            ->first();
        $this->assertNotNull($layer1);
        $this->assertEquals(0.0, (float)$layer1->remaining_qty);

        $layer2 = FifoCostLayer::where('warehouse_id', $whAmd->id)
            ->where('product_id', $product->id)
            ->whereDate('inward_date', '2026-10-15')
            ->first();
        $this->assertNotNull($layer2);
        $this->assertEquals(80.0, (float)$layer2->remaining_qty);

        // Stock summary check: on_hand was 200 -> now 80; reserved was 120 -> now 0; available = 80
        $stock = $inventoryService->getStockLevels($whAmd->id, $product->id);
        $this->assertEquals(80.0, $stock['on_hand']);
        $this->assertEquals(0.0, $stock['reserved']);
        $this->assertEquals(80.0, $stock['available']);

        // Order status is now SHIPPED
        $order->refresh();
        $this->assertEquals('SHIPPED', $order->status);

        // 3. Accounts generates invoice from shipment
        $invoice = $invoiceService->generateInvoiceForShipment(
            $shipment,
            $accountsUser,
            '2026-11-23'
        );

        $this->assertEquals('INV/NGJ/2026-27/00001', $invoice->invoice_number);
        $this->assertEquals(1, $invoice->sequence_number);
        $this->assertEquals('2026-27', $invoice->financial_year);
        $this->assertEquals(10488.00, (float)$invoice->taxable_amount);
        $this->assertEquals(943.92, (float)$invoice->cgst_amount);
        $this->assertEquals(943.92, (float)$invoice->sgst_amount);
        $this->assertEquals(0.00, (float)$invoice->igst_amount);
        $this->assertEquals(12375.84, (float)$invoice->total_amount);
        $this->assertEquals(12375.84, (float)$invoice->outstanding_amount);
        $this->assertEquals('UNPAID', $invoice->status);

        // Due date = 2026-11-23 + 30 days = 2026-12-23
        $this->assertEquals('2026-12-23', $invoice->due_date->format('Y-m-d'));

        // Gross margin check: Revenue (10,488.00) - COGS (6,100.00) = 4,388.00
        $margin = $invoiceService->calculateGrossMargin($invoice);
        $this->assertEquals(10488.00, $margin['revenue']);
        $this->assertEquals(6100.00, $margin['cogs']);
        $this->assertEquals(4388.00, $margin['gross_margin']);
        $this->assertEquals(41.84, $margin['margin_percentage']);
    }
}
