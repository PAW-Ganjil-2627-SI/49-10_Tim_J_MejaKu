<?php

namespace App\Policies;

use App\Models\Pegawai;
use App\Models\User;

// Pegawai: semua peran yang login boleh melihat; hanya admin yang mengelola.
class PegawaiPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Pegawai $pegawai): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Pegawai $pegawai): bool
    {
        return $user->role === 'admin';
    }
}