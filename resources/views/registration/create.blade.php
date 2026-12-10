@extends('layouts.app')

@section('title', 'Pendaftaran Kursus - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="small fw-bold text-success text-uppercase">Pendaftaran publik</div>
                <h1 class="h3 mb-1">Daftar Kursus</h1>
                <p class="text-muted">Isi formulir berikut. Tidak perlu login.</p>

                @if ($notice)
                    <div class="alert alert-warning">{{ $notice }}</div>
                @endif

                <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="course_id" class="form-label fw-semibold">Course</label>
                        <select name="course_id" id="course_id"
                                class="form-select @error('course_id') is-invalid @enderror">
                            <option value="">-- Pilih Course --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}"
                                        @disabled($course->status !== 'open')
                                        @selected((string) $selectedId === (string) $course->id)>
                                    {{ $course->code }} - {{ $course->name }}
                                    {{ $course->status !== 'open' ? '(pendaftaran ditutup)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="availability" class="alert alert-secondary">
                        Pilih course untuk melihat sisa kursi.
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nama lengkap">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="text" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">No. HP</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="08xxxxxxxxxx">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label fw-semibold">Foto Participant (opsional)</label>
                        <input type="file" id="photo" name="photo"
                               class="form-control @error('photo') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100">Daftar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
