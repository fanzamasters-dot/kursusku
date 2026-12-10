{{-- Input password dengan tombol Lihat/Sembunyikan.
     Parameter: name, label, placeholder (opsional), autocomplete (opsional), optional (opsional) --}}
@php $fieldId = $id ?? $name; @endphp

<label for="{{ $fieldId }}" class="form-label fw-semibold">{{ $label }}</label>
<div class="input-group has-validation">
    <input type="password" id="{{ $fieldId }}" name="{{ $name }}"
           class="form-control @error($name) is-invalid @enderror"
           placeholder="{{ $placeholder ?? '' }}"
           autocomplete="{{ $autocomplete ?? 'current-password' }}"
           @if (empty($optional)) required @endif>
    <button type="button" class="btn btn-outline-secondary"
            onclick="togglePassword('{{ $fieldId }}', this)">Lihat</button>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@once
    <script>
        function togglePassword(inputId, button) {
            var input = document.getElementById(inputId);
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            button.textContent = hidden ? 'Sembunyikan' : 'Lihat';
        }
    </script>
@endonce
