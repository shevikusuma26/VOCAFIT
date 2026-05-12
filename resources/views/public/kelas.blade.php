@extends('public.layouts.app')
@section('title', 'Kelas & Program')
@section('content')

{{-- HERO --}}
<section style="background:var(--gradient);padding:90px 0 70px;position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1518611012118-696072aa579a?w=1920&q=80') center/cover;opacity:0.1;"></div>
    <div class="container text-center text-white position-relative" data-aos="fade-up">
        <span class="badge-pill mb-3" style="background:rgba(255,107,53,0.2);color:#FFB347;border:1px solid rgba(255,107,53,0.4);">🥊 Jadwal Kelas</span>
        <h1 class="display-5" style="font-weight:900;">Kelas & Program Latihan</h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.8);max-width:560px;margin:1rem auto 0;font-size:1.05rem;">Pilih kelas favoritmu – dipandu instruktur berpengalaman bersertifikat. Booking sekarang, tempat terbatas!</p>
        @guest
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn-accent-v me-2"><i class="bi bi-person-check me-2"></i>Login untuk Booking</a>
            <a href="{{ route('register') }}" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.3);border-radius:50px;padding:12px 28px;font-weight:600;">Daftar Member</a>
        </div>
        @endguest
    </div>
</section>

{{-- TYPE LEGEND --}}
<section style="background:white;padding:24px 0;border-bottom:1px solid var(--border);">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-center gap-3">
            @php
            $types = [
                'senam'    => ['bi-activity',      '#1565C0', 'Senam Aerobik'],
                'boxing'   => ['bi-hand-index-thumb','#DC2626','Boxing'],
                'yoga'     => ['bi-peace',         '#059669', 'Yoga'],
                'pilates'  => ['bi-person-arms-up','#7C3AED', 'Pilates'],
                'zumba'    => ['bi-music-note-beamed','#D97706','Zumba'],
                'crossfit' => ['bi-lightning-fill','#FF6B35', 'CrossFit'],
            ];
            @endphp
            @foreach($types as $key => [$icon, $color, $label])
            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background:{{ $color }}12;border:1px solid {{ $color }}25;">
                <i class="bi {{ $icon }}" style="color:{{ $color }};font-size:1rem;"></i>
                <span style="font-size:0.83rem;font-weight:600;color:{{ $color }};">{{ $label }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CLASSES GRID --}}
<section class="section-py">
    <div class="container">
        @if($classes->count() === 0)
        <div class="text-center py-5" data-aos="zoom-in">
            <div style="width:90px;height:90px;border-radius:50%;background:rgba(21,101,192,0.08);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
                <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#CBD5E1;"></i>
            </div>
            <h4 style="color:#94A3B8;font-weight:700;">Belum Ada Jadwal Kelas</h4>
            <p style="color:var(--muted);">Jadwal kelas akan segera ditambahkan. Pantau terus halaman ini atau follow Instagram kami.</p>
            <a href="https://instagram.com/vocafit_unesa" target="_blank" class="btn-accent-v mt-2">
                <i class="bi bi-instagram me-2"></i>@vocafit_unesa
            </a>
        </div>
        @else

        @php
        $typeImages = [
            'senam'    => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=500&q=80',
            'boxing'   => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=500&q=80',
            'yoga'     => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=500&q=80',
            'pilates'  => asset('images/pilates.jpg'),
            'zumba'    => 'https://images.unsplash.com/photo-1536922246289-88c42f957773?w=500&q=80',
            'crossfit'  => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=500&q=80',
        ];
        $typeColors = [
            'senam'   => '#1565C0', 'boxing' => '#DC2626', 'yoga' => '#059669',
            'pilates' => '#7C3AED', 'zumba'  => '#D97706', 'crossfit' => '#FF6B35',
        ];
        @endphp

        <div class="row g-4">
            @foreach($classes as $i => $class)
            @php
                $img   = $typeImages[$class->type] ?? 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=500&q=80';
                $color = $typeColors[$class->type] ?? '#1565C0';
                $slots = $class->availableSlots();
                $full  = $class->isFullyBooked();
            @endphp
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 70 }}">
                <div class="h-100 rounded-4 overflow-hidden" style="background:white;border:1px solid var(--border);transition:all 0.35s;box-shadow:0 2px 12px rgba(0,0,0,0.04);" onmouseover="this.style.boxShadow='0 16px 50px rgba(21,101,192,0.14)';this.style.transform='translateY(-6px)'" onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';this.style.transform=''">

                    {{-- Image --}}
                    <div class="position-relative" style="height:180px;overflow:hidden;">
                        <img src="{{ $img }}" alt="{{ $class->name }}" class="w-100 h-100" style="object-fit:cover;transition:transform 0.4s;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform=''">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.6),transparent 60%);">
                        </div>
                        {{-- Type badge --}}
                        <div style="position:absolute;top:10px;left:10px;">
                            <span class="badge px-3 py-2 rounded-pill" style="background:{{ $color }};color:white;font-size:0.75rem;font-weight:700;">
                                <i class="bi {{ $types[$class->type][0] ?? 'bi-star' }} me-1"></i>{{ ucfirst($class->type) }}
                            </span>
                        </div>
                        {{-- Slot badge --}}
                        <div style="position:absolute;top:10px;right:10px;">
                            @if($full)
                            <span class="badge px-3 py-2 rounded-pill" style="background:rgba(220,38,38,0.9);color:white;font-size:0.75rem;">🔴 Penuh</span>
                            @elseif($slots <= 5)
                            <span class="badge px-3 py-2 rounded-pill" style="background:rgba(217,119,6,0.9);color:white;font-size:0.75rem;">⚠ {{ $slots }} slot</span>
                            @else
                            <span class="badge px-3 py-2 rounded-pill" style="background:rgba(5,150,105,0.9);color:white;font-size:0.75rem;">✅ {{ $slots }} slot</span>
                            @endif
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-4">
                        <h5 style="font-weight:800;font-size:1rem;margin-bottom:6px;line-height:1.3;">{{ $class->name }}</h5>
                        @if($class->description)
                        <p style="font-size:0.82rem;color:var(--muted);line-height:1.6;margin-bottom:12px;">{{ Str::limit($class->description, 90) }}</p>
                        @endif

                        {{-- Coach --}}
                        <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded-3" style="background:rgba(21,101,192,0.04);">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($class->coach->name ?? 'Coach') }}&background={{ ltrim($color,'#') }}&color=fff&size=32&rounded=true&bold=true" width="32" height="32" class="rounded-circle" alt="">
                            <div>
                                <div style="font-size:0.8rem;font-weight:700;color:var(--text);">{{ $class->coach->name ?? 'TBA' }}</div>
                                <div style="font-size:0.7rem;color:var(--muted);">Instruktur</div>
                            </div>
                        </div>

                        {{-- Schedule grid --}}
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="p-2 rounded-3 text-center" style="background:#F0F4FF;font-size:0.78rem;">
                                    <i class="bi bi-calendar3 me-1" style="color:var(--primary);"></i>
                                    <strong>{{ $class->schedule_date->locale('id')->isoFormat('D MMM Y') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 text-center" style="background:#FFF5F0;font-size:0.78rem;">
                                    <i class="bi bi-clock me-1" style="color:var(--accent);"></i>
                                    <strong>{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 text-center" style="background:#F0FFF4;font-size:0.78rem;">
                                    <i class="bi bi-hourglass-split me-1" style="color:#059669;"></i>
                                    <strong>{{ $class->duration_minutes }} mnt</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 text-center" style="background:#FEF3C7;font-size:0.78rem;">
                                    <i class="bi bi-people me-1" style="color:#D97706;"></i>
                                    <strong>{{ $class->capacity }} org</strong>
                                </div>
                            </div>
                        </div>

                        {{-- Location --}}
                        <div class="mb-3" style="font-size:0.8rem;color:var(--muted);">
                            <i class="bi bi-geo-alt-fill me-1" style="color:var(--primary);"></i>{{ $class->location }}
                        </div>

                        {{-- Action button --}}
                        @auth
                            @if(auth()->user()->hasRole('member'))
                                @php $myBooking = auth()->user()->bookings()->where('class_id', $class->id)->first(); @endphp
                                @if($myBooking && $myBooking->status !== 'cancelled')
                                    <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:rgba(5,150,105,0.08);border:1px solid rgba(5,150,105,0.2);">
                                        <i class="bi bi-check-circle-fill" style="color:#059669;"></i>
                                        <span style="font-size:0.82rem;font-weight:600;color:#065F46;">Sudah Terdaftar</span>
                                        <form method="POST" action="{{ route('member.booking.cancel', $myBooking) }}" class="ms-auto">
                                            @csrf
                                            <button class="btn btn-sm rounded-pill" style="font-size:0.75rem;color:#DC2626;border:1px solid #DC2626;background:white;padding:2px 10px;" onclick="return confirm('Batalkan booking?')">Batal</button>
                                        </form>
                                    </div>
                                @elseif($full)
                                    <button disabled class="btn w-100 rounded-3" style="background:#F1F5F9;color:#94A3B8;font-size:0.85rem;font-weight:600;">
                                        <i class="bi bi-x-circle me-1"></i>Kelas Penuh
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('member.booking.book', $class) }}">
                                        @csrf
                                        <button class="btn w-100 rounded-3 fw-700" style="background:linear-gradient(135deg,{{ $color }},{{ $color }}CC);color:white;border:none;padding:10px;font-weight:700;font-size:0.88rem;">
                                            <i class="bi bi-calendar-plus me-1"></i>Booking Kelas
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('member.dashboard') }}" class="btn w-100 btn-primary-v rounded-3" style="font-size:0.88rem;">
                                    <i class="bi bi-grid me-1"></i>Ke Dashboard
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn w-100 rounded-3 fw-700" style="background:var(--gradient);color:white;border:none;padding:10px;font-weight:700;font-size:0.88rem;">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login untuk Booking
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- INFO SECTION --}}
<section class="section-py" style="background:var(--bg-light);">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge-pill badge-accent-pill mb-3">📋 Informasi</span>
                <h2 class="section-title">Cara Booking Kelas</h2>
                <div class="mt-4 d-flex flex-column gap-3">
                    @foreach([
                        ['1','bi-person-check','var(--primary)','Login ke akun member Anda','Pastikan akun sudah aktif dan membership berlaku.'],
                        ['2','bi-calendar-plus','var(--accent)','Pilih kelas yang diinginkan','Cek jadwal, slot tersisa, dan lokasi kelas.'],
                        ['3','bi-check2-circle','#059669','Klik tombol Booking','Konfirmasi booking – tempat langsung tereservasi!'],
                        ['4','bi-qr-code-scan','#7C3AED','Hadir tepat waktu','Tunjukkan QR Code ke instruktur saat check-in.'],
                    ] as $step)
                    <div class="d-flex gap-3 align-items-start">
                        <div style="width:40px;height:40px;border-radius:12px;background:{{ $step[2] }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:2px solid {{ $step[2] }}30;">
                            <i class="bi {{ $step[1] }}" style="color:{{ $step[2] }};font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:0.9rem;">{{ $step[3] }}</div>
                            <div style="font-size:0.82rem;color:var(--muted);margin-top:3px;">{{ $step[4] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="p-4 rounded-4" style="background:white;border:1px solid var(--border);">
                    <h5 style="font-weight:800;margin-bottom:1rem;">⚠️ Peraturan Kelas</h5>
                    <ul class="list-unstyled" style="font-size:0.88rem;line-height:2;">
                        @foreach([
                            'Hadir 5 menit sebelum kelas dimulai',
                            'Membawa handuk dan air minum sendiri',
                            'Mengenakan pakaian olahraga yang sesuai',
                            'Membership aktif diperlukan untuk booking',
                            'Pembatalan harus dilakukan min. 2 jam sebelum kelas',
                            'Tidak ada refund untuk ketidakhadiran tanpa konfirmasi',
                            'Ikuti instruksi coach dan jaga sportivitas',
                        ] as $rule)
                        <li><i class="bi bi-dot me-1" style="color:var(--accent);font-size:1.2rem;"></i>{{ $rule }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
