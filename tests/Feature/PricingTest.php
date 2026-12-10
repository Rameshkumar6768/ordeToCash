<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesOrderService;
use App\Services\PricingService;

class PricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test Scenario S1: Pricing + intra-state GST
     * C001 (GOLD, Gujarat) orders 120 x P001.
     * Price: GOLD 92.00 -> slab >= 100 = 5% -> 87.40. Taxable 10,488.00.
     * CGST 9% (943.92) + SGST 9% (943.92) = Total 12,375.84.
     */
    public function test_scenario_s1_pricing_and_intrastate_gst(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $customer = Customer::where('code', 'C001')->first();
        $product = Product::where('sku', 'P001')->first();

        $service = app(SalesOrderService::class);
        $order = $service->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $product->id, 'ordered_qty' => 120],
            ],
        ]);

        $this->assertEquals('CONFIRMED', $order->status);
        $this->assertCount(1, $order->items);

        $line = $order->items->first();
        $this->assertEquals(92.0000, (float)$line->base_price);
        $this->assertEquals(5.00, (float)$line->slab_discount_percent);
        $this->assertEquals(87.4000, (float)$line->unit_price);
        $this->assertEquals(10488.00, (float)$line->taxable_amount);
        $this->assertEquals(943.92, (float)$line->cgst_amount);
        $this->assertEquals(943.92, (float)$line->sgst_amount);
        $this->assertEquals(0.00, (float)$line->igst_amount);
        $this->assertEquals(12375.84, (float)$line->total_amount);
        $this->assertEquals(12375.84, (float)$order->total_amount);

        // Reservation check: 120 from preferred warehouse WH-AMD
        $this->assertEquals(120.0, (float)$line->reserved_qty);
        $this->assertEquals(0.0, (float)$line->backordered_qty);
        $this->assertCount(1, $order->reservations);
        $this->assertEquals('WH-AMD', $order->reservations->first()->warehouse->code);
        $this->assertEquals(120.0, (float)$order->reservations->first()->reserved_qty);
    }

    /**
     * Test Scenario S2: Promotions + free goods + inter-state GST
     * C003 (GOLD, Maharashtra) orders on 2026-11-23:
     * - 25 x P002: Base 450 -> slab 2% = 441.00 -> WINTER10 10% = 396.90. Taxable 9,922.50. IGST 5% = 496.13.
     * - 22 x P003: GOLD 110.00. Taxable 2,420.00. IGST 18% = 435.60.
     * - 2 x P003 free goods (B10G1: 22 bought -> 2 free).
     * Totals: taxable 12,342.50, IGST 931.73, grand total 13,274.23.
     */
    public function test_scenario_s2_promotions_free_goods_and_interstate_gst(): void
    {
        $salesExec = User::where('email', 'sales.gj@nova.test')->first();
        $customer = Customer::where('code', 'C003')->first();
        $p2 = Product::where('sku', 'P002')->first();
        $p3 = Product::where('sku', 'P003')->first();

        $service = app(SalesOrderService::class);
        $order = $service->createOrder($salesExec, [
            'customer_id' => $customer->id,
            'order_date' => '2026-11-23',
            'confirm' => true,
            'items' => [
                ['product_id' => $p2->id, 'ordered_qty' => 25],
                ['product_id' => $p3->id, 'ordered_qty' => 22],
            ],
        ]);

        $this->assertEquals('CONFIRMED', $order->status);
        // 2 ordered lines + 1 free goods line = 3 items
        $this->assertCount(3, $order->items);

        // Line 1: P002
        $line1 = $order->items->firstWhere('product_id', $p2->id);
        $this->assertFalse($line1->is_free_item);
        $this->assertEquals(450.0000, (float)$line1->base_price);
        $this->assertEquals(2.00, (float)$line1->slab_discount_percent);
        $this->assertEquals(10.00, (float)$line1->promo_discount_percent);
        $this->assertEquals(396.9000, (float)$line1->unit_price);
        $this->assertEquals(9922.50, (float)$line1->taxable_amount);
        $this->assertEquals(496.13, (float)$line1->igst_amount);
        $this->assertEquals(0.00, (float)$line1->cgst_amount);

        // Line 2: P003 regular
        $line2 = $order->items->where('product_id', $p3->id)->where('is_free_item', false)->first();
        $this->assertEquals(110.0000, (float)$line2->base_price);
        $this->assertEquals(0.00, (float)$line2->slab_discount_percent);
        $this->assertEquals(110.0000, (float)$line2->unit_price);
        $this->assertEquals(2420.00, (float)$line2->taxable_amount);
        $this->assertEquals(435.60, (float)$line2->igst_amount);

        // Line 3: P003 free goods
        $freeLine = $order->items->where('product_id', $p3->id)->where('is_free_item', true)->first();
        $this->assertNotNull($freeLine);
        $this->assertEquals(2.0, (float)$freeLine->ordered_qty);
        $this->assertEquals(0.0000, (float)$freeLine->unit_price);
        $this->assertEquals(0.00, (float)$freeLine->taxable_amount);
        $this->assertEquals('B10G1', $freeLine->promo_code);

        // Grand totals check
        $this->assertEquals(12342.50, (float)$order->subtotal_amount);
        $this->assertEquals(931.73, (float)$order->tax_amount);
        $this->assertEquals(13274.23, (float)$order->total_amount);

        // Warehouse reservation logic:
        // P002 preferred WH-SRT has 0 stock -> reserves 25 from WH-AMD
        $p2Res = $order->reservations->where('sales_order_item_id', $line1->id)->first();
        $this->assertNotNull($p2Res);
        $this->assertEquals('WH-AMD', $p2Res->warehouse->code);
        $this->assertEquals(25.0, (float)$p2Res->reserved_qty);

        // P003: 22 regular + 2 free = 24 from WH-SRT (preferred)
        $p3RegularRes = $order->reservations->where('sales_order_item_id', $line2->id)->first();
        $this->assertEquals('WH-SRT', $p3RegularRes->warehouse->code);
        $this->assertEquals(22.0, (float)$p3RegularRes->reserved_qty);

        $p3FreeRes = $order->reservations->where('sales_order_item_id', $freeLine->id)->first();
        $this->assertEquals('WH-SRT', $p3FreeRes->warehouse->code);
        $this->assertEquals(2.0, (float)$p3FreeRes->reserved_qty);
    }
}
