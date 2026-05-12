@extends('member.layouts.app')
@section('title', 'Absensi Saya')
@section('content')

<div class="mb-4 d-flex justify-content-between align-items-start">
    <div><h1 style="font-size:1.4rem;font-weight:800;">Riwayat Absensi</h1><p style="color:#64748B;font-size:0.88rem;margin:0;">Pantau kehadiran gym Anda</p></div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    @foreach([
        [$stats['total'],'Total Kehadiran','bi-activity','linear-gradient(135deg,#1565C0,#1E88E5)'],
        [$stats['monthly'],'Bulan Ini','bi-calendar-check','linear-gradient(135deg,#059669,#10B981)'],
        [$stats['weekly'],'Minggu Ini','bi-calendar-week','linear-gradient(135deg,#7C3AED,#8B5CF6)'],
        [$stats['avg_per_week'],'Rata-rata/Minggu','bi-graph-up','linear-gradient(135deg,#FF6B35,#FF8C5A)'],
    ] as $s)
    <div class="col-6 col-md-3">
        <div class="rounded-4 p-3 text-white text-center" style="background:{{ $s[3] }};">
            <i class="bi {{ $s[2] }}" style="font-size:1.5rem;opacity:0.8;"></i>
            <div style="font-size:1.8rem;font-weight:900;line-height:1;margin-top:6px;">{{ $s[0] }}</div>
            <div style="font-size:0.75rem;opacity:0.8;margin-top:4px;">{{ $s[1] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Attendance History --}}
<div class="card-vocafit">
    <div class="p-4 border-bottom"><h6 style="font-weight:700;margin:0;"><i class="bi bi-list-check me-2" style="color:var(--primary);"></i>Riwayat Lengkap</h6></div>
    @if($attendances->count() === 0)
    <div class="p-5 text-center">
        <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#CBD5E1;"></i>
        <p class="mt-3 mb-0" style="color:#94A3B8;font-size:0.88rem;">Belum ada riwayat absensi.<br>Masuk ke gym dan scan QR Code Anda!</p>
        <a href="{{ route('member.qrcode') }}" class="btn btn-sm rounded-pill mt-3" style="background:var(--gradient);color:white;border:none;">
            <i class="bi bi-qr-code me-1"></i>QR Code Saya
        </a>
    </div>
    @else
    <div class="table-responsive">
        <table class="table mb-0" style="font-size:0.85rem;">
            <thead style="background:#F8FAFF;">
                <tr>
                    <th class="px-4 py-3" style="font-weight:600;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;color:#64748B;border-bottom:2px solid #E2E8F0;">#</th>
                    <th class="py-3" style="font-weight:600;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;color:#64748B;border-bottom:2px solid #E2E8F0;">Tanggal & Waktu</th>
                    <th class="py-3" style="font-weight:600;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;color:#64748B;border-bottom:2px solid #E2E8F0;">Hari</th>
                    <th class="py-3" style="font-weight:600;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;color:#64748B;border-bottom:2px solid #E2E8F0;">Tipe</th>
                    <th class="py-3" style="font-weight:600;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.5px;color:#64748B;border-bottom:2px solid #E2E8F0;">Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $i => $att)
                <tr style="border-bottom:1px solid #F1F5F9;">
                    <td class="px-4 py-3" style="color:#94A3B8;font-size:0.78rem;">{{ $attendances->firstItem() + $i }}</td>
                    <td class="py-3">
                        <div style="font-weight:700;">{{ $att->check_in_at->locale('id')->isoFormat('D MMM Y') }}</div>
                        <div style="font-size:0.78rem;color:#64748B;">{{ $att->check_in_at->format('H:i') }} WIB</div>
                    </td>
                    <td class="py-3" style="color:#64748B;">{{ $att->check_in_at->locale('id')->isoFormat('dddd') }}</td>
                    <td class="py-3">
                        <span class="badge rounded-pill" style="background:rgba(21,101,192,0.1);color:var(--primary);font-size:0.75rem;">{{ ucfirst($att->type) }}</span>
                    </td>
                    <td class="py-3" style="color:#94A3B8;font-size:0.8rem;">{{ ucfirst(str_replace('_',' ',$att->recorded_by ?? 'manual')) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($attendances->hasPages())
    <div class="p-3 border-top">{{ $attendances->links() }}</div>
    @endif
    @endif
</div>
@endsection
