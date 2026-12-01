@extends('layouts.app')

@section('judul', 'Edit Menu')

@section('isi')
    <h1>Edit Menu</h1>
    <p class="subtitle">Ubah data menu</p>

    @include('menus._form')
@endsection