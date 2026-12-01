<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private function rules(): array
    {
        return [
            'kategori'  => 'required|string|max:100',
            'nama_item' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga'     => 'required|integer|min:0',
            'halal'     => 'required|boolean',
            'alergen'   => 'nullable|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    // READ: daftar menu + daftar pesanan
    public function index()
    {
        Gate::authorize('viewAny', Menu::class);

        $menus  = Menu::latest()->get();
        $orders = Order::with(['menu', 'meja', 'pegawai'])->latest()->get();

        // Pilihan untuk form pesan (data dari modul Meja dan modul Pegawai):
        // meja yang sedang diperbaiki tidak bisa dipesan, pelayan = pegawai berposisi Waiter
        $daftarMeja    = Meja::where('status', '!=', 'Perbaikan')->orderBy('nomor_meja')->get();
        $daftarPelayan = Pegawai::where('posisi', 'Waiter')->orderBy('nama')->get();

        return view('menus.index', compact('menus', 'orders', 'daftarMeja', 'daftarPelayan'));
    }

    public function create()
    {
        Gate::authorize('create', Menu::class);

        return view('menus.create', ['menu' => new Menu()]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Menu::class);

        $validated = $request->validate($this->rules());

        $data = collect($validated)->except('foto')->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    public function show(Menu $menu)
    {
        Gate::authorize('viewAny', Menu::class);

        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        Gate::authorize('update', $menu);

        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        Gate::authorize('update', $menu);

        $validated = $request->validate($this->rules());

        $data = collect($validated)->except('foto')->all();

        if ($request->hasFile('foto')) {
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }
            $data['foto'] = $request->file('foto')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        Gate::authorize('delete', $menu);

        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Menu berhasil dihapus!');
    }
}