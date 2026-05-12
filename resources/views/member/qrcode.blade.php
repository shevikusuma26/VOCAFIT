@extends('member.layouts.app')
@section('title', 'QR Code Saya')
@section('content')

<div class="page-header mb-4">
    <h1 style="font-size:1.4rem;font-weight:800;">QR Code Absensi</h1>
    <p style="color:var(--muted);font-size:0.88rem;margin:0;">Tunjukkan QR Code ini kepada petugas saat masuk gym</p>
</div>

@if(!$user->hasActiveMembership())
<div class="card-vocafit p-5 text-center">
    <i class="bi bi-qr-code" style="font-size:4rem;color:#D1D5DB;display:block;margin-bottom:1.5rem;"></i>
    <h4 style="font-weight:800;margin-bottom:0.5rem;">Membership Diperlukan</h4>
    <p style="color:var(--muted);font-size:0.9rem;margin-bottom:2rem;">QR Code hanya tersedia untuk member dengan membership aktif.</p>
    <a href="{{ route('member.membership') }}" class="btn" style="background:var(--gradient);color:white;border:none;border-radius:50px;padding:12px 32px;font-weight:700;">
        <i class="bi bi-credit-card me-2"></i>Beli Membership
    </a>
</div>
@else
<div class="row g-4 justify-content-center">
    <div class="col-lg-5">
        {{-- QR CODE CARD --}}
        <div class="card-vocafit p-4 text-center" id="qrCard">
            <div class="mb-3">
                <span class="badge px-3 py-2 rounded-pill" style="background:rgba(5,150,105,0.1);color:#059669;font-size:0.8rem;">
                    <i class="bi bi-check-circle me-1"></i>Membership Aktif
                </span>
            </div>
            <div class="d-inline-flex p-3 rounded-4 mb-3" style="background:white;border:3px solid rgba(21,101,192,0.1);box-shadow:0 4px 20px rgba(21,101,192,0.08);">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($user->qr_token) }}&bgcolor=ffffff&color=1565C0&margin=10&qzone=2"
                     width="220" height="220" alt="QR Code Absensi" style="border-radius:8px;" id="qrImage">
            </div>
            <div class="mb-3">
                <div style="font-size:1rem;font-weight:800;">{{ $user->name }}</div>
                <div style="font-size:0.82rem;color:var(--muted);">{{ $user->category_label }}</div>
            </div>
            @php $ms = $user->getActiveMembership(); @endphp
            @if($ms)
            <div class="p-3 rounded-3 mb-3" style="background:rgba(21,101,192,0.06);border:1px solid rgba(21,101,192,0.12);">
                <div style="font-size:0.78rem;color:var(--muted);">Berlaku hingga</div>
                <div style="font-weight:700;font-size:0.9rem;color:var(--primary);">{{ $ms->end_date->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
                <div style="font-size:0.78rem;color:var(--muted);">{{ $ms->daysRemaining() }} hari lagi</div>
            </div>
            @endif
            <div class="d-flex gap-2">
                <button onclick="printQR()" class="btn flex-fill btn-sm" style="border:1px solid var(--border);border-radius:50px;font-size:0.82rem;">
                    <i class="bi bi-printer me-1"></i>Cetak
                </button>
                <button onclick="fullscreenQR()" class="btn flex-fill btn-sm" style="background:var(--gradient);color:white;border:none;border-radius:50px;font-size:0.82rem;">
                    <i class="bi bi-fullscreen me-1"></i>Full Screen
                </button>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-vocafit p-4 mb-3">
            <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-question-circle me-2" style="color:var(--primary)"></i>Cara Penggunaan</h6>
            @foreach([
                ['bi-1-circle','Pergi ke Gym','Datang ke VOCAFIT di Gedung A5 Lt.1 UNESA'],
                ['bi-2-circle','Tampilkan QR','Buka halaman ini dan tunjukkan QR Code ke petugas'],
                ['bi-3-circle','Scan oleh Petugas','Petugas akan scan QR Code Anda dengan scanner'],
                ['bi-4-circle','Absensi Tercatat','Kehadiran langsung tersimpan di sistem secara otomatis'],
            ] as $step)
            <div class="d-flex gap-3 mb-3">
                <i class="{{ $step[0] }}" style="font-size:1.3rem;color:var(--primary);flex-shrink:0;margin-top:2px;"></i>
                <div>
                    <div style="font-weight:600;font-size:0.88rem;">{{ $step[1] }}</div>
                    <div style="font-size:0.8rem;color:var(--muted);">{{ $step[2] }}</div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="card-vocafit p-4">
            <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-shield-check me-2" style="color:#059669"></i>Token QR Anda</h6>
            <div class="p-3 rounded-3" style="background:#F8FAFF;border:1px solid var(--border);font-family:monospace;font-size:0.75rem;word-break:break-all;color:var(--muted);">
                {{ $user->qr_token }}
            </div>
            <p style="font-size:0.78rem;color:var(--muted);margin-top:8px;"><i class="bi bi-lock me-1"></i>Token ini bersifat unik dan rahasia. Jangan bagikan kepada siapapun.</p>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
function printQR() {
    const card = document.getElementById('qrCard').innerHTML;
    const w = window.open('', '_blank');
    w.document.write('<html><head><title>QR Code VOCAFIT</title></head><body style="display:flex;justify-content:center;padding:2rem">' + card + '</body></html>');
    w.document.close();
    w.print();
}
function fullscreenQR() {
    const img = document.getElementById('qrImage');
    const d = document.createElement('div');
    d.style = 'position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1rem';
    d.innerHTML = '<img src="' + img.src.replace('220x220','400x400') + '" style="border-radius:16px;max-width:90vmin"><button onclick="this.parentElement.remove()" style="background:white;border:none;border-radius:50px;padding:10px 28px;font-weight:700;cursor:pointer;margin-top:8px;font-size:1rem">✕ Tutup</button>';
    document.body.appendChild(d);
}
</script>
@endpush
@endsection
