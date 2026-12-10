<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Shipment;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(
        protected InvoiceService $invoiceService
    ) {}

    /**
     * List invoices for the user's company.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $invoices = Invoice::where('company_id', $user->company_id)
            ->with(['customer', 'shipment', 'items.product'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        return response()->json($invoices);
    }

    /**
     * Generate an invoice for a dispatched shipment.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'shipment_id' => 'required|exists:shipments,id',
            'invoice_date' => 'nullable|date',
        ]);

        $shipment = Shipment::with(['salesOrder.customer', 'company', 'items.salesOrderItem'])->findOrFail($validated['shipment_id']);

        $invoice = $this->invoiceService->generateInvoiceForShipment(
            $shipment,
            $user,
            $validated['invoice_date'] ?? '2026-11-23'
        );

        $margin = $this->invoiceService->calculateGrossMargin($invoice);

        return response()->json([
            'message' => 'Invoice generated successfully.',
            'invoice' => $invoice,
            'margin' => $margin,
        ], 201);
    }

    /**
     * View invoice details with margin breakdown.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $invoice = Invoice::with(['customer', 'shipment.warehouse', 'items.product', 'company'])
            ->findOrFail($id);

        if ($invoice->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Invoice belongs to another company.');
        }

        $margin = $this->invoiceService->calculateGrossMargin($invoice);

        return response()->json([
            'invoice' => $invoice,
            'margin' => $margin,
        ]);
    }

    /**
     * Printable Tax Invoice view.
     */
    public function print(Request $request, int $id)
    {
        $user = $request->user();
        $invoice = Invoice::with(['customer', 'shipment.warehouse', 'items.product', 'company', 'salesOrder'])
            ->findOrFail($id);

        if ($user && $invoice->company_id !== $user->company_id) {
            abort(403, 'Unauthorized: Invoice belongs to another company.');
        }

        return view('invoice-print', compact('invoice'));
    }
}
