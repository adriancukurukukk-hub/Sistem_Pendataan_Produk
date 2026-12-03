@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

    <h1>Tambah Produk</h1>

    <form action="#" method="POST">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="name">

        <label>Harga</label>
        <input type="number" name="price">

        <button type="submit">Simpan Produk</button>
    </form>

@endsection