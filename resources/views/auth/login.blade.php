@extends('layouts.app')

@section('title', 'Login Staff - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold mb-1">Selamat datang 👋</h1>
                <p class="text-muted">Masuk dengan username atau email untuk melanjutkan.</p>

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="login" class="form-label fw-semibold">Username / Email</label>
                        <input type="text" id="login" name="login"
                               value="{{ old('login') }}"
                               class="form-control @error('login') is-invalid @enderror"
                               placeholder="Masukkan username atau email"
                               autocomplete="username" autofocus required>
                        @error('login')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'password',
                            'label' => 'Password',
                            'placeholder' => 'Masukkan password',
                        ])
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="remember" id="remember" value="1"
                                   @checked(old('remember'))>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Masuk</button>
                </form>

                <p class="text-center mt-3 mb-1">
                    Ingin mendaftar kursus?
                    <a href="{{ route('registration.create') }}">Daftar sebagai peserta</a>
                </p>
                <p class="text-center mb-0">
                    <a href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
