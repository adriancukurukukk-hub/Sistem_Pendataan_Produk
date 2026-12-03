@extends('layouts.app')

@section('title', 'Products')

@section('content')

    <h1>Products</h1>

    <a href="{{ route('products.create') }}">
        Tambah Produk
    </a>

    <p>Ini adalah halaman daftar produk.</p>

@endsection