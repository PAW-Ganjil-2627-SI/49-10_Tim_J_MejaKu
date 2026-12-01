<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

class SupplierPolicy
{
    private const PERAN_LIHAT = ['admin', 'kasir', 'waiter', 'chef'];

    public function viewAny(User $user): bool
    {
        return (bool) $user->aktif && in_array($user->role, self::PERAN_LIHAT, true);
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return (bool) $user->aktif && in_array($user->role, self::PERAN_LIHAT, true);
    }

    public function create(User $user): bool
    {
        return (bool) $user->aktif && $user->role === 'admin';
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return (bool) $user->aktif && $user->role === 'admin';
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return (bool) $user->aktif && $user->role === 'admin';
    }
}
