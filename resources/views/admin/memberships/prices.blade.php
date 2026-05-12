@extends('admin.layouts.app')
@section('title', 'Harga Membership')
@section('content')
<div class="page-header">
    <h1 class="page-title">Pengaturan Harga Membership</h1>
    <p class="page-subtitle">Kelola harga per kategori pengguna</p>
</div>

<div class="row g-3">
    @foreach($prices as $price)
    @php $icons = ['mahasiswa_vokasi'=>'bi-mortarboard','mahasiswa_unesa'=>'bi-book','dosen_karyawan'=>'bi-briefcase','umum'=>'bi-people']; @endphp
    <div class="col-md-6">
        <div class="card-vocafit p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div style="width:48px;height:48px;border-radius:14px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;">
                    <i class="{{ $icons[$price->category] ?? 'bi-person' }} text-white fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-700 mb-0" style="font-weight:700;">{{ $price->category_label }}</h6>
                    <small class="text-muted">{{ $price->category }}</small>
                </div>
                <div class="ms-auto">
                    <span class="badge {{ $price->is_active ? 'badge-status-active' : 'badge-status-inactive' }}">
                        {{ $price->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.membership.prices.update', $price) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-weight:600;font-size:0.82rem;">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control rounded-3" value="{{ $price->price }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-600" style="font-weight:600;font-size:0.82rem;">Durasi (hari)</label>
                        <input type="number" name="duration_days" class="form-control rounded-3" value="{{ $price->duration_days }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-600" style="font-weight:600;font-size:0.82rem;">Deskripsi</label>
                        <textarea name="description" class="form-control rounded-3" rows="2">{{ $price->description }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ $price->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" style="font-size:0.85rem;">Paket Aktif</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm w-100 rounded-3" style="background:var(--gradient-primary);color:white;border:none;padding:10px;">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
