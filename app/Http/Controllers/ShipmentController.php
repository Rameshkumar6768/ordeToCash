<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\SalesOrder;
use App\Models\Warehouse;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * List shipments for the user's company.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $shipments = Shipment::where('company_id', $user->company_id)
            ->with(['salesOrder.customer', 'warehouse', 'items.product', 'creator'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        return response()->json($shipments);
    }

    /**
     * Dispatch a shipment from reserved stock.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'sales_order_id' => 'required|exists:sales_orders,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'shipment_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.sales_order_item_id' => 'required|exists:sales_order_items,id',
            'items.*.ship_qty' => 'required|numeric|min:0.0001',
        ]);

        $order = SalesOrder::findOrFail($validated['sales_order_id']);
        $warehouse = Warehouse::findOrFail($validated['warehouse_id']);

        $shipment = $this->shipmentService->createShipment(
            $order,
            $warehouse,
            $user,
            $validated['items'],
            $validated['shipment_date'] ?? '2026-11-23',
            $validated['notes'] ?? null
        );

        return response()->json([
            'message' => 'Shipment dispatched successfully and FIFO layers consumed.',
            'shipment' => $shipment,
        ], 201);
    }

    /**
     * View shipment details.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $shipment = Shipment::with(['salesOrder.customer', 'warehouse', 'items.product', 'items.fifoConsumptions.fifoCostLayer'])
            ->findOrFail($id);

        if ($shipment->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Shipment belongs to another company.');
        }

        return response()->json($shipment);
    }

    /**
     * Printable Delivery Challan view.
     */
    public function challan(Request $request, int $id)
    {
        $user = $request->user();
        $shipment = Shipment::with(['salesOrder.customer', 'warehouse', 'items.product', 'company'])
            ->findOrFail($id);

        if ($user && $shipment->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Shipment belongs to another company.');
        }

        return view('delivery-challan', compact('shipment'));
    }
}
