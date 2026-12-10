@extends('layouts.app')

@section('title', 'Daftar - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold mb-1">Buat akun baru</h1>
                <p class="text-muted">Isi data berikut untuk mendaftar.</p>

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nama lengkap" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               class="form-control @error('username') is-invalid @enderror"
                               placeholder="Huruf, angka, - atau _" autocomplete="username" required>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" autocomplete="email" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'password',
                            'label' => 'Password',
                            'placeholder' => 'Minimal 8 karakter',
                            'autocomplete' => 'new-password',
                        ])
                    </div>

                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'password_confirmation',
                            'label' => 'Ulangi Password',
                            'placeholder' => 'Ketik ulang password',
                            'autocomplete' => 'new-password',
                        ])
                    </div>

                    <button type="submit" class="btn btn-success w-100">Daftar</button>
                </form>

                <p class="text-center mt-3 mb-1">
                    Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                </p>
                <p class="text-center mb-0">
                    <a href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
