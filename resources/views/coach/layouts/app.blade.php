<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Coach') – VOCAFIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary:#1565C0; --primary-light:#1E88E5; --accent:#FF6B35; --sidebar-width:240px; --gradient:linear-gradient(135deg,#0D47A1,#1565C0,#1E88E5); --gradient-accent:linear-gradient(135deg,#E64E1A,#FF6B35); --border:#E2E8F0; --muted:#64748B; }
        * { box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#F0F4FF; min-height:100vh; }
        .sidebar { position:fixed; top:0; left:0; width:var(--sidebar-width); height:100vh; background:linear-gradient(180deg,#059669 0%,#065F46 100%); z-index:1000; display:flex; flex-direction:column; overflow-y:auto; }
        .sidebar-brand { padding:1.5rem; border-bottom:1px solid rgba(255,255,255,0.12); }
        .brand-logo { font-size:1.5rem; font-weight:900; color:white; }
        .brand-logo span { color:#6EE7B7; }
        .brand-badge { font-size:0.7rem; color:rgba(255,255,255,0.5); text-transform:uppercase; letter-spacing:1px; }
        .sidebar-nav { padding:1rem 0; flex:1; }
        .sidebar-link { display:flex; align-items:center; gap:10px; padding:10px 1rem; color:rgba(255,255,255,0.7); text-decoration:none; font-size:0.88rem; font-weight:500; border-radius:10px; margin:2px 0.75rem; transition:all 0.2s; }
        .sidebar-link i { width:20px; text-align:center; }
        .sidebar-link:hover, .sidebar-link.active { background:rgba(255,255,255,0.15); color:white; }
        .sidebar-user { padding:1rem; border-top:1px solid rgba(255,255,255,0.12); }
        .main-content { margin-left:var(--sidebar-width); min-height:100vh; }
        .top-bar { background:white; padding:12px 1.5rem; border-bottom:1px solid #E2E8F0; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:100; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
        .page-content { padding:1.5rem; }
        .card-vocafit { background:white; border-radius:16px; border:1px solid var(--border); box-shadow:0 2px 8px rgba(5,150,105,0.04); }
        .badge-status-active { background:rgba(5,150,105,0.1);color:#059669;border:none; }
        .badge-status-inactive { background:rgba(107,114,128,0.1);color:#6B7280;border:none; }
        .badge-status-pending { background:rgba(217,119,6,0.1);color:#D97706;border:none; }
        .badge-status-rejected { background:rgba(220,38,38,0.1);color:#DC2626;border:none; }
        @media (max-width:768px) { .sidebar { transform:translateX(-100%); } .sidebar.open { transform:translateX(0); } .main-content { margin-left:0; } }
    </style>
    @stack('styles')
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}" style="text-decoration:none;">
            <div class="brand-logo">VOCA<span>FIT</span></div>
        </a>
        <div class="brand-badge">Coach Panel</div>
    </div>
    <nav class="sidebar-nav">
        <a href="{{ route('coach.dashboard') }}" class="sidebar-link {{ request()->routeIs('coach.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a href="{{ route('coach.classes.index') }}" class="sidebar-link {{ request()->routeIs('coach.classes.*') ? 'active' : '' }}"><i class="bi bi-calendar-week"></i>Jadwal Kelas</a>
    </nav>
    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:0.85rem;">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div style="font-size:0.82rem;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                <div style="font-size:0.72rem;color:rgba(255,255,255,0.5);">Coach</div>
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
                <i class="bi bi-list fs-5" style="color:#059669"></i>
            </button>
            <span style="font-size:0.9rem;font-weight:600;color:#374151;">@yield('title', 'Dashboard')</span>
        </div>
        <div style="font-size:0.82rem;font-weight:600;">{{ auth()->user()->name }}</div>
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
