<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesOrderService;
use App\Services\CreditControlService;

class CreditControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S5: Credit control
     * C002: limit 100,000, outstanding 70,000 (OPEN-C002-1).
     * Order A: 60 x P002 (value incl GST = 25,004.70).
     * Exposure: 70,000 + 25,004.70 = 95,004.70 <= 100,000 -> CONFIRMED.
     * Order B: 50 x P003 (value incl GST = 7,080.00).
     * Exposure: 95,004.70 + 7,080 = 102,084.70 > 100,000 -> CREDIT_HOLD (no stock reserved).
     * Sales Manager releases B with comment -> B becomes CONFIRMED and stock is reserved.
     */
    public function test_scenario_s5_credit_control_and_sales_manager_release(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $salesMgr = User::where('email', 'salesmgr.gj@nova.test')->first();
        $c2 = Customer::where('code', 'C002')->first();
        $p2 = Product::where('sku', 'P002')->first();
        $p3 = Product::where('sku', 'P003')->first();

        $orderService = app(SalesOrderService::class);
        $creditService = app(CreditControlService::class);

        // Check initial exposure: 70,000 from opening invoice
        $initialExposure = $creditService->calculateCustomerExposure($c2);
        $this->assertEquals(70000.00, $initialExposure);

        // 1. Submit Order A: 60 x P002
        $orderA = $orderService->createOrder($salesExec, [
            'customer_id' => $c2->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $p2->id, 'ordered_qty' => 60],
            ],
        ]);

        $this->assertEquals('CONFIRMED', $orderA->status);
        $this->assertEquals(25004.70, (float)$orderA->total_amount);

        // Exposure after Order A
        $exposureAfterA = $creditService->calculateCustomerExposure($c2);
        $this->assertEquals(95004.70, $exposureAfterA);

        // 2. Submit Order B: 50 x P003
        $orderB = $orderService->createOrder($salesExec, [
            'customer_id' => $c2->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $p3->id, 'ordered_qty' => 50],
            ],
        ]);

        // Must be placed on CREDIT_HOLD
        $this->assertEquals('CREDIT_HOLD', $orderB->status);
        $this->assertStringContainsString('Credit limit exceeded', $orderB->hold_reason);

        // No stock must be reserved for order on CREDIT_HOLD!
        $this->assertCount(0, $orderB->reservations);
        $lineB = $orderB->items->firstWhere('is_free_item', false);
        $this->assertEquals(0.0, (float)$lineB->reserved_qty);

        // 3. Sales Manager releases Order B with mandatory comment
        $releasedOrderB = $orderService->releaseHeldOrder(
            $orderB,
            $salesMgr,
            'Customer promised payment of opening balance by end of week.'
        );

        $this->assertEquals('CONFIRMED', $releasedOrderB->status);
        $this->assertEquals('Customer promised payment of opening balance by end of week.', $releasedOrderB->release_comment);
        $this->assertEquals($salesMgr->id, $releasedOrderB->released_by);

        // Once confirmed, stock is now reserved!
        $this->assertGreaterThan(0, $releasedOrderB->reservations->count());
        $lineB->refresh();
        $this->assertGreaterThan(0, (float)$lineB->reserved_qty);
    }
}
