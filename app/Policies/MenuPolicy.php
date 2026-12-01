<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

// Buku Menu: semua peran yang login boleh melihat; hanya admin yang mengelola.
class MenuPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Menu $menu): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Menu $menu): bool
    {
        return $user->role === 'admin';
    }
}