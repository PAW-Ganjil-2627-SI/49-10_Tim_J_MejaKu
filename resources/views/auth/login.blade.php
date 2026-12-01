@extends('layouts.app')

@section('judul', 'Login')
@section('body-class', 'halaman-login')

@section('isi')
    <div class="login-kepala">
        <span class="brand-ikon">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8z"/><path d="M17 9h1.5a2.5 2.5 0 0 1 0 5H17"/><path d="M8 3v2M12 3v2"/></svg>
        </span>
        <h1>Masuk ke MejaKu</h1>
        <p>Silakan login untuk mengelola kafe &amp; bakeri.</p>
    </div>

    @if ($errors->any())
        <div class="pesan error">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="contoh: admin@restoran.test" autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password">

        <button type="submit" class="hijau btn-penuh">Login</button>
    </form>

    {{-- Hapus kotak ini kalau aplikasi sudah dipakai sungguhan --}}
    <div class="contoh-akun">
        <strong>Akun contoh</strong> (password semuanya: <code>password</code>)
        <ul>
            <li>admin@restoran.test: Admin</li>
            <li>kasir@restoran.test: Kasir</li>
            <li>waiter@restoran.test: Waiter</li>
            <li>chef@restoran.test: Chef</li>
            <li>nonaktif@restoran.test: akun nonaktif</li>
        </ul>
    </div>

    <a href="{{ url('/') }}" class="kembali-link">← Kembali ke halaman utama</a>
@endsection
