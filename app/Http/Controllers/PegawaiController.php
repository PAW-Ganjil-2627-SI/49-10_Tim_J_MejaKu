<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Pegawai::class);

        $keyword = $request->search;

        $pegawai = Pegawai::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%$keyword%")
                  ->orWhere('posisi', 'like', "%$keyword%")
                  ->orWhere('jabatan', 'like', "%$keyword%")
                  ->orWhere('kontak', 'like', "%$keyword%");
            });
        })->orderBy('id', 'desc')->get();

        return view('pegawai.index', compact('pegawai', 'keyword'));
    }

    public function create()
    {
        Gate::authorize('create', Pegawai::class);

        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Pegawai::class);

        $validated = $request->validate([
            'nama' => 'required|max:100',
            'posisi' => 'required|in:Chef,Waiter,Kasir',
            'jabatan' => 'required|max:100',
            'kontak' => 'required|max:20',
        ]);

        Pegawai::create($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        Gate::authorize('update', $pegawai);

        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        Gate::authorize('update', $pegawai);

        $validated = $request->validate([
            'nama' => 'required|max:100',
            'posisi' => 'required|in:Chef,Waiter,Kasir',
            'jabatan' => 'required|max:100',
            'kontak' => 'required|max:20',
        ]);

        $pegawai->update($validated);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        Gate::authorize('delete', $pegawai);

        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus!');
    }
}