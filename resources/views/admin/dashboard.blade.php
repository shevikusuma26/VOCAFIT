@extends('admin.layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
.stat-card-1 { background: var(--gradient-primary); }
.stat-card-2 { background: linear-gradient(135deg, #059669, #10B981); }
.stat-card-3 { background: linear-gradient(135deg, #D97706, #F59E0B); }
.stat-card-4 { background: var(--gradient-accent); }
.stat-card-5 { background: linear-gradient(135deg, #7C3AED, #8B5CF6); }
.stat-card-6 { background: linear-gradient(135deg, #DC2626, #EF4444); }
.stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: default; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
</style>
@endpush

@section('content')
<!-- Stats Grid -->
<div class="row g-3 mb-4">
    @foreach([
        ['Total Member', $stats['total_members'], 'bi-people-fill', 'stat-card-1', 'Pengguna terdaftar'],
        ['Member Aktif', $stats['active_members'], 'bi-person-check-fill', 'stat-card-2', 'Membership aktif'],
        ['Pending Verif.', $stats['pending_members'], 'bi-hourglass-split', 'stat-card-3', 'Menunggu verifikasi'],
        ['Pendapatan Bulan Ini', 'Rp '.number_format($stats['monthly_revenue'],0,',','.'), 'bi-cash-coin', 'stat-card-4', 'Pembayaran terverifikasi'],
        ['Hadir Hari Ini', $stats['today_attendance'], 'bi-qr-code', 'stat-card-5', 'Kunjungan gym hari ini'],
        ['Pembayaran Pending', $stats['pending_payments'], 'bi-credit-card', 'stat-card-6', 'Perlu diverifikasi'],
    ] as $stat)
    <div class="col-lg-2 col-md-4 col-6">
        <div class="stat-card {{ $stat[3] }} p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <i class="{{ $stat[2] }} stat-icon"></i>
            </div>
            <div class="stat-number">{{ $stat[1] }}</div>
            <div class="stat-label">{{ $stat[0] }}</div>
            <div style="font-size:0.7rem;opacity:0.65;margin-top:2px;">{{ $stat[4] }}</div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card-vocafit p-4">
            <h6 class="fw-700 mb-3" style="font-weight:700;">📊 Kunjungan Gym – 7 Hari Terakhir</h6>
            <canvas id="attendanceChart" height="100"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-vocafit p-4">
            <h6 class="fw-700 mb-3" style="font-weight:700;">💰 Pendapatan 6 Bulan</h6>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-vocafit p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0" style="font-weight:700;">⏳ Member Menunggu Verifikasi</h6>
                <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            @forelse($recentMembers as $member)
            <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                <div style="width:38px;height:38px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:0.85rem;flex-shrink:0;">
                    {{ strtoupper(substr($member->name,0,1)) }}
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div style="font-size:0.85rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $member->name }}</div>
                    <div style="font-size:0.75rem;color:#9CA3AF;">{{ $member->category_label }}</div>
                </div>
                <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm" style="background:var(--gradient-primary);border:none;color:white;border-radius:8px;padding:4px 12px;font-size:0.78rem;">
                    Verifikasi
                </a>
            </div>
            @empty
            <div class="text-center py-3 text-muted">
                <i class="bi bi-check-all fs-3 d-block mb-1" style="color:#059669"></i>
                Semua akun sudah terverifikasi
            </div>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-vocafit p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0" style="font-weight:700;">💳 Pembayaran Terbaru</h6>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
            </div>
            @forelse($recentPayments as $payment)
            <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                <div>
                    <div style="font-size:0.85rem;font-weight:600;">{{ $payment->user->name ?? '-' }}</div>
                    <div style="font-size:0.75rem;color:#9CA3AF;">{{ $payment->membershipPrice->category_label ?? '-' }}</div>
                </div>
                <div class="ms-auto text-end">
                    <div style="font-size:0.85rem;font-weight:700;color:var(--primary)">{{ $payment->formatted_amount }}</div>
                    @php $statusColors = ['pending'=>'badge-status-pending','verified'=>'badge-status-verified','rejected'=>'badge-status-rejected']; @endphp
                    <span class="badge {{ $statusColors[$payment->status] ?? '' }}" style="font-size:0.7rem;">{{ $payment->status_label }}</span>
                </div>
            </div>
            @empty
            <div class="text-center py-3 text-muted">Belum ada pembayaran</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const attendanceData = @json($attendanceChart);
const revenueData = @json($revenueChart);

// Attendance Chart
new Chart(document.getElementById('attendanceChart'), {
    type: 'bar',
    data: {
        labels: attendanceData.map(d => d.date),
        datasets: [{
            label: 'Kunjungan',
            data: attendanceData.map(d => d.count),
            backgroundColor: 'rgba(21,101,192,0.15)',
            borderColor: '#1565C0',
            borderWidth: 2,
            borderRadius: 8,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        }
    }
});

// Revenue Chart
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: revenueData.map(d => d.month),
        datasets: [{
            label: 'Pendapatan',
            data: revenueData.map(d => d.amount),
            borderColor: '#FF6B35',
            backgroundColor: 'rgba(255,107,53,0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#FF6B35',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { callback: v => 'Rp'+v.toLocaleString('id-ID') } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
