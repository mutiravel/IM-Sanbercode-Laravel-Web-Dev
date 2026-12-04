
@extends('layouts.master')

@section('content')

<div class="container-fluid">
   @if (auth()->user()->role === 'admin')
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        Tambah Product
    </a>
@endif
    <br/>
    <br/>
    <div class="row">

        @forelse ($products as $product)

            <div class="col-md-4 mb-4">

                <div class="card h-100 border-0">

                    {{-- Gambar Product --}}
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        class="card-img-top"
                        alt="{{ $product->name }}"
                        style="height: 300px; object-fit: cover;"
                    >

                    <div class="card-body">

                        {{-- Nama Product --}}
                        <h5 class="card-title">
                            {{ Str::limit($product->name, 30, '...') }}
                        </h5>

                        {{-- Harga --}}
                        <h6 class="text-primary">
                            {{ number_format($product->price, 0, ',', '.') }}
                        </h6>

                        {{-- Stock --}}
                        <p class="text-primary">
                            Jumlah Stock: {{ $product->stock }}
                        </p>

                        {{-- Deskripsi --}}
                        <p class="text-muted">
                            {{ Str::limit($product->description, 100) }}
                        </p>

                        {{-- Detail --}}
                        <a href="{{ route('products.show', $product->id) }}"
                           class="btn btn-primary w-100 mb-2">
                            Read More
                        </a>

                        <div class="d-flex gap-2">

                           @if (auth()->user()->role === 'admin')
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-warning flex-fill">
                                Edit
                            </a>
                            @endif

                            {{-- Delete --}}
                            @if (auth()->user()->role === 'admin')
                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  class="flex-fill">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger w-100"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    Delete
                                </button>

                            </form>
                            @endif

                        </div>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    Belum ada data Product.
                </div>
            </div>

        @endforelse

    </div>
</div>

@endsection
