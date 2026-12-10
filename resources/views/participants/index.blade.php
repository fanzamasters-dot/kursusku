@extends('layouts.app')

@section('title', 'Participant - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="small fw-bold text-success text-uppercase">Staff participant management</div>
        <h1 class="h3 mb-1">Kelola Participant</h1>
        <p class="text-muted mb-0">Admin dan Operator dapat memperbarui participant. Aksi delete hanya tersedia untuk Admin.</p>
    </div>
    <a href="{{ route('participants.create') }}" class="btn btn-success">Tambah Participant</a>
</div>

<form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="search" name="q" value="{{ $search }}" class="form-control"
               placeholder="Cari nama atau email participant">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-success">Cari</button>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small text-uppercase">
                    <th>Participant</th>
                    <th>No. HP</th>
                    <th class="text-center">Course</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $participant->photo_url }}" alt="Foto {{ $participant->name }}"
                                     class="rounded-circle border" style="width:44px;height:44px;object-fit:cover">
                                <div>
                                    <div class="fw-semibold">{{ $participant->name }}</div>
                                    <small class="text-muted">{{ $participant->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $participant->phone ?: '-' }}</td>
                        <td class="text-center">{{ $participant->enrollments_count }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('participants.show', $participant) }}"
                                   class="btn btn-sm btn-outline-secondary">Detail</a>
                                <a href="{{ route('participants.edit', $participant) }}"
                                   class="btn btn-sm btn-outline-success">Edit</a>

                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('participants.destroy', $participant) }}"
                                          onsubmit="return confirm('Hapus participant ini? Enrollment terkait ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada participant.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $participants->links() }}</div>
@endsection
