@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    <h1>Beranda</h1>

    <p>
        Selamat datang, <strong>{{ auth()->user()->name }}</strong>.
        Peran Anda: <strong>{{ ucfirst(auth()->user()->role) }}</strong>.
    </p>

    <h3>Menu yang bisa Anda akses</h3>

    {{-- Setiap menu hanya muncul kalau Policy / peran mengizinkan --}}
    <ul>
        @can('viewAny', \App\Models\Meja::class)
            <li><a href="{{ route('meja.index') }}">Master Meja &amp; Area</a></li>
        @endcan

        @can('viewAny', \App\Models\Menu::class)
            <li><a href="{{ route('menus.index') }}">Buku Menu &amp; Pesanan</a></li>
        @endcan

        @can('viewAny', \App\Models\Pegawai::class)
            <li><a href="{{ route('pegawai.index') }}">Staff &amp; Pegawai</a></li>
        @endcan

        @if (auth()->user()->role === 'admin')
            <li><a href="{{ route('users.index') }}">Kelola User</a></li>
        @endif

        @can('viewAny', \App\Models\Supplier::class)
            <li><a href="{{ route('suppliers.index') }}">Supplier Bahan Baku</a></li>
        @endcan
    </ul>
@endsection