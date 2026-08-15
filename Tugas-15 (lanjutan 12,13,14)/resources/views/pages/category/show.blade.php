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
            </div>
        </div>
    </div>
</div>
@endsection
