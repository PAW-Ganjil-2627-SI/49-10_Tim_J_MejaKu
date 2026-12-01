@extends('layouts.app')

@section('judul', 'Edit Supplier')

@section('isi')
    <h1>Edit Supplier</h1>

    <form method="post" action="{{ route('suppliers.update', $supplier) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('suppliers._form', ['supplier' => $supplier])

        <br><br>
        <button type="submit" class="biru">Update</button>
        <a href="{{ route('suppliers.index') }}" class="tombol abu">Batal</a>
    </form>
@endsection
