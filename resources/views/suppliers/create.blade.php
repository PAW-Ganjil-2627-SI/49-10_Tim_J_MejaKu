@extends('layouts.app')

@section('judul', 'Tambah Supplier')

@section('isi')
    <h1>Tambah Supplier</h1>

    <form method="post" action="{{ route('suppliers.store') }}" enctype="multipart/form-data">
        @csrf
        @include('suppliers._form', ['supplier' => null])

        <br><br>
        <button type="submit" class="hijau">Simpan</button>
        <a href="{{ route('suppliers.index') }}" class="tombol abu">Batal</a>
    </form>
@endsection
