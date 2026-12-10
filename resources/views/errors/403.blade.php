@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <div class="display-1 fw-bold text-danger">403</div>
    <h1 class="h4 mb-2">Akses ditolak</h1>
    <p class="text-muted">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk halaman ini.' }}
    </p>
    <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn btn-success">
        Kembali
    </a>
</div>
@endsection
