<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'VOCAFIT - Fasilitas Kebugaran dan Sarana Akademik Kampus Vokasi UNESA Ketintang Surabaya.')">
    <title>@yield('title', 'VOCAFIT') – Gym Vokasi UNESA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <style>
        :root {
            --primary: #1565C0;
            --primary-light: #1E88E5;
            --primary-dark: #0D47A1;
            --accent: #FF6B35;
            --accent-light: #FF8C5A;
            --white: #FFFFFF;
            --dark: #0F172A;
            --text: #1E293B;
            --muted: #64748B;
            --border: #E2E8F0;
            --bg-light: #F8FAFF;
            --gradient: linear-gradient(135deg, #0D47A1 0%, #1565C0 40%, #1E88E5 100%);
            --gradient-accent: linear-gradient(135deg, #E64E1A 0%, #FF6B35 100%);
            --shadow: 0 4px 24px rgba(21,101,192,0.10);
            --shadow-lg: 0 16px 60px rgba(21,101,192,0.15);
            --radius: 16px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: var(--text); background: var(--white); overflow-x: hidden; }
        a { text-decoration: none; }
        .section-py { padding: 80px 0; }
        .section-title { font-size: clamp(1.75rem, 3vw, 2.25rem); font-weight: 800; color: var(--primary-dark); line-height: 1.2; }
        .section-sub { color: var(--muted); font-size: 1rem; margin-top: 0.5rem; }
        .badge-pill { display: inline-block; padding: 6px 18px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; letter-spacing: 0.5px; }
        .badge-accent-pill { background: rgba(255,107,53,0.12); color: var(--accent); }
        .badge-primary-pill { background: rgba(21,101,192,0.1); color: var(--primary); }
        .btn-primary-v { background: var(--gradient); color: white; border: none; border-radius: 50px; padding: 12px 32px; font-weight: 700; font-size: 0.92rem; transition: all 0.3s; box-shadow: 0 4px 20px rgba(21,101,192,0.3); display: inline-block; }
        .btn-primary-v:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(21,101,192,0.45); color: white; }
        .btn-accent-v { background: var(--gradient-accent); color: white; border: none; border-radius: 50px; padding: 12px 32px; font-weight: 700; font-size: 0.92rem; transition: all 0.3s; box-shadow: 0 4px 20px rgba(255,107,53,0.3); display: inline-block; }
        .btn-accent-v:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(255,107,53,0.45); color: white; }
        .btn-outline-v { background: transparent; color: var(--primary); border: 2px solid var(--primary); border-radius: 50px; padding: 10px 28px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s; display: inline-block; }
        .btn-outline-v:hover { background: var(--primary); color: white; }

        /* ── VOCAFIT LOGO ── */
        .vocafit-logo { display: inline-flex; align-items: center; text-decoration: none; }
        .logo-v-box { display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; background: var(--gradient); border-radius: 10px; margin-right: 10px; flex-shrink: 0; }
        .logo-v-box span { color: white; font-weight: 900; font-size: 1.1rem; line-height: 1; }
        .logo-wordmark { font-size: 1.4rem; font-weight: 900; letter-spacing: -0.5px; color: var(--primary-dark); }
        .logo-wordmark .accent { color: var(--accent); }

        /* ── NAVBAR ── */
        .navbar-vocafit { background: rgba(255,255,255,0.97); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(226,232,240,0.8); padding: 10px 0; position: fixed; top: 0; left: 0; right: 0; z-index: 1000; transition: all 0.3s; }
        .navbar-vocafit.scrolled { box-shadow: 0 4px 24px rgba(21,101,192,0.08); }
        .nav-link-v { color: var(--text) !important; font-weight: 500; font-size: 0.88rem; padding: 8px 12px !important; border-radius: 8px; transition: all 0.2s; }
        .nav-link-v:hover, .nav-link-v.active { color: var(--primary) !important; background: rgba(21,101,192,0.06); }
        .btn-login-nav { border: 2px solid var(--primary); color: var(--primary); border-radius: 50px; padding: 7px 22px; font-weight: 600; font-size: 0.85rem; background: transparent; transition: all 0.2s; display: inline-block; }
        .btn-login-nav:hover { background: var(--primary); color: white; }
        .btn-daftar-nav { background: var(--gradient-accent); color: white; border: none; border-radius: 50px; padding: 8px 22px; font-weight: 700; font-size: 0.85rem; transition: all 0.3s; box-shadow: 0 3px 12px rgba(255,107,53,0.3); display: inline-block; }
        .btn-daftar-nav:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(255,107,53,0.4); color: white; }

        /* ── FLASH ── */
        .flash-alert { position: fixed; top: 76px; right: 20px; z-index: 9999; min-width: 320px; border-radius: 14px; box-shadow: 0 8px 30px rgba(0,0,0,0.12); animation: slideInRight 0.4s ease; }
        @keyframes slideInRight { from { transform: translateX(120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        /* ── FOOTER ── */
        .footer-vocafit { background: #080F1E; color: rgba(255,255,255,0.7); padding: 64px 0 0; }
        .footer-logo .logo-wordmark { color: white; }
        .footer-logo .logo-wordmark .accent { color: var(--accent-light); }
        .footer-desc { color: rgba(255,255,255,0.5); font-size: 0.875rem; line-height: 1.85; margin-top: 1rem; }
        .footer-heading { color: white; font-weight: 700; font-size: 0.85rem; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.8px; }
        .footer-link { display: block; color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-bottom: 8px; transition: color 0.2s; }
        .footer-link:hover { color: var(--accent-light); }
        .footer-contact-item { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 14px; }
        .footer-contact-item .fi { width: 32px; height: 32px; border-radius: 8px; background: rgba(255,255,255,0.07); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .footer-contact-item .fi i { color: var(--accent-light); font-size: 0.9rem; }
        .footer-contact-item .ft { font-size: 0.83rem; color: rgba(255,255,255,0.55); line-height: 1.6; }
        .footer-contact-item .ft a { color: rgba(255,255,255,0.55); transition: color 0.2s; }
        .footer-contact-item .ft a:hover { color: var(--accent-light); }
        .social-btn { width: 38px; height: 38px; border-radius: 10px; background: rgba(255,255,255,0.07); display: inline-flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.55); font-size: 1rem; transition: all 0.3s; text-decoration: none; }
        .social-btn:hover { background: var(--accent); color: white; transform: translateY(-2px); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.07); padding: 20px 0; margin-top: 48px; }
        .footer-bottom p { color: rgba(255,255,255,0.3); font-size: 0.78rem; margin: 0; }

        /* ── JAM OPERASIONAL ── */
        .jam-row { display: flex; justify-content: space-between; font-size: 0.82rem; margin-bottom: 6px; }
        .jam-row .hari { color: rgba(255,255,255,0.5); }
        .jam-row .waktu { color: white; font-weight: 600; }
        .jam-row .tutup { color: var(--accent-light); font-weight: 600; }

        @media (max-width: 768px) { .section-py { padding: 50px 0; } }
    </style>
    @stack('styles')
</head>
<body>

{{-- Flash Alerts --}}
@if(session('success'))
<div class="flash-alert alert alert-success alert-dismissible d-flex align-items-center gap-2 px-4 py-3" role="alert">
    <i class="bi bi-check-circle-fill fs-5"></i>
    <div>{{ session('success') }}</div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="flash-alert alert alert-danger alert-dismissible d-flex align-items-center gap-2 px-4 py-3" role="alert">
    <i class="bi bi-exclamation-circle-fill fs-5"></i>
    <div>{{ session('error') }}</div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- NAVBAR --}}
<nav class="navbar navbar-vocafit navbar-expand-lg" id="navMain">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand py-0 d-flex align-items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="VOCAFIT" style="height:38px;">
            <span class="logo-wordmark">VOCA<span class="accent">FIT</span></span>
        </a>
        <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <i class="bi bi-list fs-3" style="color:var(--primary)"></i>
        </button>
        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav mx-auto gap-1">
                @foreach([
                    ['home','Beranda'],['about','Tentang'],['membership','Membership'],
                    ['fasilitas','Fasilitas'],['kelas','Kelas'],['update','Update'],['contact','Kontak'],
                ] as [$route, $label])
                <li class="nav-item">
                    <a class="nav-link nav-link-v {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
                </li>
                @endforeach
            </ul>
            <div class="d-flex gap-2 align-items-center mt-3 mt-lg-0">
                @auth
                    @php
                        $dashRoute = auth()->user()->hasRole('admin') ? route('admin.dashboard') : (auth()->user()->hasRole('coach') ? route('coach.dashboard') : route('member.dashboard'));
                    @endphp
                    <a href="{{ $dashRoute }}" class="btn-login-nav">
                        <i class="bi bi-grid me-1"></i>Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login-nav">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-daftar-nav">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main style="padding-top:70px;">
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="footer-vocafit">
    <div class="container">
        <div class="row g-5">
            <!-- Brand -->
            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="footer-logo d-inline-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="VOCAFIT" style="height:38px;">
                    <span class="logo-wordmark">VOCA<span class="accent">FIT</span></span>
                </a>
                <p class="footer-desc">
                    Fasilitas kebugaran resmi Kampus Vokasi Universitas Negeri Surabaya (UNESA). Mendukung gaya hidup sehat civitas akademika dengan sistem manajemen gym digital terintegrasi.
                </p>
                <div class="d-flex gap-2 mt-4">
                    <a href="https://instagram.com/vocafit_unesa" target="_blank" class="social-btn" title="Instagram @vocafit_unesa"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/6285385561496" target="_blank" class="social-btn" title="WhatsApp 085385561496"><i class="bi bi-whatsapp"></i></a>
                    <a href="mailto:[EMAIL_ADDRESS]" class="social-btn" title="Email VOCAFIT"><i class="bi bi-envelope-fill"></i></a>
                    <a href="https://www.youtube.com/@vokasiunesaofficial" class="social-btn" title="YouTube VOCAFIT"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <!-- Menu -->
            <div class="col-lg-2 col-6">
                <h6 class="footer-heading">Menu</h6>
                @foreach(['home'=>'Beranda','about'=>'Tentang Kami','membership'=>'Membership','fasilitas'=>'Fasilitas','kelas'=>'Jadwal Kelas','update'=>'Berita & Update','contact'=>'Kontak'] as $r => $l)
                <a href="{{ route($r) }}" class="footer-link">{{ $l }}</a>
                @endforeach
            </div>
            <!-- Jam -->
            <div class="col-lg-3 col-6">
                <h6 class="footer-heading">Jam Operasional</h6>
                <div class="jam-row"><span class="hari">Senin – Jumat</span><span class="waktu">05.30–21.00</span></div>
                <div class="jam-row"><span class="hari">Sabtu</span><span class="waktu">07.00–17.00</span></div>
                <div class="jam-row"><span class="hari">Minggu</span><span class="tutup">Tutup</span></div>
                <div class="jam-row mt-1"><span class="hari">Libur Nasional</span><span class="tutup">Tutup</span></div>
                <div class="mt-4">
                    <h6 class="footer-heading">Akun Member</h6>
                    <a href="{{ route('login') }}" class="footer-link">Masuk</a>
                    <a href="{{ route('register') }}" class="footer-link">Daftar Member</a>
                </div>
            </div>
            <!-- Kontak -->
            <div class="col-lg-3">
                <h6 class="footer-heading">Kontak & Lokasi</h6>
                <div class="footer-contact-item">
                    <div class="fi"><i class="bi bi-geo-alt-fill"></i></div>
                    <div class="ft">Gedung K1 Lantai 1 & 2, Kampus Vokasi UNESA Ketintang, Jl. Prof. Moch Yamin, Ketintang, Kec. Gayungan, Surabaya, Jawa Timur 60231</div>
                </div>
                <div class="footer-contact-item">
                    <div class="fi"><i class="bi bi-whatsapp"></i></div>
                    <div class="ft"><a href="https://wa.me/6285385561496" target="_blank">085385561496</a></div>
                </div>
                <div class="footer-contact-item">
                    <div class="fi"><i class="bi bi-envelope-fill"></i></div>
                    <div class="ft"><a href="mailto:vocafit.vokasi@unesa.ac.id">vocafit.vokasi@unesa.ac.id</a></div>
                </div>
                <div class="footer-contact-item">
                    <div class="fi"><i class="bi bi-instagram"></i></div>
                    <div class="ft"><a href="https://instagram.com/vocafit_unesa" target="_blank">@vocafit_unesa</a></div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom mt-5">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <p>© {{ date('Y') }} VOCAFIT – Gymnasium Kampus Vokasi UNESA Ketintang. All rights reserved.</p>
            <p>Made with <i class="bi bi-heart-fill" style="color:var(--accent-light)"></i> for UNESA</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic' });
    const nav = document.getElementById('navMain');
    window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 40));
    setTimeout(() => {
        document.querySelectorAll('.flash-alert').forEach(el => {
            try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch(e) {}
        });
    }, 6000);
</script>
@stack('scripts')
</body>
</html>
