<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name" value="{{ old('name', $participant->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="text" id="email" name="email" value="{{ old('email', $participant->email) }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">No. HP</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone', $participant->phone) }}"
           class="form-control @error('phone') is-invalid @enderror">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="photo" class="form-label">Foto Participant</label>
    <div class="d-flex align-items-center gap-3 mb-2">
        <img src="{{ $participant->photo_url }}" alt="Foto {{ $participant->name }}"
             class="rounded-circle border" style="width:72px;height:72px;object-fit:cover">
        <small class="text-muted">
            {{ $participant->photo ? 'Foto saat ini. Pilih file baru untuk mengganti.' : 'Belum ada foto (memakai default avatar).' }}
        </small>
    </div>
    <input type="file" id="photo" name="photo"
           class="form-control @error('photo') is-invalid @enderror"
           accept=".jpg,.jpeg,.png,.webp">
    <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
