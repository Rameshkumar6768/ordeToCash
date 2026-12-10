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
use App\Models\CustomerPayment;
use App\Models\CustomerLedgerEntry;
use App\Services\SalesOrderService;
use App\Services\ShipmentService;
use App\Services\InvoiceService;
use App\Services\PaymentService;

/**
 * Stage 3 — Customer Payments, FIFO Auto-Allocation & Advance Handling
 */
class PaymentAndAllocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Full payment auto-allocation: payment >= outstanding → invoice marked PAID.
     */
    public function test_payment_auto_allocates_to_oldest_invoice_first(): void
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
        $paymentService  = app(PaymentService::class);

        // Create Invoice 1
        $order1 = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date'  => '2026-11-23',
            'confirm'     => true,
            'items'       => [['product_id' => $product->id, 'ordered_qty' => 10]],
        ]);
        $line1 = $order1->items->first();
        $ship1 = $shipmentService->createShipment($order1, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line1->id, 'ship_qty' => 10]], '2026-11-23');
        $inv1 = $invoiceService->generateInvoiceForShipment($ship1, $accountsUser, '2026-11-23');

        // Create Invoice 2
        $order2 = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date'  => '2026-11-23',
            'confirm'     => true,
            'items'       => [['product_id' => $product->id, 'ordered_qty' => 5]],
        ]);
        $line2 = $order2->items->first();
        $ship2 = $shipmentService->createShipment($order2, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line2->id, 'ship_qty' => 5]], '2026-11-23');
        $inv2 = $invoiceService->generateInvoiceForShipment($ship2, $accountsUser, '2026-11-23');

        $inv1Total = (float)$inv1->total_amount;
        $inv2Total = (float)$inv2->total_amount;

        // Pay exactly inv1 amount: should fully pay inv1, leave inv2 unpaid
        $payment = $paymentService->recordPayment(
            $accountsUser,
            $customer->id,
            $inv1Total,
            '2026-11-23',
            'NEFT',
            'UTR123456',
            'First payment'
        );

        $this->assertStringStartsWith('PAY/NGJ/', $payment->payment_number);
        $this->assertEquals($inv1Total, (float)$payment->total_amount);
        $this->assertEquals($inv1Total, (float)$payment->allocated_amount);
        $this->assertEquals(0.0, (float)$payment->unallocated_amount);

        $inv1->refresh();
        $this->assertEquals($inv1Total, (float)$inv1->paid_amount);
        $this->assertEquals(0.0, (float)$inv1->outstanding_amount);
        $this->assertEquals('PAID', $inv1->status);

        $inv2->refresh();
        $this->assertEquals(0.0, (float)$inv2->paid_amount);
        $this->assertEquals($inv2Total, (float)$inv2->outstanding_amount);
        $this->assertEquals('UNPAID', $inv2->status);

        // Check ledger entry
        $ledger = CustomerLedgerEntry::where('customer_id', $customer->id)
            ->where('transaction_type', 'PAYMENT')
            ->first();
        $this->assertNotNull($ledger);
        $this->assertEquals($inv1Total, (float)$ledger->credit_amount);
    }

    /**
     * Overpayment: excess becomes advance (unallocated).
     */
    public function test_overpayment_stored_as_advance(): void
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
        $paymentService  = app(PaymentService::class);

        $order = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date'  => '2026-11-23',
            'confirm'     => true,
            'items'       => [['product_id' => $product->id, 'ordered_qty' => 10]],
        ]);
        $line = $order->items->first();
        $ship = $shipmentService->createShipment($order, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line->id, 'ship_qty' => 10]], '2026-11-23');
        $invoice = $invoiceService->generateInvoiceForShipment($ship, $accountsUser, '2026-11-23');

        $invoiceTotal = (float)$invoice->total_amount;
        $overPayment  = $invoiceTotal + 5000.0; // 5000 more than outstanding

        $payment = $paymentService->recordPayment(
            $accountsUser,
            $customer->id,
            $overPayment,
            '2026-11-23',
            'RTGS',
            null,
            'Overpayment test'
        );

        $this->assertEquals($overPayment, (float)$payment->total_amount);
        $this->assertEquals($invoiceTotal, (float)$payment->allocated_amount);
        $this->assertEquals(5000.0, (float)$payment->unallocated_amount);

        $invoice->refresh();
        $this->assertEquals('PAID', $invoice->status);
        $this->assertEquals(0.0, (float)$invoice->outstanding_amount);

        // Allocations count = 1 (applied to the invoice)
        $this->assertCount(1, $payment->fresh('allocations')->allocations);
    }

    /**
     * Manual allocation to a specific invoice.
     */
    public function test_manual_allocation_applies_to_specified_invoice(): void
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
        $paymentService  = app(PaymentService::class);

        // Create two invoices
        $order1 = $orderService->createOrder($salesExec, ['customer_id' => $customer->id, 'order_date' => '2026-11-23', 'confirm' => true,
            'items' => [['product_id' => $product->id, 'ordered_qty' => 10]]]);
        $ship1 = $shipmentService->createShipment($order1, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $order1->items->first()->id, 'ship_qty' => 10]], '2026-11-23');
        $inv1 = $invoiceService->generateInvoiceForShipment($ship1, $accountsUser, '2026-11-23');

        $order2 = $orderService->createOrder($salesExec, ['customer_id' => $customer->id, 'order_date' => '2026-11-23', 'confirm' => true,
            'items' => [['product_id' => $product->id, 'ordered_qty' => 5]]]);
        $ship2 = $shipmentService->createShipment($order2, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $order2->items->first()->id, 'ship_qty' => 5]], '2026-11-23');
        $inv2 = $invoiceService->generateInvoiceForShipment($ship2, $accountsUser, '2026-11-23');

        $inv2Total = (float)$inv2->total_amount;

        // Manually allocate to inv2 only, skipping inv1
        $payment = $paymentService->recordPayment(
            $accountsUser,
            $customer->id,
            $inv2Total,
            '2026-11-23',
            'CHEQUE',
            null,
            'Manual allocation test',
            [['invoice_id' => $inv2->id, 'amount' => $inv2Total]]
        );

        $inv1->refresh();
        $inv2->refresh();

        // inv1 untouched
        $this->assertEquals('UNPAID', $inv1->status);
        $this->assertEquals((float)$inv1->total_amount, (float)$inv1->outstanding_amount);

        // inv2 fully paid
        $this->assertEquals('PAID', $inv2->status);
        $this->assertEquals(0.0, (float)$inv2->outstanding_amount);
    }

    /**
     * Partial payment leaves invoice PARTIAL.
     */
    public function test_partial_payment_sets_invoice_to_partial(): void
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
        $paymentService  = app(PaymentService::class);

        $order = $orderService->createOrder($salesExec, ['customer_id' => $customer->id, 'order_date' => '2026-11-23', 'confirm' => true,
            'items' => [['product_id' => $product->id, 'ordered_qty' => 20]]]);
        $line = $order->items->first();
        $ship = $shipmentService->createShipment($order, $whAmd, $warehouseUser,
            [['sales_order_item_id' => $line->id, 'ship_qty' => 20]], '2026-11-23');
        $invoice = $invoiceService->generateInvoiceForShipment($ship, $accountsUser, '2026-11-23');

        $invoiceTotal = (float)$invoice->total_amount;
        $partialPay   = round($invoiceTotal / 2, 2);

        $payment = $paymentService->recordPayment(
            $accountsUser,
            $customer->id,
            $partialPay,
            '2026-11-23',
            'UPI'
        );

        $invoice->refresh();
        $this->assertEquals('PARTIAL', $invoice->status);
        $this->assertEquals($partialPay, (float)$invoice->paid_amount);
        $expectedOutstanding = round($invoiceTotal - $partialPay, 2);
        $this->assertEquals($expectedOutstanding, (float)$invoice->outstanding_amount);
    }
}
