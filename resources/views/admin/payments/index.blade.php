@extends('admin.layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('content')
<div class="page-header">
    <h1 class="page-title">Manajemen Pembayaran</h1>
    <p class="page-subtitle">Verifikasi bukti transfer member</p>
</div>

<div class="card-vocafit p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vocafit mb-0" id="paymentsTable">
            <thead>
                <tr>
                    <th class="px-3">#</th>
                    <th>Member</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $i => $payment)
                <tr>
                    <td class="px-3 text-muted">{{ $i+1 }}</td>
                    <td>
                        <div style="font-weight:600;font-size:0.88rem;">{{ $payment->user->name ?? '-' }}</div>
                        <div style="font-size:0.75rem;color:#9CA3AF;">{{ $payment->user->email ?? '-' }}</div>
                    </td>
                    <td style="font-size:0.82rem;">{{ $payment->membershipPrice->category_label ?? '-' }}</td>
                    <td style="font-weight:700;color:var(--primary);">{{ $payment->formatted_amount }}</td>
                    <td>
                        @php $pc = ['pending'=>'badge-status-pending','verified'=>'badge-status-verified','rejected'=>'badge-status-rejected']; @endphp
                        <span class="badge {{ $pc[$payment->status] ?? '' }}">{{ $payment->status_label }}</span>
                    </td>
                    <td style="font-size:0.82rem;color:#64748B;">{{ $payment->created_at->locale('id')->isoFormat('D MMM Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary rounded-2">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data pembayaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>$(document).ready(function(){ $('#paymentsTable').DataTable({ order: [[5,'desc']], language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' } }); }); </script>
@endpush
