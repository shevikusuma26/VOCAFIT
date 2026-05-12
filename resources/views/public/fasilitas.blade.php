@extends('public.layouts.app')
@section('title', 'Fasilitas Gym')
@section('content')

{{-- HERO --}}
<section style="background:var(--gradient);padding:90px 0 70px;position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80') center/cover;opacity:0.1;"></div>
    <div class="container position-relative text-center text-white" data-aos="fade-up">
        <span class="badge-pill mb-3" style="background:rgba(255,107,53,0.2);color:#FFB347;border:1px solid rgba(255,107,53,0.4);">🏋️ Peralatan Lengkap</span>
        <h1 class="display-5" style="font-weight:900;">Fasilitas Gym VOCAFIT</h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.8);max-width:600px;margin:1rem auto 0;font-size:1.05rem;">
            Dilengkapi peralatan modern berkelas internasional untuk mendukung setiap jenis latihan Anda
        </p>
    </div>
</section>

{{-- ZONE HIGHLIGHTS --}}
<section class="section-py">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-pill badge-accent-pill mb-3">🏟️ Area Latihan</span>
            <h2 class="section-title">4 Zona Latihan Lengkap</h2>
            <p class="section-sub">Setiap zona dirancang khusus untuk pengalaman latihan terbaik</p>
        </div>

        <div class="row g-4 mb-5">
            {{-- CARDIO ZONE --}}
            <div class="col-lg-6" data-aos="fade-right">
                <div class="overflow-hidden rounded-4 h-100" style="background:white;border:1px solid var(--border);transition:all 0.35s;" onmouseover="this.style.boxShadow='0 20px 60px rgba(21,101,192,0.15)';this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <div class="position-relative overflow-hidden" style="height:240px;">
                        <img src="{{ asset('images/cardio-zone.png') }}" alt="Cardio Zone VOCAFIT" class="w-100 h-100" style="object-fit:cover;">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,71,161,0.8),transparent);">
                            <div style="position:absolute;bottom:1rem;left:1rem;">
                                <span class="badge px-3 py-2" style="background:rgba(255,255,255,0.2);backdrop-filter:blur(8px);color:white;border-radius:50px;font-size:0.78rem;">🏃 Cardio Zone</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 style="font-weight:800;margin-bottom:0.5rem;">Cardio Zone</h4>
                        <p style="color:var(--muted);font-size:0.9rem;line-height:1.7;margin-bottom:1rem;">Zona kardiovaskular dengan 10 treadmill profesional, 8 sepeda statis, dan 4 elliptical trainer. Dilengkapi TV layar lebar dan sistem ventilasi terbaik.</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['Treadmill Pro (10 unit)','Sepeda Statis (8 unit)','Elliptical Trainer (4 unit)','Rowing Machine (2 unit)'] as $item)
                            <span class="badge" style="background:rgba(21,101,192,0.08);color:var(--primary);font-size:0.78rem;padding:6px 12px;">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- FREE WEIGHT --}}
            <div class="col-lg-6" data-aos="fade-left">
                <div class="overflow-hidden rounded-4 h-100" style="background:white;border:1px solid var(--border);transition:all 0.35s;" onmouseover="this.style.boxShadow='0 20px 60px rgba(255,107,53,0.15)';this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <div class="position-relative overflow-hidden" style="height:240px;">
                        <img src="{{ asset('images/free-weight.jpg') }}" alt="Free Weight Area VOCAFIT" class="w-100 h-100" style="object-fit:cover;">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(230,78,26,0.8),transparent);">
                            <div style="position:absolute;bottom:1rem;left:1rem;">
                                <span class="badge px-3 py-2" style="background:rgba(255,255,255,0.2);backdrop-filter:blur(8px);color:white;border-radius:50px;font-size:0.78rem;">💪 Free Weight</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 style="font-weight:800;margin-bottom:0.5rem;">Free Weight Area</h4>
                        <p style="color:var(--muted);font-size:0.9rem;line-height:1.7;margin-bottom:1rem;">Area latihan beban bebas dengan koleksi dumbell 2–50 kg, barbell set lengkap, EZ bar, dan power rack. Lantai matras anti-selip dan cermin penuh di seluruh dinding.</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['Dumbell 2–50 kg','Barbell + Plate','EZ Bar Set','Power Rack (3 unit)','Matras Yoga'] as $item)
                            <span class="badge" style="background:rgba(255,107,53,0.08);color:var(--accent);font-size:0.78rem;padding:6px 12px;">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- MACHINE STRENGTH --}}
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
                <div class="overflow-hidden rounded-4 h-100" style="background:white;border:1px solid var(--border);transition:all 0.35s;" onmouseover="this.style.boxShadow='0 20px 60px rgba(124,58,237,0.15)';this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <div class="position-relative overflow-hidden" style="height:240px;">
                        <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=800&q=80" alt="Machine Strength VOCAFIT" class="w-100 h-100" style="object-fit:cover;">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(88,28,135,0.8),transparent);">
                            <div style="position:absolute;bottom:1rem;left:1rem;">
                                <span class="badge px-3 py-2" style="background:rgba(255,255,255,0.2);backdrop-filter:blur(8px);color:white;border-radius:50px;font-size:0.78rem;">⚙️ Machine Strength</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 style="font-weight:800;margin-bottom:0.5rem;">Machine Strength</h4>
                        <p style="color:var(--muted);font-size:0.9rem;line-height:1.7;margin-bottom:1rem;">Peralatan mesin modern untuk isolasi otot yang aman dan terarah. Cocok untuk pemula hingga atlet berpengalaman. Semua mesin dikalibrasi rutin.</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['Leg Press','Lat Pulldown','Chest Press','Cable Machine','Seated Row','Leg Curl/Extension'] as $item)
                            <span class="badge" style="background:rgba(124,58,237,0.08);color:#7C3AED;font-size:0.78rem;padding:6px 12px;">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- BOXING AREA --}}
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                <div class="overflow-hidden rounded-4 h-100" style="background:white;border:1px solid var(--border);transition:all 0.35s;" onmouseover="this.style.boxShadow='0 20px 60px rgba(5,150,105,0.15)';this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <div class="position-relative overflow-hidden" style="height:240px;">
                        <img src="https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=800&q=80" alt="Boxing Area VOCAFIT" class="w-100 h-100" style="object-fit:cover;">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,90,60,0.8),transparent);">
                            <div style="position:absolute;bottom:1rem;left:1rem;">
                                <span class="badge px-3 py-2" style="background:rgba(255,255,255,0.2);backdrop-filter:blur(8px);color:white;border-radius:50px;font-size:0.78rem;">🥊 Boxing Area</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h4 style="font-weight:800;margin-bottom:0.5rem;">Boxing & Combat Area</h4>
                        <p style="color:var(--muted);font-size:0.9rem;line-height:1.7;margin-bottom:1rem;">Area khusus boxing dan martial arts dengan punching bag berat, speed bag, matras pertarungan tebal, dan cermin penuh. Sesi kelas boxing setiap Selasa & Kamis.</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['Heavy Bag (6 unit)','Speed Bag','Matras Combat','Sarung Tangan','Skip Rope'] as $item)
                            <span class="badge" style="background:rgba(5,150,105,0.08);color:#059669;font-size:0.78rem;padding:6px 12px;">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-4 mb-5">
            @php
            $total    = $equipments->count();
            $good     = $equipments->where('status','good')->count();
            $maint    = $equipments->where('status','maintenance')->count();
            $damaged  = $equipments->where('status','damaged')->count();
            @endphp
            @foreach([[$total,'Total Peralatan','bi-dumbbell','var(--primary)'],[$good,'Kondisi Prima','bi-check-circle-fill','#059669'],[$maint,'Perawatan','bi-tools','#D97706'],[$damaged,'Perlu Perhatian','bi-exclamation-triangle-fill','#DC2626']] as $s)
            <div class="col-6 col-md-3" data-aos="zoom-in">
                <div class="text-center p-4 rounded-4" style="background:white;border:1px solid var(--border);transition:all 0.3s;" onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.08)'" onmouseout="this.style.boxShadow=''">
                    <i class="{{ $s[2] }}" style="font-size:1.8rem;color:{{ $s[3] }};"></i>
                    <div style="font-size:2.2rem;font-weight:900;color:{{ $s[3] }};margin-top:8px;line-height:1;">{{ $s[0] }}</div>
                    <div style="font-size:0.82rem;color:var(--muted);margin-top:4px;">{{ $s[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- EQUIPMENT CATALOG --}}
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="badge-pill badge-accent-pill mb-3">📋 Inventaris</span>
            <h2 class="section-title">Katalog Peralatan Lengkap</h2>
            <p class="section-sub">Filter berdasarkan kategori untuk menemukan alat yang Anda cari</p>
        </div>

        {{-- FILTER BUTTONS --}}
        @if($categories->count() > 0)
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-4" data-aos="fade-up">
            <button class="btn btn-sm btn-primary-v cat-filter-btn px-4" data-cat="all" style="border-radius:50px;">Semua</button>
            @foreach($categories as $cat)
            <button class="btn btn-sm cat-filter-btn px-4" data-cat="{{ $cat }}" style="border:2px solid var(--border);border-radius:50px;color:var(--muted);font-weight:600;font-size:0.82rem;background:white;transition:all 0.2s;">{{ $cat }}</button>
            @endforeach
        </div>
        @endif

        {{-- EQUIPMENT GRID --}}
        @php
        $eqImages = [
            'treadmill' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400&q=80',
            'sepeda' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=400&q=80',
            'elliptical' => 'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?w=400&q=80',
            'rowing' => 'https://images.unsplash.com/photo-1533681904393-9ab6eee7e408?w=400&q=80',
            'boxing' => 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?w=400&q=80',
            'punching' => 'https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?w=400&q=80',
            'dumbbell' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=400&q=80',
            'barbell' => 'https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?w=400&q=80',
            'bench' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=400&q=80',
            'leg press' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=400&q=80',
            'cable' => asset('images/cable.jpg'),
            'default' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=400&q=80',
        ];
        @endphp

        <div class="row g-3" id="eqGrid">
            @foreach($equipments as $eq)
            @php
                $imgKey = 'default';
                $nameLower = strtolower($eq->name);
                foreach($eqImages as $key => $url) {
                    if(str_contains($nameLower, $key)) { $imgKey = $key; break; }
                }
                $img = $eqImages[$imgKey];
                $statusColor = $eq->status === 'good' ? '#059669' : ($eq->status === 'damaged' ? '#DC2626' : '#D97706');
                $statusBg = $eq->status === 'good' ? 'rgba(5,150,105,0.1)' : ($eq->status === 'damaged' ? 'rgba(220,38,38,0.1)' : 'rgba(217,119,6,0.1)');
            @endphp
            <div class="col-lg-3 col-md-4 col-6 eq-item" data-cat="{{ $eq->category }}" data-aos="fade-up">
                <div class="h-100 rounded-4 overflow-hidden" style="background:white;border:1px solid var(--border);transition:all 0.3s;" onmouseover="this.style.boxShadow='0 12px 40px rgba(0,0,0,0.1)';this.style.transform='translateY(-5px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <div class="position-relative" style="height:150px;overflow:hidden;">
                        <img src="{{ $img }}" alt="{{ $eq->name }}" class="w-100 h-100" style="object-fit:cover;transition:transform 0.4s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                        <div style="position:absolute;top:8px;right:8px;">
                            <span class="badge" style="background:{{ $statusBg }};color:{{ $statusColor }};font-size:0.7rem;">{{ $eq->status_label }}</span>
                        </div>
                    </div>
                    <div class="p-3">
                        <span class="badge-pill badge-primary-pill mb-1" style="font-size:0.68rem;">{{ $eq->category }}</span>
                        <h6 style="font-size:0.85rem;font-weight:700;margin:6px 0 4px;line-height:1.3;">{{ $eq->name }}</h6>
                        <div style="font-size:0.78rem;color:var(--muted);">
                            <i class="bi bi-stack me-1"></i>Tersedia: {{ $eq->quantity }} unit
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FASILITAS PENDUKUNG --}}
<section class="section-py" style="background:var(--bg-light)">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-pill badge-accent-pill mb-3">✨ Layanan</span>
            <h2 class="section-title">Fasilitas Pendukung</h2>
            <p class="section-sub">Lebih dari sekadar gym – pengalaman berlatih yang lengkap</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['bi-droplet-fill','#1565C0','Ruang Ganti & Loker','Ruang ganti pria & wanita terpisah dengan loker koin yang aman. Tersedia shower, cermin, dan hairdryer.'],
                ['bi-wifi','#059669','Free WiFi Kencang','Koneksi internet berkecepatan tinggi tersedia di seluruh area gym untuk semua member aktif.'],
                ['bi-people-fill','#7C3AED','Instruktur Profesional','Coached bersertifikat siap membantu teknik latihan yang benar dan program latihan personal.'],
                ['bi-camera-video-fill','#D97706','CCTV 24 Jam','Keamanan terjamin dengan 32 kamera CCTV yang memantau seluruh area gym non-stop.'],
                ['bi-thermometer-half','#DC2626','AC & Sirkulasi Udara','Sistem pendingin ruangan dan sirkulasi udara modern memastikan kenyamanan latihan optimal.'],
                ['bi-qr-code-scan','#FF6B35','Sistem Absensi Digital','Absensi masuk menggunakan QR Code unik. Riwayat kehadiran tersimpan otomatis di dashboard.'],
                ['bi-music-note-beamed','#059669','Sound System Premium','Musik energik tersedia di seluruh zona latihan untuk menjaga semangat dan motivasi berlatih.'],
                ['bi-geo-alt-fill','#1565C0','Lokasi Strategis','Tepat di Gedung K1 UNESA Ketintang – mudah dijangkau dari semua sudut kampus dan fasilitas parkir luas.'],
            ] as $i => $f)
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i%4)*80 }}">
                <div class="text-center p-4 h-100 rounded-4" style="background:white;border:1px solid var(--border);transition:all 0.3s;" onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.08)';this.style.transform='translateY(-4px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
                    <div class="mx-auto mb-3" style="width:56px;height:56px;border-radius:15px;background:{{ $f[1] }}15;display:flex;align-items:center;justify-content:center;">
                        <i class="{{ $f[0] }}" style="font-size:1.5rem;color:{{ $f[1] }};"></i>
                    </div>
                    <h5 style="font-weight:700;font-size:0.95rem;margin-bottom:0.5rem;">{{ $f[2] }}</h5>
                    <p style="font-size:0.83rem;color:var(--muted);line-height:1.65;margin:0;">{{ $f[3] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="section-py" style="background:var(--gradient);position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;background:url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1920&q=80') center/cover;opacity:0.07;"></div>
    <div class="container text-center text-white position-relative" data-aos="zoom-in">
        <h2 style="font-size:clamp(1.8rem,4vw,2.6rem);font-weight:900;margin-bottom:1rem;">Siap Merasakan Fasilitas VOCAFIT?</h2>
        <p style="color:rgba(255,255,255,0.8);max-width:500px;margin:0 auto 2rem;font-size:1rem;">Daftar sekarang dan dapatkan akses ke semua fasilitas gym premium dengan harga yang terjangkau.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('register') }}" class="btn-accent-v">
                <i class="bi bi-person-plus me-2"></i>Daftar Member
            </a>
            <a href="{{ route('membership') }}" class="btn" style="background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.3);border-radius:50px;padding:12px 32px;font-weight:700;backdrop-filter:blur(8px);">
                <i class="bi bi-card-list me-2"></i>Lihat Paket
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.cat-filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Reset all buttons
        document.querySelectorAll('.cat-filter-btn').forEach(b => {
            b.classList.remove('btn-primary-v');
            b.style.background = 'white';
            b.style.color = 'var(--muted)';
            b.style.borderColor = 'var(--border)';
        });
        // Activate clicked
        this.classList.add('btn-primary-v');
        this.style.background = '';
        this.style.color = '';
        this.style.borderColor = '';
        const cat = this.dataset.cat;
        document.querySelectorAll('.eq-item').forEach(el => {
            el.style.display = (cat === 'all' || el.dataset.cat === cat) ? '' : 'none';
        });
    });
});
</script>
@endpush
