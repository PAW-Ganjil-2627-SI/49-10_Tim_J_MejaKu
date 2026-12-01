<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['menu_id', 'meja_id', 'pegawai_id', 'catatan'];

    // Pesanan ini untuk menu apa (modul Buku Menu)
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    // Pesanan ini di meja mana (modul Master Meja)
    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    // Pesanan ini dilayani siapa (modul Staff & Pegawai)
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}