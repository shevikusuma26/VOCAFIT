@extends('admin.layouts.app')
@section('title', 'Edit Kelas')
@section('content')
<div class="page-header">
    <a href="{{ route('admin.classes.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <h1 class="page-title">Edit Kelas: {{ $class->name }}</h1>
</div>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card-vocafit p-4">
    <form method="POST" action="{{ route('admin.classes.update', $class) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Nama Kelas *</label>
                <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $class->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Tipe Kelas *</label>
                <select name="type" class="form-select rounded-3" required>
                    @foreach(['senam','boxing','yoga','pilates','zumba','crossfit','other'] as $t)
                    <option value="{{ $t }}" {{ $class->type===$t?'selected':'' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Coach *</label>
                <select name="coach_id" class="form-select rounded-3" required>
                    @foreach($coaches as $coach)
                    <option value="{{ $coach->id }}" {{ $class->coach_id==$coach->id?'selected':'' }}>{{ $coach->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Tanggal *</label>
                <input type="date" name="schedule_date" class="form-control rounded-3" value="{{ $class->schedule_date->format('Y-m-d') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Jam Mulai *</label>
                <input type="time" name="schedule_time" class="form-control rounded-3" value="{{ $class->schedule_time }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Durasi (menit) *</label>
                <input type="number" name="duration_minutes" class="form-control rounded-3" value="{{ $class->duration_minutes }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Kapasitas *</label>
                <input type="number" name="capacity" class="form-control rounded-3" value="{{ $class->capacity }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Lokasi *</label>
                <input type="text" name="location" class="form-control rounded-3" value="{{ $class->location }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Status *</label>
                <select name="status" class="form-select rounded-3" required>
                    @foreach(['active','cancelled','completed'] as $s)
                    <option value="{{ $s }}" {{ $class->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Deskripsi</label>
                <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description', $class->description) }}</textarea>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-secondary rounded-pill">Batal</a>
                <button type="submit" class="btn rounded-pill" style="background:var(--gradient-primary);color:white;border:none;padding:8px 24px;">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
