<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Product;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\QuantitySlab;
use App\Models\Promotion;
use App\Models\Company;

class PricingService
{
    /**
     * Calculate price and tax breakdown for a specific product line item.
     *
     * @param Customer $customer
     * @param Product $product
     * @param float $orderedQty
     * @param string|\DateTimeInterface $orderDate
     * @param Company $company
     * @return array
     */
    public function calculateLineItemPrice(
        Customer $customer,
        Product $product,
        float $orderedQty,
        string|\DateTimeInterface $orderDate,
        Company $company
    ): array {
        $orderDateStr = is_string($orderDate) ? $orderDate : $orderDate->format('Y-m-d');

        // 1. Get base price — first try the base PriceList, fall back to products.base_price
        $basePriceList = PriceList::where('is_base', true)->first();
        $basePriceItem = $basePriceList
            ? PriceListItem::where('price_list_id', $basePriceList->id)
                ->where('product_id', $product->id)
                ->first()
            : null;

        // Fall back to products.base_price if no price list entry found
        $basePrice = $basePriceItem
            ? (float)$basePriceItem->price
            : (float)($product->base_price ?? 0.0);

        $currentUnitPrice = $basePrice;

        // 2. Check Customer Price List (e.g. GOLD)
        if ($customer->price_list_id) {
            $customerPriceItem = PriceListItem::where('price_list_id', $customer->price_list_id)
                ->where('product_id', $product->id)
                ->first();

            if ($customerPriceItem) {
                $currentUnitPrice = (float)$customerPriceItem->price;
            }
        }
        $listPriceUsed = $currentUnitPrice;

        // 3. Apply best matching Quantity Slab discount
        $bestSlab = QuantitySlab::where('product_id', $product->id)
            ->where('is_active', true)
            ->where('min_qty', '<=', (int)$orderedQty)
            ->orderBy('discount_percentage', 'desc')
            ->first();

        $slabDiscountPercent = $bestSlab ? (float)$bestSlab->discount_percentage : 0.0;
        if ($slabDiscountPercent > 0) {
            $currentUnitPrice = $currentUnitPrice * (1 - ($slabDiscountPercent / 100));
        }

        // 4. Apply Percentage Promotion (if valid on orderDate)
        $percentagePromo = Promotion::where('product_id', $product->id)
            ->where('type', 'PERCENT')
            ->where('is_active', true)
            ->where('valid_from', '<=', $orderDateStr)
            ->where('valid_to', '>=', $orderDateStr)
            ->orderBy('discount_percentage', 'desc')
            ->first();

        $promoDiscountPercent = $percentagePromo ? (float)$percentagePromo->discount_percentage : 0.0;
        $appliedPromoCode = $percentagePromo ? $percentagePromo->code : null;

        if ($promoDiscountPercent > 0) {
            $currentUnitPrice = $currentUnitPrice * (1 - ($promoDiscountPercent / 100));
        }

        // Final unit price rounded to 4 decimals for precision
        $finalUnitPrice = round($currentUnitPrice, 4);

        // Taxable amount = qty * final unit price (2 decimals)
        $taxableAmount = round($orderedQty * $finalUnitPrice, 2);

        // 5. GST calculation
        $gstRate = (float)$product->gst_rate;
        $isInterState = trim(strtolower($customer->state)) !== trim(strtolower($company->state));

        $cgstAmount = 0.0;
        $sgstAmount = 0.0;
        $igstAmount = 0.0;

        if ($gstRate > 0) {
            if ($isInterState) {
                // IGST full rate, rounded half-up to 2 decimals
                $igstAmount = round($taxableAmount * ($gstRate / 100), 2, PHP_ROUND_HALF_UP);
            } else {
                // Intra-state: CGST + SGST (half each)
                $halfRate = $gstRate / 2;
                $cgstAmount = round($taxableAmount * ($halfRate / 100), 2, PHP_ROUND_HALF_UP);
                $sgstAmount = round($taxableAmount * ($halfRate / 100), 2, PHP_ROUND_HALF_UP);
            }
        }

        $lineTotal = round($taxableAmount + $cgstAmount + $sgstAmount + $igstAmount, 2);

        return [
            'product_id' => $product->id,
            'ordered_qty' => $orderedQty,
            'is_free_item' => false,
            'promo_code' => $appliedPromoCode,
            'base_price' => $listPriceUsed,
            'slab_discount_percent' => $slabDiscountPercent,
            'promo_discount_percent' => $promoDiscountPercent,
            'unit_price' => $finalUnitPrice,
            'taxable_amount' => $taxableAmount,
            'gst_rate' => $gstRate,
            'cgst_amount' => $cgstAmount,
            'sgst_amount' => $sgstAmount,
            'igst_amount' => $igstAmount,
            'total_amount' => $lineTotal,
        ];
    }

    /**
     * Check if a Buy-X-Get-Y promo applies and return the free goods item line if applicable.
     *
     * @param Customer $customer
     * @param Product $product
     * @param float $orderedQty
     * @param string|\DateTimeInterface $orderDate
     * @return array|null
     */
    public function calculateFreeGoods(
        Customer $customer,
        Product $product,
        float $orderedQty,
        string|\DateTimeInterface $orderDate
    ): ?array {
        $orderDateStr = is_string($orderDate) ? $orderDate : $orderDate->format('Y-m-d');

        $bxgPromo = Promotion::where('product_id', $product->id)
            ->where('type', 'BUY_X_GET_Y')
            ->where('is_active', true)
            ->where('valid_from', '<=', $orderDateStr)
            ->where('valid_to', '>=', $orderDateStr)
            ->first();

        if (!$bxgPromo || !$bxgPromo->buy_qty || $bxgPromo->buy_qty <= 0) {
            return null;
        }

        $multiplier = (int)floor($orderedQty / $bxgPromo->buy_qty);
        $freeQty = $multiplier * (int)$bxgPromo->get_free_qty;

        if ($freeQty <= 0) {
            return null;
        }

        return [
            'product_id' => $product->id,
            'ordered_qty' => (float)$freeQty,
            'is_free_item' => true,
            'promo_code' => $bxgPromo->code,
            'base_price' => 0.0000,
            'slab_discount_percent' => 0.00,
            'promo_discount_percent' => 0.00,
            'unit_price' => 0.0000,
            'taxable_amount' => 0.00,
            'gst_rate' => (float)$product->gst_rate,
            'cgst_amount' => 0.00,
            'sgst_amount' => 0.00,
            'igst_amount' => 0.00,
            'total_amount' => 0.00,
        ];
    }
}
