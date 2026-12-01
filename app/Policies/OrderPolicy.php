<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            || in_array($user->role, ['admin', 'staff', 'superadmin'], true)
            || $user->hasAnyRole(['admin', 'staff', 'superadmin']);
    }

    public function update(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            && in_array($order->status, ['menunggu_pembayaran', 'ditolak'], true);
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            && in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'], true);
    }
}
