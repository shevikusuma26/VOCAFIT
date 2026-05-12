<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') – VOCAFIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <style>
        :root {
            --primary: #1565C0; --primary-light: #1E88E5; --primary-dark: #0D47A1;
            --accent: #FF6B35; --accent-light: #FF8C5A;
            --sidebar-width: 260px; --sidebar-bg: #0D47A1;
            --gradient-primary: linear-gradient(135deg, #1565C0, #1E88E5);
            --gradient-accent: linear-gradient(135deg, #FF6B35, #FF8C5A);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F0F4FF; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh; background: var(--sidebar-bg); overflow-y: auto; z-index: 1000; transition: transform 0.3s cubic-bezier(.4,0,.2,1); display: flex; flex-direction: column; }
        .sidebar-brand { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .brand-logo { font-size: 1.6rem; font-weight: 900; color: white; letter-spacing: -0.5px; }
        .brand-logo span { color: var(--accent-light); }
        .brand-subtitle { font-size: 0.7rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .nav-section-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35); padding: 1rem 1.25rem 0.5rem; font-weight: 600; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 10px 1.25rem; color: rgba(255,255,255,0.7); text-decoration: none; transition: all 0.2s; font-size: 0.88rem; font-weight: 500; position: relative; margin: 2px 0.75rem; border-radius: 10px; }
        .sidebar-link i { font-size: 1rem; width: 20px; text-align: center; }
        .sidebar-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-link.active { background: rgba(255,255,255,0.15); color: white; font-weight: 600; }
        .sidebar-link.active::before { content: ''; position: absolute; left: -0.75rem; top: 50%; transform: translateY(-50%); width: 4px; height: 70%; background: var(--accent-light); border-radius: 0 4px 4px 0; }
        .sidebar-user { padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .sidebar-user-avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--gradient-accent); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white; font-size: 0.9rem; }

        /* MAIN CONTENT */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }
        .top-bar { background: white; padding: 12px 1.5rem; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .page-content { padding: 1.5rem; flex: 1; }
        .page-header { margin-bottom: 1.5rem; }
        .page-title { font-size: 1.4rem; font-weight: 800; color: #1A1A2E; }
        .page-subtitle { color: #64748B; font-size: 0.85rem; margin-top: 2px; }

        /* CARDS */
        .card-vocafit { background: white; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 2px 8px rgba(21,101,192,0.04); }
        .stat-card { border-radius: 16px; padding: 1.25rem; color: white; position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; right: -20px; bottom: -20px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.1); }
        .stat-number { font-size: 1.8rem; font-weight: 900; line-height: 1; }
        .stat-label { font-size: 0.8rem; opacity: 0.85; margin-top: 6px; }
        .stat-icon { font-size: 1.5rem; opacity: 0.7; }

        /* BADGES */
        .badge-status-pending { background: rgba(217,119,6,0.12); color: #D97706; }
        .badge-status-active { background: rgba(5,150,105,0.12); color: #059669; }
        .badge-status-inactive { background: rgba(107,114,128,0.12); color: #6B7280; }
        .badge-status-verified { background: rgba(5,150,105,0.12); color: #059669; }
        .badge-status-rejected { background: rgba(220,38,38,0.12); color: #DC2626; }

        /* TABLE */
        .table-vocafit th { font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #64748B; border-bottom: 2px solid #E2E8F0; }
        .table-vocafit td { font-size: 0.875rem; vertical-align: middle; border-color: #F1F5F9; }

        /* NOTIFICATION */
        .notif-badge { position: absolute; top: -4px; right: -4px; width: 18px; height: 18px; background: var(--accent); border-radius: 50%; font-size: 0.65rem; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; }
        .notif-dropdown { position: absolute; right: 0; top: 100%; width: 340px; background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.12); border: 1px solid #E2E8F0; display: none; z-index: 200; max-height: 420px; overflow-y: auto; }
        .notif-dropdown.show { display: block; animation: fadeSlideDown 0.2s ease; }
        .notif-dropdown-header { padding: 14px 16px; border-bottom: 1px solid #E2E8F0; font-weight: 700; font-size: 0.9rem; }
        .notif-item { padding: 12px 16px; border-bottom: 1px solid #F8FAFC; display: flex; gap: 12px; align-items: start; text-decoration: none; color: inherit; transition: background 0.15s; }
        .notif-item:hover { background: #F8FAFC; }
        .notif-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }

        /* OVERLAY */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 999; backdrop-filter: blur(2px); }

        @keyframes fadeSlideDown { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar.open ~ .sidebar-overlay { display: block; }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR OVERLAY (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">VOCA<span>FIT</span></div>
        <div class="brand-subtitle">Admin Panel</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section-label">Member</div>
        <a href="{{ route('admin.members.index') }}" class="sidebar-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data Member
            @php $pending = \App\Models\User::role('member')->where('status','pending')->count(); @endphp
            @if($pending > 0)
            <span class="badge ms-auto" style="background:var(--accent);font-size:0.7rem;">{{ $pending }}</span>
            @endif
        </a>

        <div class="nav-section-label">Keuangan</div>
        <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card-2-front"></i> Pembayaran
            @php $pendingPay = \App\Models\Payment::where('status','pending')->count(); @endphp
            @if($pendingPay > 0)
            <span class="badge ms-auto" style="background:var(--accent);font-size:0.7rem;">{{ $pendingPay }}</span>
            @endif
        </a>
        <a href="{{ route('admin.membership.prices') }}" class="sidebar-link {{ request()->routeIs('admin.membership.*') ? 'active' : '' }}">
            <i class="bi bi-tag-fill"></i> Harga Membership
        </a>

        <div class="nav-section-label">Operasional</div>
        <a href="{{ route('admin.attendance.scan') }}" class="sidebar-link {{ request()->routeIs('admin.attendance.scan') ? 'active' : '' }}">
            <i class="bi bi-qr-code-scan"></i> Scan QR Code
        </a>
        <a href="{{ route('admin.attendance.index') }}" class="sidebar-link {{ request()->routeIs('admin.attendance.index') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Data Absensi
        </a>
        <a href="{{ route('admin.classes.index') }}" class="sidebar-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-week"></i> Jadwal Kelas
        </a>
        <a href="{{ route('admin.equipments.index') }}" class="sidebar-link {{ request()->routeIs('admin.equipments.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i> Fasilitas & Alat
        </a>

        <div class="nav-section-label">Konten</div>
        <a href="{{ route('admin.updates.index') }}" class="sidebar-link {{ request()->routeIs('admin.updates.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i> Update & Berita
        </a>

        <div class="nav-section-label">Lainnya</div>
        <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
            <i class="bi bi-house"></i> Lihat Website
        </a>
    </nav>

    <div class="sidebar-user">
        <div class="d-flex align-items-center gap-2">
            <div class="sidebar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="flex-grow-1 overflow-hidden">
                <div style="font-size:0.82rem;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                <div style="font-size:0.72rem;color:rgba(255,255,255,0.5);">Administrator</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.5);padding:4px;" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-lg-none" onclick="toggleSidebar()" style="background:none;border:none;">
                <i class="bi bi-list fs-5" style="color:var(--primary)"></i>
            </button>
            <div>
                <div style="font-size:0.9rem;font-weight:600;color:#1A1A2E;">@yield('title', 'Dashboard')</div>
                <div style="font-size:0.75rem;color:#9CA3AF;">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <!-- Notification Bell -->
            <div class="position-relative">
                <button class="btn btn-sm" style="background:none;border:none;color:#64748B;" onclick="toggleNotif()">
                    <i class="bi bi-bell fs-5"></i>
                    @php
                        $pendingMembers = \App\Models\User::role('member')->where('status','pending')->latest()->take(5)->get();
                        $pendingPayments = \App\Models\Payment::where('status','pending')->with('user')->latest()->take(5)->get();
                        $notifCount = $pendingMembers->count() + $pendingPayments->count();
                    @endphp
                    @if($notifCount > 0)
                    <span class="notif-badge">{{ $notifCount }}</span>
                    @endif
                </button>

                <!-- Notification Dropdown -->
                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-dropdown-header d-flex justify-content-between align-items-center">
                        <span>Notifikasi</span>
                        @if($notifCount > 0)
                        <span class="badge" style="background:var(--accent);font-size:0.7rem;">{{ $notifCount }} baru</span>
                        @endif
                    </div>
                    @if($pendingMembers->count() > 0)
                    <div style="padding:8px 16px 4px;font-size:0.7rem;font-weight:600;color:#9CA3AF;text-transform:uppercase;letter-spacing:1px;">Member Pending</div>
                    @foreach($pendingMembers as $pm)
                    <a href="{{ route('admin.members.show', $pm) }}" class="notif-item">
                        <div class="notif-icon" style="background:rgba(217,119,6,0.1);color:#D97706;"><i class="bi bi-person-plus"></i></div>
                        <div>
                            <div style="font-size:0.82rem;font-weight:600;">{{ $pm->name }}</div>
                            <div style="font-size:0.72rem;color:#9CA3AF;">{{ $pm->category_label }} • {{ $pm->created_at->diffForHumans() }}</div>
                        </div>
                    </a>
                    @endforeach
                    @endif
                    @if($pendingPayments->count() > 0)
                    <div style="padding:8px 16px 4px;font-size:0.7rem;font-weight:600;color:#9CA3AF;text-transform:uppercase;letter-spacing:1px;">Pembayaran Pending</div>
                    @foreach($pendingPayments as $pp)
                    <a href="{{ route('admin.payments.show', $pp) }}" class="notif-item">
                        <div class="notif-icon" style="background:rgba(21,101,192,0.1);color:var(--primary);"><i class="bi bi-credit-card"></i></div>
                        <div>
                            <div style="font-size:0.82rem;font-weight:600;">{{ $pp->user->name ?? '-' }}</div>
                            <div style="font-size:0.72rem;color:#9CA3AF;">{{ $pp->formatted_amount }} • {{ $pp->created_at->diffForHumans() }}</div>
                        </div>
                    </a>
                    @endforeach
                    @endif
                    @if($notifCount === 0)
                    <div class="text-center py-4 text-muted" style="font-size:0.85rem;">
                        <i class="bi bi-check-circle fs-3 d-block mb-2" style="color:#059669;"></i>
                        Tidak ada notifikasi baru
                    </div>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:0.85rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="d-none d-md-block">
                    <div style="font-size:0.82rem;font-weight:600;">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.72rem;color:#9CA3AF;">Admin</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
    <div class="mx-3 mt-3">
        <div class="alert alert-success alert-dismissible rounded-3 d-flex align-items-center gap-2" role="alert" style="animation: fadeSlideDown 0.3s ease;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="mx-3 mt-3">
        <div class="alert alert-danger alert-dismissible rounded-3 d-flex align-items-center gap-2" role="alert" style="animation: fadeSlideDown 0.3s ease;">
            <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    <!-- PAGE CONTENT -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
}
function toggleNotif() {
    const dd = document.getElementById('notifDropdown');
    dd.classList.toggle('show');
}
// Close notif when clicking outside
document.addEventListener('click', function(e) {
    const dd = document.getElementById('notifDropdown');
    if (dd && !e.target.closest('.position-relative')) {
        dd.classList.remove('show');
    }
});
// Auto-dismiss alerts after 5 seconds
document.querySelectorAll('.alert-dismissible').forEach(a => {
    setTimeout(() => { if(a) a.style.display = 'none'; }, 5000);
});
</script>
@stack('scripts')
</body>
</html>
