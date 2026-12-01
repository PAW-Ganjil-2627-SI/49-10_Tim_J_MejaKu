@extends('layouts.app')

@section('judul', 'Data Pegawai Restoran')

@section('isi')
    <h1>Data Pegawai Restoran</h1>
    <p class="subtitle">Sistem pengelolaan data pegawai restoran.</p>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="toolbar">
        @can('create', \App\Models\Pegawai::class)
            <a href="{{ route('pegawai.create') }}" class="btn">+ Tambah Pegawai</a>
        @else
            <span></span>
        @endcan

        <form action="{{ route('pegawai.index') }}" method="GET">
            <input type="text" name="search" placeholder="Cari pegawai..." value="{{ $keyword }}">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Posisi</th>
                <th>Jabatan</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pegawai as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->posisi }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->kontak }}</td>
                    <td>
                        <div class="actions">
                            @can('update', $item)
                                <a href="{{ route('pegawai.edit', $item->id) }}" class="btn btn-light">Edit</a>
                            @endcan

                            @can('delete', $item)
                                <form action="{{ route('pegawai.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            @endcan

                            @cannot('update', $item)
                                -
                            @endcannot
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Data pegawai belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection