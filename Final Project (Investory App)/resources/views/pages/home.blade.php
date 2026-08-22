@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-3">
        <div class="ie-hero-banner">
            <div class="ie-hero-content">
                <div class="text-muted mb-1" style="font-size: 12px;">{{ now()->translatedFormat('l, d F Y · H:i') }}</div>

                @if ($hasProfile)
                    <h3 class="fw-bold mb-1">{{ $greeting }}, {{ auth()->user()->name }} {{ $emoji }}</h3>
                    <p class="text-muted mb-0">Gudang menunggu untuk dirapikan hari ini. Semoga stok lancar terus!</p>
                @else
                    <h3 class="fw-bold mb-1">{{ $greeting }}, {{ auth()->user()->name }} {{ $emoji }}</h3>
                    <p class="text-muted mb-3">
                        Profile kamu masih polos kayak halaman kosong. Yuk lengkapi dulu biar akun kamu makin "hidup".
                    </p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Lengkapi profile</a>
                @endif
            </div>
        </div>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="col-md-4 col-6 mb-3">
            <a href="{{ route('category.index') }}" class="ie-stat-card">
                <div class="ie-stat-icon">🗂️</div>
                <div class="ie-stat-number">{{ $totalCategory }}</div>
                <div class="ie-stat-label">Category</div>
            </a>
        </div>
    @endif

    <div class="col-md-4 col-6 mb-3">
        <a href="{{ route('product.index') }}" class="ie-stat-card">
            <div class="ie-stat-icon">📦</div>
            <div class="ie-stat-number">{{ $totalProduct }}</div>
            <div class="ie-stat-label">Product</div>
        </a>
    </div>

    @if (auth()->user()->isAdmin() || auth()->user()->isStaff())
        <div class="col-md-4 col-6 mb-3">
            <a href="{{ route('transaction.index') }}" class="ie-stat-card">
                <div class="ie-stat-icon">🔁</div>
                <div class="ie-stat-number accent">{{ $totalTransactionThisMonth }}</div>
                <div class="ie-stat-label">Transaksi bulan ini</div>
            </a>
        </div>
    @endif
</div>
@endsection
