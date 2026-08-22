@extends('layouts.app')

@section('title', 'List Product')

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <h4 class="fw-bold mb-0">List Product</h4>
    </div>

    <div class="col-12 mb-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (auth()->user()->isAdmin())
            <a href="{{ route('product.create') }}" class="btn btn-primary">Tambah</a>
        @endif
    </div>

    @forelse ($products as $product)
        <div class="col-xl-4 col-lg-6 col-md-6 col-12 mb-4">
            <div class="card h-100">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     class="card-img-top" style="height: 220px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">{{ $product->name }}</h5>
                    <p class="text-primary fw-semibold mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="text-primary mb-2">Jumlah Stock: {{ $product->stock }}</p>
                    <p class="text-muted mb-1"><small>Category: {{ $product->category->name ?? '-' }}</small></p>
                    <p class="text-muted flex-grow-1">{{ Str::limit($product->description, 90) }}</p>

                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary">Read More</a>

                        @if (auth()->user()->isStaff() || auth()->user()->isAdmin())
                            <a href="{{ route('transaction.create', ['product_id' => $product->id]) }}" class="btn btn-success">Transaksi</a>
                        @endif

                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-info">Edit</a>
                            <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus product ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted">
                    Belum ada data product.
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection
