@extends('public.layouts.app')
@section('title', 'Tentang VOCAFIT')
@section('content')

{{-- HEADER --}}
<section style="background:var(--gradient);padding:90px 0 70px;position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80') center/cover;opacity:0.1;"></div>
    <div class="container position-relative text-center text-white" data-aos="fade-up">
        <span class="badge-pill" style="background:rgba(255,107,53,0.2);color:#FFB347;border:1px solid rgba(255,107,53,0.4);margin-bottom:1rem;">Tentang Kami</span>
        <h1 class="display-5 fw-bolder" style="font-weight:900!important;">Mengenal VOCAFIT</h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.75);max-width:580px;margin:0.75rem auto 0;font-size:1.05rem;">Gym berbasis akademik Fakultas Vokasi Universitas Negeri Surabaya</p>
    </div>
</section>

{{-- STORY --}}
<section class="section-py">
    <div class="container">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge-pill badge-accent-pill mb-3">🏋️ Cerita Kami</span>
                <h2 class="section-title">Lebih dari Sekadar Gym</h2>
                <p style="color:var(--muted);line-height:1.9;font-size:1rem;margin-top:1rem;">
                    <strong style="color:var(--primary-dark)">VOCAFIT</strong> adalah pusat kebugaran resmi yang bernaung di bawah Fakultas Vokasi Universitas Negeri Surabaya (UNESA). Kami hadir sebagai fasilitas olahraga sekaligus sarana akademik bagi seluruh civitas akademika UNESA dan masyarakat umum sekitar kampus.
                </p>
                <p style="color:var(--muted);line-height:1.9;font-size:1rem;margin-top:1rem;">
                    Dilengkapi peralatan modern seperti <strong>treadmill profesional</strong>, <strong>free weight</strong>, <strong>resistance training</strong>, dan <strong>area boxing</strong>, VOCAFIT menyediakan fasilitas latihan untuk semua level — dari pemula hingga atlet.
                </p>
                <div class="row g-3 mt-4">
                    @foreach(['Instruktur Bersertifikat','Peralatan Modern','Sistem Digital','Harga Terjangkau','Area Boxing','Cardio Zone'] as $item)
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:28px;height:28px;border-radius:7px;background:var(--gradient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="bi bi-check-lg text-white" style="font-size:0.75rem;"></i>
                            </div>
                            <span style="font-size:0.88rem;font-weight:600;color:var(--text);">{{ $item }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=500&q=80" class="img-fluid rounded-4 shadow" alt="Area Gym" style="height:220px;object-fit:cover;width:100%;">
                    </div>
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=500&q=80" class="img-fluid rounded-4 shadow" alt="Latihan" style="height:220px;object-fit:cover;width:100%;">
                    </div>
                    <div class="col-6">
                        <img src="https://images.unsplash.com/photo-1517963879433-6ad2b056d712?w=500&q=80" class="img-fluid rounded-4 shadow" alt="Peralatan" style="height:200px;object-fit:cover;width:100%;">
                    </div>
                    <div class="col-6">
                        <div class="h-100 rounded-4 d-flex flex-column align-items-center justify-content-center text-white text-center" style="background:var(--gradient);min-height:200px;padding:1.5rem;">
                            <div style="font-size:2.8rem;font-weight:900;line-height:1;">500+</div>
                            <div style="font-size:0.82rem;opacity:0.8;margin-top:8px;">Member Telah Bergabung</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- VISI MISI --}}
        <div class="row g-4 mb-5">
            <div class="col-md-6" data-aos="fade-up">
                <div class="p-4 h-100 rounded-4" style="background:rgba(21,101,192,0.05);border:1px solid rgba(21,101,192,0.15);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:46px;height:46px;border-radius:13px;background:var(--gradient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-eye-fill text-white fs-5"></i>
                        </div>
                        <h4 style="font-weight:800;margin:0;">Visi</h4>
                    </div>
                    <p style="color:var(--muted);line-height:1.8;margin:0;">
                        Menjadi pusat kebugaran terdepan yang mendukung gaya hidup sehat dan produktif civitas akademika Fakultas Vokasi UNESA melalui fasilitas modern dan sistem manajemen digital terintegrasi.
                    </p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4 h-100 rounded-4" style="background:rgba(255,107,53,0.05);border:1px solid rgba(255,107,53,0.15);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:46px;height:46px;border-radius:13px;background:var(--gradient-accent);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-bullseye text-white fs-5"></i>
                        </div>
                        <h4 style="font-weight:800;margin:0;">Misi</h4>
                    </div>
                    <ul style="color:var(--muted);line-height:1.9;padding-left:1.2rem;margin:0;">
                        <li>Menyediakan fasilitas kebugaran berkualitas dengan harga terjangkau</li>
                        <li>Menghadirkan instruktur berpengalaman dan bersertifikat nasional</li>
                        <li>Menerapkan sistem manajemen gym digital yang transparan</li>
                        <li>Mendukung peningkatan kesehatan fisik civitas akademika UNESA</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-4 mb-5">
            @foreach([['500+','Member Terdaftar','bi-people-fill','var(--primary)'],['20+','Peralatan Gym','bi bi-tools','var(--accent)'],['5+','Jenis Kelas','bi-calendar-week','#7C3AED'],['3','Tahun Beroperasi','bi-award','#059669']] as $s)
            <div class="col-6 col-md-3" data-aos="zoom-in">
                <div class="text-center p-4 rounded-4" style="background:white;border:1px solid var(--border);">
                    <i class="{{ $s[2] }}" style="font-size:2rem;color:{{ $s[3] }};"></i>
                    <div style="font-size:2rem;font-weight:900;color:{{ $s[3] }};margin-top:8px;line-height:1;">{{ $s[0] }}</div>
                    <div style="font-size:0.82rem;color:var(--muted);margin-top:4px;">{{ $s[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- EQUIPMENT --}}
        @if($equipments->count() > 0)
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="badge-pill badge-accent-pill mb-3">🏋️ Peralatan</span>
            <h2 class="section-title">Fasilitas Kami</h2>
        </div>
        <div class="row g-3">
            @foreach($equipments->take(12) as $eq)
            <div class="col-lg-2 col-md-3 col-4" data-aos="fade-up">
                <div class="text-center p-3 rounded-3" style="background:white;border:1px solid var(--border);transition:all 0.3s;" onmouseover="this.style.boxShadow='0 8px 24px rgba(21,101,192,0.1)';this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <i class="bi bi-dumbbell fs-3 mb-2" style="color:var(--primary)"></i>
                    <div style="font-size:0.78rem;font-weight:600;color:var(--text);">{{ $eq->name }}</div>
                    <div class="badge-pill badge-primary-pill mt-1" style="font-size:0.68rem;">{{ $eq->category }}</div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4"><a href="{{ route('fasilitas') }}" class="btn btn-primary-v">Lihat Semua Fasilitas <i class="bi bi-arrow-right ms-1"></i></a></div>
        @endif
    </div>
</section>

{{-- LOKASI --}}
<section class="section-py" style="background:var(--bg-light)">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="badge-pill badge-accent-pill mb-3">📍 Lokasi</span>
                <h2 class="section-title">Temukan Kami</h2>
                <div class="mt-4">
                    @foreach([
                        ['bi-geo-alt-fill','Alamat','Gedung A5 Lt.1, Kampus UNESA Lidah Wetan, Surabaya, Jawa Timur 60213'],
                        ['bi-whatsapp','WhatsApp','085385561496'],
                        ['bi-envelope-fill','Email','vocafit.vokasi@unesa.ac.id'],
                        ['bi-instagram','Instagram','@vocafit_unesa'],
                        ['bi-clock-fill','Jam Buka','Sen–Jum: 06:00–21:00 | Sab: 07:00–18:00'],
                    ] as $info)
                    <div class="d-flex gap-3 mb-4">
                        <div style="width:40px;height:40px;border-radius:11px;background:var(--gradient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="{{ $info[0] }} text-white"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;color:var(--muted);font-weight:600;">{{ $info[1] }}</div>
                            <div style="font-weight:500;color:var(--text);">{{ $info[2] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('contact') }}" class="btn btn-primary-v mt-2">Hubungi Kami</a>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="rounded-4 overflow-hidden shadow" style="height:380px;background:linear-gradient(135deg,#1565C0 0%,#1E88E5 100%);display:flex;align-items:center;justify-content:center;position:relative;">
                    <div class="text-center text-white p-4 position-relative" style="z-index:1">
                        <i class="bi bi-geo-alt-fill" style="font-size:4rem;opacity:0.5;"></i>
                        <h5 class="mt-3" style="font-weight:700;">Gedung A5 Lt.1</h5>
                        <p style="opacity:0.75;font-size:0.9rem;">Fakultas Vokasi UNESA<br>Kampus Lidah Wetan, Surabaya</p>
                        <a href="https://maps.google.com/?q=UNESA+Kampus+Lidah+Wetan+Surabaya" target="_blank" class="btn btn-accent-v mt-2 btn-sm px-4">
                            <i class="bi bi-map me-1"></i>Buka Google Maps
                        </a>
                    </div>
                    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.15);"></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
