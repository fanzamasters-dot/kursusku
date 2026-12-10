<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}"
           class="form-control @error('username') is-invalid @enderror">
    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="role" class="form-label">Role</label>
    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
        @foreach (['admin' => 'Admin', 'operator' => 'Operator'] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    @include('auth._password-field', [
        'name' => 'password',
        'label' => $user->exists ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password',
        'placeholder' => 'Minimal 8 karakter',
        'autocomplete' => 'new-password',
        'optional' => $user->exists,
    ])
</div>

<div class="mb-3">
    @include('auth._password-field', [
        'name' => 'password_confirmation',
        'label' => 'Ulangi Password',
        'autocomplete' => 'new-password',
        'optional' => $user->exists,
    ])
</div>
