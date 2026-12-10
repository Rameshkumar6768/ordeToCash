<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\Customer;
use App\Services\SalesOrderService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SalesOrderController extends Controller
{
    public function __construct(
        protected SalesOrderService $salesOrderService
    ) {}

    /**
     * List all sales orders for the authenticated user's company.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $orders = SalesOrder::where('company_id', $user->company_id)
            ->with(['customer', 'items.product', 'reservations.warehouse'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        return response()->json($orders);
    }

    /**
     * Create a new sales order.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'nullable|date',
            'confirm' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.ordered_qty' => 'required|numeric|min:0.0001',
        ]);

        $order = $this->salesOrderService->createOrder($user, $validated);

        return response()->json([
            'message' => 'Sales order created successfully.',
            'order' => $order,
        ], 201);
    }

    /**
     * Get details of a single sales order (strictly company isolated).
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $order = SalesOrder::with(['customer', 'items.product', 'reservations.warehouse', 'creator', 'releaser'])
            ->findOrFail($id);

        if ($order->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Order belongs to another company.');
        }

        return response()->json($order);
    }

    /**
     * Confirm a draft order.
     */
    public function confirm(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $order = SalesOrder::findOrFail($id);

        if ($order->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Order belongs to another company.');
        }

        $confirmedOrder = $this->salesOrderService->confirmOrder($order, $user);

        return response()->json([
            'message' => $confirmedOrder->status === 'CREDIT_HOLD' 
                ? 'Order is on credit hold.' 
                : 'Order confirmed and stock reserved.',
            'order' => $confirmedOrder,
        ]);
    }

    /**
     * Release an order on credit hold (Sales Manager only).
     */
    public function release(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $order = SalesOrder::findOrFail($id);

        if ($order->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Order belongs to another company.');
        }

        $validated = $request->validate([
            'comment' => 'required|string|min:3',
        ]);

        $releasedOrder = $this->salesOrderService->releaseHeldOrder($order, $user, $validated['comment']);

        return response()->json([
            'message' => 'Order released from credit hold successfully.',
            'order' => $releasedOrder,
        ]);
    }

    /**
     * Cancel an order and release reservations.
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $order = SalesOrder::findOrFail($id);

        if ($order->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Order belongs to another company.');
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:3',
        ]);

        $cancelledOrder = $this->salesOrderService->cancelOrder($order, $user, $validated['reason']);

        return response()->json([
            'message' => 'Order cancelled and reservations released.',
            'order' => $cancelledOrder,
        ]);
    }
}
