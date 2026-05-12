@extends('admin.layouts.app')
@section('title', 'Tulis Artikel')
@section('content')
<div class="page-header">
    <a href="{{ route('admin.updates.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <h1 class="page-title">Tulis Artikel Baru</h1>
</div>
<div class="row justify-content-center"><div class="col-lg-9">
<div class="card-vocafit p-4">
    <form method="POST" action="{{ route('admin.updates.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Judul Artikel *</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control rounded-3 @error('title') is-invalid @enderror" placeholder="Tulis judul yang menarik..." style="font-size:1.05rem;font-weight:600;" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Kategori *</label>
                <select name="category" class="form-select rounded-3 @error('category') is-invalid @enderror" required>
                    <option value="">Pilih kategori...</option>
                    @foreach(['berita'=>'Berita','tips'=>'Tips Fitness','pengumuman'=>'Pengumuman','event'=>'Event'] as $k => $l)
                    <option value="{{ $k }}" {{ old('category')===$k?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Status *</label>
                <select name="status" class="form-select rounded-3" required>
                    <option value="published" {{ old('status','published')==='published'?'selected':'' }}>Publik</option>
                    <option value="draft" {{ old('status')==='draft'?'selected':'' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Pin Artikel</label>
                <div class="form-check form-switch mt-2">
                    <input type="hidden" name="is_pinned" value="0">
                    <input type="checkbox" class="form-check-input" name="is_pinned" value="1" {{ old('is_pinned')?'checked':'' }}>
                    <label class="form-check-label" style="font-size:0.85rem;">Tampilkan di bagian atas</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Ringkasan (Opsional)</label>
                <textarea name="excerpt" class="form-control rounded-3" rows="2" placeholder="Ringkasan singkat artikel (max 500 karakter)..." maxlength="500">{{ old('excerpt') }}</textarea>
            </div>

            {{-- UPLOAD GAMBAR --}}
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">
                    <i class="bi bi-image me-1"></i>Gambar Artikel (Opsional)
                </label>
                <div id="image-upload-area" style="border:2px dashed var(--border, #dee2e6);border-radius:12px;padding:2rem;text-align:center;cursor:pointer;transition:all 0.3s;background:#f8f9fa;" onclick="document.getElementById('image-input').click();"
                     ondragover="event.preventDefault();this.style.borderColor='var(--primary, #1565C0)';this.style.background='rgba(21,101,192,0.05)';"
                     ondragleave="this.style.borderColor='var(--border, #dee2e6)';this.style.background='#f8f9fa';"
                     ondrop="event.preventDefault();this.style.borderColor='var(--border, #dee2e6)';this.style.background='#f8f9fa';document.getElementById('image-input').files=event.dataTransfer.files;previewImage(event.dataTransfer.files[0]);">
                    <div id="upload-placeholder">
                        <i class="bi bi-cloud-arrow-up" style="font-size:2.5rem;color:var(--muted, #6c757d);"></i>
                        <p style="margin:0.5rem 0 0;color:var(--muted, #6c757d);font-size:0.85rem;">
                            Klik atau drag & drop gambar di sini<br>
                            <small style="color:#adb5bd;">Format: JPEG, PNG, JPG, WEBP • Maksimal 2MB</small>
                        </p>
                    </div>
                    <div id="image-preview-container" style="display:none;">
                        <img id="image-preview" src="" alt="Preview" style="max-height:220px;max-width:100%;border-radius:8px;object-fit:cover;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                        <p style="margin:0.8rem 0 0;font-size:0.8rem;color:var(--muted, #6c757d);" id="image-filename"></p>
                    </div>
                </div>
                <input type="file" name="image" id="image-input" accept="image/jpeg,image/png,image/jpg,image/webp" class="d-none" onchange="previewImage(this.files[0])">
                @error('image')<div class="text-danger mt-1" style="font-size:0.82rem;"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
                <div id="image-actions" style="display:none;margin-top:0.5rem;">
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill" onclick="removeImagePreview()">
                        <i class="bi bi-x-circle me-1"></i>Hapus Gambar
                    </button>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Konten Artikel *</label>
                <textarea name="content" class="form-control rounded-3 @error('content') is-invalid @enderror" rows="12" placeholder="Tulis isi artikel..." required style="font-size:0.9rem;line-height:1.8;">{{ old('content') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.updates.index') }}" class="btn btn-outline-secondary rounded-pill">Batal</a>
                <button type="submit" class="btn rounded-pill" style="background:var(--gradient-accent);color:white;border:none;padding:8px 24px;">
                    <i class="bi bi-send me-1"></i>Publikasikan
                </button>
            </div>
        </div>
    </form>
</div>
</div></div>

@push('scripts')
<script>
function previewImage(file) {
    if (!file) return;

    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    if (!validTypes.includes(file.type)) {
        alert('Format file tidak didukung. Gunakan JPEG, PNG, JPG, atau WEBP.');
        return;
    }
    if (file.size > 2048 * 1024) {
        alert('Ukuran file maksimal 2MB.');
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('image-preview').src = e.target.result;
        document.getElementById('image-filename').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        document.getElementById('upload-placeholder').style.display = 'none';
        document.getElementById('image-preview-container').style.display = 'block';
        document.getElementById('image-actions').style.display = 'block';
        document.getElementById('image-upload-area').style.borderColor = 'var(--primary, #1565C0)';
        document.getElementById('image-upload-area').style.background = 'rgba(21,101,192,0.02)';
    };
    reader.readAsDataURL(file);
}

function removeImagePreview() {
    document.getElementById('image-input').value = '';
    document.getElementById('image-preview').src = '';
    document.getElementById('image-filename').textContent = '';
    document.getElementById('upload-placeholder').style.display = 'block';
    document.getElementById('image-preview-container').style.display = 'none';
    document.getElementById('image-actions').style.display = 'none';
    document.getElementById('image-upload-area').style.borderColor = 'var(--border, #dee2e6)';
    document.getElementById('image-upload-area').style.background = '#f8f9fa';
}
</script>
@endpush
@endsection
