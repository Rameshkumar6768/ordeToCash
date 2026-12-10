<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Models\SalesOrder;
use App\Services\SalesOrderService;

class HeldOrderExpiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S10: Held-order expiry
     * An order on CREDIT_HOLD for > 48 hours is automatically REJECTED by scheduled command.
     */
    public function test_scenario_s10_held_order_expiry_command(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $customer = Customer::where('code', 'C002')->first();
        $product = Product::where('sku', 'P002')->first();

        $service = app(SalesOrderService::class);

        // Create an order that exceeds credit limit
        $order = $service->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date' => '2026-11-20',
            'confirm' => true,
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 100], // Exceeds remaining credit
            ],
        ]);

        $this->assertEquals('CREDIT_HOLD', $order->status);

        // Simulate that this order has been held for 50 hours
        $order->held_at = now()->subHours(50);
        $order->save();

        // Run artisan command
        $this->artisan('orders:expire-held')
            ->expectsOutputToContain('Found 1 order(s) on CREDIT_HOLD')
            ->assertExitCode(0);

        $order->refresh();
        $this->assertEquals('REJECTED', $order->status);
        $this->assertStringContainsString('48 hours', $order->reject_reason);
    }
}
