@extends('layouts.app')

@section('title', 'Reset Password - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold mb-1">Buat password baru</h1>
                <p class="text-muted">Masukkan password baru untuk akun Anda.</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'password',
                            'label' => 'Password Baru',
                            'placeholder' => 'Minimal 8 karakter',
                            'autocomplete' => 'new-password',
                        ])
                    </div>

                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'password_confirmation',
                            'label' => 'Ulangi Password Baru',
                            'autocomplete' => 'new-password',
                        ])
                    </div>

                    <button type="submit" class="btn btn-success w-100">Simpan Password Baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
