@extends('layouts.app')

@section('judul', 'Detail Supplier')

@section('isi')
    <h1>Detail Supplier</h1>

    <table>
        <tr>
            <th style="width:200px">Nama Supplier</th>
            <td>{{ $supplier->nama_supplier }}</td>
        </tr>
        <tr>
            <th>Kategori Bahan</th>
            <td>{{ $supplier->kategori_bahan }}</td>
        </tr>
        <tr>
            <th>Jenis Pasokan</th>
            <td>{{ $supplier->jenis_pasokan }}</td>
        </tr>
        <tr>
            <th>Alamat Toko</th>
            <td>{{ $supplier->alamat_toko }}</td>
        </tr>
        <tr>
            <th>Foto Toko</th>
            <td>
                @if ($supplier->foto_toko)
                    <img src="{{ asset('storage/' . $supplier->foto_toko) }}"
                         alt="{{ $supplier->nama_supplier }}"
                         style="max-width:220px;border-radius:4px;">
                @else
                    Tidak ada foto
                @endif
            </td>
        </tr>
    </table>

    <br>
    <a href="{{ route('suppliers.index') }}" class="tombol abu">Kembali</a>
    @can('update', $supplier)
        <a href="{{ route('suppliers.edit', $supplier) }}" class="tombol biru">Edit</a>
    @endcan
@endsection
