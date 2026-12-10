<?php

namespace App\Services;

use App\Models\CustomerLedgerEntry;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class CustomerLedgerService
{
    /**
     * Post a single ledger entry with a running balance.
     * Running balance = previous balance + debit - credit.
     *
     * @param int    $companyId
     * @param int    $customerId
     * @param string $date
     * @param string $transactionType  INVOICE | PAYMENT | CREDIT_NOTE | ADVANCE
     * @param int    $referenceId
     * @param string $referenceNumber
     * @param float  $debit
     * @param float  $credit
     * @param string|null $notes
     * @return CustomerLedgerEntry
     */
    public function postEntry(
        int $companyId,
        int $customerId,
        string $date,
        string $transactionType,
        int $referenceId,
        string $referenceNumber,
        float $debit,
        float $credit,
        ?string $notes = null
    ): CustomerLedgerEntry {
        return DB::transaction(function () use (
            $companyId, $customerId, $date, $transactionType,
            $referenceId, $referenceNumber, $debit, $credit, $notes
        ) {
            // Lock last entry for running balance
            $last = CustomerLedgerEntry::where('company_id', $companyId)
                ->where('customer_id', $customerId)
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->first();

            $prevBalance = $last ? (float)$last->running_balance : 0.0;
            $runningBalance = round($prevBalance + $debit - $credit, 2);

            return CustomerLedgerEntry::create([
                'company_id'       => $companyId,
                'customer_id'      => $customerId,
                'entry_date'       => $date,
                'transaction_type' => $transactionType,
                'reference_id'     => $referenceId,
                'reference_number' => $referenceNumber,
                'debit_amount'     => round($debit, 2),
                'credit_amount'    => round($credit, 2),
                'running_balance'  => $runningBalance,
                'notes'            => $notes,
                'created_at'       => now(),
            ]);
        });
    }

    /**
     * Return all ledger entries for a customer, ordered chronologically.
     */
    public function getCustomerLedger(int $companyId, int $customerId): array
    {
        $entries = CustomerLedgerEntry::where('company_id', $companyId)
            ->where('customer_id', $customerId)
            ->orderBy('entry_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $customer = \App\Models\Customer::find($customerId);

        return [
            'customer'       => $customer,
            'entries'        => $entries,
            'closing_balance' => $entries->last()?->running_balance ?? 0.0,
        ];
    }

    /**
     * Ageing report: groups each customer's outstanding invoices into buckets
     * relative to as_of_date.
     *
     * Buckets: current (not yet due), 0–30, 31–60, 61–90, 90+
     */
    public function getAgeingReport(int $companyId, string $asOfDate): array
    {
        $invoices = Invoice::where('company_id', $companyId)
            ->where('outstanding_amount', '>', 0)
            ->where('status', '!=', 'PAID')
            ->with('customer')
            ->get();

        $asOf = new \DateTime($asOfDate);
        $report = [];

        foreach ($invoices as $inv) {
            $customerId = $inv->customer_id;

            if (!isset($report[$customerId])) {
                $report[$customerId] = [
                    'customer_code'    => $inv->customer->code,
                    'customer_name'    => $inv->customer->name,
                    'not_due'          => 0.0,
                    'days_0_30'        => 0.0,
                    'days_31_60'       => 0.0,
                    'days_61_90'       => 0.0,
                    'days_90_plus'     => 0.0,
                    'total_outstanding' => 0.0,
                ];
            }

            $outstanding = (float)$inv->outstanding_amount;
            $dueDate = new \DateTime($inv->due_date->format('Y-m-d'));
            $diff = (int)$asOf->diff($dueDate)->days * ($asOf >= $dueDate ? 1 : -1);

            // diff > 0: not yet due; diff <= 0: overdue by |diff| days
            if ($diff > 0) {
                $report[$customerId]['not_due'] += $outstanding;
            } elseif ($diff >= -30) {
                $report[$customerId]['days_0_30'] += $outstanding;
            } elseif ($diff >= -60) {
                $report[$customerId]['days_31_60'] += $outstanding;
            } elseif ($diff >= -90) {
                $report[$customerId]['days_61_90'] += $outstanding;
            } else {
                $report[$customerId]['days_90_plus'] += $outstanding;
            }

            $report[$customerId]['total_outstanding'] += $outstanding;
        }

        // Round all values
        $result = [];
        foreach ($report as $row) {
            $row['not_due']           = round($row['not_due'], 2);
            $row['days_0_30']         = round($row['days_0_30'], 2);
            $row['days_31_60']        = round($row['days_31_60'], 2);
            $row['days_61_90']        = round($row['days_61_90'], 2);
            $row['days_90_plus']      = round($row['days_90_plus'], 2);
            $row['total_outstanding'] = round($row['total_outstanding'], 2);
            $result[] = $row;
        }

        return [
            'as_of_date' => $asOfDate,
            'rows'       => $result,
            'totals' => [
                'not_due'          => round(array_sum(array_column($result, 'not_due')), 2),
                'days_0_30'        => round(array_sum(array_column($result, 'days_0_30')), 2),
                'days_31_60'       => round(array_sum(array_column($result, 'days_31_60')), 2),
                'days_61_90'       => round(array_sum(array_column($result, 'days_61_90')), 2),
                'days_90_plus'     => round(array_sum(array_column($result, 'days_90_plus')), 2),
                'total_outstanding' => round(array_sum(array_column($result, 'total_outstanding')), 2),
            ],
        ];
    }
}
