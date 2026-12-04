
@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">Edit Transaction</h4>

            <form action="{{ route('transactions.update', $transaction->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                {{-- Product --}}
                <div class="mb-3">
                    <label for="product_id" class="form-label">Product</label>

                    <select name="product_id" id="product_id"
                            class="form-select @error('product_id') is-invalid @enderror">
                        <option value="">Select Product</option>

                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('product_id', $transaction->product_id) == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('product_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Type --}}
                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>

                    <select name="type" id="type"
                            class="form-select @error('type') is-invalid @enderror">
                        <option value="">Select Type</option>

                        <option value="in"
                            {{ old('type', $transaction->type) == 'in' ? 'selected' : '' }}>
                            Stock In
                        </option>

                        <option value="out"
                            {{ old('type', $transaction->type) == 'out' ? 'selected' : '' }}>
                            Stock Out
                        </option>
                    </select>

                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Amount --}}
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>

                    <input type="number"
                           name="amount"
                           id="amount"
                           class="form-control @error('amount') is-invalid @enderror"
                           placeholder="Enter amount"
                           min="1"
                           value="{{ old('amount', $transaction->amount) }}">

                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Notes --}}
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>

                    <textarea name="notes"
                              id="notes"
                              class="form-control @error('notes') is-invalid @enderror"
                              rows="4"
                              placeholder="Enter notes">{{ old('notes', $transaction->notes) }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('transactions.index') }}"
                   class="btn btn-info text-white">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>
@endsection
