@extends('layouts.app')

@section('title', $course->name . ' - KursusKu')

@section('content')
@php
    $badge = ['open' => 'success', 'closed' => 'secondary', 'draft' => 'warning'][$course->status] ?? 'secondary';
    $remaining = max(0, $course->quota - $course->enrollments_count);
@endphp

<nav class="small text-muted mb-2">
    <a href="{{ route('home') }}" class="text-muted">Beranda</a> /
    <a href="{{ route('courses.index') }}" class="text-muted">Course</a> /
    {{ $course->name }}
</nav>

<div class="card shadow-sm overflow-hidden mb-3">
    <div class="row g-0 align-items-stretch">
        <div class="col-lg-7 p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $course->icon_url }}" alt="Icon {{ $course->name }}"
                     class="rounded-circle border bg-white" style="width:64px;height:64px;object-fit:cover">
                <div>
                    <span class="badge text-bg-{{ $badge }}">{{ ucfirst($course->status) }}</span>
                    <div class="small text-muted fw-semibold">{{ $course->code }}</div>
                </div>
            </div>
            <h1 class="display-6 fw-bold">{{ $course->name }}</h1>
            <p class="text-secondary">{{ $course->description ?: 'Belum ada deskripsi untuk course ini.' }}</p>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Kembali ke Katalog</a>
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-success">Edit Course</a>

                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('courses.destroy', $course) }}"
                          onsubmit="return confirm('Hapus course ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Delete</button>
                    </form>
                @endif
            </div>
        </div>
        <div class="col-lg-5">
            <img src="{{ $course->cover_url }}" alt="Cover {{ $course->name }}"
                 class="w-100 h-100" style="object-fit:cover;min-height:240px">
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="small fw-bold text-success text-uppercase">Ringkasan course</div>
                <h2 class="h4 mb-3">Informasi pembelajaran</h2>
                <p class="text-secondary">{{ $course->description ?: '-' }}</p>

                <div class="d-flex gap-2 flex-wrap mb-4">
                    <span class="badge rounded-pill text-bg-light border">Materi terstruktur</span>
                    <span class="badge rounded-pill text-bg-light border">Praktik langsung</span>
                    <span class="badge rounded-pill text-bg-light border">Berbasis proyek</span>
                </div>

                <h3 class="h6">Video singkat materi</h3>
                @if ($course->video_url)
                    @php $type = strtolower(pathinfo($course->video, PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4'; @endphp
                    <video controls class="w-100 rounded-3" poster="{{ $course->cover_url }}">
                        <source src="{{ $course->video_url }}" type="{{ $type }}">
                        Browser Anda tidak mendukung pemutar video.
                    </video>
                @else
                    <p class="text-muted mb-0">Belum ada video untuk course ini.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="small fw-bold text-success text-uppercase">Informasi course</div>
                <h2 class="h5 mb-3">Detail Course</h2>
                <dl class="mb-0">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <dt class="text-muted small text-uppercase">Biaya</dt>
                        <dd class="mb-0 fw-semibold">Rp {{ number_format($course->fee, 0, ',', '.') }}</dd>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <dt class="text-muted small text-uppercase">Kuota</dt>
                        <dd class="mb-0 fw-semibold">{{ $course->quota }} peserta</dd>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <dt class="text-muted small text-uppercase">Mulai</dt>
                        <dd class="mb-0 fw-semibold">{{ $course->start_date->format('d M Y') }}</dd>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <dt class="text-muted small text-uppercase">Enrollment</dt>
                        <dd class="mb-0 fw-semibold">{{ $course->enrollments_count }} peserta</dd>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <dt class="text-muted small text-uppercase">Sisa kursi</dt>
                        <dd class="mb-0 fw-semibold">{{ $remaining }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
