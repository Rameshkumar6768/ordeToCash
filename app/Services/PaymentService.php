<?php

namespace App\Services;

use App\Models\CustomerPayment;
use App\Models\PaymentAllocation;
use App\Models\Invoice;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        protected CustomerLedgerService $ledgerService
    ) {}

    /**
     * Record a customer payment with FIFO auto-allocation or manual allocation.
     *
     * Logic:
     *   - If allocations are provided explicitly, allocate to those invoices.
     *   - Otherwise auto-allocate to unpaid/partial invoices oldest due-date first (FIFO).
     *   - Any remaining unallocated amount is kept as advance (unallocated_amount).
     *   - Each allocated invoice gets paid_amount incremented and outstanding_amount decremented.
     *   - Posts ledger entries: credit (reduces balance) for payment.
     *
     * @param User $user
     * @param int $customerId
     * @param float $amount
     * @param string $paymentDate
     * @param string $paymentMode
     * @param string|null $referenceNumber
     * @param string|null $notes
     * @param array|null $allocations  [['invoice_id' => int, 'amount' => float], ...]
     * @return CustomerPayment
     */
    public function recordPayment(
        User $user,
        int $customerId,
        float $amount,
        string $paymentDate,
        string $paymentMode,
        ?string $referenceNumber = null,
        ?string $notes = null,
        ?array $allocations = null
    ): CustomerPayment {
        return DB::transaction(function () use (
            $user, $customerId, $amount, $paymentDate,
            $paymentMode, $referenceNumber, $notes, $allocations
        ) {
            $companyId = $user->company_id;
            $customer  = \App\Models\Customer::where('id', $customerId)
                ->where('company_id', $companyId)
                ->firstOrFail();

            // Build payment number
            $count = CustomerPayment::where('company_id', $companyId)->count() + 1;
            $fy    = $this->getFinancialYear($paymentDate);
            $paymentNumber = sprintf('PAY/%s/%s/%05d', $user->company->invoice_prefix, $fy, $count);

            $payment = CustomerPayment::create([
                'company_id'       => $companyId,
                'customer_id'      => $customerId,
                'payment_number'   => $paymentNumber,
                'payment_date'     => $paymentDate,
                'payment_mode'     => $paymentMode,
                'reference_number' => $referenceNumber,
                'total_amount'     => $amount,
                'allocated_amount' => 0.00,
                'unallocated_amount' => $amount,
                'notes'            => $notes,
                'created_by'       => $user->id,
            ]);

            $remaining = $amount;

            if ($allocations && count($allocations) > 0) {
                // Manual allocation
                foreach ($allocations as $alloc) {
                    if ($remaining <= 0) break;

                    $invoice = Invoice::where('id', $alloc['invoice_id'])
                        ->where('customer_id', $customerId)
                        ->where('company_id', $companyId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $applyAmount = min((float)$alloc['amount'], $remaining, (float)$invoice->outstanding_amount);
                    if ($applyAmount <= 0) continue;

                    $this->applyToInvoice($payment, $invoice, $applyAmount, $paymentDate);
                    $remaining -= $applyAmount;
                }
            } else {
                // Auto-allocation: oldest due-date first
                $unpaidInvoices = Invoice::where('customer_id', $customerId)
                    ->where('company_id', $companyId)
                    ->whereIn('status', ['UNPAID', 'PARTIAL'])
                    ->where('outstanding_amount', '>', 0)
                    ->orderBy('due_date', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                foreach ($unpaidInvoices as $invoice) {
                    if ($remaining <= 0) break;

                    $applyAmount = min($remaining, (float)$invoice->outstanding_amount);
                    if ($applyAmount <= 0) continue;

                    $this->applyToInvoice($payment, $invoice, $applyAmount, $paymentDate);
                    $remaining -= $applyAmount;
                }
            }

            // Update payment totals
            $allocated = $amount - $remaining;
            $payment->allocated_amount   = round($allocated, 2);
            $payment->unallocated_amount = round($remaining, 2);
            $payment->save();

            // Post ledger entry — credit reduces customer balance
            $this->ledgerService->postEntry(
                $companyId,
                $customerId,
                $paymentDate,
                $remaining > 0 ? 'ADVANCE' : 'PAYMENT',
                $payment->id,
                $paymentNumber,
                0.0,
                $amount,
                $notes ?? "Payment received via {$paymentMode}"
            );

            AuditLog::log('customer_payment', $payment->id, null, 'RECORDED',
                "Payment {$paymentNumber} recorded ₹{$amount}. Allocated: ₹{$payment->allocated_amount}. Advance: ₹{$payment->unallocated_amount}.",
                $user->id);

            return $payment->fresh(['customer', 'allocations.invoice']);
        });
    }

    /**
     * Apply a specific amount to an invoice and record the allocation.
     */
    private function applyToInvoice(CustomerPayment $payment, Invoice $invoice, float $amount, string $date): void
    {
        PaymentAllocation::create([
            'customer_payment_id' => $payment->id,
            'invoice_id'          => $invoice->id,
            'allocated_amount'    => $amount,
            'allocation_date'     => $date,
        ]);

        $invoice->paid_amount        = round((float)$invoice->paid_amount + $amount, 2);
        $invoice->outstanding_amount = max(0.0, round(
            (float)$invoice->total_amount - (float)$invoice->paid_amount - (float)$invoice->credited_amount,
            2
        ));

        if ($invoice->outstanding_amount <= 0.0) {
            $invoice->status = 'PAID';
        } elseif ((float)$invoice->paid_amount > 0 || (float)$invoice->credited_amount > 0) {
            $invoice->status = 'PARTIAL';
        }
        $invoice->save();
    }

    private function getFinancialYear(string $date): string
    {
        $year  = (int)date('Y', strtotime($date));
        $month = (int)date('n', strtotime($date));
        if ($month >= 4) {
            return sprintf('%d-%02d', $year, ($year + 1) % 100);
        }
        return sprintf('%d-%02d', $year - 1, $year % 100);
    }
}
