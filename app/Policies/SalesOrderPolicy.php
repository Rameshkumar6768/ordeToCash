<?php

namespace App\Policies;

use App\Models\SalesOrder;
use App\Models\User;

class SalesOrderPolicy
{
    /**
     * Determine whether the user can view the sales order.
     */
    public function view(User $user, SalesOrder $order): bool
    {
        return $user->company_id === $order->company_id;
    }

    /**
     * Determine whether the user can create sales orders.
     */
    public function create(User $user): bool
    {
        return $user->isSalesExecutive() || $user->isSalesManager() || $user->isAdmin();
    }

    /**
     * Determine whether the user can confirm the sales order.
     */
    public function confirm(User $user, SalesOrder $order): bool
    {
        return $user->company_id === $order->company_id &&
            ($user->isSalesExecutive() || $user->isSalesManager() || $user->isAdmin());
    }

    /**
     * Determine whether the user can release an order from credit hold.
     */
    public function release(User $user, SalesOrder $order): bool
    {
        return $user->company_id === $order->company_id &&
            ($user->isSalesManager() || $user->isAdmin());
    }

    /**
     * Determine whether the user can cancel the sales order.
     */
    public function cancel(User $user, SalesOrder $order): bool
    {
        return $user->company_id === $order->company_id &&
            ($user->isSalesExecutive() || $user->isSalesManager() || $user->isAdmin());
    }
}
