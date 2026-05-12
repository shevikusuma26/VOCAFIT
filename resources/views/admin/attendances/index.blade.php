@extends('admin.layouts.app')
@section('title', 'Data Absensi')
@section('content')
<div class="page-header d-flex justify-content-between">
    <div>
        <h1 class="page-title">Data Absensi Gym</h1>
        <p class="page-subtitle">Riwayat kehadiran semua member</p>
    </div>
    <a href="{{ route('admin.attendance.scan') }}" class="btn btn-primary-vocafit align-self-start" style="background:var(--gradient-primary);border:none;border-radius:50px;padding:8px 20px;color:white;font-size:0.85rem;">
        <i class="bi bi-qr-code-scan me-2"></i>Scan QR
    </a>
</div>

<div class="card-vocafit p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vocafit mb-0" id="attTable">
            <thead>
                <tr>
                    <th class="px-3">#</th>
                    <th>Member</th>
                    <th>Waktu Check-in</th>
                    <th>Tipe</th>
                    <th>Dicatat Oleh</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $i => $att)
                <tr>
                    <td class="px-3 text-muted">{{ $i+1 }}</td>
                    <td>
                        <div style="font-weight:600;font-size:0.88rem;">{{ $att->user->name ?? '-' }}</div>
                        <div style="font-size:0.75rem;color:#9CA3AF;">{{ $att->user->category_label ?? '-' }}</div>
                    </td>
                    <td style="font-size:0.85rem;">{{ $att->check_in_at->locale('id')->isoFormat('dddd, D MMM Y – HH:mm') }}</td>
                    <td><span class="badge" style="background:rgba(21,101,192,0.1);color:var(--primary);">{{ ucfirst($att->type) }}</span></td>
                    <td style="font-size:0.82rem;color:#9CA3AF;">{{ $att->recorded_by ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $attendances->links() }}</div>
</div>
@endsection
@push('scripts')
<script>$(document).ready(function(){ $('#attTable').DataTable({ order:[[2,'desc']], language:{url:'//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'} }); });</script>
@endpush
