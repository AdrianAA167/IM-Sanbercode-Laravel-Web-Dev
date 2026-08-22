@extends('layouts.app')

@section('title', 'Transaction')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-4">Transaction</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('transaction.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="product_id" class="form-label">Product</label>
                        <select name="product_id" id="product_id" class="form-select">
                            <option value="">--Select a Product--</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ (old('product_id', $selectedProductId ?? null) == $product->id) ? 'selected' : '' }}>
                                    {{ $product->name }} (stok saat ini: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="type" class="form-label">Type</label>
                        <select name="type" id="type" class="form-select">
                            <option value="">--Select Type--</option>
                            <option value="in" {{ old('type') === 'in' ? 'selected' : '' }}>In</option>
                            <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>Out</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" min="1">
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
