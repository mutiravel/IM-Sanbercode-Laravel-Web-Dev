
@extends('layouts.master')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Detail Product</h4>

    <div class="card">
        <div class="card-body">

            <div class="row">

                {{-- Gambar --}}
                <div class="col-md-4 mb-3">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="img-fluid rounded"
                             alt="{{ $product->name }}">
                    @else
                        <p>Gambar tidak tersedia.</p>
                    @endif
                </div>

                {{-- Informasi Product --}}
                <div class="col-md-8">

                    <h3 class="text-primary">
                        {{ $product->name }}
                    </h3>

                    <hr>

                    <p>
                        <strong>Category:</strong>
                        {{ $product->category->name ?? '-' }}
                    </p>

                    <p>
                        <strong>Harga:</strong>
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Stock:</strong>
                        {{ $product->stock }}
                    </p>

                    <p>
                        <strong>Deskripsi:</strong>
                    </p>

                    <p>
                        {{ $product->description }}
                    </p>

                    <hr>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-info">
                        Kembali
                    </a>


                </div>

            </div>

        </div>
    </div>

</div>

@endsection
