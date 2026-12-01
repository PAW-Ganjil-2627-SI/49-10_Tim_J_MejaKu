@extends('layouts.app')

@section('judul', 'Edit Pegawai')

@section('isi')
    <h1>Edit Data Pegawai</h1>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" class="form-box">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pegawai</label>
            <input type="text" name="nama" value="{{ old('nama', $pegawai->nama) }}" required>
        </div>

        <div class="form-group">
            <label>Posisi</label>
            <select name="posisi" required>
                @foreach (['Chef', 'Waiter', 'Kasir'] as $p)
                    <option value="{{ $p }}" @selected(old('posisi', $pegawai->posisi) === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" required>
        </div>

        <div class="form-group">
            <label>Kontak</label>
            <input type="text" name="kontak" value="{{ old('kontak', $pegawai->kontak) }}" required>
        </div>

        <div class="actions">
            <button type="submit" class="biru">Update</button>
            <a href="{{ route('pegawai.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
@endsection