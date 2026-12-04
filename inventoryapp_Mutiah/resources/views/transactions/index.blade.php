
@extends('layouts.master')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Transaction</h4>

        <a href="{{ route('transactions.create') }}"
           class="btn btn-primary">
            <i class="ti ti-plus"></i> Tambah Transaction
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Product</th>
                            <th>Type(In Out)</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $transaction->product->name ?? '-' }}
                                </td>

                                <td>
                                    @if($transaction->type == 'in')
                                        <span class="badge bg-success">
                                            Product In
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Product Out
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $transaction->amount }}</td>


                                <td>
                                    <a href="{{ route('transactions.show', $transaction->id) }}"
                                       class="btn btn-sm btn-info">
                                        Detail
                                    </a>

                                    <a href="{{ route('transactions.edit', $transaction->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this transaction?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    No transactions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
