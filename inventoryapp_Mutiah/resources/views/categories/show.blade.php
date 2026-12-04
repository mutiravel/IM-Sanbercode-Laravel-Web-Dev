
@extends('layouts.master')

@section('title')
Detail Kategori
@endsection

@section('content')

<div class="container mt-4">

    <h3>Detail Kategori</h3>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Nama Kategori: {{ $category->name }}</h5>
            <p>Deskripsi: {{ $category->description }}</p>
        </div>
    </div>

    <h4>Daftar Produk</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($category->products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td><a href="{{ route('products.show', $product->id) }}" class="btn btn-info">Detail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada produk pada kategori ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ url('/categories') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection
