@extends('layouts.app')

@section('title', 'Detail Category')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-4">Detail Category</h4>

                <table class="table table-borderless">
                    <tr>
                        <td class="fw-semibold" style="width: 180px;">ID</td>
                        <td>: {{ $category->id }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Nama</td>
                        <td>: {{ $category->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Deskripsi</td>
                        <td>: {{ $category->description }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Dibuat pada</td>
                        <td>: {{ $category->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>

                <a href="{{ route('category.edit', $category->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('category.index') }}" class="btn btn-secondary">Kembali</a>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Product dalam Category ini</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Product</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($category->products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-sm btn-info">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada product di category ini.</td>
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
