<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\User;
use App\Models\AuditLog;
use App\Services\SalesOrderService;
use App\Services\InventoryService;

class OrderCancellationAndAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test order cancellation releases reservations and creates immutable audit log
     */
    public function test_cancelling_order_releases_reservations_and_records_audit(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $customer = Customer::where('code', 'C001')->first();
        $product = Product::where('sku', 'P001')->first();
        $whAmd = Warehouse::where('code', 'WH-AMD')->first();

        $service = app(SalesOrderService::class);
        $inventoryService = app(InventoryService::class);

        // Check initial WH-AMD stock for P001: 200 on hand, 0 reserved
        $initialStock = $inventoryService->getStockLevels($whAmd->id, $product->id);
        $this->assertEquals(200.0, $initialStock['on_hand']);
        $this->assertEquals(0.0, $initialStock['reserved']);

        // 1. Create and confirm order for 50 x P001
        $order = $service->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 50],
            ],
        ]);

        $this->assertEquals('CONFIRMED', $order->status);

        // Stock reserved is now 50, available is 150
        $stockAfterOrder = $inventoryService->getStockLevels($whAmd->id, $product->id);
        $this->assertEquals(50.0, $stockAfterOrder['reserved']);
        $this->assertEquals(150.0, $stockAfterOrder['available']);

        // 2. Cancel the order
        $cancelledOrder = $service->cancelOrder($order, $salesExec, 'Customer requested order cancellation.');

        $this->assertEquals('CANCELLED', $cancelledOrder->status);

        // Stock reserved must be back to 0, available back to 200!
        $stockAfterCancel = $inventoryService->getStockLevels($whAmd->id, $product->id);
        $this->assertEquals(0.0, $stockAfterCancel['reserved']);
        $this->assertEquals(200.0, $stockAfterCancel['available']);

        // Verify audit log
        $auditLogs = AuditLog::where('auditable_type', 'sales_order')
            ->where('auditable_id', $order->id)
            ->get();

        $this->assertTrue($auditLogs->contains('to_status', 'DRAFT'));
        $this->assertTrue($auditLogs->contains('to_status', 'CONFIRMED'));
        $this->assertTrue($auditLogs->contains('to_status', 'CANCELLED'));
    }
}
