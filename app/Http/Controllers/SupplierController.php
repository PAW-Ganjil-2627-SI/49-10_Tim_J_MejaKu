<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SupplierController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Supplier::class);

        $query = Supplier::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama_supplier', 'like', '%' . $cari . '%')
                  ->orWhere('jenis_pasokan', 'like', '%' . $cari . '%')
                  ->orWhere('kategori_bahan', 'like', '%' . $cari . '%');
            });
        }

        $suppliers = $query->latest()->get();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        $this->authorize('create', Supplier::class);

        return view('suppliers.create', ['supplier' => null]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Supplier::class);

        $validated = $request->validate([
            'nama_supplier'  => ['required', 'string', 'max:100'],
            'kategori_bahan' => ['required', 'in:Segar,Kering'],
            'jenis_pasokan'  => ['required', 'string', 'max:100'],
            'alamat_toko'    => ['required', 'string'],
            'foto_toko'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], $this->pesanError());

        $data = collect($validated)->except('foto_toko')->all();

        if ($request->hasFile('foto_toko')) {
            $data['foto_toko'] = $request->file('foto_toko')->store('suppliers', 'public');
        }

        Supplier::create($data);

        return redirect()->route('suppliers.index')
            ->with('sukses', 'Data supplier berhasil ditambah');
    }

    public function show(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $validated = $request->validate([
            'nama_supplier'  => ['required', 'string', 'max:100'],
            'kategori_bahan' => ['required', 'in:Segar,Kering'],
            'jenis_pasokan'  => ['required', 'string', 'max:100'],
            'alamat_toko'    => ['required', 'string'],
            'foto_toko'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], $this->pesanError());

        $data = collect($validated)->except('foto_toko')->all();

        if ($request->hasFile('foto_toko')) {
            if ($supplier->foto_toko) {
                Storage::disk('public')->delete($supplier->foto_toko);
            }
            $data['foto_toko'] = $request->file('foto_toko')->store('suppliers', 'public');
        }

        $supplier->update($data);

        return redirect()->route('suppliers.index')
            ->with('sukses', 'Data supplier berhasil diubah');
    }

    public function destroy(Supplier $supplier)
    {
        $this->authorize('delete', $supplier);

        if ($supplier->foto_toko) {
            Storage::disk('public')->delete($supplier->foto_toko);
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('sukses', 'Data supplier berhasil dihapus');
    }

    private function pesanError(): array
    {
        return [
            'nama_supplier.required'  => 'Nama supplier wajib diisi.',
            'kategori_bahan.required' => 'Kategori bahan wajib dipilih.',
            'kategori_bahan.in'       => 'Kategori bahan harus Segar atau Kering.',
            'jenis_pasokan.required'  => 'Jenis pasokan wajib diisi.',
            'alamat_toko.required'    => 'Alamat toko wajib diisi.',
            'foto_toko.image'         => 'File foto toko harus berupa gambar.',
            'foto_toko.max'           => 'Ukuran foto toko maksimal 2MB.',
        ];
    }
}
