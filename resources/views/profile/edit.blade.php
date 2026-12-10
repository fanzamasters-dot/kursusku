@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')
<h1 class="h3 mb-3">Profil Saya</h1>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Data Profil</div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username"
                               value="{{ old('username', $user->username) }}"
                               class="form-control @error('username') is-invalid @enderror">
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="text-muted small">Role: {{ $user->role }}</div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Ubah Password</div>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'current_password',
                            'label' => 'Password Lama',
                        ])
                    </div>
                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'new_password',
                            'label' => 'Password Baru',
                            'placeholder' => 'Minimal 8 karakter',
                            'autocomplete' => 'new-password',
                        ])
                    </div>
                    <div class="mb-3">
                        @include('auth._password-field', [
                            'name' => 'new_password_confirmation',
                            'label' => 'Ulangi Password Baru',
                            'autocomplete' => 'new-password',
                        ])
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-warning">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
