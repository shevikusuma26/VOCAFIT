@extends('member.layouts.app')
@section('title', 'Booking Kelas')
@section('content')
@php
$typeColors=['senam'=>'#1565C0','boxing'=>'#DC2626','yoga'=>'#059669','pilates'=>'#7C3AED','zumba'=>'#D97706','crossfit'=>'#FF6B35','other'=>'#64748B'];
$typeImages=['senam'=>'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&q=80','boxing'=>'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=400&q=80','yoga'=>'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=400&q=80','pilates'  => asset('images/pilates.jpg'),'zumba'=>'https://images.unsplash.com/photo-1536922246289-88c42f957773?w=400&q=80','crossfit'=>'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=400&q=80','other'=>'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&q=80'];
$hasMembership = auth()->user()->hasActiveMembership();
@endphp

<div class="mb-4 d-flex justify-content-between align-items-start">
    <div>
        <h1 style="font-size:1.4rem;font-weight:800;">Booking Kelas</h1>
        <p style="color:#64748B;font-size:0.88rem;margin:0;">Pilih dan daftarkan diri ke kelas favorit Anda</p>
    </div>
    <a href="{{ route('kelas') }}" class="btn btn-sm btn-outline-primary rounded-pill" target="_blank">
        <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Publik
    </a>
</div>

{{-- No membership warning --}}
@if(!$hasMembership)
<div class="alert rounded-4 mb-4 d-flex gap-3 align-items-start" style="background:rgba(255,107,53,0.08);border:1px solid rgba(255,107,53,0.3);">
    <i class="bi bi-exclamation-triangle-fill fs-4 mt-1" style="color:var(--accent);flex-shrink:0;"></i>
    <div>
        <strong style="color:#92400E;">Membership tidak aktif!</strong>
        <p class="mb-2" style="font-size:0.88rem;color:#78350F;">Anda perlu membership aktif untuk booking kelas.</p>
        <a href="{{ route('member.membership') }}" class="btn btn-sm rounded-pill" style="background:var(--accent);color:white;border:none;font-weight:600;font-size:0.82rem;">
            <i class="bi bi-credit-card me-1"></i>Beli Membership
        </a>
    </div>
</div>
@endif

{{-- My Active Bookings --}}
@if($myBookings->count() > 0)
<div class="card-vocafit mb-4">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h6 style="font-weight:700;margin:0;"><i class="bi bi-bookmark-check-fill me-2" style="color:var(--primary);"></i>Booking Saya</h6>
        <span class="badge rounded-pill" style="background:var(--gradient);color:white;font-size:0.72rem;">{{ $myBookings->count() }} total</span>
    </div>
    <div class="p-3">
        <div class="row g-2">
            @foreach($myBookings->take(4) as $bk)
            @php $bc = $typeColors[$bk->gymClass->type ?? 'other'] ?? '#64748B'; @endphp
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#F8FAFF;border:1px solid #E2E8F0;">
                    <div style="width:38px;height:38px;border-radius:10px;background:{{ $bc }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-calendar2-check" style="color:{{ $bc }};"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div style="font-weight:700;font-size:0.82rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $bk->gymClass->name }}</div>
                        <div style="font-size:0.72rem;color:#64748B;">{{ $bk->gymClass->schedule_date->locale('id')->isoFormat('D MMM') }} · {{ \Carbon\Carbon::parse($bk->gymClass->schedule_time)->format('H:i') }}</div>
                    </div>
                    <div class="d-flex flex-column align-items-end gap-1">
                        <span class="badge rounded-pill" style="background:{{ $bk->status_color }}15;color:{{ $bk->status_color }};font-size:0.68rem;">{{ $bk->status_label }}</span>
                        @if($bk->status === 'booked')
                        <form method="POST" action="{{ route('member.booking.cancel', $bk) }}">
                            @csrf
                            <button class="btn btn-sm px-2 py-0 rounded-pill" style="font-size:0.68rem;color:#DC2626;border:1px solid #DC2626;background:white;" onclick="return confirm('Batalkan booking ini?')">Batal</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Available Classes --}}
<div class="mb-3"><h6 style="font-weight:700;"><i class="bi bi-calendar2-week me-2" style="color:var(--accent);"></i>Kelas Tersedia ({{ $classes->count() }})</h6></div>

@if($classes->count() === 0)
<div class="card-vocafit p-5 text-center">
    <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#CBD5E1;"></i>
    <p class="mt-3 mb-0" style="color:#94A3B8;font-size:0.88rem;">Belum ada jadwal kelas aktif. Admin akan segera menambahkan.</p>
</div>
@else
<div class="row g-3">
    @foreach($classes as $class)
    @php
        $color = $typeColors[$class->type] ?? '#64748B';
        $img   = $typeImages[$class->type] ?? $typeImages['other'];
        $full  = $class->isFullyBooked();
        $slots = $class->availableSlots();
        $myBk  = $myBookings->where('class_id', $class->id)->first();
    @endphp
    <div class="col-lg-6">
        <div class="card-vocafit overflow-hidden" style="transition:box-shadow 0.3s;" onmouseover="this.style.boxShadow='0 8px 30px rgba(21,101,192,0.12)'" onmouseout="this.style.boxShadow=''">
            <div class="d-flex">
                <div style="width:100px;flex-shrink:0;overflow:hidden;position:relative;">
                    <img src="{{ $img }}" alt="{{ $class->name }}" style="width:100%;height:100%;object-fit:cover;">
                    <div style="position:absolute;inset:0;background:{{ $color }}40;"></div>
                    <div style="position:absolute;bottom:6px;left:50%;transform:translateX(-50%);white-space:nowrap;">
                        <span style="background:{{ $color }};color:white;border-radius:20px;font-size:0.62rem;font-weight:700;padding:2px 8px;">{{ ucfirst($class->type) }}</span>
                    </div>
                </div>
                <div class="p-3 flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <div style="font-weight:700;font-size:0.88rem;line-height:1.3;flex:1;padding-right:8px;">{{ $class->name }}</div>
                        @if($full)<span class="badge rounded-pill" style="background:rgba(220,38,38,0.1);color:#DC2626;font-size:0.68rem;white-space:nowrap;">Penuh</span>
                        @elseif($slots<=5)<span class="badge rounded-pill" style="background:rgba(217,119,6,0.1);color:#D97706;font-size:0.68rem;white-space:nowrap;">{{ $slots }} slot</span>
                        @else<span class="badge rounded-pill" style="background:rgba(5,150,105,0.1);color:#059669;font-size:0.68rem;white-space:nowrap;">{{ $slots }} slot</span>
                        @endif
                    </div>
                    <div style="font-size:0.75rem;color:#64748B;margin-bottom:6px;">
                        <i class="bi bi-person-fill me-1"></i>{{ $class->coach->name ?? 'TBA' }}
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-2" style="font-size:0.72rem;color:#64748B;">
                        <span><i class="bi bi-calendar3 me-1" style="color:var(--primary);"></i>{{ $class->schedule_date->locale('id')->isoFormat('D MMM Y') }}</span>
                        <span><i class="bi bi-clock me-1" style="color:var(--accent);"></i>{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }}</span>
                        <span><i class="bi bi-hourglass-split me-1"></i>{{ $class->duration_minutes }} mnt</span>
                    </div>
                    <div style="font-size:0.72rem;color:#94A3B8;margin-bottom:10px;"><i class="bi bi-geo-alt me-1" style="color:var(--primary);"></i>{{ $class->location }}</div>

                    @if($myBk && $myBk->status !== 'cancelled')
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color:#059669;font-size:0.85rem;"></i>
                            <span style="font-size:0.78rem;font-weight:600;color:#059669;">{{ $myBk->status_label }}</span>
                            @if($myBk->status === 'booked')
                            <form method="POST" action="{{ route('member.booking.cancel', $myBk) }}" class="ms-auto">
                                @csrf
                                <button class="btn btn-sm px-2 py-0 rounded-pill" style="font-size:0.7rem;color:#DC2626;border:1px solid rgba(220,38,38,0.3);background:white;" onclick="return confirm('Batalkan booking?')">Batal</button>
                            </form>
                            @endif
                        </div>
                    @elseif(!$hasMembership)
                        <a href="{{ route('member.membership') }}" class="btn btn-sm rounded-pill px-3" style="background:rgba(255,107,53,0.1);color:var(--accent);border:1px solid rgba(255,107,53,0.3);font-size:0.76rem;">
                            <i class="bi bi-lock me-1"></i>Beli Membership
                        </a>
                    @elseif($full)
                        <span style="font-size:0.78rem;color:#DC2626;font-weight:600;"><i class="bi bi-x-circle me-1"></i>Penuh</span>
                    @else
                        <form method="POST" action="{{ route('member.booking.book', $class) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm rounded-pill px-3" style="background:{{ $color }};color:white;border:none;font-weight:700;font-size:0.78rem;">
                                <i class="bi bi-plus-circle me-1"></i>Booking
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
