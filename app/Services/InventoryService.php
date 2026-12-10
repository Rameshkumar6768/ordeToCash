<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\StockSummary;
use App\Models\StockMovement;
use App\Models\FifoCostLayer;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\OrderStockReservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Record stock inward:
     * - Adds immutable INWARD movement
     * - Creates FIFO cost layer
     * - Increments stock_summaries.on_hand_qty
     * - Triggers automatic backorder allocation for this product & company (oldest first)
     *
     * @param Warehouse $warehouse
     * @param Product $product
     * @param float $qty
     * @param float $unitCost
     * @param string $inwardDate
     * @param User|null $user
     * @param string|null $notes
     * @return FifoCostLayer
     */
    public function recordInward(
        Warehouse $warehouse,
        Product $product,
        float $qty,
        float $unitCost,
        string $inwardDate,
        ?User $user = null,
        ?string $notes = null
    ): FifoCostLayer {
        if ($qty <= 0) {
            throw new \InvalidArgumentException('Inward quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($warehouse, $product, $qty, $unitCost, $inwardDate, $user, $notes) {
            // 1. Lock or create Stock Summary row
            $summary = StockSummary::where('warehouse_id', $warehouse->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (!$summary) {
                $summary = StockSummary::create([
                    'warehouse_id' => $warehouse->id,
                    'product_id' => $product->id,
                    'on_hand_qty' => 0.0000,
                    'reserved_qty' => 0.0000,
                ]);
            }

            // 2. Create FIFO Cost Layer
            $costLayer = FifoCostLayer::create([
                'warehouse_id' => $warehouse->id,
                'product_id' => $product->id,
                'inward_date' => $inwardDate,
                'initial_qty' => $qty,
                'remaining_qty' => $qty,
                'unit_cost' => $unitCost,
                'reference_type' => 'stock_inward',
            ]);

            // 3. Record immutable INWARD stock movement
            StockMovement::create([
                'warehouse_id' => $warehouse->id,
                'product_id' => $product->id,
                'movement_type' => 'INWARD',
                'qty' => $qty,
                'unit_cost' => $unitCost,
                'reference_type' => 'stock_inward',
                'reference_id' => $costLayer->id,
                'notes' => $notes ?? 'Goods received inward',
                'created_by' => $user?->id,
                'created_at' => now(),
            ]);

            // 4. Update on-hand quantity in summary
            $summary->on_hand_qty = (float)$summary->on_hand_qty + $qty;
            $summary->save();

            // 5. Automatic Backorder Allocation for this company & product
            $this->allocateBackorders($warehouse->company_id, $product->id, $warehouse->id);

            return $costLayer;
        });
    }

    /**
     * Reserve stock for a confirmed Sales Order:
     * - Tries Customer's preferred warehouse first
     * - Then remaining warehouses belonging STRICTLY to the order's company
     * - Never touches warehouses belonging to another company
     * - If stock is insufficient across all warehouses, marks remainder as backordered
     *
     * @param SalesOrder $order
     * @return void
     */
    public function reserveStockForOrder(SalesOrder $order): void
    {
        DB::transaction(function () use ($order) {
            $customer = $order->customer;
            $companyId = $order->company_id;

            // Ordered warehouses: preferred warehouse first, then other company warehouses
            $companyWarehouses = Warehouse::where('company_id', $companyId)
                ->where('is_active', true)
                ->get();

            $warehouses = collect();
            if ($customer->preferred_warehouse_id) {
                $preferred = $companyWarehouses->firstWhere('id', $customer->preferred_warehouse_id);
                if ($preferred) {
                    $warehouses->push($preferred);
                }
            }

            foreach ($companyWarehouses as $wh) {
                if (!$warehouses->contains('id', $wh->id)) {
                    $warehouses->push($wh);
                }
            }

            foreach ($order->items as $item) {
                $qtyNeeded = (float)$item->ordered_qty - (float)$item->reserved_qty;
                if ($qtyNeeded <= 0) {
                    continue;
                }

                $remainingNeeded = $qtyNeeded;

                foreach ($warehouses as $wh) {
                    if ($remainingNeeded <= 0) {
                        break;
                    }

                    // Lock summary row for this warehouse and product
                    $summary = StockSummary::where('warehouse_id', $wh->id)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$summary) {
                        continue;
                    }

                    $available = max(0.0, (float)$summary->on_hand_qty - (float)$summary->reserved_qty);

                    if ($available > 0) {
                        $reserveQty = min($available, $remainingNeeded);

                        // Update summary reserved_qty
                        $summary->reserved_qty = (float)$summary->reserved_qty + $reserveQty;
                        $summary->save();

                        // Record reservation entry
                        OrderStockReservation::create([
                            'sales_order_id' => $order->id,
                            'sales_order_item_id' => $item->id,
                            'warehouse_id' => $wh->id,
                            'reserved_qty' => $reserveQty,
                            'shipped_qty' => 0.0000,
                            'status' => 'RESERVED',
                        ]);

                        // Record immutable RESERVE movement
                        StockMovement::create([
                            'warehouse_id' => $wh->id,
                            'product_id' => $item->product_id,
                            'movement_type' => 'RESERVE',
                            'qty' => $reserveQty,
                            'reference_type' => 'sales_order',
                            'reference_id' => $order->id,
                            'notes' => "Reserved for Order {$order->order_number}",
                            'created_by' => $order->created_by,
                            'created_at' => now(),
                        ]);

                        $item->reserved_qty = (float)$item->reserved_qty + $reserveQty;
                        $remainingNeeded -= $reserveQty;
                    }
                }

                $item->backordered_qty = max(0.0, $remainingNeeded);
                $item->save();
            }
        });
    }

    /**
     * Auto-allocate backordered quantities when stock arrives at a warehouse.
     * Orders are allocated oldest first (FIFO by order_date and id).
     *
     * @param int $companyId
     * @param int $productId
     * @param int $warehouseId
     * @return void
     */
    public function allocateBackorders(int $companyId, int $productId, int $warehouseId): void
    {
        $summary = StockSummary::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->lockForUpdate()
            ->first();

        if (!$summary) {
            return;
        }

        $available = max(0.0, (float)$summary->on_hand_qty - (float)$summary->reserved_qty);
        if ($available <= 0) {
            return;
        }

        // Find confirmed orders with backordered items for this product and company, oldest first
        $backorderedItems = SalesOrderItem::where('product_id', $productId)
            ->where('backordered_qty', '>', 0)
            ->whereHas('salesOrder', function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                    ->whereIn('status', ['CONFIRMED', 'PARTIALLY_SHIPPED']);
            })
            ->join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            ->orderBy('sales_orders.order_date', 'asc')
            ->orderBy('sales_orders.id', 'asc')
            ->select('sales_order_items.*')
            ->get();

        foreach ($backorderedItems as $item) {
            if ($available <= 0) {
                break;
            }

            $backordered = (float)$item->backordered_qty;
            $qtyToAllocate = min($available, $backordered);

            // Update summary
            $summary->reserved_qty = (float)$summary->reserved_qty + $qtyToAllocate;
            $summary->save();

            // Record reservation
            OrderStockReservation::create([
                'sales_order_id' => $item->sales_order_id,
                'sales_order_item_id' => $item->id,
                'warehouse_id' => $warehouseId,
                'reserved_qty' => $qtyToAllocate,
                'shipped_qty' => 0.0000,
                'status' => 'RESERVED',
            ]);

            // Record movement
            StockMovement::create([
                'warehouse_id' => $warehouseId,
                'product_id' => $productId,
                'movement_type' => 'RESERVE',
                'qty' => $qtyToAllocate,
                'reference_type' => 'sales_order',
                'reference_id' => $item->sales_order_id,
                'notes' => "Auto-allocated backorder for Order #{$item->sales_order_id}",
                'created_at' => now(),
            ]);

            $item->reserved_qty = (float)$item->reserved_qty + $qtyToAllocate;
            $item->backordered_qty = (float)$item->backordered_qty - $qtyToAllocate;
            $item->save();

            $available -= $qtyToAllocate;
        }
    }

    /**
     * Release all reservations for a cancelled order:
     * - Decrements reserved_qty in summaries
     * - Records UNRESERVE movements
     * - Marks reservations CANCELLED
     *
     * @param SalesOrder $order
     * @param User|null $user
     * @return void
     */
    public function cancelReservations(SalesOrder $order, ?User $user = null): void
    {
        DB::transaction(function () use ($order, $user) {
            $reservations = OrderStockReservation::where('sales_order_id', $order->id)
                ->where('status', 'RESERVED')
                ->get();

            foreach ($reservations as $res) {
                $unshipped = (float)$res->reserved_qty - (float)$res->shipped_qty;
                if ($unshipped > 0) {
                    $summary = StockSummary::where('warehouse_id', $res->warehouse_id)
                        ->where('product_id', $res->salesOrderItem->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($summary) {
                        $summary->reserved_qty = max(0.0, (float)$summary->reserved_qty - $unshipped);
                        $summary->save();
                    }

                    StockMovement::create([
                        'warehouse_id' => $res->warehouse_id,
                        'product_id' => $res->salesOrderItem->product_id,
                        'movement_type' => 'UNRESERVE',
                        'qty' => $unshipped,
                        'reference_type' => 'sales_order',
                        'reference_id' => $order->id,
                        'notes' => "Cancelled order reservation for {$order->order_number}",
                        'created_by' => $user?->id,
                        'created_at' => now(),
                    ]);

                    $res->status = 'CANCELLED';
                    $res->save();
                }
            }

            foreach ($order->items as $item) {
                $item->reserved_qty = $item->shipped_qty;
                $item->backordered_qty = 0.0000;
                $item->save();
            }
        });
    }

    /**
     * Get stock levels for product and warehouse.
     *
     * @param int $warehouseId
     * @param int $productId
     * @return array [ 'on_hand' => float, 'reserved' => float, 'available' => float ]
     */
    public function getStockLevels(int $warehouseId, int $productId): array
    {
        $summary = StockSummary::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->first();

        $onHand = $summary ? (float)$summary->on_hand_qty : 0.0;
        $reserved = $summary ? (float)$summary->reserved_qty : 0.0;
        $available = max(0.0, $onHand - $reserved);

        return [
            'on_hand' => $onHand,
            'reserved' => $reserved,
            'available' => $available,
        ];
    }
}
