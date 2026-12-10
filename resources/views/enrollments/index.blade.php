@extends('layouts.app')

@section('title', 'Enrollment - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Laporan Enrollment KursusKu</h1>
    <a href="{{ route('enrollments.create') }}" class="btn btn-success">+ Tambah Enrollment</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th>Participant</th>
                    <th>Course</th>
                    <th>Start Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $enrollment->participant->photo_url }}"
                                     alt="Foto {{ $enrollment->participant->name }}"
                                     class="rounded-circle border" style="width:36px;height:36px;object-fit:cover">
                                <span>{{ $enrollment->participant->name }}</span>
                            </div>
                        </td>
                        <td>{{ $enrollment->course->name }}</td>
                        <td>{{ $enrollment->course->start_date?->format('d-m-Y') }}</td>
                        <td>{{ $enrollment->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada enrollment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
