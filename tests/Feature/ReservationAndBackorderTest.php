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
use App\Services\InventoryService;

class ReservationAndBackorderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S3: Split reservation + backorder + auto-allocation
     * C001 orders 280 x P001. NOVA-GJ has WH-AMD 200 + WH-SRT 50 = 250.
     * Expected: 200 reserved at WH-AMD, 50 at WH-SRT, 30 backordered.
     * (WH-DEL stock of 300 belongs to NOVA-DL and must never be reserved).
     * Warehouse inwards 40 x P001 @ 58 at WH-SRT:
     * Expected: the 30 backordered are automatically reserved, 10 remain available at WH-SRT.
     */
    public function test_scenario_s3_split_reservation_and_auto_backorder_allocation(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $customer = Customer::where('code', 'C001')->first();
        $product = Product::where('sku', 'P001')->first();

        $orderService = app(SalesOrderService::class);
        $inventoryService = app(InventoryService::class);

        // 1. Place order for 280 x P001
        $order = $orderService->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 280],
            ],
        ]);

        $line = $order->items->first();
        $this->assertEquals(250.0, (float)$line->reserved_qty);
        $this->assertEquals(30.0, (float)$line->backordered_qty);

        // Check reservations: 200 at WH-AMD, 50 at WH-SRT
        $resAmd = $order->reservations->firstWhere('warehouse.code', 'WH-AMD');
        $resSrt = $order->reservations->firstWhere('warehouse.code', 'WH-SRT');
        $resDel = $order->reservations->firstWhere('warehouse.code', 'WH-DEL');

        $this->assertNotNull($resAmd);
        $this->assertEquals(200.0, (float)$resAmd->reserved_qty);

        $this->assertNotNull($resSrt);
        $this->assertEquals(50.0, (float)$resSrt->reserved_qty);

        // WH-DEL must NEVER be touched (company isolation)!
        $this->assertNull($resDel);

        // 2. Warehouse inwards 40 x P001 @ 58 at WH-SRT
        $whSrt = Warehouse::where('code', 'WH-SRT')->first();
        $whUser = User::where('email', 'wh.gj@nova.test')->first();

        $inventoryService->recordInward(
            $whSrt,
            $product,
            40.0,
            58.0000,
            '2026-11-23',
            $whUser,
            'New stock arrival'
        );

        // Verify: the 30 backordered are automatically reserved
        $line->refresh();
        $this->assertEquals(280.0, (float)$line->reserved_qty);
        $this->assertEquals(0.0, (float)$line->backordered_qty);

        // Check WH-SRT stock: initial 50 on-hand + 40 inward = 90 on-hand.
        // Reserved = 50 (from initial) + 30 (auto backorder) = 80 reserved.
        // Available = 90 - 80 = 10 available!
        $stockLevels = $inventoryService->getStockLevels($whSrt->id, $product->id);
        $this->assertEquals(90.0, $stockLevels['on_hand']);
        $this->assertEquals(80.0, $stockLevels['reserved']);
        $this->assertEquals(10.0, $stockLevels['available']);
    }

    /**
     * Test Scenario S4: Stock reservation concurrency and non-negative available stock
     * P005 has only 10 in stock (WH-SRT).
     * Two orders for 8 x P005: one gets 8 reserved; second gets 2 reserved + 6 backordered.
     * Total reserved = 10, never more!
     */
    public function test_scenario_s4_stock_cannot_be_over_reserved(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $c1 = Customer::where('code', 'C001')->first();
        $c2 = Customer::where('code', 'C002')->first();
        $p5 = Product::where('sku', 'P005')->first();

        $orderService = app(SalesOrderService::class);

        // Order 1: 8 x P005
        $order1 = $orderService->createOrder($salesExec, [
            'customer_id' => $c1->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $p5->id, 'ordered_qty' => 8],
            ],
        ]);

        $line1 = $order1->items->first();
        $this->assertEquals(8.0, (float)$line1->reserved_qty);
        $this->assertEquals(0.0, (float)$line1->backordered_qty);

        // Order 2: 8 x P005
        $order2 = $orderService->createOrder($salesExec, [
            'customer_id' => $c2->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $p5->id, 'ordered_qty' => 8],
            ],
        ]);

        $line2 = $order2->items->first();
        $this->assertEquals(2.0, (float)$line2->reserved_qty);
        $this->assertEquals(6.0, (float)$line2->backordered_qty);

        // Total reserved across WH-SRT must be exactly 10, available must be 0
        $whSrt = Warehouse::where('code', 'WH-SRT')->first();
        $stock = app(InventoryService::class)->getStockLevels($whSrt->id, $p5->id);
        $this->assertEquals(10.0, $stock['on_hand']);
        $this->assertEquals(10.0, $stock['reserved']);
        $this->assertEquals(0.0, $stock['available']);
    }
}
