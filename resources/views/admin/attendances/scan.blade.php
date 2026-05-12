@extends('admin.layouts.app')
@section('title', 'Scan QR Code Absensi')
@section('content')
<div class="page-header">
    <h1 class="page-title">Scan QR Code</h1>
    <p class="page-subtitle">Scan QR Code member untuk mencatat kehadiran gym</p>
</div>

<div class="row g-3 justify-content-center">
    <div class="col-lg-6">
        <div class="card-vocafit p-4 text-center">
            <div id="scanResult" class="mb-4 d-none">
                <div class="p-4 rounded-4" id="resultBox"></div>
            </div>

            <div class="mb-3">
                <div id="cameraView" style="border-radius:16px;overflow:hidden;background:#000;max-width:480px;margin:0 auto;position:relative;">
                    <video id="qrVideo" style="width:100%;display:block;" autoplay playsinline></video>
                    <div id="scanOverlay" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;">
                        <div style="width:220px;height:220px;border:3px solid rgba(255,255,255,0.8);border-radius:16px;box-shadow:0 0 0 4000px rgba(0,0,0,0.3);animation:scanPulse 2s ease-in-out infinite;"></div>
                    </div>
                </div>
                <canvas id="qrCanvas" style="display:none;"></canvas>
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <button id="startBtn" onclick="startCamera()" class="btn btn-primary-vocafit rounded-pill">
                    <i class="bi bi-camera me-2"></i>Mulai Scan
                </button>
                <button id="stopBtn" onclick="stopCamera()" class="btn btn-outline-danger rounded-pill d-none">
                    <i class="bi bi-stop-circle me-2"></i>Hentikan
                </button>
            </div>

            <div class="mt-4 pt-4 border-top">
                <h6 class="fw-600 mb-3" style="font-weight:600;">Atau Input Manual</h6>
                <form id="manualForm" onsubmit="processManual(event)" class="d-flex gap-2">
                    <input type="text" id="manualToken" class="form-control rounded-3" placeholder="Masukkan QR token..." style="font-size:0.85rem;">
                    <button type="submit" class="btn btn-primary rounded-3 px-3" style="background:var(--gradient-primary);border:none;">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Recent Attendances -->
        <div class="card-vocafit p-4 mt-3">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Absensi Hari Ini</h6>
            <div id="recentList">
                @php $todayAtt = \App\Models\Attendance::whereDate('check_in_at', today())->with('user')->latest('check_in_at')->take(10)->get(); @endphp
                @forelse($todayAtt as $att)
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;">{{ $att->user->name ?? '-' }}</div>
                        <div style="font-size:0.75rem;color:#9CA3AF;">{{ $att->user->category_label ?? '-' }}</div>
                    </div>
                    <div style="font-size:0.85rem;font-weight:600;color:var(--primary);">{{ $att->check_in_at->format('H:i') }}</div>
                </div>
                @empty
                <p class="text-muted text-center py-2" style="font-size:0.85rem;">Belum ada absensi hari ini</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
@keyframes scanPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(0.98); }
}
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script>
let videoStream = null;
let scanInterval = null;

async function startCamera() {
    try {
        videoStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        const video = document.getElementById('qrVideo');
        video.srcObject = videoStream;
        await video.play();
        document.getElementById('startBtn').classList.add('d-none');
        document.getElementById('stopBtn').classList.remove('d-none');
        scanInterval = setInterval(scanFrame, 300);
    } catch(e) {
        showResult(false, 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.');
    }
}

function stopCamera() {
    if (videoStream) { videoStream.getTracks().forEach(t => t.stop()); videoStream = null; }
    if (scanInterval) { clearInterval(scanInterval); scanInterval = null; }
    document.getElementById('startBtn').classList.remove('d-none');
    document.getElementById('stopBtn').classList.add('d-none');
}

function scanFrame() {
    const video = document.getElementById('qrVideo');
    if (video.readyState !== video.HAVE_ENOUGH_DATA) return;
    const canvas = document.getElementById('qrCanvas');
    const ctx = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const code = jsQR(imageData.data, imageData.width, imageData.height);
    if (code) {
        stopCamera();
        processQr(code.data);
    }
}

function processManual(e) {
    e.preventDefault();
    const token = document.getElementById('manualToken').value.trim();
    if (!token) return;
    processQr(token);
}

async function processQr(token) {
    try {
        const resp = await fetch('{{ route("admin.attendance.qr") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ qr_token: token })
        });
        const data = await resp.json();
        showResult(data.success, data.message, data.user, data.already_checked);
        if (data.success && !data.already_checked) {
            // Reload after 3s
            setTimeout(() => location.reload(), 3000);
        }
    } catch(e) {
        showResult(false, 'Terjadi kesalahan koneksi. Coba lagi.');
    }
}

function showResult(success, message, user = null, already = false) {
    const box = document.getElementById('resultBox');
    const container = document.getElementById('scanResult');
    container.classList.remove('d-none');
    if (success && !already) {
        box.innerHTML = `
            <div style="color:#059669;font-size:3rem;"><i class="bi bi-check-circle-fill"></i></div>
            <h5 style="color:#059669;font-weight:700;margin:12px 0 4px;">Absensi Berhasil!</h5>
            <p style="color:#064E3B;margin:0;">${message}</p>
            ${user ? `<div style="margin-top:12px;font-size:0.85rem;color:#065F46;"><i class="bi bi-calendar3 me-1"></i>Masa berlaku: ${user.membership_end}</div>` : ''}
        `;
        box.style.background = 'rgba(5,150,105,0.1)';
        box.style.border = '1px solid rgba(5,150,105,0.3)';
    } else if (already) {
        box.innerHTML = `
            <div style="color:#D97706;font-size:2.5rem;"><i class="bi bi-info-circle-fill"></i></div>
            <h5 style="color:#D97706;font-weight:700;margin:12px 0 4px;">Sudah Absen</h5>
            <p style="color:#92400E;margin:0;">${message}</p>
        `;
        box.style.background = 'rgba(217,119,6,0.1)';
        box.style.border = '1px solid rgba(217,119,6,0.3)';
    } else {
        box.innerHTML = `
            <div style="color:#DC2626;font-size:2.5rem;"><i class="bi bi-x-circle-fill"></i></div>
            <h5 style="color:#DC2626;font-weight:700;margin:12px 0 4px;">Gagal</h5>
            <p style="color:#7F1D1D;margin:0;">${message}</p>
        `;
        box.style.background = 'rgba(220,38,38,0.1)';
        box.style.border = '1px solid rgba(220,38,38,0.3)';
    }
    setTimeout(() => container.classList.add('d-none'), 5000);
}
</script>
@endpush
