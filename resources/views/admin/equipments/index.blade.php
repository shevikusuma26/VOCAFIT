@extends('admin.layouts.app')
@section('title', 'Fasilitas & Alat')
@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div><h1 class="page-title">Fasilitas & Alat Gym</h1><p class="page-subtitle">Kelola inventaris peralatan VOCAFIT</p></div>
    <a href="{{ route('admin.equipments.create') }}" class="btn" style="background:var(--gradient-accent);color:white;border:none;border-radius:50px;padding:8px 20px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Alat
    </a>
</div>

<div class="row g-3 mb-4">
    @foreach([['Total Alat',$stats['total'],'bi-dumbbell','var(--primary)'],['Baik',$stats['good'],'bi-check-circle','#059669'],['Perbaikan',$stats['maintenance'],'bi-tools','#D97706'],['Rusak',$stats['damaged'],'bi-exclamation-triangle','#DC2626']] as $s)
    <div class="col-6 col-md-3">
        <div class="p-3 rounded-4 text-center" style="background:white;border:1px solid var(--border)">
            <i class="{{ $s[2] }}" style="font-size:1.5rem;color:{{ $s[3] }}"></i>
            <div style="font-size:1.5rem;font-weight:900;color:{{ $s[3] }};">{{ $s[1] }}</div>
            <div class="text-muted" style="font-size:0.82rem;">{{ $s[0] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="card-vocafit p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vocafit mb-0" id="eqTable">
            <thead>
                <tr><th class="px-3">#</th><th>Alat</th><th>Kategori</th><th>Status</th><th>Qty</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($equipments as $i => $eq)
                <tr>
                    <td class="px-3 text-muted">{{ $i+1 }}</td>
                    <td>
                        <div style="font-weight:600;font-size:0.88rem;">{{ $eq->name }}</div>
                        @if($eq->description)<div style="font-size:0.75rem;color:#9CA3AF;">{{ Str::limit($eq->description, 50) }}</div>@endif
                    </td>
                    <td><span class="badge" style="background:rgba(21,101,192,0.1);color:var(--primary);">{{ $eq->category }}</span></td>
                    <td>
                        <span class="badge badge-status-{{ $eq->status === 'good' ? 'active' : ($eq->status === 'damaged' ? 'rejected' : 'pending') }}">
                            {{ $eq->status_label }}
                        </span>
                    </td>
                    <td style="font-size:0.85rem;font-weight:600;">{{ $eq->quantity }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.equipments.edit', $eq) }}" class="btn btn-sm btn-outline-primary rounded-2"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.equipments.destroy', $eq) }}" class="d-inline" onsubmit="return confirm('Hapus alat ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-2"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data alat gym</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>$(document).ready(function(){ $('#eqTable').DataTable({ language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'} }); });</script>
@endpush
