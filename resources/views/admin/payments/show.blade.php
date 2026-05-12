@extends('admin.layouts.app')
@section('title', 'Detail Pembayaran')
@section('content')
<div class="page-header">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h1 class="page-title">Detail Pembayaran</h1>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-vocafit p-4">
            <h6 class="fw-700 mb-4" style="font-weight:700;">Bukti Pembayaran</h6>
            @if($payment->proof_file)
            @php $ext = pathinfo($payment->proof_file, PATHINFO_EXTENSION); @endphp
            @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
            <div class="text-center mb-3">
                <img src="{{ Storage::url($payment->proof_file) }}" alt="Bukti Transfer" class="img-fluid rounded-4 shadow" style="max-height:400px;object-fit:contain;">
            </div>
            @else
            <div class="text-center p-4 rounded-4" style="background:#FAFBFF;border:1px dashed #E2E8F0;">
                <i class="bi bi-file-earmark-pdf" style="font-size:3rem;color:#DC2626;"></i>
                <div class="mt-2">
                    <a href="{{ Storage::url($payment->proof_file) }}" target="_blank" class="btn btn-sm btn-danger rounded-pill">
                        <i class="bi bi-download me-1"></i>Download PDF
                    </a>
                </div>
            </div>
            @endif
            @else
            <div class="text-center py-4 text-muted">Tidak ada bukti pembayaran</div>
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-vocafit p-4 mb-3">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Informasi Pembayaran</h6>
            @foreach([
                ['Member',$payment->user->name??'-'],
                ['Email',$payment->user->email??'-'],
                ['Kategori',$payment->membershipPrice->category_label??'-'],
                ['Jumlah',$payment->formatted_amount],
                ['Metode','Transfer Bank'],
                ['Status',$payment->status_label],
                ['Tanggal',$payment->created_at->locale('id')->isoFormat('dddd, D MMMM Y HH:mm')],
            ] as $info)
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span style="font-size:0.82rem;color:#64748B;">{{ $info[0] }}</span>
                <span style="font-size:0.82rem;font-weight:600;">{{ $info[1] }}</span>
            </div>
            @endforeach
        </div>

        @if($payment->status === 'pending')
        <div class="card-vocafit p-4">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Tindakan</h6>
            <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="mb-2">
                @csrf
                <button class="btn w-100 rounded-3" style="background:var(--gradient-primary);color:white;border:none;">
                    <i class="bi bi-check-circle me-2"></i>Verifikasi Pembayaran
                </button>
            </form>
            <button class="btn btn-outline-danger w-100 rounded-3 btn-sm" data-bs-toggle="modal" data-bs-target="#rejectPayModal">
                <i class="bi bi-x-circle me-2"></i>Tolak Pembayaran
            </button>
        </div>
        @elseif($payment->status === 'verified')
        <div class="alert alert-success rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            Diverifikasi oleh <strong>{{ $payment->verifiedBy->name ?? 'Admin' }}</strong><br>
            <small>{{ $payment->verified_at?->locale('id')->isoFormat('D MMM Y HH:mm') }}</small>
        </div>
        @else
        <div class="alert alert-danger rounded-4">
            <i class="bi bi-x-circle-fill me-2"></i>
            <strong>Ditolak</strong><br>
            <small>{{ $payment->rejection_note }}</small>
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="rejectPayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-700" style="font-weight:700;">Tolak Pembayaran</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                @csrf
                <div class="modal-body">
                    <textarea name="rejection_note" class="form-control rounded-3" rows="3" placeholder="Alasan penolakan..." required></textarea>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
