<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\OrderStockReservation;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\FifoCostLayer;
use App\Models\FifoLayerConsumption;
use App\Models\StockSummary;
use App\Models\StockMovement;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;

class ShipmentService
{
    /**
     * Create and dispatch a shipment from reserved stock for a specific warehouse.
     * Partial shipments are supported. Consumes FIFO cost layers oldest first.
     *
     * @param SalesOrder $order
     * @param Warehouse $warehouse
     * @param User $warehouseUser
     * @param array $items [ ['sales_order_item_id' => int, 'ship_qty' => float] ]
     * @param string $shipmentDate
     * @param string|null $notes
     * @return Shipment
     */
    public function createShipment(
        SalesOrder $order,
        Warehouse $warehouse,
        User $warehouseUser,
        array $items,
        string $shipmentDate = '2026-11-23',
        ?string $notes = null
    ): Shipment {
        // Validation & Multi-company check
        if ($order->company_id !== $warehouseUser->company_id || $warehouse->company_id !== $warehouseUser->company_id) {
            throw new AuthorizationException("Cannot ship orders across different companies.");
        }

        if (!in_array($order->status, ['CONFIRMED', 'PARTIALLY_SHIPPED'])) {
            throw new \DomainException("Order {$order->order_number} must be CONFIRMED or PARTIALLY_SHIPPED to create shipments (current status: {$order->status}).");
        }

        return DB::transaction(function () use ($order, $warehouse, $warehouseUser, $items, $shipmentDate, $notes) {
            $company = $order->company;
            $fy = $this->getFinancialYear($shipmentDate);

            // Generate sequential shipment & DC numbers
            $shipmentCount = Shipment::where('company_id', $company->id)->count() + 1;
            $shipmentNumber = sprintf('SHP/%s/%s/%05d', $company->invoice_prefix, $fy, $shipmentCount);
            $dcNumber = sprintf('DC/%s/%s/%05d', $company->invoice_prefix, $fy, $shipmentCount);

            $shipment = Shipment::create([
                'company_id' => $company->id,
                'sales_order_id' => $order->id,
                'warehouse_id' => $warehouse->id,
                'shipment_number' => $shipmentNumber,
                'delivery_challan_number' => $dcNumber,
                'shipment_date' => $shipmentDate,
                'status' => 'DISPATCHED',
                'total_cogs' => 0.00,
                'notes' => $notes,
                'created_by' => $warehouseUser->id,
            ]);

            $shipmentTotalCogs = 0.0;

            foreach ($items as $itemData) {
                $orderItem = SalesOrderItem::where('id', $itemData['sales_order_item_id'])
                    ->where('sales_order_id', $order->id)
                    ->firstOrFail();

                $shipQty = (float)$itemData['ship_qty'];
                if ($shipQty <= 0) {
                    continue;
                }

                // Check active reservation at this specific warehouse
                $reservation = OrderStockReservation::where('sales_order_item_id', $orderItem->id)
                    ->where('warehouse_id', $warehouse->id)
                    ->where('status', 'RESERVED')
                    ->lockForUpdate()
                    ->first();

                if (!$reservation) {
                    throw new \DomainException("No active stock reservation found for product {$orderItem->product->sku} at warehouse {$warehouse->code}.");
                }

                $availableToShip = (float)$reservation->reserved_qty - (float)$reservation->shipped_qty;
                if ($shipQty > $availableToShip) {
                    throw new \DomainException("Cannot ship {$shipQty} units of {$orderItem->product->sku}. Only {$availableToShip} units are reserved at {$warehouse->code}.");
                }

                // Create Shipment Item
                $shipmentItem = ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'sales_order_item_id' => $orderItem->id,
                    'product_id' => $orderItem->product_id,
                    'shipped_qty' => $shipQty,
                    'total_cogs' => 0.00,
                    'returned_qty' => 0.0000,
                ]);

                // 1. Consume FIFO cost layers (oldest first)
                $lineCogs = $this->consumeFifoLayers($shipmentItem, $warehouse, $orderItem->product, $shipQty);
                $shipmentItem->total_cogs = $lineCogs;
                $shipmentItem->save();

                $shipmentTotalCogs += $lineCogs;

                // 2. Decrement Stock Summary: On-hand reduces, Reserved reduces
                $summary = StockSummary::where('warehouse_id', $warehouse->id)
                    ->where('product_id', $orderItem->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $summary->on_hand_qty = (float)$summary->on_hand_qty - $shipQty;
                $summary->reserved_qty = (float)$summary->reserved_qty - $shipQty;
                $summary->save();

                // 3. Record immutable SHIP stock movement
                StockMovement::create([
                    'warehouse_id' => $warehouse->id,
                    'product_id' => $orderItem->product_id,
                    'movement_type' => 'SHIP',
                    'qty' => $shipQty,
                    'unit_cost' => round($lineCogs / $shipQty, 4),
                    'reference_type' => 'shipment',
                    'reference_id' => $shipment->id,
                    'notes' => "Shipped via {$shipmentNumber} (DC: {$dcNumber})",
                    'created_by' => $warehouseUser->id,
                    'created_at' => now(),
                ]);

                // 4. Update Reservation & Order Item shipped qty
                $reservation->shipped_qty = (float)$reservation->shipped_qty + $shipQty;
                if ((float)$reservation->shipped_qty >= (float)$reservation->reserved_qty) {
                    $reservation->status = 'SHIPPED';
                }
                $reservation->save();

                $orderItem->shipped_qty = (float)$orderItem->shipped_qty + $shipQty;
                $orderItem->save();
            }

            $shipment->total_cogs = round($shipmentTotalCogs, 2);
            $shipment->save();

            // 5. Update Order Status
            $allShipped = true;
            foreach ($order->items()->get() as $it) {
                if ((float)$it->shipped_qty < (float)$it->ordered_qty) {
                    $allShipped = false;
                    break;
                }
            }

            $fromStatus = $order->status;
            $newOrderStatus = $allShipped ? 'SHIPPED' : 'PARTIALLY_SHIPPED';
            if ($order->status !== $newOrderStatus) {
                $order->status = $newOrderStatus;
                $order->save();

                AuditLog::log('sales_order', $order->id, $fromStatus, $newOrderStatus, "Status updated after shipment {$shipmentNumber}", $warehouseUser->id);
            }

            AuditLog::log('shipment', $shipment->id, null, 'DISPATCHED', "Shipment dispatched with Challan {$dcNumber}. Total COGS: ₹{$shipment->total_cogs}", $warehouseUser->id);

            return $shipment->fresh(['items.product', 'salesOrder.customer', 'warehouse']);
        });
    }

    /**
     * Consume FIFO cost layers oldest first.
     * Stores consumption records in fifo_layer_consumptions.
     *
     * @param ShipmentItem $shipmentItem
     * @param Warehouse $warehouse
     * @param Product $product
     * @param float $quantityToConsume
     * @return float Total line COGS
     */
    protected function consumeFifoLayers(ShipmentItem $shipmentItem, Warehouse $warehouse, Product $product, float $quantityToConsume): float
    {
        $remainingToConsume = $quantityToConsume;
        $totalCost = 0.0;

        // Fetch layers oldest first (by inward_date, then id)
        $layers = FifoCostLayer::where('warehouse_id', $warehouse->id)
            ->where('product_id', $product->id)
            ->where('remaining_qty', '>', 0)
            ->orderBy('inward_date', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();

        foreach ($layers as $layer) {
            if ($remainingToConsume <= 0) {
                break;
            }

            $availableInLayer = (float)$layer->remaining_qty;
            $consumeQty = min($remainingToConsume, $availableInLayer);
            $unitCost = (float)$layer->unit_cost;
            $layerCost = round($consumeQty * $unitCost, 2);

            // Record layer consumption
            FifoLayerConsumption::create([
                'shipment_item_id' => $shipmentItem->id,
                'fifo_cost_layer_id' => $layer->id,
                'qty' => $consumeQty,
                'unit_cost' => $unitCost,
                'total_cost' => $layerCost,
                'created_at' => now(),
            ]);

            // Update remaining qty in cost layer
            $layer->remaining_qty = (float)$layer->remaining_qty - $consumeQty;
            $layer->save();

            $totalCost += $layerCost;
            $remainingToConsume -= $consumeQty;
        }

        if ($remainingToConsume > 0) {
            throw new \DomainException("Insufficient FIFO cost layers in warehouse {$warehouse->code} to cover shipment of {$product->sku}. Short by {$remainingToConsume} units.");
        }

        return round($totalCost, 2);
    }

    /**
     * Financial year helper (e.g. 2026-11-23 -> 2026-27).
     */
    public function getFinancialYear(string|\DateTimeInterface $date): string
    {
        $ts = is_string($date) ? strtotime($date) : $date->getTimestamp();
        $year = (int)date('Y', $ts);
        $month = (int)date('n', $ts);

        if ($month >= 4) {
            $nextYear = ($year + 1) % 100;
            return sprintf('%d-%02d', $year, $nextYear);
        } else {
            $prevYear = $year - 1;
            $currYear = $year % 100;
            return sprintf('%d-%02d', $prevYear, $currYear);
        }
    }
}
