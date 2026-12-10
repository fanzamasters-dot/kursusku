@extends('layouts.app')

@section('title', 'Lupa Password - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold mb-1">Lupa password?</h1>
                <p class="text-muted">Masukkan email akun Anda. Kami akan mengirim link untuk membuat password baru.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" autofocus required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100">Kirim Link Reset</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    <a href="{{ route('login') }}">&larr; Kembali ke Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
