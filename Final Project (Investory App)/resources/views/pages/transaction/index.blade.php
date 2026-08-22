@extends('layouts.app')

@section('title', 'Tampil Transaction')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-4">Tampil Transaction</h4>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <a href="{{ route('transaction.create') }}" class="btn btn-primary mb-4">Input Transaction</a>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Name</th>
                                <th>Product</th>
                                <th>Type(In Out)</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $trx)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $trx->user->name ?? '-' }}</td>
                                    <td>{{ $trx->product->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $trx->type === 'in' ? 'bg-primary' : 'bg-danger' }}">
                                            {{ $trx->type }}
                                        </span>
                                    </td>
                                    <td>{{ $trx->amount }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
