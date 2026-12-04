
@extends('layouts.master')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Edit Product</h4>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('products.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-select">
                        <option value="">-- Pilih Category --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label">Nama Product</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $product->name) }}">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Image Product</label>

                    <div class="mb-2">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 width="150"
                                 class="img-thumbnail">
                        @endif
                    </div>

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label">Harga</label>

                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ old('price', $product->price) }}">

                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Stock --}}
                <div class="mb-3">
                    <label class="form-label">Stock</label>

                    <input type="number"
                           name="stock"
                           class="form-control"
                           value="{{ old('stock', $product->stock) }}">

                    @error('stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Product
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
