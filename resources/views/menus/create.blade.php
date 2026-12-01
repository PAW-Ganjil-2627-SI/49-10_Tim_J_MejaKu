@extends('layouts.app')

@section('judul', 'Tambah Menu')

@section('isi')
    <h1>Tambah Menu</h1>
    <p class="subtitle">Isi data menu baru</p>

    @include('menus._form')
@endsection