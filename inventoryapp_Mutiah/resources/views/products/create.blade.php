
@extends('layouts.master')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4">Tambah Product</h4>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-select">
                        <option value="">-- Pilih Category --</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nama Product --}}
                <div class="mb-3">
                    <label class="form-label">Nama Product</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Masukkan nama product"
                           value="{{ old('name') }}">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Image Product</label>

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">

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
                           placeholder="Masukkan harga"
                           value="{{ old('price') }}">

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
                           placeholder="Masukkan jumlah stock"
                           value="{{ old('stock') }}">

                    @error('stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan deskripsi product">{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tombol --}}
                <button type="submit" class="btn btn-primary">
                    Simpan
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
