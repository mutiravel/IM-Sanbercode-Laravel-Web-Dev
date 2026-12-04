
@extends('layouts.master')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-body">

            <h4 class="mb-4">Add Transaction</h4>

            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Product</label>

                    <select name="product_id" class="form-select" required>
                        <option value="">Select Product</option>

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (Stock: {{ $product->stock }})
                            </option>
                        @endforeach

                    </select>

                    @error('product_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>

                    <select name="type" class="form-select" required>
                        <option value="">Select Type</option>

                        <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>
                            Product In
                        </option>

                        <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>
                            Product Out
                        </option>
                    </select>

                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount</label>

                    <input type="number"
                           name="amount"
                           class="form-control"
                           min="1"
                           value="{{ old('amount') }}"
                           placeholder="Enter amount"
                           required>

                    @error('amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>

                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Enter notes">{{ old('notes') }}</textarea>

                    @error('notes')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Submit
                </button>

                <a href="{{ route('transactions.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
