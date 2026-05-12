@extends('coach.layouts.app')
@section('title', 'Jadwal Kelas Saya')
@section('content')

<div class="page-header mb-4">
    <h1 style="font-size:1.4rem;font-weight:800;">Jadwal Kelas Saya</h1>
    <p style="color:var(--muted);font-size:0.88rem;margin:0;">Daftar semua kelas yang Anda ampu</p>
</div>

<div class="card-vocafit p-0 overflow-hidden">
    @forelse($classes as $class)
    <div class="p-4" style="border-bottom:1px solid #F0FDF4;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div style="font-weight:700;font-size:0.92rem;">{{ $class->name }}</div>
                <div style="font-size:0.8rem;color:var(--muted);">
                    <i class="bi bi-calendar3 me-1"></i>{{ $class->schedule_date->locale('id')->isoFormat('D MMM Y') }}
                    &nbsp;·&nbsp;
                    <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }}
                    &nbsp;·&nbsp;
                    <i class="bi bi-geo-alt me-1"></i>{{ $class->location }}
                    &nbsp;·&nbsp;
                    <i class="bi bi-people me-1"></i>{{ $class->confirmedBookings()->count() }}/{{ $class->capacity }} peserta
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge badge-status-{{ $class->status==='active'?'active':($class->status==='cancelled'?'rejected':'inactive') }}">{{ ucfirst($class->status) }}</span>
                <a href="{{ route('coach.classes.show', $class) }}" class="btn btn-sm" style="background:#059669;color:white;border:none;border-radius:50px;font-size:0.78rem;padding:6px 16px;">
                    <i class="bi bi-eye me-1"></i>Kelola
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-calendar-x" style="font-size:3rem;color:#D1D5DB;"></i>
        <p class="mt-3" style="color:var(--muted);">Belum ada kelas yang ditugaskan kepada Anda</p>
    </div>
    @endforelse
</div>
@endsection
