@extends('layouts.app')

@section('title', 'Beranda - ' . $siteName)

@section('content')
<section class="kk-hero">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <h1 class="kk-rise" style="--d: 0ms">Belajar pemrograman web, satu kelas pada satu waktu.</h1>
            <p class="kk-sub mt-3 kk-rise" style="--d: 90ms">
                Pilih kelas yang sedang dibuka, isi formulir, dan Anda sudah terdaftar. Tidak perlu membuat akun.
            </p>
            <div class="d-flex gap-2 flex-wrap mt-4 kk-rise" style="--d: 180ms">
                <a href="{{ route('registration.create') }}" class="btn btn-success btn-lg">Daftar kursus</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg">Dashboard staff</a>
                @endauth
            </div>
        </div>
        <div class="col-lg-6 kk-rise" style="--d: 140ms">
            <div class="kk-frame">
                <img src="{{ asset('images/hero-kursus.jpg') }}" alt="Ilustrasi kelas KursusKu">
                <span class="kk-frame-chip">{{ $stats['Course Open'] }} kursus sedang dibuka</span>
            </div>
        </div>
    </div>
</section>

<dl class="kk-figures">
    @foreach ($stats as $label => $value)
        <div>
            <dd>{{ $value }}</dd>
            <dt>{{ $label }}</dt>
        </div>
    @endforeach
</dl>

<section>
    <div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
        <h2 class="h3 mb-0">Kursus yang sedang dibuka</h2>
        <a href="{{ route('registration.create') }}">Buka formulir pendaftaran</a>
    </div>

    <div class="row g-4">
        @forelse ($featured as $course)
            <div class="col-md-6 col-lg-4">
                <article class="kk-ticket">
                    <img class="kk-ticket-cover" src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}">

                    <div class="kk-ticket-body">
                        <div class="d-flex align-items-center gap-2">
                            <img class="kk-ticket-icon" src="{{ $course->icon_url }}" alt="">
                            <h3 class="h5 mb-0">{{ $course->name }}</h3>
                        </div>
                        <p class="kk-ticket-desc">{{ \Illuminate\Support\Str::limit($course->description, 100) }}</p>
                    </div>

                    <div class="kk-tear" aria-hidden="true"></div>

                    <div class="kk-ticket-stub">
                        <div>
                            <code>{{ $course->code }}</code>
                            <small>
                                Mulai {{ $course->start_date->locale('id')->translatedFormat('d M Y') }}
                                &middot; Rp {{ number_format($course->fee, 0, ',', '.') }}
                            </small>
                        </div>
                        <a href="{{ route('registration.create', ['course' => $course->id]) }}"
                           class="btn btn-success btn-sm">Daftar</a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary mb-0">
                    Belum ada kursus yang dibuka. Staff dapat menambahkannya lewat menu Course.
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
