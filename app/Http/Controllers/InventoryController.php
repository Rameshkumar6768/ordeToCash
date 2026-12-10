<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\Product;
use App\Models\StockSummary;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InventoryController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    /**
     * Record stock inward at a warehouse.
     */
    public function inward(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:0.0001',
            'unit_cost' => 'required|numeric|min:0',
            'inward_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $warehouse = Warehouse::findOrFail($validated['warehouse_id']);

        if ($warehouse->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Cannot inward stock to a warehouse of another company.');
        }

        $product = Product::findOrFail($validated['product_id']);

        $layer = $this->inventoryService->recordInward(
            $warehouse,
            $product,
            (float)$validated['qty'],
            (float)$validated['unit_cost'],
            $validated['inward_date'],
            $user,
            $validated['notes'] ?? null
        );

        $stock = $this->inventoryService->getStockLevels($warehouse->id, $product->id);

        return response()->json([
            'message' => 'Stock inwarded successfully and backorders allocated.',
            'layer' => $layer,
            'current_stock' => $stock,
        ], 201);
    }

    /**
     * View stock summary for warehouses of the user's company.
     */
    public function stockSummary(Request $request): JsonResponse
    {
        $user = $request->user();

        $summaries = StockSummary::whereHas('warehouse', function ($query) use ($user) {
            $query->where('company_id', $user->company_id);
        })
        ->with(['warehouse', 'product'])
        ->get()
        ->map(function ($s) {
            return [
                'warehouse_code' => $s->warehouse->code,
                'warehouse_name' => $s->warehouse->name,
                'sku' => $s->product->sku,
                'product_name' => $s->product->name,
                'on_hand' => (float)$s->on_hand_qty,
                'reserved' => (float)$s->reserved_qty,
                'available' => $s->available_qty,
            ];
        });

        return response()->json($summaries);
    }
}
