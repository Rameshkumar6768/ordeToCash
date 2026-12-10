<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;

class SalesOrderService
{
    public function __construct(
        protected PricingService $pricingService,
        protected CreditControlService $creditControlService,
        protected InventoryService $inventoryService
    ) {}

    /**
     * Create a Sales Order with line pricing, slab discounts, percentage promos, and free goods lines.
     *
     * @param User $user
     * @param array $data [ 'customer_id' => int, 'order_date' => string, 'items' => [ ['product_id' => int, 'ordered_qty' => float] ], 'confirm' => bool ]
     * @return SalesOrder
     */
    public function createOrder(User $user, array $data): SalesOrder
    {
        $customer = Customer::findOrFail($data['customer_id']);

        // Company isolation enforcement
        if ($customer->company_id !== $user->company_id) {
            throw new AuthorizationException("Access denied: Customer does not belong to user's company.");
        }

        $company = $user->company;
        $orderDate = $data['order_date'] ?? '2026-11-23';

        return DB::transaction(function () use ($user, $customer, $company, $orderDate, $data) {
            // Generate running order number
            $orderCount = SalesOrder::where('company_id', $company->id)->count() + 1;
            $orderNumber = sprintf('SO-%s-%04d', $company->invoice_prefix, $orderCount);

            $order = SalesOrder::create([
                'company_id' => $company->id,
                'customer_id' => $customer->id,
                'order_number' => $orderNumber,
                'order_date' => $orderDate,
                'status' => 'DRAFT',
                'subtotal_amount' => 0.00,
                'tax_amount' => 0.00,
                'total_amount' => 0.00,
                'created_by' => $user->id,
            ]);

            $subtotal = 0.0;
            $taxTotal = 0.0;
            $grandTotal = 0.0;

            // Process regular ordered lines
            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $qty = (float)$itemData['ordered_qty'];

                if ($qty <= 0) {
                    continue;
                }

                // 1. Calculate price and tax breakdown
                $pricing = $this->pricingService->calculateLineItemPrice($customer, $product, $qty, $orderDate, $company);

                $orderItem = SalesOrderItem::create(array_merge($pricing, [
                    'sales_order_id' => $order->id,
                    'reserved_qty' => 0.0000,
                    'shipped_qty' => 0.0000,
                    'backordered_qty' => 0.0000,
                ]));

                $subtotal += $pricing['taxable_amount'];
                $taxTotal += ($pricing['cgst_amount'] + $pricing['sgst_amount'] + $pricing['igst_amount']);
                $grandTotal += $pricing['total_amount'];

                // 2. Check for Buy-X-Get-Y Free goods lines
                $freeItemPricing = $this->pricingService->calculateFreeGoods($customer, $product, $qty, $orderDate);
                if ($freeItemPricing) {
                    SalesOrderItem::create(array_merge($freeItemPricing, [
                        'sales_order_id' => $order->id,
                        'reserved_qty' => 0.0000,
                        'shipped_qty' => 0.0000,
                        'backordered_qty' => 0.0000,
                    ]));
                }
            }

            $order->subtotal_amount = round($subtotal, 2);
            $order->tax_amount = round($taxTotal, 2);
            $order->total_amount = round($grandTotal, 2);
            $order->save();

            AuditLog::log('sales_order', $order->id, null, 'DRAFT', 'Order created as Draft', $user->id);

            // Confirm order if requested
            if (!empty($data['confirm'])) {
                $this->confirmOrder($order, $user);
            }

            return $order->fresh(['items', 'customer', 'reservations']);
        });
    }

    /**
     * Confirm a Sales Order:
     * - Atomically checks customer credit exposure using pessimistic row locking
     * - If exposure exceeds credit limit: goes to CREDIT_HOLD, NO stock reserved
     * - If credit check passes: status becomes CONFIRMED and stock is reserved
     *
     * @param SalesOrder $order
     * @param User $user
     * @return SalesOrder
     */
    public function confirmOrder(SalesOrder $order, User $user): SalesOrder
    {
        if ($order->company_id !== $user->company_id) {
            throw new AuthorizationException("Access denied: Order does not belong to user's company.");
        }

        if (!in_array($order->status, ['DRAFT', 'CREDIT_HOLD'])) {
            throw new \DomainException("Order {$order->order_number} cannot be confirmed from status {$order->status}.");
        }

        return DB::transaction(function () use ($order, $user) {
            // Lock Customer row to prevent concurrent orders exceeding limit
            $customer = Customer::where('id', $order->customer_id)->lockForUpdate()->first();

            // Evaluate credit
            $creditCheck = $this->creditControlService->evaluateCredit($customer, (float)$order->total_amount);

            if (!$creditCheck['passed']) {
                $fromStatus = $order->status;
                $order->status = 'CREDIT_HOLD';
                $order->hold_reason = sprintf(
                    'Credit limit exceeded. Limit: ₹%s, Current Exposure: ₹%s, Order: ₹%s, Resulting Exposure: ₹%s',
                    number_format($creditCheck['credit_limit'], 2),
                    number_format($creditCheck['current_exposure'], 2),
                    number_format($creditCheck['order_amount'], 2),
                    number_format($creditCheck['new_exposure'], 2)
                );
                $order->held_at = now();
                $order->save();

                AuditLog::log(
                    'sales_order',
                    $order->id,
                    $fromStatus,
                    'CREDIT_HOLD',
                    $order->hold_reason,
                    $user->id
                );

                // No stock is reserved on credit hold
                return $order;
            }

            // Credit check passed -> CONFIRMED
            $fromStatus = $order->status;
            $order->status = 'CONFIRMED';
            $order->hold_reason = null;
            $order->held_at = null;
            $order->save();

            AuditLog::log(
                'sales_order',
                $order->id,
                $fromStatus,
                'CONFIRMED',
                'Order confirmed and credit approved',
                $user->id
            );

            // Reserve stock across company warehouses
            $this->inventoryService->reserveStockForOrder($order);

            return $order->fresh(['items', 'reservations']);
        });
    }

    /**
     * Release an order held on credit hold by Sales Manager, and immediately reserve stock.
     *
     * @param SalesOrder $order
     * @param User $salesManager
     * @param string $comment
     * @return SalesOrder
     */
    public function releaseHeldOrder(SalesOrder $order, User $salesManager, string $comment): SalesOrder
    {
        return DB::transaction(function () use ($order, $salesManager, $comment) {
            $this->creditControlService->releaseHeldOrder($order, $salesManager, $comment);

            // Once confirmed, reserve stock
            $this->inventoryService->reserveStockForOrder($order);

            return $order->fresh(['items', 'reservations']);
        });
    }

    /**
     * Cancel an order:
     * - Releases all unshipped stock reservations
     * - Updates status to CANCELLED
     * - Records audit log
     *
     * @param SalesOrder $order
     * @param User $user
     * @param string $reason
     * @return SalesOrder
     */
    public function cancelOrder(SalesOrder $order, User $user, string $reason): SalesOrder
    {
        if ($order->company_id !== $user->company_id) {
            throw new AuthorizationException("Cannot modify orders belonging to another company.");
        }

        if (in_array($order->status, ['SHIPPED', 'CLOSED', 'CANCELLED'])) {
            throw new \DomainException("Order {$order->order_number} cannot be cancelled from status {$order->status}.");
        }

        return DB::transaction(function () use ($order, $user, $reason) {
            $fromStatus = $order->status;

            // Release reservations
            $this->inventoryService->cancelReservations($order, $user);

            $order->status = 'CANCELLED';
            $order->save();

            AuditLog::log(
                'sales_order',
                $order->id,
                $fromStatus,
                'CANCELLED',
                "Order cancelled: {$reason}",
                $user->id
            );

            return $order->fresh(['items', 'reservations']);
        });
    }
}
