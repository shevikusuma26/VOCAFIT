@extends('public.layouts.app')
@section('title', 'Beranda')
@push('styles')
    <style>
        /* HERO */
        .hero {
            min-height: 100vh;
            background: var(--gradient);
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80') center/cover;
            opacity: 0.12;
        }

        .hero-decor {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .hero-decor-1 {
            width: 600px;
            height: 600px;
            top: -200px;
            right: -150px;
            animation: hfloat 10s ease-in-out infinite;
        }

        .hero-decor-2 {
            width: 350px;
            height: 350px;
            bottom: -100px;
            left: -80px;
            animation: hfloat 8s ease-in-out infinite 2s;
        }

        @keyframes hfloat {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-25px)
            }
        }

        .hero-title {
            font-size: clamp(2.4rem, 6vw, 4rem);
            font-weight: 900;
            color: white;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero-title .hl {
            background: linear-gradient(135deg, #FFB347, #FF6B35);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-sub {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .hero-badge {
            background: rgba(255, 107, 53, 0.2);
            border: 1px solid rgba(255, 107, 53, 0.4);
            color: #FFB347;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 6px 18px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 1.5rem;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-n {
            font-size: 2rem;
            font-weight: 900;
            color: white;
        }

        .hero-stat-l {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 2px;
        }

        .hero-stat-div {
            width: 1px;
            background: rgba(255, 255, 255, 0.2);
            align-self: stretch;
        }

        .hero-img {
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.35);
            width: 100%;
            object-fit: cover;
            height: 480px;
        }

        .hero-floating-card {
            position: absolute;
            background: white;
            border-radius: 16px;
            padding: 12px 18px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hero-floating-card .icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-float-1 {
            top: 10%;
            right: -5%;
            animation: hfloat 5s ease-in-out infinite;
        }

        .hero-float-2 {
            bottom: 12%;
            left: -8%;
            animation: hfloat 6s ease-in-out infinite 1s;
        }

        /* FEATURE CARDS */
        .feat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            border: 1px solid var(--border);
            transition: all 0.35s;
            height: 100%;
        }

        .feat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(21, 101, 192, 0.2);
        }

        .feat-icon {
            width: 56px;
            height: 56px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            font-size: 1.5rem;
        }

        /* PRICING */
        .price-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            border: 2px solid var(--border);
            transition: all 0.35s;
            position: relative;
            overflow: hidden;
        }

        .price-card::before {
            content: '';
            position: absolute;
            top: 0;
            inset-inline: 0;
            height: 4px;
            background: var(--gradient);
        }

        .price-card.featured {
            border-color: var(--accent);
            transform: scale(1.04);
        }

        .price-card.featured::before {
            background: var(--gradient-accent);
        }

        .price-card:hover {
            box-shadow: var(--shadow-lg);
        }

        .price-card.featured:hover {
            transform: scale(1.04) translateY(-6px);
        }

        .price-num {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--primary-dark);
            line-height: 1;
        }

        .price-card.featured .price-num {
            color: var(--accent);
        }

        /* CTA */
        .cta-section {
            background: var(--gradient);
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1920&q=80') center/cover;
            opacity: 0.08;
        }

        /* NEWS CARDS */
        .news-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: all 0.3s;
            height: 100%;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .news-img {
            height: 180px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.3);
            font-size: 3rem;
        }
    </style>
@endpush

@section('content')

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-decor hero-decor-1"></div>
        <div class="hero-decor hero-decor-2"></div>
        <div class="container py-5 position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-badge mb-3"><i class="bi bi-award-fill me-1"></i>Gym Resmi Fakultas Vokasi UNESA</div>
                    <h1 class="hero-title">
                        Mulai Hidup<br><span class="hl">Lebih Sehat</span><br>Bersama VOCAFIT
                    </h1>
                    <p class="hero-sub">Fasilitas kebugaran modern dengan instruktur berpengalaman. Tersedia untuk Mahasiswa
                        UNESA, Dosen, Karyawan, dan masyarakat umum.</p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="{{ route('register') }}" class="btn btn-accent-v btn-lg"><i
                                class="bi bi-person-plus me-2"></i>Gabung Sekarang</a>
                        <a href="{{ route('membership') }}" class="btn btn-lg"
                            style="background:rgba(255,255,255,0.12);color:white;border:2px solid rgba(255,255,255,0.35);border-radius:50px;font-weight:600;backdrop-filter:blur(8px);">Lihat
                            Paket</a>
                    </div>
                    <div class="d-flex gap-4 align-items-center">
                        <div class="hero-stat">
                            <div class="hero-stat-n">500+</div>
                            <div class="hero-stat-l">Member Aktif</div>
                        </div>
                        <div class="hero-stat-div"></div>
                        <div class="hero-stat">
                            <div class="hero-stat-n">20+</div>
                            <div class="hero-stat-l">Alat Fitness</div>
                        </div>
                        <div class="hero-stat-div"></div>
                        <div class="hero-stat">
                            <div class="hero-stat-n">5+</div>
                            <div class="hero-stat-l">Jenis Kelas</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block position-relative" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=700&q=80" alt="VOCAFIT Gym"
                        class="hero-img">
                    <div class="hero-floating-card hero-float-1">
                        <div class="icon" style="background:var(--gradient-accent)"><i
                                class="bi bi-qr-code-scan text-white"></i></div>
                        <div>
                            <div style="font-weight:700;font-size:0.82rem;color:var(--text)">Scan & Masuk</div>
                            <div style="font-size:0.72rem;color:var(--muted)">QR Code Absensi</div>
                        </div>
                    </div>
                    <div class="hero-floating-card hero-float-2">
                        <div class="icon" style="background:var(--gradient)"><i class="bi bi-calendar-check text-white"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:0.82rem;color:var(--text)">Booking Kelas</div>
                            <div style="font-size:0.72rem;color:var(--muted)">Senam, Boxing & Lebih</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="position-absolute bottom-0 start-50 translate-middle-x pb-4 text-center"
            style="color:rgba(255,255,255,0.4)">
            <div style="font-size:0.72rem;margin-bottom:6px;animation:hfloat 2s ease-in-out infinite;display:block;">scroll</div>
            <i class="bi bi-chevron-double-down" style="animation:hfloat 2s ease-in-out infinite;display:block;"></i>
        </div>
    </section>

    {{-- FEATURES --}}
    <section class="section-py" style="background:#F1F5F9;">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge-pill badge-accent-pill mb-3">✨ Keunggulan</span>
                <h2 class="section-title">Mengapa Pilih VOCAFIT?</h2>
                <p class="section-sub">Sistem manajemen gym digital yang lengkap dan terintegrasi</p>
            </div>
            <div class="row g-4">
                @foreach([
                        ['bi-qr-code-scan', 'var(--primary)', 'rgba(21,101,192,0.08)', 'Absensi QR Code', 'Sistem masuk modern dengan QR Code unik. Scan, masuk, dan riwayat tersimpan otomatis di dashboard.'],
                        ['bi-credit-card-2-front', 'var(--accent)', 'rgba(255,107,53,0.08)', 'Membership Fleksibel', 'Harga berbeda per kategori UNESA. Bayar via transfer bank, upload bukti, diverifikasi admin.'],
                        ['bi-calendar2-week', '#7C3AED', 'rgba(124,58,237,0.08)', 'Booking Kelas', 'Daftar kelas senam, boxing, yoga, zumba langsung dari dashboard. Kapasitas terbatas!'],
                        ['bi-graph-up-arrow', '#059669', 'rgba(5,150,105,0.08)', 'Dashboard Lengkap', 'Monitor kehadiran, membership, pembayaran, dan statistik latihan dalam satu tampilan.'],
                        ['bi-bell-fill', '#D97706', 'rgba(217,119,6,0.08)', 'Notifikasi Pintar', 'Reminder otomatis sebelum membership habis, konfirmasi pembayaran, dan info kelas.'],
                        ['bi-shield-fill-check', '#DC2626', 'rgba(220,38,38,0.08)', 'Keamanan Data', 'RBAC middleware ketat. Data identitas terenkripsi. Akses sesuai role masing-masing.'],
                    ] as $i => $f)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                        <div class="feat-card">
                            <div class="feat-icon" style="background:{{ $f[2] }}"><i class="{{ $f[0] }}" style="color:{{ $f[1] }}"></i></div>
                            <h5 style="font-weight:700;margin-bottom:0.5rem;">{{ $f[2 + 1] }}</h5>
                            <p style="color:var(--muted);font-size:0.88rem;line-height:1.7;margin:0;">{{ $f[4] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PRICING --}}
    <section class="section-py">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge-pill badge-accent-pill mb-3">💰 Harga</span>
                <h2 class="section-title">Paket Membership Bulanan</h2>
                <p class="section-sub">Harga menyesuaikan status Anda di UNESA</p>
            </div>
            <div class="row g-4 justify-content-center al
                               ign-items-center">

                                           @php $icons = ['mahasiswa_vokasi' => 'bi-mortarboard', 'mahasiswa_unesa' => 'bi-book', 'dosen_karyawan' => 'bi-briefcase', 'umum' => 'bi-people']; @endphp
                @foreach($membershipPrices as $i => $price)
                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                        <div class="price-card {{ $price->category === 'mahasiswa_vokasi' ? 'featured' : '' }} text-center">
                            @if($price->category === 'mahasiswa_vokasi')
                                <div style="position:absolute;top:-1px;left:50%;transform:translateX(-50%);">
                                    <span class="badge px-3 py-2" style="background:var(--gradient-accent);border-radius:0 0 10px 10px;font-size:0.72rem;">⭐ PALING POPULER</span>
                                </div>
                            @endif
                            <div class="my-3">

                                                       <div class="mx-auto mb-3" style="width:60px;height:60px;border-radius:16px;background:{{ $price->category === 'mahasiswa_vokasi' ? 'var(--gradient-accent)' : 'var(--gradient)' }};display:flex;align-items:center;justify-content:center;">
                                    <i class="{{ $icons[$price->category] ?? 'bi-person' }} text-white fs-4"></i>
                                </div>
                                <h6 style="font-weight:700;font-size:0.9rem;">{{ $price->category_label }}</h6>

                                                    </div>
                            <div class="price-num">Rp {{ number_format($price->price, 0, ',', '.') }}</div>
                            <div style="color:var(--muted);fo
                               nt-size:0.82rem;margin-top:4px;">per {{ $price->duration_days }} hari</div>

                                                   <hr class="my-3">
                            <ul class="list-unstyled text-start mb-4" style="font-size:0.83rem;">
                                @foreach(['Akses gym semua jam', 'QR Code absensi', 'Booking kelas', 'Dashboard member', 'Notifikasi aktif'] as $fi)
                                    <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color:{{ $price->category === 'mahasiswa_vokasi' ? 'var(--accent)' : 'var(--primary)' }}"></i>{{ $fi }}</li>
                                @endforeach

                                               </ul>
                            <a href="{{ route('register') }}" class="btn {{ $price->category === 'mahasiswa_vokasi' ? 'btn-accent-v' : 'btn-primary-v' }} w-100">Daftar Sekarang</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4"><a href="{{ route('membership') }}" class="btn btn-outline-v">Detail Membership <i class="bi bi-arrow-right ms-1"></i></a></div>
        </div>
    </section>

    {{-- KELAS --}}
    @if($classes->count() > 0)
        <section class="section-py" style="background:#F1F5F9;">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="badge-pill badge-accent-pill mb-3">🏋️ Jadwal</span>
                    <h2 class="section-title">Kelas Terdekat</h2>
                    <p class="section-sub">Booking kelas favorit Anda hari ini</p>
                </div>

                                           <div class="row g-4">
                    @foreach($classes->take(6) as $i => $class)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}"
                                   >
                            <div class="feat-card">
                                <div class="d-flex justify-content-between mb-3">


                                                            <span class="badge-pill badge-primary-pill">{{ ucfirst($class->type) }}</span>

                                                            <span class="badge-pill" style="background:{{ $class->isFullyBooked() ? 'rgba(220,38,38,0.1)' : 'rgba(5,150,105,0.1)' }};color:{{ $class->isFullyBooked() ? '#DC2626' : '#059669' }}">{{ $class->isFullyBooked() ? 'Penuh' : $class->availableSlots() . ' slot' }}</span>
                                </div>

                                                               <h5 style="font-weight:700;margin-bottom:4px;">{{ $class->name }}</h5>
                                <p style="font-size:0.82rem;color:var(--muted);margin-bottom:1rem;">Coach: {{ $class->coach->name ?? '-' }}</p>
                                <div class="row g-2" style="font-size:0.8rem;color:var(--muted)">
                                    <div class="col-6"><i class="bi bi-calendar3 me-1" style="color:var(--primary)"></i>{{ $class->schedule_date->locale('id')->isoFormat('D MMM') }}</div>
                                    <div class="col-6"><i class="bi bi-clock me-1" style="color:var(--accent)"></i>{{ \Carbon\Carbon::parse($class->schedule_time)->format('H:i') }}</div>
                                    <div class="col-6"><i class="bi bi-geo-alt me-1" style="color:var(--primary)"></i>{{ $class->location }}</div>
                                    <div class="col-6"><i class="bi bi-hourglass-split me-1" style="color:var(--accent)"></i>{{ $class->duration_minutes }} menit</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4"><a href="{{ route('kelas') }}" class="btn btn-primary-v">Semua Kelas <i class="bi bi-arrow-right ms-1"></i></a></div>
            </div>
        </section>
    @endif

    {{-- UPDATES --}}
    @if(isset($latestUpdates) && $latestUpdates->count() > 0)
        <section class="section-py">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
                    <div>
                        <span class="badge-pill badge-accent-pill mb-3">📰 Update</span>
                        <h2 class="section-title">Berita & Update Terbaru</h2>
                    </div>
                    <a href="{{ route('update') }}" class="btn btn-outline-v d-none d-md-inline-block">Lihat Semua</a>
                </div>
                <div class="row g-4">
                    @foreach($latestUpdates as $i => $item)
                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                            <a href="{{ route('update.show', $item->slug) }}" class="text-decoration-none">
                            <div class="news-card">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" style="width:100%;height:200px;object-fit:cover;border-radius:16px 16px 0 0;display:block;">
                                @else
                                    <div class="news-img"><i class="bi bi-newspaper"></i></div>
                                @endif
                                <div class="p-4">
                                    <div class="d-flex justify-content-between mb-2">
                                        @php $catColor = ['berita' => 'primary', 'tips' => 'success', 'pengumuman' => 'warning', 'event' => 'accent']; @endphp
                                        <span class="badge-pill badge-{{ $catColor[$item->category] ?? 'primary' }}-pill" style="background:rgba(21,101,192,0.1);color:var(--primary);font-size:0.72rem;">{{ $item->category_label }}</span>
                                        <span style="font-size:0.75rem;color:var(--muted)">{{ $item->published_at?->locale('id')->diffForHumans() }}</span>
                                    </div>
                                    <h6 style="font-weight:700;line-height:1.4;margin-bottom:0.5rem;color:var(--text);">{{ $item->title }}</h6>
                                    @if($item->excerpt)
                                        <p style="font-size:0.83rem;color:var(--muted);line-height:1.6;margin:0;">{{ Str::limit($item->excerpt, 100) }}</p>
                                    @endif
                                </div>
                            </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4 d-md-none"><a href="{{ route('update') }}" class="btn btn-outline-v">Lihat Semua</a></div>
            </div>
        </section>

       @endif


    {{-- CTA --}}

                       <section class="section-py cta-section">

                       <div class="container text-center text-white position-relative" data-aos="zoom-in">
            <span class="hero-badge mb-3">🚀 Bergabung Sekarang</span>
            <h2 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:900;margin-bottom:1.2rem;">Siap Memulai<br>Perjalanan Sehatmu?</h2>
            <p style="font-size:1rem;color:rgba(255,255,255,0.8);max-width:540px;margin:0 auto 2rem;">Bergabunglah dengan ratusan member VOCAFIT. Daftar sekarang dan mulai latihan hari ini!</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-accent-v btn-lg px-5"><i class="bi bi-person-plus me-2"></i>Daftar Gratis</a>
                <a href="{{ route('contact') }}" class="btn btn-lg px-5" style="background:rgba(255,255,255,0.12);color:white;border:2px solid rgba(255,255,255,0.3);border-radius:50px;font-weight:600;">
                    <i class="bi bi-whatsapp me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </section>
@endsection
