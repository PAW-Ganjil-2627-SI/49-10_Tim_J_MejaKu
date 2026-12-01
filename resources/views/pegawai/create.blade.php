@extends('layouts.app')

@section('judul', 'Tambah Pegawai')

@section('isi')
    <h1>Tambah Data Pegawai</h1>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pegawai.store') }}" method="POST" class="form-box">
        @csrf

        <div class="form-group">
            <label>Nama Pegawai</label>
            <input type="text" name="nama" value="{{ old('nama') }}" required>
        </div>

        <div class="form-group">
            <label>Posisi</label>
            <select name="posisi" required>
                <option value="">-- Pilih Posisi --</option>
                @foreach (['Chef', 'Waiter', 'Kasir'] as $p)
                    <option value="{{ $p }}" @selected(old('posisi') === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="{{ old('jabatan') }}" required>
        </div>

        <div class="form-group">
            <label>Kontak</label>
            <input type="text" name="kontak" value="{{ old('kontak') }}" required>
        </div>

        <div class="actions">
            <button type="submit" class="hijau">Simpan</button>
            <a href="{{ route('pegawai.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
@endsection