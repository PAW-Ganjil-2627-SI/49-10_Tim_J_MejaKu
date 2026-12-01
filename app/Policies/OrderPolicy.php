<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

// Pesanan: lihat = semua peran; buat = admin, kasir, waiter; hapus = admin, kasir
class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'kasir', 'waiter'], true);
    }

    public function delete(User $user, Order $order): bool
    {
        return in_array($user->role, ['admin', 'kasir'], true);
    }
}