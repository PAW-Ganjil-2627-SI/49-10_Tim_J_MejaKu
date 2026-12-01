<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // Pesan sebuah menu di sebuah meja (dengan pelayan dan catatan opsional)
    public function store(Request $request, Menu $menu)
    {
        Gate::authorize('create', Order::class);

        $validated = $request->validate([
            // meja harus ada (modul Master Meja) dan tidak sedang diperbaiki
            'meja_id' => [
                'required',
                Rule::exists('meja', 'id')->where(fn ($q) => $q->where('status', '!=', 'Perbaikan')),
            ],
            // pelayan (opsional) harus pegawai berposisi Waiter (modul Staff & Pegawai)
            'pegawai_id' => [
                'nullable',
                Rule::exists('pegawai', 'id')->where(fn ($q) => $q->where('posisi', 'Waiter')),
            ],
            'catatan' => 'nullable|string|max:255',
        ], [
            'meja_id.required'  => 'Pilih meja untuk pesanan ini.',
            'meja_id.exists'    => 'Meja tidak valid atau sedang diperbaiki.',
            'pegawai_id.exists' => 'Pelayan harus pegawai berposisi Waiter.',
        ]);

        $menu->orders()->create([
            'meja_id'    => $validated['meja_id'],
            'pegawai_id' => $validated['pegawai_id'] ?? null,
            'catatan'    => $validated['catatan'] ?? null,
        ]);

        // INTERAKSI antar modul: meja yang dipesan otomatis berstatus Terisi
        Meja::whereKey($validated['meja_id'])->update(['status' => 'Terisi']);

        return redirect()->route('menus.index')
            ->with('success', 'Pesanan berhasil ditambahkan!');
    }

    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);

        $meja = $order->meja;

        $order->delete();

        // INTERAKSI antar modul: kalau meja tidak punya pesanan lagi, status kembali Tersedia
        if ($meja && $meja->status === 'Terisi' && ! $meja->orders()->exists()) {
            $meja->update(['status' => 'Tersedia']);
        }

        return redirect()->route('menus.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}