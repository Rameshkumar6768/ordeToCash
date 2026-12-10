<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\SalesOrder;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreditControlService
{
    /**
     * Calculate current customer exposure:
     * Exposure = Unpaid invoice amount + Value of confirmed orders not yet invoiced
     *
     * @param Customer $customer
     * @return float
     */
    public function calculateCustomerExposure(Customer $customer): float
    {
        // 1. Unpaid invoices outstanding balance
        $unpaidInvoicesSum = (float)Invoice::where('customer_id', $customer->id)
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID'])
            ->sum('outstanding_amount');

        // 2. Confirmed sales orders not yet invoiced (CONFIRMED status)
        // If an order has shipments/invoices, we count only non-invoiced orders or remaining value
        $confirmedOrdersSum = (float)SalesOrder::where('customer_id', $customer->id)
            ->where('status', 'CONFIRMED')
            ->sum('total_amount');

        return round($unpaidInvoicesSum + $confirmedOrdersSum, 2);
    }

    /**
     * Evaluate credit limit check for an order inside a locked transaction.
     *
     * @param Customer $customer
     * @param float $orderTotalAmount
     * @return array [ 'passed' => bool, 'exposure' => float, 'credit_limit' => float, 'new_exposure' => float ]
     */
    public function evaluateCredit(Customer $customer, float $orderTotalAmount): array
    {
        $currentExposure = $this->calculateCustomerExposure($customer);
        $newExposure = round($currentExposure + $orderTotalAmount, 2);
        $creditLimit = (float)$customer->credit_limit;

        $passed = ($newExposure <= $creditLimit);

        return [
            'passed' => $passed,
            'current_exposure' => $currentExposure,
            'order_amount' => $orderTotalAmount,
            'new_exposure' => $newExposure,
            'credit_limit' => $creditLimit,
        ];
    }

    /**
     * Release an order from CREDIT_HOLD by a Sales Manager.
     *
     * @param SalesOrder $order
     * @param User $salesManager
     * @param string $comment Mandatory release comment
     * @return SalesOrder
     */
    public function releaseHeldOrder(SalesOrder $order, User $salesManager, string $comment): SalesOrder
    {
        if (trim($comment) === '') {
            throw new \InvalidArgumentException('A mandatory comment is required to release an order on credit hold.');
        }

        if (!$salesManager->isSalesManager() && !$salesManager->isAdmin()) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Only a Sales Manager or Admin can release orders on credit hold.');
        }

        if ($order->company_id !== $salesManager->company_id) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Cannot modify orders belonging to another company.');
        }

        if ($order->status !== 'CREDIT_HOLD') {
            throw new \DomainException("Order {$order->order_number} is not on CREDIT_HOLD (current status: {$order->status}).");
        }

        return DB::transaction(function () use ($order, $salesManager, $comment) {
            $fromStatus = $order->status;
            $order->status = 'CONFIRMED';
            $order->released_by = $salesManager->id;
            $order->release_comment = $comment;
            $order->released_at = now();
            $order->save();

            // Record immutable audit log
            AuditLog::log(
                'sales_order',
                $order->id,
                $fromStatus,
                'CONFIRMED',
                "Released by Sales Manager: {$comment}",
                $salesManager->id
            );

            return $order;
        });
    }

    /**
     * Reject an order from CREDIT_HOLD.
     *
     * @param SalesOrder $order
     * @param User $user
     * @param string $reason
     * @return SalesOrder
     */
    public function rejectHeldOrder(SalesOrder $order, User $user, string $reason): SalesOrder
    {
        if ($order->company_id !== $user->company_id) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Cannot modify orders belonging to another company.');
        }

        return DB::transaction(function () use ($order, $user, $reason) {
            $fromStatus = $order->status;
            $order->status = 'REJECTED';
            $order->rejected_by = $user->id;
            $order->reject_reason = $reason;
            $order->rejected_at = now();
            $order->save();

            AuditLog::log(
                'sales_order',
                $order->id,
                $fromStatus,
                'REJECTED',
                "Rejected: {$reason}",
                $user->id
            );

            return $order;
        });
    }
}
