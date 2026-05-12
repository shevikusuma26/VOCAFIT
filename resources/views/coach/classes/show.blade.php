@extends('coach.layouts.app')
@section('title', 'Detail Kelas')
@section('content')

<div class="mb-3">
    <a href="{{ route('coach.classes.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-vocafit p-4 mb-3">
            <h5 style="font-weight:800;">{{ $class->name }}</h5>
            <span class="badge badge-status-{{ $class->status==='active'?'active':'rejected' }} mb-3">{{ ucfirst($class->status) }}</span>
            <div class="d-flex flex-column gap-2" style="font-size:0.85rem;">
                <div class="d-flex gap-2"><i class="bi bi-calendar3" style="color:var(--primary)"></i><span>{{ $class->schedule_date->locale('id')->isoFormat('dddd, D MMMM Y') }}</span></div>
                <div class="d-flex gap-2"><i class="bi bi-clock" style="color:var(--accent)"></i><span>{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }} ({{ $class->duration_minutes }} menit)</span></div>
                <div class="d-flex gap-2"><i class="bi bi-geo-alt" style="color:var(--primary)"></i><span>{{ $class->location }}</span></div>
                <div class="d-flex gap-2"><i class="bi bi-people" style="color:var(--accent)"></i><span>{{ $class->confirmedBookings()->count() }} / {{ $class->capacity }} peserta</span></div>
            </div>
            @if($class->description)<p class="mt-3 mb-0" style="font-size:0.85rem;color:var(--muted);">{{ $class->description }}</p>@endif
        </div>
        <div class="card-vocafit p-4">
            <h6 style="font-weight:700;margin-bottom:0.75rem;"><i class="bi bi-pie-chart me-2"></i>Kehadiran</h6>
            @php $attended = $class->bookings()->where('attended', true)->count(); $total = $class->confirmedBookings()->count(); $pct = $total > 0 ? round(($attended/$total)*100) : 0; @endphp
            <div class="progress mb-2" style="height:8px;border-radius:8px;background:#E2E8F0;">
                <div class="progress-bar" style="width:{{ $pct }}%;background:#059669;border-radius:8px;"></div>
            </div>
            <div style="font-size:0.82rem;color:var(--muted);">{{ $attended }}/{{ $total }} hadir ({{ $pct }}%)</div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-vocafit overflow-hidden">
            <div class="p-4" style="border-bottom:1px solid var(--border);">
                <h6 style="font-weight:700;margin:0;"><i class="bi bi-list-check me-2"></i>Daftar Peserta</h6>
            </div>
            @forelse($class->confirmedBookings()->with('user')->get() as $booking)
            <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom:1px solid #F0FDF4;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:38px;height:38px;border-radius:50%;background:#059669;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.85rem;flex-shrink:0;">
                        {{ strtoupper(substr($booking->user->name,0,1)) }}
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:0.88rem;">{{ $booking->user->name }}</div>
                        <div style="font-size:0.75rem;color:var(--muted);">{{ $booking->user->category_label }}</div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    @if($booking->attended)
                    <span class="badge badge-status-active">Hadir</span>
                    @elseif($booking->status === 'absent')
                    <span class="badge badge-status-rejected">Absen</span>
                    @else
                    <form method="POST" action="{{ route('coach.booking.attend', $booking) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm" style="background:#059669;color:white;border:none;border-radius:50px;font-size:0.75rem;padding:5px 14px;">✓ Hadir</button>
                    </form>
                    <form method="POST" action="{{ route('coach.booking.absent', $booking) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm" style="background:#DC2626;color:white;border:none;border-radius:50px;font-size:0.75rem;padding:5px 14px;">✗ Absen</button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-4"><p style="color:var(--muted);margin:0;font-size:0.88rem;">Belum ada peserta yang booking</p></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
