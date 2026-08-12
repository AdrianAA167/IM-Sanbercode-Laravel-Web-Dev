@extends('layouts.app')

@section('title', 'Dashboard - SEODash')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <p class="fw-semibold text-muted mb-4">Home</p>

                <h1 class="fw-bold mb-3">Social Media Developer Santai Berkulitas</h1>
                <p class="text-muted">Belajar dan Berbagi agar hidup ini semakin santai berkualitas</p>

                <h2 class="fw-bold fs-5 mt-5">Benefit Join di SanberBook</h2>
                <p class="text-muted mb-1">Mendapat motivasi dari sesama developer</p>
                <p class="text-muted mb-1">Sharing knowledge dari para mastah Sanber</p>
                <p class="text-muted mb-1">Dibuat oleh calon web developer terbaik</p>

                <h2 class="fw-bold fs-5 mt-5">Cara Bergabung ke SanberBook</h2>
                <ol class="text-muted">
                    <li>Mengunjungi Website ini</li>
                    <li>Mendaftar di <a href="{{ route('register') }}">Form Sign Up</a></li>
                    <li>Selesai</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
