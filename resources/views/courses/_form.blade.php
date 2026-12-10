<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="code" class="form-label">Kode</label>
        <input type="text" id="code" name="code" maxlength="20"
               value="{{ old('code', $course->code) }}"
               class="form-control @error('code') is-invalid @enderror">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label for="name" class="form-label">Nama Course</label>
        <input type="text" id="name" name="name" maxlength="120"
               value="{{ old('name', $course->name) }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="border rounded-3 p-3 h-100 bg-light">
            <div class="d-flex gap-3 align-items-center mb-2">
                <img src="{{ $course->cover_url }}" alt="Cover" class="rounded"
                     style="width:110px;height:62px;object-fit:cover">
                <div>
                    <div class="fw-semibold">Cover Course</div>
                    <small class="text-muted">Rasio lebar untuk card dan halaman detail.</small>
                </div>
            </div>
            <label for="cover" class="form-label small mb-1">Upload cover baru</label>
            <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp"
                   class="form-control @error('cover') is-invalid @enderror">
            <div class="form-text">JPG, PNG, atau WebP. Maksimal 3 MB. Jika kosong, sistem memakai cover bawaan.</div>
            @error('cover') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="border rounded-3 p-3 h-100 bg-light">
            <div class="d-flex gap-3 align-items-center mb-2">
                <img src="{{ $course->icon_url }}" alt="Icon" class="rounded-circle border bg-white"
                     style="width:62px;height:62px;object-fit:cover">
                <div>
                    <div class="fw-semibold">Icon Course</div>
                    <small class="text-muted">Visual kecil untuk card, tabel, dan detail.</small>
                </div>
            </div>
            <label for="icon" class="form-label small mb-1">Upload icon baru</label>
            <input type="file" id="icon" name="icon" accept=".jpg,.jpeg,.png,.webp"
                   class="form-control @error('icon') is-invalid @enderror">
            <div class="form-text">JPG, PNG, atau WebP. Maksimal 1 MB. Format persegi direkomendasikan.</div>
            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="border rounded-3 p-3 mb-3 bg-light">
    <div class="fw-semibold mb-1">Video Singkat Materi</div>
    @if ($course->video_url)
        <video controls class="w-100 rounded mb-2" style="max-height:220px"
               poster="{{ $course->cover_url }}">
            <source src="{{ $course->video_url }}">
        </video>
        <div class="small text-muted mb-2">Video saat ini. Upload file baru untuk menggantinya.</div>
    @endif
    <input type="file" id="video" name="video" accept=".mp4,.webm,video/mp4,video/webm"
           class="form-control @error('video') is-invalid @enderror">
    <div class="form-text">MP4 atau WebM. Maksimal 20 MB. Opsional.</div>
    @error('video') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="fee" class="form-label">Biaya</label>
        <input type="number" id="fee" name="fee" min="0"
               value="{{ old('fee', $course->fee) }}"
               class="form-control @error('fee') is-invalid @enderror">
        @error('fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="quota" class="form-label">Kuota</label>
        <input type="number" id="quota" name="quota" min="1" max="500"
               value="{{ old('quota', $course->quota) }}"
               class="form-control @error('quota') is-invalid @enderror">
        @error('quota') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="start_date" class="form-label">Tanggal Mulai</label>
        <input type="date" id="start_date" name="start_date"
               value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}"
               class="form-control @error('start_date') is-invalid @enderror">
        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4" style="max-width: 260px">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $course->status) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
