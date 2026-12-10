@extends('layouts.app')

@section('title', 'Tambah Course')

@section('content')
<div style="max-width: 860px">
    <div class="small fw-bold text-success text-uppercase">Create course</div>
    <h1 class="h3 mb-3">Tambah Course</h1>

    <form method="POST" action="{{ route('courses.store') }}"
          enctype="multipart/form-data" class="card card-body shadow-sm">
        @csrf
        @include('courses._form')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
