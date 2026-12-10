@extends('layouts.app')

@section('title', 'Beranda - ' . $siteName)

@section('content')
<section class="py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge text-bg-success mb-3">Kursus teknologi untuk mahasiswa</span>
            <h1 class="display-5 fw-bold">Belajar lebih terarah bersama {{ $siteName }}</h1>
            <p class="lead text-secondary">Pilih kursus, isi formulir pendaftaran, dan mulai belajar.</p>
            <a href="{{ route('registration.create') }}" class="btn btn-success">Daftar Kursus</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard Staff</a>
            @endauth
        </div>
        <div class="col-lg-5">
            <img src="{{ asset('images/hero-kursus.jpg') }}" alt="Ilustrasi kelas KursusKu"
                 class="img-fluid rounded-4">
        </div>
    </div>
</section>

<section class="mb-4">
    <div class="row g-3">
        @foreach ($stats as $label => $value)
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center h-100">
                    <div class="card-body">
                        <div class="display-6 fw-bold">{{ $value }}</div>
                        <div class="text-muted">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section>
    <h2 class="h4 mb-3">Kursus Pilihan</h2>
    <div class="row g-3">
        @forelse ($featured as $course)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 shadow-sm overflow-hidden">
                    <img src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}"
                         style="height:150px;object-fit:cover">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}"
                                 class="rounded-circle border bg-white" style="width:36px;height:36px;object-fit:cover">
                            <small class="text-secondary">{{ $course->code }}</small>
                        </div>
                        <h3 class="h5">{{ $course->name }}</h3>
                        <p class="text-secondary small mb-3">{{ \Illuminate\Support\Str::limit($course->description, 90) }}</p>
                        <a href="{{ route('registration.create', ['course' => $course->id]) }}"
                           class="btn btn-sm btn-success">Daftar</a>
                    </div>
                </article>
            </div>
        @empty
            <p class="text-muted">Belum ada course yang dibuka.</p>
        @endforelse
    </div>
</section>
@endsection
