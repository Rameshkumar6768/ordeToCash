<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\CustomerReturn;
use App\Models\CreditNote;
use App\Services\ReturnService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    public function __construct(
        protected ReturnService $returnService
    ) {}

    /**
     * List all returns for the authenticated company.
     */
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;

        $returns = CustomerReturn::where('company_id', $companyId)
            ->with(['customer', 'invoice', 'warehouse', 'items.product', 'creator'])
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($returns);
    }

    /**
     * Process a customer return against an invoice.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'return_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.invoice_item_id' => 'required|exists:invoice_items,id',
            'items.*.return_qty' => 'required|numeric|min:0.0001',
        ]);

        try {
            $invoice = Invoice::findOrFail($validated['invoice_id']);

            $return = $this->returnService->processReturn(
                $invoice,
                $user,
                (int)$validated['warehouse_id'],
                $validated['items'],
                $validated['return_date'],
                $validated['notes'] ?? null
            );

            return response()->json([
                'message' => "Return {$return->return_number} processed successfully.",
                'return' => $return,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Show a specific return.
     */
    public function show(int $id)
    {
        $companyId = Auth::user()->company_id;

        $return = CustomerReturn::where('company_id', $companyId)
            ->where('id', $id)
            ->with(['customer', 'invoice', 'warehouse', 'items.product', 'creditNote', 'creator'])
            ->firstOrFail();

        return response()->json($return);
    }
}
