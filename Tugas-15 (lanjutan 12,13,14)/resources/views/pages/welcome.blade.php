@extends('layouts.app')

@section('title', 'Welcome - SEODash')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <p class="fw-semibold text-muted mb-4">Dashboard</p>

                <h1 class="fw-bold mb-3">Selamat Datang {{ $first_name }} {{ $last_name }}</h1>
                <p class="fs-4">Terima kasih telah bergabung di Sanberbook. Social Media kita bersama!</p>
            </div>
        </div>
    </div>
</div>
@endsection
