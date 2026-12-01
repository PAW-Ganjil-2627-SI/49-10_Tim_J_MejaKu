<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meja extends Model
{
    protected $table = 'meja';

    protected $fillable = ['nomor_meja', 'kapasitas', 'zona', 'status'];

    public const DAFTAR_KAPASITAS = [2, 4, 8];
    public const DAFTAR_ZONA      = ['Indoor', 'VIP'];
    public const DAFTAR_STATUS    = ['Tersedia', 'Terisi', 'Dipesan', 'Perbaikan'];

    // Satu meja bisa punya banyak pesanan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}