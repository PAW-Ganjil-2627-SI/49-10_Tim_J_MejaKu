@extends('layouts.app')

@section('judul', 'Data Supplier')

@section('isi')
    <h1>Data Supplier</h1>

    @if (session('sukses'))
        <div class="pesan">{{ session('sukses') }}</div>
    @endif

    <form method="get" action="{{ route('suppliers.index') }}">
        <input type="text" name="cari" placeholder="Cari nama supplier, kategori, atau pasokan..."
               value="{{ request('cari') }}" style="width:60%">
        <button type="submit">Cari</button>
        <a href="{{ route('suppliers.index') }}" class="tombol abu">Reset</a>

        @can('create', \App\Models\Supplier::class)
            <a href="{{ route('suppliers.create') }}" class="tombol hijau">+ Tambah Supplier</a>
        @endcan
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Supplier</th>
            <th>Kategori Bahan</th>
            <th>Jenis Pasokan</th>
            <th>Alamat Toko</th>
            <th>Aksi</th>
        </tr>

        @forelse ($suppliers as $supplier)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($supplier->foto_toko)
                        <img src="{{ asset('storage/' . $supplier->foto_toko) }}"
                             alt="{{ $supplier->nama_supplier }}"
                             class="thumb">
                    @else
                        -
                    @endif
                </td>
                <td><strong>{{ $supplier->nama_supplier }}</strong></td>
                <td>{{ $supplier->kategori_bahan }}</td>
                <td>{{ $supplier->jenis_pasokan }}</td>
                <td>{{ $supplier->alamat_toko }}</td>
                <td>
                    @can('view', $supplier)
                        <a href="{{ route('suppliers.show', $supplier) }}" class="tombol abu">Detail</a>
                    @endcan

                    @can('update', $supplier)
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="tombol biru">Edit</a>
                    @endcan

                    @can('delete', $supplier)
                        <form method="post" action="{{ route('suppliers.destroy', $supplier) }}" class="inline"
                              onsubmit="return confirm('Yakin mau hapus data supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="merah">Hapus</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="center">Data supplier tidak ditemukan.</td>
            </tr>
        @endforelse
    </table>
@endsection
