<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Member') – VOCAFIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary:#1565C0; --primary-light:#1E88E5; --accent:#FF6B35; --sidebar-width:240px; --gradient-primary:linear-gradient(135deg,#1565C0,#1E88E5); --gradient-accent:linear-gradient(135deg,#FF6B35,#FF8C5A); }
        * { box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#F0F4FF; min-height:100vh; }
        .sidebar { position:fixed; top:0; left:0; width:var(--sidebar-width); height:100vh; background:var(--gradient-primary); z-index:1000; display:flex; flex-direction:column; overflow-y:auto; }
        .sidebar-brand { padding:1.5rem; border-bottom:1px solid rgba(255,255,255,0.12); }
        .brand-logo { font-size:1.5rem; font-weight:900; color:white; }
        .brand-logo span { color:#FFB347; }
        .brand-badge { font-size:0.7rem; color:rgba(255,255,255,0.5); text-transform:uppercase; letter-spacing:1px; }
        .sidebar-nav { padding:1rem 0; flex:1; }
        .sidebar-link { display:flex; align-items:center; gap:10px; padding:10px 1rem; color:rgba(255,255,255,0.7); text-decoration:none; font-size:0.88rem; font-weight:500; border-radius:10px; margin:2px 0.75rem; transition:all 0.2s; }
        .sidebar-link i { width:20px; text-align:center; }
        .sidebar-link:hover, .sidebar-link.active { background:rgba(255,255,255,0.15); color:white; }
        .sidebar-user { padding:1rem; border-top:1px solid rgba(255,255,255,0.12); }
        .main-content { margin-left:var(--sidebar-width); min-height:100vh; }
        .top-bar { background:white; padding:12px 1.5rem; border-bottom:1px solid #E2E8F0; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:100; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
        .page-content { padding:1.5rem; }
        .card-vocafit { background:white; border-radius:16px; border:1px solid #E2E8F0; box-shadow:0 2px 8px rgba(21,101,192,0.04); }
        @media (max-width:768px) { .sidebar { transform:translateX(-100%); } .sidebar.open { transform:translateX(0); } .main-content { margin-left:0; } }
    </style>
    @stack('styles')
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">VOCA<span>FIT</span></div>
        <div class="brand-badge">Member Portal</div>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('member.dashboard') }}" class="sidebar-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a href="{{ route('member.membership') }}" class="sidebar-link {{ request()->routeIs('member.membership') ? 'active' : '' }}"><i class="bi bi-credit-card-2-front"></i>Membership</a>
        <a href="{{ route('member.qrcode') }}" class="sidebar-link {{ request()->routeIs('member.qrcode') ? 'active' : '' }}"><i class="bi bi-qr-code"></i>QR Code Saya</a>
        <a href="{{ route('member.attendance') }}" class="sidebar-link {{ request()->routeIs('member.attendance') ? 'active' : '' }}"><i class="bi bi-calendar-check"></i>Absensi</a>
        <a href="{{ route('member.booking') }}" class="sidebar-link {{ request()->routeIs('member.booking') ? 'active' : '' }}"><i class="bi bi-calendar2-week"></i>Booking Kelas</a>
        <a href="{{ route('member.profile') }}" class="sidebar-link {{ request()->routeIs('member.profile') ? 'active' : '' }}"><i class="bi bi-person-circle"></i>Profil Saya</a>
        <div style="margin:0.75rem;border-top:1px solid rgba(255,255,255,0.1);padding-top:0.75rem;">
            <a href="{{ route('home') }}" class="sidebar-link" target="_blank"><i class="bi bi-house"></i>Beranda Web</a>
        </div>
    </nav>
    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:0.85rem;">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div style="font-size:0.82rem;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                <div style="font-size:0.72rem;color:rgba(255,255,255,0.5);">{{ auth()->user()->category_label }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button style="background:none;border:none;color:rgba(255,255,255,0.5);" title="Logout"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </div>
</aside>

<div class="main-content">
    <div class="top-bar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')" style="background:none;border:none;">
                <i class="bi bi-list fs-5" style="color:var(--primary)"></i>
            </button>
            <span style="font-size:0.9rem;font-weight:600;">@yield('title', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            @php $notifCount = auth()->user()->userNotifications()->where('is_read',false)->count(); @endphp
            <div class="position-relative me-1">
                <a href="{{ route('member.profile') }}" style="color:#64748B;"><i class="bi bi-bell fs-5"></i></a>
                @if($notifCount > 0)
                <span style="position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:var(--accent);border-radius:50%;font-size:0.6rem;color:white;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ $notifCount }}</span>
                @endif
            </div>
            <div style="font-size:0.82rem;font-weight:600;">{{ auth()->user()->name }}</div>
        </div>
    </div>

    @if(session('success'))
    <div class="mx-3 mt-3"><div class="alert alert-success alert-dismissible rounded-3" role="alert"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div></div>
    @endif
    @if(session('error'))
    <div class="mx-3 mt-3"><div class="alert alert-danger alert-dismissible rounded-3" role="alert"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div></div>
    @endif

    <div class="page-content">
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
