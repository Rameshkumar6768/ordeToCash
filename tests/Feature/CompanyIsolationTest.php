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

class CompanyIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S9: Company isolation
     * sales.dl must get 403 when trying to open or modify any NOVA-GJ order or customer.
     */
    public function test_scenario_s9_company_isolation(): void
    {
        $salesGj = User::where('email', 'sales.gj@nova.test')->first();
        $salesDl = User::where('email', 'sales.dl@nova.test')->first();
        $customerGj = Customer::where('code', 'C001')->first();
        $customerDl = Customer::where('code', 'C004')->first();
        $product = Product::where('sku', 'P001')->first();

        $service = app(SalesOrderService::class);

        // Create NOVA-GJ order
        $orderGj = $service->createOrder($salesGj, [
            'customer_id' => $customerGj->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 10],
            ],
        ]);

        // 1. sales.dl tries to access NOVA-GJ order via API -> 403 Forbidden
        $response = $this->actingAs($salesDl)->getJson("/api/orders/{$orderGj->id}");
        $response->assertStatus(403);

        // 2. sales.dl tries to create order for NOVA-GJ customer -> 403 Forbidden
        $this->expectException(\Illuminate\Auth\Access\AuthorizationException::class);
        $service->createOrder($salesDl, [
            'customer_id' => $customerGj->id,
            'order_date' => '2026-11-23',
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 5],
            ],
        ]);
    }
}
