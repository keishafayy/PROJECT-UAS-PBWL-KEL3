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
        && in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'], true)
        && $order->payment?->status !== 'lunas';
}

    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id
            && in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'], true);
    }

    public function printReceipt(User $user, Order $order): bool
    {
        $isPaid = $order->payment?->status === 'lunas';
        if (! $isPaid) {
            return false;
        }

        if ($user->role === 'pelanggan') {
            return $user->id === $order->user_id;
        }

        return in_array($user->role, ['staff', 'admin', 'superadmin'], true);
    }
}
