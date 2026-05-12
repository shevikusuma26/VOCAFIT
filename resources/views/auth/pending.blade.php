<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Verifikasi – VOCAFIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0D47A1 0%, #1565C0 40%, #1E88E5 100%); padding: 1rem; position: relative; overflow: hidden; }
        body::before { content: ''; position: absolute; width: 600px; height: 600px; background: rgba(255,107,53,0.08); border-radius: 50%; top: -200px; right: -200px; }
        body::after { content: ''; position: absolute; width: 400px; height: 400px; background: rgba(255,255,255,0.04); border-radius: 50%; bottom: -100px; left: -100px; }
        .pending-card { background: white; border-radius: 24px; padding: 3rem 2.5rem; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.15); position: relative; z-index: 1; }
        .pending-icon { width: 100px; height: 100px; margin: 0 auto 1.5rem; border-radius: 50%; background: linear-gradient(135deg, rgba(217,119,6,0.1), rgba(245,158,11,0.15)); display: flex; align-items: center; justify-content: center; animation: pulse 2s ease-in-out infinite; }
        .pending-icon i { font-size: 2.5rem; color: #D97706; }
        @keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        .pending-title { font-size: 1.5rem; font-weight: 800; color: #1A1A2E; margin-bottom: 0.75rem; }
        .pending-text { color: #64748B; font-size: 0.9rem; line-height: 1.7; margin-bottom: 1.5rem; }
        .status-timeline { text-align: left; padding: 0; list-style: none; margin: 1.5rem 0; }
        .status-timeline li { display: flex; gap: 12px; padding: 10px 0; position: relative; }
        .status-timeline li:not(:last-child)::after { content: ''; position: absolute; left: 15px; top: 42px; bottom: -2px; width: 2px; background: #E2E8F0; }
        .timeline-dot { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.85rem; }
        .timeline-dot.done { background: rgba(5,150,105,0.12); color: #059669; }
        .timeline-dot.current { background: rgba(217,119,6,0.12); color: #D97706; animation: pulse 2s ease-in-out infinite; }
        .timeline-dot.waiting { background: #F1F5F9; color: #CBD5E1; }
        .timeline-label { font-size: 0.85rem; font-weight: 600; color: #1A1A2E; }
        .timeline-desc { font-size: 0.75rem; color: #9CA3AF; margin-top: 2px; }
        .brand-text { font-size: 1.2rem; font-weight: 900; color: #1565C0; letter-spacing: -0.5px; margin-bottom: 0.5rem; }
        .brand-text span { color: #FF6B35; }
    </style>
</head>
<body>
    <div class="pending-card">
        <div class="brand-text">VOCA<span>FIT</span></div>
        <div class="pending-icon">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <h1 class="pending-title">Menunggu Verifikasi Admin</h1>
        <p class="pending-text">
            Terima kasih telah mendaftar di VOCAFIT! Akun Anda sedang dalam proses verifikasi oleh admin. Anda akan dapat login setelah akun diverifikasi.
        </p>

        <ul class="status-timeline">
            <li>
                <div class="timeline-dot done"><i class="bi bi-check-lg"></i></div>
                <div>
                    <div class="timeline-label">Pendaftaran Berhasil</div>
                    <div class="timeline-desc">Data Anda telah tersimpan di sistem</div>
                </div>
            </li>
            <li>
                <div class="timeline-dot current"><i class="bi bi-clock"></i></div>
                <div>
                    <div class="timeline-label">Menunggu Verifikasi Admin</div>
                    <div class="timeline-desc">Admin sedang memeriksa data Anda</div>
                </div>
            </li>
            <li>
                <div class="timeline-dot waiting"><i class="bi bi-lock"></i></div>
                <div>
                    <div class="timeline-label">Akun Aktif</div>
                    <div class="timeline-desc">Anda dapat login & membeli membership</div>
                </div>
            </li>
        </ul>

        @if(session('rejection_note'))
        <div class="alert alert-danger rounded-3 text-start" style="font-size:0.85rem;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Alasan Penolakan:</strong><br>
            {{ session('rejection_note') }}
        </div>
        @endif

        <div class="d-flex gap-2 justify-content-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4" style="font-size:0.85rem;">
                <i class="bi bi-house me-1"></i>Beranda
            </a>
            <a href="{{ route('login') }}" class="btn rounded-pill px-4" style="background:linear-gradient(135deg,#1565C0,#1E88E5);color:white;border:none;font-size:0.85rem;">
                <i class="bi bi-arrow-clockwise me-1"></i>Coba Login Lagi
            </a>
        </div>

        <p style="font-size:0.75rem;color:#9CA3AF;margin-top:1.5rem;">
            Proses verifikasi biasanya memakan waktu 1x24 jam kerja.<br>
            Hubungi admin jika ada pertanyaan.
        </p>
    </div>
</body>
</html>
