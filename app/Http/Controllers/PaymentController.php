<?php

namespace App\Http\Controllers;

use App\Models\CustomerPayment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    /**
     * List all payments for the authenticated company.
     */
    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;

        $payments = CustomerPayment::where('company_id', $companyId)
            ->with(['customer', 'allocations.invoice', 'creator'])
            ->orderBy('id', 'desc')
            ->get();

        return response()->json($payments);
    }

    /**
     * Record a customer payment with auto or manual allocation.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|string|max:50',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'allocations' => 'nullable|array',
            'allocations.*.invoice_id' => 'required_with:allocations|exists:invoices,id',
            'allocations.*.amount' => 'required_with:allocations|numeric|min:0.01',
        ]);

        try {
            $payment = $this->paymentService->recordPayment(
                $user,
                (int)$validated['customer_id'],
                (float)$validated['amount'],
                $validated['payment_date'],
                $validated['payment_mode'],
                $validated['reference_number'] ?? null,
                $validated['notes'] ?? null,
                $validated['allocations'] ?? null
            );

            return response()->json([
                'message' => "Payment {$payment->payment_number} recorded. Allocated: ₹" . number_format($payment->allocated_amount, 2) . ", Advance: ₹" . number_format($payment->unallocated_amount, 2),
                'payment' => $payment,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Show a specific payment.
     */
    public function show(int $id)
    {
        $companyId = Auth::user()->company_id;

        $payment = CustomerPayment::where('company_id', $companyId)
            ->where('id', $id)
            ->with(['customer', 'allocations.invoice', 'creator'])
            ->firstOrFail();

        return response()->json($payment);
    }
}
