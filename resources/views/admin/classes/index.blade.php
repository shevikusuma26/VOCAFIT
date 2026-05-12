@extends('admin.layouts.app')
@section('title', 'Kelola Kelas')
@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div><h1 class="page-title">Jadwal Kelas</h1><p class="page-subtitle">Kelola kelas dan program latihan VOCAFIT</p></div>
    <a href="{{ route('admin.classes.create') }}" class="btn" style="background:var(--gradient-accent);color:white;border:none;border-radius:50px;padding:8px 20px;">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kelas
    </a>
</div>

<div class="card-vocafit p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vocafit mb-0" id="classTable">
            <thead>
                <tr><th class="px-3">#</th><th>Kelas</th><th>Coach</th><th>Jadwal</th><th>Kapasitas</th><th>Status</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($classes as $i => $class)
                <tr>
                    <td class="px-3 text-muted">{{ $i+1 }}</td>
                    <td>
                        <div style="font-weight:600;font-size:0.88rem;">{{ $class->name }}</div>
                        <span class="badge" style="background:rgba(21,101,192,0.1);color:var(--primary);font-size:0.75rem;">{{ ucfirst($class->type) }}</span>
                    </td>
                    <td style="font-size:0.85rem;">{{ $class->coach->name ?? '-' }}</td>
                    <td style="font-size:0.82rem;">
                        {{ $class->schedule_date->locale('id')->isoFormat('D MMM Y') }}<br>
                        <span style="color:#9CA3AF;">{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }}</span>
                    </td>
                    <td>
                        <div style="font-size:0.85rem;">{{ $class->confirmedBookings()->count() }}/{{ $class->capacity }}</div>
                        <div class="progress mt-1" style="height:4px;border-radius:4px;">
                            @php $pct = $class->capacity > 0 ? ($class->confirmedBookings()->count()/$class->capacity)*100 : 0; @endphp
                            <div class="progress-bar" style="width:{{ $pct }}%;background:{{ $pct >= 100 ? '#DC2626' : 'var(--primary)' }};"></div>
                        </div>
                    </td>
                    <td>
                        @php $cs = ['active'=>'badge-status-active','cancelled'=>'badge-status-rejected','completed'=>'badge-status-inactive']; @endphp
                        <span class="badge {{ $cs[$class->status] ?? '' }}">{{ ucfirst($class->status) }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-outline-primary rounded-2"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-2"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada jadwal kelas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>$(document).ready(function(){ $('#classTable').DataTable({ order:[[3,'desc']], language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'} }); });</script>
@endpush
