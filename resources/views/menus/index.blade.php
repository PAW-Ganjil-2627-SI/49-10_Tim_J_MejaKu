@extends('layouts.app')

@section('judul', 'Buku Menu Cafe')

@section('isi')
    <h1>Buku Menu Cafe</h1>
    <p class="subtitle">Menu cafe yang berisi makanan &amp; minuman</p>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="toolbar">
        <span></span>

        @can('create', \App\Models\Menu::class)
            <a href="{{ route('menus.create') }}" class="btn">+ Tambah Menu</a>
        @endcan
    </div>

    {{-- Tabel Buku Menu --}}
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Foto</th>
                <th>Nama Item</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Halal</th>
                <th>Alergen</th>
                <th>Pesan</th>
                <th>Kelola</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td><strong>{{ $menu->kategori }}</strong></td>

                    <td>
                        @if ($menu->foto)
                            <img src="{{ asset('storage/' . $menu->foto) }}"
                                 alt="{{ $menu->nama_item }}" class="thumb">
                        @else
                            -
                        @endif
                    </td>

                    <td><strong>{{ $menu->nama_item }}</strong></td>

                    <td>{{ $menu->deskripsi }}</td>

                    <td><strong>Rp{{ number_format($menu->harga, 0, ',', '.') }}</strong></td>

                    <td>{{ $menu->halal ? 'Ya' : 'Tidak' }}</td>

                    <td>{{ $menu->alergen ?: '-' }}</td>

                    {{-- Form Pesanan: pilih meja (modul Meja) dan pelayan (modul Pegawai) --}}
                    <td>
                        @can('create', \App\Models\Order::class)
                            <form action="{{ route('orders.store', $menu) }}" method="POST">
                                @csrf

                                <select name="meja_id" required>
                                    <option value="">-- Pilih meja --</option>
                                    @foreach ($daftarMeja as $meja)
                                        <option value="{{ $meja->id }}">
                                            {{ $meja->nomor_meja }} ({{ $meja->status }})
                                        </option>
                                    @endforeach
                                </select>

                                <select name="pegawai_id">
                                    <option value="">-- Pelayan (opsional) --</option>
                                    @foreach ($daftarPelayan as $pelayan)
                                        <option value="{{ $pelayan->id }}">{{ $pelayan->nama }}</option>
                                    @endforeach
                                </select>

                                <input type="text" name="catatan" placeholder="Contoh: less sugar" maxlength="255">

                                <button type="submit" class="btn" style="margin-top:6px">Pesan</button>
                            </form>
                        @else
                            -
                        @endcan
                    </td>

                    {{-- Kelola Menu --}}
                    <td>
                        <div class="actions">
                            <a href="{{ route('menus.show', $menu) }}" class="btn btn-light">Detail</a>

                            @can('update', $menu)
                                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-light">Edit</a>
                            @endcan

                            @can('delete', $menu)
                                <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Belum ada menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>


    {{-- Daftar Pesanan --}}
    <h2>Daftar Pesanan</h2>

    <table>
        <thead>
            <tr>
                <th style="width:60px">No</th>
                <th>Meja</th>
                <th>Nama Menu</th>
                <th>Pelayan</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->meja->nomor_meja ?? '-' }}</td>
                    <td>{{ $order->menu->nama_item ?? 'Menu tidak ditemukan' }}</td>
                    <td>{{ $order->pegawai->nama ?? '-' }}</td>
                    <td>{{ $order->catatan ?: '-' }}</td>
                    <td>
                        @can('delete', $order)
                            <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                  onsubmit="return confirm('Hapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        @else
                            -
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection