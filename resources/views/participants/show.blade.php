@extends('layouts.app')

@section('title', 'Detail Participant')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Detail Participant</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('participants.edit', $participant) }}" class="btn btn-success">Edit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <img src="{{ $participant->photo_url }}" alt="Foto {{ $participant->name }}"
                     class="rounded-circle border mb-3" style="width:140px;height:140px;object-fit:cover">
                <h2 class="h5 mb-0">{{ $participant->name }}</h2>
                <div class="text-muted">{{ $participant->email }}</div>
                <div class="text-muted">{{ $participant->phone ?: '-' }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Course yang diikuti</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Course</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td>{{ $enrollment->course->name }}</td>
                                <td>{{ $enrollment->course->start_date?->format('d-m-Y') }}</td>
                                <td>{{ $enrollment->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum mengikuti course.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
