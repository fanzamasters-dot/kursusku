@extends('layouts.app')

@section('title', 'Edit ' . $course->name)

@section('content')
<div style="max-width: 860px">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="small fw-bold text-success text-uppercase">Update course</div>
            <h1 class="h3 mb-0">Edit {{ $course->name }}</h1>
        </div>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary btn-sm">Batal</a>
    </div>

    <form method="POST" action="{{ route('courses.update', $course) }}"
          enctype="multipart/form-data" class="card card-body shadow-sm">
        @csrf
        @method('PUT')
        @include('courses._form')

        <div>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
