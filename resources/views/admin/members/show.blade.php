@extends('admin.layouts.app')
@section('title', 'Detail Member')
@section('content')
<div class="page-header">
    <a href="{{ route('admin.members.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h1 class="page-title">Detail Member</h1>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card-vocafit p-4">
            <div class="text-center mb-4">
                <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:900;color:white;">
                    {{ strtoupper(substr($user->name,0,1)) }}
                </div>
                <h5 class="fw-700 mb-1" style="font-weight:700;">{{ $user->name }}</h5>
                <p class="text-muted mb-2" style="font-size:0.85rem;">{{ $user->email }}</p>
                @php $sc = ['pending'=>'badge-status-pending','active'=>'badge-status-active','inactive'=>'badge-status-inactive']; @endphp
                <span class="badge {{ $sc[$user->status] ?? '' }} px-3 py-2">{{ $user->status_label }}</span>
            </div>
            <div class="border-top pt-3">
                @foreach([['bi-telephone','Telepon',$user->phone??'-'],['bi-tags','Kategori',$user->category_label],['bi-gender-ambiguous','Jenis Kelamin',$user->gender==='male'?'Laki-laki':'Perempuan'],['bi-calendar','Terdaftar',$user->created_at->locale('id')->isoFormat('D MMM Y')]] as $info)
                <div class="d-flex gap-2 mb-3">
                    <i class="{{ $info[0] }}" style="color:var(--primary);width:20px;flex-shrink:0;margin-top:2px;"></i>
                    <div>
                        <div style="font-size:0.75rem;color:#9CA3AF;">{{ $info[1] }}</div>
                        <div style="font-size:0.88rem;font-weight:500;">{{ $info[2] }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($user->identity_file)
            <div class="border-top pt-3 mt-2">
                <div style="font-size:0.8rem;font-weight:600;color:#64748B;margin-bottom:8px;">Dokumen Identitas</div>
                <a href="{{ Storage::url($user->identity_file) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 rounded-3">
                    <i class="bi bi-file-earmark-person me-2"></i>Lihat KTM/KTP
                </a>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="card-vocafit p-4 mt-3">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Aksi</h6>
            @if($user->status === 'pending')
            <form method="POST" action="{{ route('admin.members.verify', $user) }}" class="mb-2">
                @csrf
                <button class="btn w-100 rounded-3 mb-2" style="background:var(--gradient-primary);color:white;border:none;">
                    <i class="bi bi-check-circle me-2"></i>Verifikasi Akun
                </button>
            </form>
            <button class="btn btn-outline-danger w-100 rounded-3 btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal">
                <i class="bi bi-x-circle me-2"></i>Tolak Pendaftaran
            </button>
            @elseif($user->status === 'active')
            <form method="POST" action="{{ route('admin.members.deactivate', $user) }}" class="mb-2">
                @csrf
                <button class="btn btn-warning w-100 rounded-3 btn-sm">
                    <i class="bi bi-person-slash me-2"></i>Nonaktifkan
                </button>
            </form>
            @else
            <form method="POST" action="{{ route('admin.members.activate', $user) }}" class="mb-2">
                @csrf
                <button class="btn w-100 rounded-3 btn-sm" style="background:var(--gradient-primary);color:white;border:none;">
                    <i class="bi bi-person-check me-2"></i>Aktifkan Akun
                </button>
            </form>
            @endif
            <form method="POST" action="{{ route('admin.members.destroy', $user) }}" onsubmit="return confirm('Yakin ingin menghapus member ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger w-100 rounded-3 btn-sm mt-2">
                    <i class="bi bi-trash me-2"></i>Hapus Member
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Membership History -->
        <div class="card-vocafit p-4 mb-3">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Riwayat Membership</h6>
            @forelse($user->memberships as $ms)
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2" style="background:#FAFBFF;border:1px solid #E2E8F0;">
                <div>
                    <div style="font-size:0.85rem;font-weight:600;">{{ $ms->start_date->format('d M Y') }} – {{ $ms->end_date->format('d M Y') }}</div>
                    <div style="font-size:0.78rem;color:#9CA3AF;">Rp {{ number_format($ms->price_paid,0,',','.') }}</div>
                </div>
                @php $msc = ['active'=>'badge-status-active','inactive'=>'badge-status-inactive','expired'=>'badge-status-inactive']; @endphp
                <span class="badge {{ $msc[$ms->status] ?? '' }}">{{ $ms->status_label }}</span>
            </div>
            @empty
            <p class="text-muted" style="font-size:0.85rem;">Belum ada riwayat membership</p>
            @endforelse
        </div>

        <!-- Payment History -->
        <div class="card-vocafit p-4 mb-3">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Riwayat Pembayaran</h6>
            @forelse($user->payments as $pay)
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2" style="background:#FAFBFF;border:1px solid #E2E8F0;">
                <div>
                    <div style="font-size:0.85rem;font-weight:600;">{{ $pay->formatted_amount }}</div>
                    <div style="font-size:0.78rem;color:#9CA3AF;">{{ $pay->created_at->locale('id')->isoFormat('D MMM Y HH:mm') }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php $pc = ['pending'=>'badge-status-pending','verified'=>'badge-status-verified','rejected'=>'badge-status-rejected']; @endphp
                    <span class="badge {{ $pc[$pay->status] ?? '' }}">{{ $pay->status_label }}</span>
                    <a href="{{ route('admin.payments.show', $pay) }}" class="btn btn-sm btn-outline-primary rounded-2"><i class="bi bi-eye"></i></a>
                </div>
            </div>
            @empty
            <p class="text-muted" style="font-size:0.85rem;">Belum ada riwayat pembayaran</p>
            @endforelse
        </div>

        <!-- Attendance History -->
        <div class="card-vocafit p-4">
            <h6 class="fw-700 mb-3" style="font-weight:700;">Riwayat Kehadiran (10 Terakhir)</h6>
            @forelse($user->attendances->take(10) as $att)
            <div class="d-flex justify-content-between py-2 border-bottom">
                <span style="font-size:0.85rem;"><i class="bi bi-clock me-2" style="color:var(--primary)"></i>{{ $att->check_in_at->locale('id')->isoFormat('dddd, D MMM Y – HH:mm') }}</span>
                <span class="badge" style="background:rgba(21,101,192,0.1);color:var(--primary);font-size:0.75rem;">{{ ucfirst($att->type) }}</span>
            </div>
            @empty
            <p class="text-muted" style="font-size:0.85rem;">Belum ada riwayat kehadiran</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-700" style="font-weight:700;">Tolak Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.members.reject', $user) }}">
                @csrf
                <div class="modal-body">
                    <p style="font-size:0.9rem;color:#64748B;">Berikan alasan penolakan yang jelas agar member dapat memperbaiki pendaftarannya.</p>
                    <textarea name="rejection_note" class="form-control rounded-3" rows="3" placeholder="Alasan penolakan..." required></textarea>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill">Tolak Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
