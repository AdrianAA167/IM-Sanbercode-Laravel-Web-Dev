@extends('layouts.app')

@section('title', 'Detail Product')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="fw-bold mb-4">Detail Product</h4>

                <div class="row">
                    <div class="col-md-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="img-fluid rounded">
                    </div>
                    <div class="col-md-9">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-semibold" style="width: 150px;">Nama</td>
                                <td>: {{ $product->name }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Category</td>
                                <td>: {{ $product->category->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Harga</td>
                                <td>: Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Stok</td>
                                <td>: {{ $product->stock }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Deskripsi</td>
                                <td>: {{ $product->description }}</td>
                            </tr>
                        </table>

                        @if (auth()->user()->isStaff() || auth()->user()->isAdmin())
                            <a href="{{ route('transaction.create', ['product_id' => $product->id]) }}" class="btn btn-success">Buat Transaksi</a>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-warning">Edit</a>
                        @endif
                        <a href="{{ route('product.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Riwayat Transaksi</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Oleh</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($product->transactions as $trx)
                                <tr>
                                    <td>{{ $trx->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        <span class="badge {{ $trx->type === 'in' ? 'bg-success' : 'bg-danger' }}">
                                            {{ strtoupper($trx->type) }}
                                        </span>
                                    </td>
                                    <td>{{ $trx->amount }}</td>
                                    <td>{{ $trx->user->name ?? '-' }}</td>
                                    <td>{{ $trx->notes ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada transaksi untuk product ini.</td>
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
