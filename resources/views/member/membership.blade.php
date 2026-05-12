@extends('member.layouts.app')
@section('title', 'Membership Saya')
@section('content')

<div class="mb-4"><h1 style="font-size:1.4rem;font-weight:800;">Membership Saya</h1><p style="color:#64748B;font-size:0.88rem;margin:0;">Kelola paket membership dan pembayaran Anda</p></div>

@php $activeMember = $user->getActiveMembership(); @endphp

{{-- Active membership banner --}}
@if($activeMember)
<div class="rounded-4 p-4 mb-4 text-white position-relative overflow-hidden" style="background:linear-gradient(135deg,#059669 0%,#10B981 100%);">
    <div style="position:absolute;right:-20px;top:-20px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
    <div class="row align-items-center">
        <div class="col">
            <div style="font-size:0.78rem;opacity:0.8;text-transform:uppercase;letter-spacing:1px;">Status Membership</div>
            <h4 style="font-weight:900;margin:4px 0;">✅ Membership Aktif</h4>
            <div style="font-size:0.88rem;opacity:0.85;">Berlaku hingga: <strong>{{ $activeMember->end_date->locale('id')->isoFormat('D MMMM Y') }}</strong></div>
            <div style="font-size:0.82rem;opacity:0.75;margin-top:4px;">Sisa <strong>{{ $activeMember->daysRemaining() }} hari</strong> · {{ $user->category_label }}</div>
        </div>
        <div class="col-auto">
            <div style="width:70px;height:70px;border-radius:50%;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-shield-check-fill" style="font-size:2rem;"></i>
            </div>
        </div>
    </div>
    @if($activeMember->daysRemaining() <= 7)
    <div class="mt-3 p-2 rounded-3" style="background:rgba(255,255,255,0.15);font-size:0.82rem;">
        ⚠️ Membership Anda akan berakhir dalam {{ $activeMember->daysRemaining() }} hari. Segera perpanjang!
    </div>
    @endif
</div>
@else
<div class="rounded-4 p-4 mb-4" style="background:rgba(255,107,53,0.08);border:1px dashed rgba(255,107,53,0.4);">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-credit-card" style="font-size:2rem;color:var(--accent);"></i>
        <div>
            <h6 style="font-weight:800;color:#92400E;margin-bottom:4px;">Belum Ada Membership Aktif</h6>
            <p style="font-size:0.85rem;color:#78350F;margin:0;">Beli membership untuk mendapatkan akses QR Code dan booking kelas.</p>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    {{-- LEFT: Payment Form --}}
    <div class="col-lg-7">
        <div class="card-vocafit">
            <div class="p-4 border-bottom">
                <h6 style="font-weight:700;margin:0;"><i class="bi bi-plus-circle me-2" style="color:var(--primary);"></i>{{ $activeMember ? 'Perpanjang' : 'Beli' }} Membership</h6>
            </div>
            <div class="p-4">
                @php
                    $prices = \App\Models\MembershipPrice::where('is_active', true)->get();
                    $myPrice = $prices->where('category', $user->category)->first();
                @endphp

                {{-- My Price --}}
                @if($myPrice)
                <div class="p-4 rounded-3 mb-4 text-center" style="background:var(--gradient);color:white;">
                    <div style="font-size:0.78rem;opacity:0.8;">Harga untuk {{ $user->category_label }}</div>
                    <div style="font-size:2.2rem;font-weight:900;line-height:1.2;margin:8px 0;">Rp {{ number_format($myPrice->price,0,',','.') }}</div>
                    <div style="font-size:0.83rem;opacity:0.8;">per {{ $myPrice->duration_days }} hari akses penuh</div>
                </div>
                @endif

                {{-- QRIS Button --}}
                <div class="text-center mb-4">
                    <button type="button" class="btn rounded-3 px-5 py-3" style="background:linear-gradient(135deg,#FF6B35,#FF8C5A);color:white;border:none;font-weight:800;font-size:0.95rem;box-shadow:0 4px 20px rgba(255,107,53,0.3);"
                        onclick="showQRIS()">
                        <i class="bi bi-qr-code me-2"></i>Bayar dengan QRIS
                    </button>
                    <p style="font-size:0.78rem;color:#64748B;margin-top:8px;">GoPay · OVO · Dana · ShopeePay · LinkAja · m-banking</p>
                </div>

                <div class="text-center my-3" style="position:relative;">
                    <hr><span style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);background:white;padding:0 12px;font-size:0.78rem;color:#94A3B8;">atau bayar via transfer bank</span>
                </div>

                {{-- Bank Info --}}
                <div class="row g-2 mb-4">
                    @foreach([['BTN','0037701500177047','#1565C0'],['Seabank','901519510705','#FF6B35']] as $bank)
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#F8FAFF;border:1px solid #E2E8F0;">
                            <div style="font-weight:700;font-size:0.88rem;color:{{ $bank[2] }};">Bank {{ $bank[0] }}</div>
                            <div style="font-weight:900;font-size:0.95rem;color:#1A1A2E;margin:4px 0;">{{ $bank[1] }}</div>
                            <div style="font-size:0.75rem;color:#64748B;">a.n. VOCAFIT UNESA</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Upload proof form --}}
                <form method="POST" action="{{ route('member.membership.purchase') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem;">Upload Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" class="form-control rounded-3 @error('payment_proof') is-invalid @enderror" accept="image/*,application/pdf" required>
                        @error('payment_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div style="font-size:0.75rem;color:#94A3B8;margin-top:4px;">Format: JPG, PNG, PDF. Maks 2 MB</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:0.85rem;">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control rounded-3" rows="2" placeholder="Nomor referensi / keterangan...">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn w-100 rounded-3" style="background:var(--gradient);color:white;border:none;font-weight:700;padding:12px;">
                        <i class="bi bi-cloud-upload me-2"></i>Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- RIGHT: Payment History --}}
    <div class="col-lg-5">
        <div class="card-vocafit">
            <div class="p-4 border-bottom"><h6 style="font-weight:700;margin:0;"><i class="bi bi-clock-history me-2" style="color:#D97706;"></i>Riwayat Pembayaran</h6></div>
            <div class="p-3">
                @forelse($payments as $pay)
                @php $sc=['pending'=>['#D97706','rgba(217,119,6,0.1)'],'verified'=>['#059669','rgba(5,150,105,0.1)'],'rejected'=>['#DC2626','rgba(220,38,38,0.1)']]; [$tc,$bc]=$sc[$pay->status]??['#64748B','rgba(100,116,139,0.1)']; @endphp
                <div class="p-3 rounded-3 mb-2" style="background:{{ $bc }};border:1px solid {{ $tc }}20;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div style="font-weight:700;font-size:0.85rem;">Rp {{ number_format($pay->amount,0,',','.') }}</div>
                            <div style="font-size:0.75rem;color:#64748B;margin-top:2px;">{{ $pay->created_at->locale('id')->isoFormat('D MMM Y · H:mm') }}</div>
                        </div>
                        <span class="badge rounded-pill" style="background:{{ $bc }};color:{{ $tc }};font-size:0.72rem;border:1px solid {{ $tc }}30;">
                            {{ match($pay->status){ 'pending'=>'⏳ Pending','verified'=>'✅ Terverifikasi','rejected'=>'❌ Ditolak',default=>$pay->status } }}
                        </span>
                    </div>
                    @if($pay->rejection_note)
                    <div class="mt-2 p-2 rounded-2" style="background:rgba(220,38,38,0.08);font-size:0.75rem;color:#DC2626;">
                        Alasan ditolak: {{ $pay->rejection_note }}
                    </div>
                    @endif
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="bi bi-receipt" style="font-size:2rem;color:#CBD5E1;"></i>
                    <p class="mt-2 mb-0" style="font-size:0.82rem;color:#94A3B8;">Belum ada riwayat pembayaran</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- QRIS Modal --}}
<div class="modal fade" id="qrisModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div style="background:var(--gradient);padding:1.2rem 1.5rem 1rem;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="text-white mb-0" style="font-weight:900;">QRIS VOCAFIT</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body text-center p-4">
                <div class="p-3 rounded-3 mb-3" style="background:rgba(21,101,192,0.06);border:1px solid rgba(21,101,192,0.15);">
                    <div style="font-size:0.82rem;color:#64748B;">Nominal untuk {{ $user->category_label }}</div>
                    <div style="font-size:2rem;font-weight:900;color:var(--primary-dark);">@if($myPrice)Rp {{ number_format($myPrice->price,0,',','.') }}@else-@endif</div>
                    <div style="font-size:0.78rem;color:#94A3B8;">per 30 hari</div>
                </div>
                <div class="d-inline-flex p-3 rounded-3 mb-3" style="background:#F8FAFF;border:2px solid #E2E8F0;">
                    @if($myPrice)
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode('VOCAFIT-UNESA-KETINTANG-'.$myPrice->price.'-'.$user->category) }}&bgcolor=F8FAFF&color=1565C0&margin=10&qzone=2" width="220" height="220" alt="QRIS VOCAFIT" style="border-radius:8px;">
                    @endif
                </div>
                <p style="font-size:0.83rem;color:#64748B;margin-bottom:1rem;">Scan menggunakan GoPay, OVO, Dana, ShopeePay, atau m-banking</p>
                <div class="p-3 rounded-3 text-start" style="background:rgba(5,150,105,0.06);border:1px solid rgba(5,150,105,0.2);">
                    <div style="font-size:0.82rem;font-weight:700;color:#065F46;margin-bottom:4px;"><i class="bi bi-info-circle me-1"></i>Setelah bayar:</div>
                    <div style="font-size:0.8rem;color:#064E3B;">Screenshot bukti pembayaran, lalu upload di form di bawah ini.</div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn flex-fill rounded-pill" style="border:1px solid #E2E8F0;font-size:0.85rem;" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function showQRIS() {
    new bootstrap.Modal(document.getElementById('qrisModal')).show();
}
</script>
@endpush
