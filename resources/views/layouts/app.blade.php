<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') — MejaKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('body-class')">

    @auth
        <header class="topbar">
            <div class="topbar-isi">
                <a href="{{ route('beranda') }}" class="brand">
                    <span class="brand-ikon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8z"/><path d="M17 9h1.5a2.5 2.5 0 0 1 0 5H17"/><path d="M8 3v2M12 3v2"/></svg>
                    </span>
                    <span class="brand-teks">
                        <span class="brand-nama">MejaKu</span>
                        <span class="brand-sub">Kafe &amp; Bakeri Artisan</span>
                    </span>
                </a>

                <nav class="nav">
                    <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a>

                    @can('viewAny', \App\Models\Meja::class)
                        <a href="{{ route('meja.index') }}" class="{{ request()->routeIs('meja.*') ? 'aktif' : '' }}">Meja</a>
                    @endcan

                    @can('viewAny', \App\Models\Menu::class)
                        <a href="{{ route('menus.index') }}" class="{{ request()->routeIs('menus.*') ? 'aktif' : '' }}">Menu &amp; Pesanan</a>
                    @endcan

                    @can('viewAny', \App\Models\Pegawai::class)
                        <a href="{{ route('pegawai.index') }}" class="{{ request()->routeIs('pegawai.*') ? 'aktif' : '' }}">Pegawai</a>
                    @endcan

                    @can('viewAny', \App\Models\Supplier::class)
                        <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'aktif' : '' }}">Supplier</a>
                    @endcan

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'aktif' : '' }}">User</a>
                    @endif
                </nav>

                <div class="pengguna">
                    <div class="pengguna-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->role }}</span>
                    </div>
                    <form method="post" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="merah">Logout</button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <main class="kotak">
        @yield('isi')
    </main>
</body>
</html>
