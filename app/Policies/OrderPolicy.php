<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function confirmCashPayment(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Cashier);
    }

    public function cancelPendingOrder(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Cashier);
    }

    public function advanceKitchenStatus(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Kitchen);
    }

    public function completeDelivery(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Cashier);
    }
}
