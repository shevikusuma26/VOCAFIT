@extends('member.layouts.app')
@section('title', 'Dashboard Member')
@section('content')

<!-- Greeting -->
<div class="mb-4">
    <h2 style="font-size:1.3rem;font-weight:800;">Halo, {{ $user->name }}! 👋</h2>
    <p class="text-muted" style="font-size:0.88rem;">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
</div>

<!-- Membership Status Alert -->
@if($membership)
@php $daysLeft = $membership->daysRemaining(); @endphp
@if($daysLeft <= 7)
<div class="alert alert-warning rounded-4 mb-4 d-flex align-items-center gap-3">
    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
    <div>
        <strong>Membership hampir habis!</strong>
        Membership Anda berakhir pada <strong>{{ $membership->end_date->locale('id')->isoFormat('D MMMM Y') }}</strong>
        ({{ $daysLeft }} hari lagi). <a href="{{ route('member.membership') }}" class="fw-600" style="font-weight:600;">Perpanjang sekarang →</a>
    </div>
</div>
@endif
@else
<div class="alert rounded-4 mb-4 d-flex align-items-center gap-3" style="background:rgba(255,107,53,0.1);border:1px solid rgba(255,107,53,0.3);">
    <i class="bi bi-info-circle-fill fs-4" style="color:var(--accent)"></i>
    <div style="color:#7C2D12;">
        Anda belum memiliki membership aktif. <a href="{{ route('member.membership') }}" class="fw-600" style="color:var(--accent);font-weight:600;">Beli membership sekarang →</a>
    </div>
</div>
@endif

<!-- Stats -->
<div class="row g-3 mb-4">
    @foreach([
        ['Status Membership', $membership ? 'Aktif' : 'Tidak Aktif', 'bi-credit-card-2-front', $membership ? 'linear-gradient(135deg,#059669,#10B981)' : 'linear-gradient(135deg,#6B7280,#9CA3AF)'],
        ['Sisa Hari', $stats['days_remaining'] . ' hari', 'bi-calendar-check', 'linear-gradient(135deg,#1565C0,#1E88E5)'],
        ['Hadir Bulan Ini', $stats['monthly_attendance'] . 'x', 'bi-person-check', 'linear-gradient(135deg,#7C3AED,#8B5CF6)'],
        ['Total Hadir', $stats['total_attendance'] . 'x', 'bi-activity', 'linear-gradient(135deg,#FF6B35,#FF8C5A)'],
    ] as $stat)
    <div class="col-6 col-md-3">
        <div class="p-4 rounded-4 text-white" style="background:{{ $stat[3] }}">
            <i class="{{ $stat[2] }}" style="font-size:1.5rem;opacity:0.8;"></i>
            <div style="font-size:1.4rem;font-weight:900;margin-top:8px;line-height:1;">{{ $stat[1] }}</div>
            <div style="font-size:0.78rem;opacity:0.8;margin-top:4px;">{{ $stat[0] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    <!-- QR Code -->
    <div class="col-lg-4">
        <div class="card-vocafit p-4 text-center">
            <h6 class="fw-700 mb-3" style="font-weight:700;"><i class="bi bi-qr-code me-2" style="color:var(--primary)"></i>QR Code Absensi</h6>
            @if($user->qr_token && $membership)
            <div class="d-flex justify-content-center mb-3">
                <div style="padding:12px;background:white;border:2px solid var(--border);border-radius:16px;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($user->qr_token) }}&bgcolor=ffffff&color=1565C0&qzone=2" width="160" height="160" alt="QR Code" style="border-radius:8px;">
                </div>
            </div>
            <p class="text-muted mb-3" style="font-size:0.8rem;">Tunjukkan QR Code ini saat masuk ke gym</p>
            <a href="{{ route('member.qrcode') }}" class="btn btn-sm w-100 rounded-3" style="background:var(--gradient-primary);color:white;border:none;">
                <i class="bi bi-fullscreen me-1"></i>Lihat Full Screen
            </a>
            @else
            <div class="py-3">
                <i class="bi bi-qr-code" style="font-size:3rem;color:#D1D5DB;"></i>
                <p class="text-muted mt-2 mb-3" style="font-size:0.85rem;">QR Code tersedia setelah membership aktif</p>
                <a href="{{ route('member.membership') }}" class="btn btn-sm rounded-3" style="background:var(--gradient-accent);color:white;border:none;">Beli Membership</a>
            </div>
            @endif
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="col-lg-4">
        <div class="card-vocafit p-4">
            <div class="d-flex justify-content-between mb-3">
                <h6 class="fw-700 mb-0" style="font-weight:700;">Absensi Terakhir</h6>
                <a href="{{ route('member.attendance') }}" class="btn btn-sm btn-outline-primary rounded-pill" style="font-size:0.75rem;">Lihat Semua</a>
            </div>
            @forelse($recentAttendances as $att)
            <div class="d-flex justify-content-between py-2 border-bottom">
                <div>
                    <div style="font-size:0.85rem;font-weight:600;">{{ $att->check_in_at->locale('id')->isoFormat('D MMM') }}</div>
                    <div style="font-size:0.75rem;color:#9CA3AF;">{{ $att->check_in_at->format('H:i') }}</div>
                </div>
                <span class="badge" style="background:rgba(21,101,192,0.1);color:var(--primary);align-self:center;font-size:0.75rem;">{{ ucfirst($att->type) }}</span>
            </div>
            @empty
            <p class="text-muted text-center py-3" style="font-size:0.85rem;">Belum ada riwayat absensi</p>
            @endforelse
        </div>
    </div>

    <!-- Notifications -->
    <div class="col-lg-4">
        <div class="card-vocafit p-4">
            <div class="d-flex justify-content-between mb-3">
                <h6 class="fw-700 mb-0" style="font-weight:700;">Notifikasi</h6>
                @if($notifications->count() > 0)
                <span class="badge" style="background:var(--accent);align-self:center;">{{ $notifications->count() }}</span>
                @endif
            </div>
            @forelse($notifications as $notif)
            <div class="p-3 rounded-3 mb-2" style="background:rgba(21,101,192,0.05);border:1px solid rgba(21,101,192,0.1);">
                <div style="font-size:0.82rem;font-weight:600;">{{ $notif->title }}</div>
                <div style="font-size:0.78rem;color:#64748B;margin-top:4px;">{{ $notif->message }}</div>
                <div style="font-size:0.72rem;color:#9CA3AF;margin-top:4px;">{{ $notif->created_at->locale('id')->diffForHumans() }}</div>
            </div>
            @empty
            <p class="text-muted text-center py-3" style="font-size:0.85rem;"><i class="bi bi-bell-slash d-block fs-2 mb-2" style="color:#D1D5DB;"></i>Tidak ada notifikasi baru</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
