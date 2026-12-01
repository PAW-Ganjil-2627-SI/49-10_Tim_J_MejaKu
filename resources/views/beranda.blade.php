@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    <div class="sapa">
        <span class="kecil">Dashboard</span>
        <h1>Halo, {{ auth()->user()->name }}</h1>
        <p>Anda masuk sebagai <strong>{{ ucfirst(auth()->user()->role) }}</strong>. Pilih modul yang ingin dikelola.</p>
    </div>

    {{-- Setiap menu hanya muncul kalau Policy / peran mengizinkan --}}
    <div class="grid-kartu">
        @can('viewAny', \App\Models\Meja::class)
            <a href="{{ route('meja.index') }}" class="kartu-menu">
                <span class="kartu-ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18"/><path d="M5 9v10M19 9v10"/><path d="M7 9V5h10v4"/></svg>
                </span>
                <h3>Master Meja &amp; Area</h3>
                <p>Atur nomor meja, kapasitas, zona, dan status.</p>
                <span class="lanjut">Selengkapnya →</span>
            </a>
        @endcan

        @can('viewAny', \App\Models\Menu::class)
            <a href="{{ route('menus.index') }}" class="kartu-menu">
                <span class="kartu-ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8z"/><path d="M17 9h1.5a2.5 2.5 0 0 1 0 5H17"/><path d="M8 3v2M12 3v2"/></svg>
                </span>
                <h3>Buku Menu &amp; Pesanan</h3>
                <p>Daftar kopi, pastri, dan pesanan yang masuk.</p>
                <span class="lanjut">Selengkapnya →</span>
            </a>
        @endcan

        @can('viewAny', \App\Models\Pegawai::class)
            <a href="{{ route('pegawai.index') }}" class="kartu-menu">
                <span class="kartu-ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14.5a6.5 6.5 0 0 1 3.5 5.5"/></svg>
                </span>
                <h3>Staff &amp; Pegawai</h3>
                <p>Data chef, waiter, dan kasir beserta kontaknya.</p>
                <span class="lanjut">Selengkapnya →</span>
            </a>
        @endcan

        @can('viewAny', \App\Models\Supplier::class)
            <a href="{{ route('suppliers.index') }}" class="kartu-menu">
                <span class="kartu-ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg>
                </span>
                <h3>Supplier Bahan Baku</h3>
                <p>Pemasok bahan segar dan kering untuk dapur.</p>
                <span class="lanjut">Selengkapnya →</span>
            </a>
        @endcan

        @if (auth()->user()->role === 'admin')
            <a href="{{ route('users.index') }}" class="kartu-menu">
                <span class="kartu-ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
                </span>
                <h3>Kelola User</h3>
                <p>Atur siapa yang boleh login dan perannya.</p>
                <span class="lanjut">Selengkapnya →</span>
            </a>
        @endif
    </div>
@endsection
