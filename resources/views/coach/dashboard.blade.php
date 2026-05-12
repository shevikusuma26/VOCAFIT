@extends('coach.layouts.app')
@section('title', 'Dashboard Coach')
@section('content')

<div class="mb-4">
    <h2 style="font-size:1.3rem;font-weight:800;">Halo, Coach {{ $user->name }}! 💪</h2>
    <p style="color:var(--muted);font-size:0.88rem;">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Kelas Saya',$stats['total_classes'],'bi-calendar-week','linear-gradient(135deg,#059669,#10B981)'],
        ['Kelas Hari Ini',$stats['today_classes'],'bi-calendar-check','linear-gradient(135deg,#1565C0,#1E88E5)'],
        ['Total Peserta',$stats['total_bookings'],'bi-people-fill','linear-gradient(135deg,#7C3AED,#8B5CF6)'],
        ['Kehadiran',$stats['total_attended'].'x','bi-person-check','linear-gradient(135deg,#D97706,#F59E0B)'],
    ] as $s)
    <div class="col-6 col-md-3">
        <div class="p-4 rounded-4 text-white" style="background:{{ $s[3] }}">
            <i class="{{ $s[2] }}" style="font-size:1.5rem;opacity:0.8;"></i>
            <div style="font-size:1.5rem;font-weight:900;margin-top:8px;line-height:1;">{{ $s[1] }}</div>
            <div style="font-size:0.78rem;opacity:0.8;margin-top:4px;">{{ $s[0] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- UPCOMING CLASSES --}}
<div class="card-vocafit p-4">
    <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-calendar-event me-2" style="color:#059669"></i>Jadwal Kelas Mendatang</h6>
    @forelse($upcomingClasses as $class)
    <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2" style="background:#F0FDF4;border:1px solid rgba(5,150,105,0.15);">
        <div>
            <div style="font-weight:700;font-size:0.9rem;">{{ $class->name }}</div>
            <div style="font-size:0.78rem;color:var(--muted);">
                <i class="bi bi-calendar3 me-1"></i>{{ $class->schedule_date->locale('id')->isoFormat('D MMM Y') }}
                &nbsp;·&nbsp;
                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }}
                &nbsp;·&nbsp;
                <i class="bi bi-people me-1"></i>{{ $class->confirmedBookings()->count() }}/{{ $class->capacity }}
            </div>
        </div>
        <a href="{{ route('coach.classes.show', $class) }}" class="btn btn-sm" style="background:#059669;color:white;border:none;border-radius:50px;font-size:0.78rem;">Lihat</a>
    </div>
    @empty
    <p class="text-center text-muted py-3" style="font-size:0.88rem;">Tidak ada jadwal mendatang</p>
    @endforelse
</div>
@endsection
