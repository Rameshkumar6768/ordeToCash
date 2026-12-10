<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\Invoice;
use App\Models\CustomerReturn;
use App\Models\CreditNote;
use App\Models\CustomerLedgerEntry;
use App\Services\SalesOrderService;
use App\Services\ShipmentService;
use App\Services\InvoiceService;
use App\Services\ReturnService;
use App\Services\CustomerLedgerService;

/**
 * Stage 3 — Customer Returns & Credit Notes
 *
 * Scenario:
 *   C001 (Gujarat, intra-state) orders 20 x P001 at GOLD price (92.00), no slab discount.
 *   Taxable: 20 * 92 = 1,840.00. CGST 9% = 165.60, SGST 9% = 165.60, Total = 2,171.20.
 *   FIFO COGS: 20 @ 50 = 1,000.00 (layer 1 of WH-AMD).
 *
 *   Return 5 units:
 *     Taxable returned: 5 * 92 = 460.00
 *     CGST: 460 * 9% = 41.40, SGST: 41.40, Total CN = 542.80
 *     Restored COGS: avg 50/unit * 5 = 250.00 (new FIFO layer re-added to warehouse)
 *     Invoice credited_amount += 542.80, outstanding = 2,171.20 - 542.80 = 1,628.40
 *     Ledger entry: credit 542.80
 */
class CustomerReturnAndCreditNoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_return_creates_credit_note_and_restores_stock(): void
    {
        // Setup: create order -> confirm -> ship -> invoice
        $salesExec     = User::where('email', 'sales.gj@nova.test')->first();
        $warehouseUser = User::where('email', 'wh.gj@nova.test')->first();
        $accountsUser  = User::where('email', 'accounts.gj@nova.test')->first();

        $customer = Customer::where('code', 'C001')->first();
        $product  = Product::where('sku', 'P001')->first();
        $whAmd    = Warehouse::where('code', 'WH-AMD')->first();

        $orderService    = app(SalesOrderService::class);
        $shipmentService = app(ShipmentService::class);
        $invoiceService  = app(InvoiceService::class);
        $returnService   = app(ReturnService::class);
        $ledgerService   = app(CustomerLedgerService::class);

        // 1. Create & confirm order for 20 units
        $order = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date'  => '2026-11-23',
            'confirm'     => true,
            'items'       => [['product_id' => $product->id, 'ordered_qty' => 20]],
        ]);

        $line = $order->items->first();

        // 2. Ship 20 units
        $shipment = $shipmentService->createShipment(
            $order, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line->id, 'ship_qty' => 20]],
            '2026-11-23'
        );

        // FIFO COGS: 20 @ 50 = 1,000.00
        $this->assertEquals(1000.00, (float)$shipment->total_cogs);

        // 3. Generate invoice
        $invoice = $invoiceService->generateInvoiceForShipment($shipment, $accountsUser, '2026-11-23');

        $this->assertEquals(1840.00, (float)$invoice->taxable_amount);
        $this->assertEquals(165.60, (float)$invoice->cgst_amount);
        $this->assertEquals(165.60, (float)$invoice->sgst_amount);
        $this->assertEquals(2171.20, (float)$invoice->total_amount);
        $this->assertEquals(2171.20, (float)$invoice->outstanding_amount);

        // Record pre-return stock
        $preReturnLayer = \App\Models\FifoCostLayer::where('warehouse_id', $whAmd->id)
            ->where('product_id', $product->id)
            ->where('remaining_qty', '>', 0)
            ->get();
        $preReturnStockQty = $preReturnLayer->sum('remaining_qty');

        // 4. Process return of 5 units
        $invoiceItem = $invoice->items->first();

        $return = $returnService->processReturn(
            $invoice,
            $accountsUser,
            $whAmd->id,
            [['invoice_item_id' => $invoiceItem->id, 'return_qty' => 5]],
            '2026-11-23',
            'Customer damaged goods return'
        );

        $this->assertNotNull($return);
        $this->assertStringStartsWith('RET/NGJ/', $return->return_number);
        $this->assertEquals('PROCESSED', $return->status);

        // Check return item
        $returnItem = $return->items->first();
        $this->assertEquals(5.0, (float)$returnItem->returned_qty);
        $this->assertEquals(460.00, (float)$returnItem->taxable_amount);
        $this->assertEquals(41.40, (float)$returnItem->cgst_amount);
        $this->assertEquals(41.40, (float)$returnItem->sgst_amount);
        $this->assertEquals(542.80, (float)$returnItem->total_amount);
        $this->assertEquals(250.00, (float)$returnItem->restored_cogs); // 5 * (1000/20)

        // Check credit note
        $creditNote = $return->creditNote;
        $this->assertNotNull($creditNote);
        $this->assertStringStartsWith('CN/NGJ/', $creditNote->credit_note_number);
        $this->assertEquals(460.00, (float)$creditNote->taxable_amount);
        $this->assertEquals(41.40, (float)$creditNote->cgst_amount);
        $this->assertEquals(41.40, (float)$creditNote->sgst_amount);
        $this->assertEquals(542.80, (float)$creditNote->total_amount);
        $this->assertEquals($invoice->id, $creditNote->invoice_id);

        // Check invoice updated
        $invoice->refresh();
        $this->assertEquals(542.80, (float)$invoice->credited_amount);
        $this->assertEquals(1628.40, (float)$invoice->outstanding_amount); // 2171.20 - 542.80
        $this->assertEquals('PARTIAL', $invoice->status);

        // Check invoice item returned_qty updated
        $invoiceItem->refresh();
        $this->assertEquals(5.0, (float)$invoiceItem->returned_qty);

        // Check stock restored: new FIFO layer added for 5 units at avg cost 50.00
        $newLayer = \App\Models\FifoCostLayer::where('warehouse_id', $whAmd->id)
            ->where('product_id', $product->id)
            ->where('reference_type', 'customer_return')
            ->first();
        $this->assertNotNull($newLayer);
        $this->assertEquals(5.0, (float)$newLayer->remaining_qty);
        $this->assertEquals(50.0000, (float)$newLayer->unit_cost);

        // Check stock movement RETURN recorded
        $returnMovement = \App\Models\StockMovement::where('warehouse_id', $whAmd->id)
            ->where('product_id', $product->id)
            ->where('movement_type', 'RETURN')
            ->first();
        $this->assertNotNull($returnMovement);
        $this->assertEquals(5.0, (float)$returnMovement->qty);

        // Check stock summary on_hand increased by 5
        $summary = \App\Models\StockSummary::where('warehouse_id', $whAmd->id)
            ->where('product_id', $product->id)
            ->first();
        // Was 200 - 20 (shipped) = 180, now +5 = 185
        $this->assertEquals(185.0, (float)$summary->on_hand_qty);

        // Check ledger entry for credit note
        $ledger = CustomerLedgerEntry::where('customer_id', $customer->id)
            ->where('transaction_type', 'CREDIT_NOTE')
            ->first();
        $this->assertNotNull($ledger);
        $this->assertEquals(542.80, (float)$ledger->credit_amount);
    }

    public function test_cannot_return_more_than_invoiced_qty(): void
    {
        $salesExec     = User::where('email', 'sales.gj@nova.test')->first();
        $warehouseUser = User::where('email', 'wh.gj@nova.test')->first();
        $accountsUser  = User::where('email', 'accounts.gj@nova.test')->first();

        $customer = Customer::where('code', 'C001')->first();
        $product  = Product::where('sku', 'P001')->first();
        $whAmd    = Warehouse::where('code', 'WH-AMD')->first();

        $orderService    = app(SalesOrderService::class);
        $shipmentService = app(ShipmentService::class);
        $invoiceService  = app(InvoiceService::class);
        $returnService   = app(ReturnService::class);

        $order = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date'  => '2026-11-23',
            'confirm'     => true,
            'items'       => [['product_id' => $product->id, 'ordered_qty' => 10]],
        ]);

        $line = $order->items->first();

        $shipment = $shipmentService->createShipment(
            $order, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line->id, 'ship_qty' => 10]],
            '2026-11-23'
        );

        $invoice     = $invoiceService->generateInvoiceForShipment($shipment, $accountsUser, '2026-11-23');
        $invoiceItem = $invoice->items->first();

        $this->expectException(\DomainException::class);

        // Try to return 15 units from an invoice of 10
        $returnService->processReturn(
            $invoice,
            $accountsUser,
            $whAmd->id,
            [['invoice_item_id' => $invoiceItem->id, 'return_qty' => 15]],
            '2026-11-23'
        );
    }

    public function test_full_return_marks_invoice_paid(): void
    {
        $salesExec     = User::where('email', 'sales.gj@nova.test')->first();
        $warehouseUser = User::where('email', 'wh.gj@nova.test')->first();
        $accountsUser  = User::where('email', 'accounts.gj@nova.test')->first();

        $customer = Customer::where('code', 'C001')->first();
        $product  = Product::where('sku', 'P001')->first();
        $whAmd    = Warehouse::where('code', 'WH-AMD')->first();

        $orderService    = app(SalesOrderService::class);
        $shipmentService = app(ShipmentService::class);
        $invoiceService  = app(InvoiceService::class);
        $returnService   = app(ReturnService::class);

        $order = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date'  => '2026-11-23',
            'confirm'     => true,
            'items'       => [['product_id' => $product->id, 'ordered_qty' => 10]],
        ]);

        $line = $order->items->first();
        $shipment = $shipmentService->createShipment(
            $order, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line->id, 'ship_qty' => 10]],
            '2026-11-23'
        );
        $invoice     = $invoiceService->generateInvoiceForShipment($shipment, $accountsUser, '2026-11-23');
        $invoiceItem = $invoice->items->first();

        // Return all 10 units
        $returnService->processReturn(
            $invoice,
            $accountsUser,
            $whAmd->id,
            [['invoice_item_id' => $invoiceItem->id, 'return_qty' => 10]],
            '2026-11-23'
        );

        $invoice->refresh();
        $this->assertEquals(0.0, (float)$invoice->outstanding_amount);
        $this->assertEquals('PAID', $invoice->status);
    }
}
