<?php

namespace App\Policies;

use App\Models\{User, Order};

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->hasAnyRole(['admin', 'staff', 'superadmin']);
    }

    public function update(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->status === 'menunggu_pembayaran';
    }
}