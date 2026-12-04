
@extends('layouts.master')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="card-title">Transaction Details</h4>

                
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">

                    <tr>
                        <th width="200">Transaction ID</th>
                        <td>{{ $transaction->id }}</td>
                    </tr>

                    <tr>
                        <th>Product</th>
                        <td>
                            {{ $transaction->product->name ?? 'Product not found' }}
                        </td>
                    </tr>

                    <tr>
                        <th>Type</th>
                        <td>
                            @if ($transaction->type == 'in')
                                <span class="badge bg-success">Stock In</span>
                            @else
                                <span class="badge bg-danger">Stock Out</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Amount</th>
                        <td>{{ $transaction->amount }}</td>
                    </tr>

                    <tr>
                        <th>Notes</th>
                        <td>{{ $transaction->notes ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>User</th>
                        <td>{{ $transaction->user->name ?? '-' }}</td>
                    </tr>

    

                </table>
            </div>


            <a href="{{ route('transactions.index') }}"
               class="btn btn-secondary">
                Back
            </a>

        </div>
    </div>

</div>
@endsection
