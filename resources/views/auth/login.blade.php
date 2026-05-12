<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk – VOCAFIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary:#1565C0; --accent:#FF6B35; --gradient:linear-gradient(135deg,#0D47A1,#1565C0,#1E88E5); --gradient-accent:linear-gradient(135deg,#E64E1A,#FF6B35); }
        * { box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; min-height:100vh; display:flex; margin:0; }
        .auth-left { flex:1; background:var(--gradient); position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:center; padding:3rem; }
        .auth-left::before { content:''; position:absolute; inset:0; background:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1200&q=80') center/cover; opacity:0.12; }
        .auth-left-content { position:relative; z-index:1; }
        .auth-decor { position:absolute; border-radius:50%; background:rgba(255,255,255,0.06); }
        .auth-decor-1 { width:400px;height:400px;top:-100px;right:-100px; }
        .auth-decor-2 { width:250px;height:250px;bottom:-80px;left:-80px; }
        .auth-right { width:480px; background:white; display:flex; flex-direction:column; justify-content:center; padding:3rem; overflow-y:auto; }
        .vocafit-logo { display:inline-flex; align-items:center; gap:0; text-decoration:none; }
        .logo-box { width:44px;height:44px;border-radius:12px;background:var(--gradient);display:flex;align-items:center;justify-content:center;margin-right:10px; }
        .logo-box span { color:white;font-weight:900;font-size:1.3rem; }
        .logo-text { font-size:1.6rem;font-weight:900;letter-spacing:-0.5px; }
        .form-control, .form-select { border:2px solid #E2E8F0;border-radius:12px;padding:12px 16px;font-size:0.9rem;transition:all 0.2s;width:100%; }
        .form-control:focus, .form-select:focus { border-color:var(--primary);box-shadow:0 0 0 3px rgba(21,101,192,0.08);outline:none; }
        .form-label { font-weight:600;font-size:0.85rem;color:#374151;margin-bottom:6px;display:block; }
        .btn-masuk { background:var(--gradient);border:none;border-radius:50px;padding:14px;font-weight:700;font-size:0.95rem;color:white;width:100%;cursor:pointer;transition:all 0.3s;box-shadow:0 4px 16px rgba(21,101,192,0.3); }
        .btn-masuk:hover { transform:translateY(-2px);box-shadow:0 8px 24px rgba(21,101,192,0.4); }
        .input-wrap { position:relative; }
        .input-icon { position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#9CA3AF;font-size:0.95rem;pointer-events:none; }
        .input-wrap input { padding-left:42px; }
        .toggle-pw { position:absolute;right:14px;top:50%;transform:translateY(-50%);border:none;background:none;color:#9CA3AF;cursor:pointer;font-size:0.95rem; }
        @media (max-width:768px) { .auth-left { display:none; } .auth-right { width:100%;padding:2rem 1.5rem; } }
    </style>
</head>
<body>

{{-- LEFT PANEL --}}
<div class="auth-left d-none d-lg-flex">
    <div class="auth-decor auth-decor-1"></div>
    <div class="auth-decor auth-decor-2"></div>
    <div class="auth-left-content">
        <a href="{{ route('home') }}" class="vocafit-logo mb-4">
            <div class="logo-box"><span>V</span></div>
            <span class="logo-text" style="color:white;">VOCA<span style="color:#FFB347;">FIT</span></span>
        </a>
        <h2 style="font-size:2rem;font-weight:900;color:white;line-height:1.2;margin-bottom:1rem;">Selamat Datang<br>Kembali! 💪</h2>
        <p style="color:rgba(255,255,255,0.75);font-size:0.95rem;line-height:1.7;margin-bottom:2rem;">
            Masuk ke dashboard Anda untuk mengakses QR code absensi, riwayat latihan, booking kelas, dan semua fitur VOCAFIT lainnya.
        </p>
        <div class="d-flex flex-column gap-3">
            @foreach(['Absensi QR Code otomatis','Booking kelas senam & boxing','Monitor membership & pembayaran','Notifikasi reminder aktif'] as $f)
            <div class="d-flex align-items-center gap-3">
                <div style="width:32px;height:32px;border-radius:9px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-check-lg text-white" style="font-size:0.85rem;"></i>
                </div>
                <span style="color:rgba(255,255,255,0.85);font-size:0.9rem;">{{ $f }}</span>
            </div>
            @endforeach
        </div>
        <div class="mt-4 p-4 rounded-4" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.15);">
            <div style="font-size:0.8rem;color:rgba(255,255,255,0.6);">📞 Butuh bantuan?</div>
            <div style="color:white;font-weight:600;font-size:0.9rem;margin-top:4px;">WhatsApp: 085385561496</div>
        </div>
    </div>
</div>

{{-- RIGHT PANEL --}}
<div class="auth-right">
    <div class="mb-4 d-lg-none">
        <a href="{{ route('home') }}" class="vocafit-logo">
            <div class="logo-box"><span>V</span></div>
            <span class="logo-text" style="color:var(--primary);">VOCA<span style="color:var(--accent);">FIT</span></span>
        </a>
    </div>

    <h3 style="font-weight:800;margin-bottom:4px;">Masuk Akun</h3>
    <p style="color:#9CA3AF;font-size:0.88rem;margin-bottom:2rem;">Masukkan email dan password Anda</p>

    @if($errors->any())
    <div class="alert" style="background:rgba(220,38,38,0.08);border:1px solid rgba(220,38,38,0.2);border-radius:12px;color:#991B1B;padding:12px 16px;margin-bottom:1.5rem;font-size:0.85rem;">
        <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
    </div>
    @endif
    @if(session('success'))
    <div class="alert" style="background:rgba(5,150,105,0.08);border:1px solid rgba(5,150,105,0.2);border-radius:12px;color:#065F46;padding:12px 16px;margin-bottom:1.5rem;font-size:0.85rem;">
        <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="email@example.com" required autofocus>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" id="pwInput" class="form-control" placeholder="••••••••" required>
                <button type="button" class="toggle-pw" onclick="togglePw()"><i class="bi bi-eye" id="eyeIco"></i></button>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="rememberMe">
                <label class="form-check-label" for="rememberMe" style="font-size:0.85rem;color:#64748B;">Ingat saya</label>
            </div>
        </div>
        <button type="submit" class="btn-masuk mb-4"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
    </form>

    <div class="text-center">
        <p style="font-size:0.9rem;color:#64748B;margin-bottom:0.5rem;">
            Belum punya akun? <a href="{{ route('register') }}" style="color:var(--primary);font-weight:700;">Daftar Sekarang</a>
        </p>
        <a href="{{ route('home') }}" style="font-size:0.83rem;color:#9CA3AF;text-decoration:none;">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
        </a>
    </div>
</div>

<script>
function togglePw() {
    const i = document.getElementById('pwInput');
    const e = document.getElementById('eyeIco');
    i.type = i.type === 'password' ? 'text' : 'password';
    e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>
