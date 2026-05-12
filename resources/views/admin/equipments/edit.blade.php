@extends('admin.layouts.app')
@section('title', 'Edit Alat')
@section('content')
<div class="page-header">
    <a href="{{ route('admin.equipments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <h1 class="page-title">Edit Alat: {{ $equipment->name }}</h1>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card-vocafit p-4">
    <form method="POST" action="{{ route('admin.equipments.update', $equipment) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Nama Alat *</label>
                <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $equipment->name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Jumlah *</label>
                <input type="number" name="quantity" class="form-control rounded-3" value="{{ old('quantity', $equipment->quantity) }}" min="1" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Kategori *</label>
                <input type="text" name="category" class="form-control rounded-3" value="{{ old('category', $equipment->category) }}" list="catList" required>
                <datalist id="catList">
                    @foreach(['Cardio','Free Weight','Resistance','Functional','Boxing'] as $c)
                    <option value="{{ $c }}">
                    @endforeach
                </datalist>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Status *</label>
                <select name="status" class="form-select rounded-3" required>
                    <option value="good" {{ $equipment->status==='good'?'selected':'' }}>Baik</option>
                    <option value="maintenance" {{ $equipment->status==='maintenance'?'selected':'' }}>Dalam Perbaikan</option>
                    <option value="damaged" {{ $equipment->status==='damaged'?'selected':'' }}>Rusak</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Deskripsi</label>
                <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description', $equipment->description) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-600" style="font-weight:600;font-size:0.85rem;">Catatan Maintenance</label>
                <textarea name="maintenance_note" class="form-control rounded-3" rows="2">{{ old('maintenance_note', $equipment->maintenance_note) }}</textarea>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                <a href="{{ route('admin.equipments.index') }}" class="btn btn-outline-secondary rounded-pill">Batal</a>
                <button type="submit" class="btn rounded-pill" style="background:var(--gradient-primary);color:white;border:none;padding:8px 24px;">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
