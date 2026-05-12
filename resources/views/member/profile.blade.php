@extends('member.layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div class="mb-4"><h1 style="font-size:1.4rem;font-weight:800;">Profil Saya</h1><p style="color:#64748B;font-size:0.88rem;margin:0;">Kelola informasi akun dan keamanan Anda</p></div>

<div class="row g-4">
{{-- LEFT: Profile Card --}}
<div class="col-lg-4">
    <div class="card-vocafit p-4 text-center mb-4">
        <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:900;color:white;box-shadow:0 8px 24px rgba(21,101,192,0.3);">
            {{ strtoupper(substr($user->name,0,1)) }}
        </div>
        <h5 style="font-weight:800;margin-bottom:4px;">{{ $user->name }}</h5>
        <p style="color:#64748B;font-size:0.85rem;margin-bottom:12px;">{{ $user->email }}</p>
        <div class="d-flex justify-content-center gap-2 flex-wrap mb-3">
            <span class="badge rounded-pill" style="background:rgba(21,101,192,0.1);color:var(--primary);font-size:0.75rem;">{{ $user->category_label }}</span>
            @if($user->status === 'active')
            <span class="badge rounded-pill" style="background:rgba(5,150,105,0.1);color:#059669;font-size:0.75rem;">✅ Aktif</span>
            @else
            <span class="badge rounded-pill" style="background:rgba(217,119,6,0.1);color:#D97706;font-size:0.75rem;">⏳ {{ $user->status_label }}</span>
            @endif
        </div>
        <hr>
        <div class="text-start" style="font-size:0.83rem;">
            @foreach([['bi-telephone','#1565C0',$user->phone ?? '-'],['bi-gender-ambiguous','#7C3AED',$user->gender === 'male' ? 'Laki-laki' : ($user->gender === 'female' ? 'Perempuan' : '-')],['bi-calendar-date','#D97706',$user->birth_date ? $user->birth_date->locale('id')->isoFormat('D MMMM Y') : '-'],['bi-geo-alt','#059669',$user->address ?? '-'],['bi-clock-history','#64748B','Member sejak '.$user->created_at->locale('id')->isoFormat('MMM Y')]] as $info)
            <div class="d-flex align-items-start gap-2 mb-2">
                <i class="bi {{ $info[0] }} mt-1" style="color:{{ $info[1] }};font-size:0.85rem;flex-shrink:0;"></i>
                <span style="color:#374151;">{{ $info[2] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Membership Card --}}
    @php $activeMember = $user->getActiveMembership(); @endphp
    <div class="card-vocafit p-4">
        <h6 style="font-weight:700;margin-bottom:12px;"><i class="bi bi-credit-card-2-front me-2" style="color:var(--primary);"></i>Status Membership</h6>
        @if($activeMember)
        <div class="p-3 rounded-3 mb-3" style="background:linear-gradient(135deg,#059669,#10B981);color:white;">
            <div style="font-size:0.72rem;opacity:0.8;">STATUS</div>
            <div style="font-weight:900;font-size:1.1rem;">Membership Aktif ✅</div>
            <div style="font-size:0.82rem;opacity:0.9;margin-top:4px;">Berlaku s/d {{ $activeMember->end_date->locale('id')->isoFormat('D MMMM Y') }}</div>
            <div style="font-size:0.78rem;opacity:0.75;margin-top:2px;">Sisa {{ $activeMember->daysRemaining() }} hari</div>
        </div>
        @else
        <div class="p-3 rounded-3 mb-3 text-center" style="background:rgba(217,119,6,0.08);border:1px dashed rgba(217,119,6,0.3);">
            <i class="bi bi-credit-card" style="font-size:1.5rem;color:#D97706;"></i>
            <div style="font-size:0.85rem;font-weight:600;color:#92400E;margin-top:6px;">Belum ada membership aktif</div>
        </div>
        @endif
        <a href="{{ route('member.membership') }}" class="btn w-100 rounded-3" style="background:var(--gradient);color:white;border:none;font-size:0.85rem;font-weight:600;">
            <i class="bi bi-{{ $activeMember ? 'arrow-repeat' : 'plus-circle' }} me-1"></i>{{ $activeMember ? 'Perpanjang' : 'Beli' }} Membership
        </a>
    </div>
</div>

{{-- RIGHT: Forms --}}
<div class="col-lg-8">
    {{-- Edit Profile --}}
    <div class="card-vocafit mb-4">
        <div class="p-4 border-bottom"><h6 style="font-weight:700;margin:0;"><i class="bi bi-person-lines-fill me-2" style="color:var(--primary);"></i>Edit Informasi Pribadi</h6></div>
        <div class="p-4">
            <form method="POST" action="{{ route('member.profile.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control rounded-3 @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">No. WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text rounded-start-3" style="background:#F8FAFF;border-color:#E2E8F0;font-size:0.85rem;">+62</span>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control rounded-end-3" placeholder="085xxxxxxxx">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Jenis Kelamin</label>
                        <select name="gender" class="form-select rounded-3">
                            <option value="male" {{ $user->gender === 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ $user->gender === 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" class="form-control rounded-3">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Kategori</label>
                        <input type="text" value="{{ $user->category_label }}" class="form-control rounded-3 bg-light" disabled>
                    </div>
                    <div class="col-12">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Alamat</label>
                        <textarea name="address" class="form-control rounded-3" rows="2" placeholder="Alamat lengkap...">{{ old('address', $user->address) }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn rounded-pill px-4" style="background:var(--gradient);color:white;border:none;font-weight:600;font-size:0.88rem;">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Change Password --}}
    <div class="card-vocafit mb-4">
        <div class="p-4 border-bottom"><h6 style="font-weight:700;margin:0;"><i class="bi bi-shield-lock me-2" style="color:var(--accent);"></i>Ganti Password</h6></div>
        <div class="p-4">
            <form method="POST" action="{{ route('member.profile.password') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Password Lama</label>
                        <input type="password" name="current_password" class="form-control rounded-3 @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Password Baru</label>
                        <input type="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight:600;font-size:0.83rem;">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn rounded-pill px-4" style="background:var(--gradient-accent);color:white;border:none;font-weight:600;font-size:0.88rem;">
                            <i class="bi bi-shield-check me-2"></i>Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Notifications --}}
    <div class="card-vocafit">
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 style="font-weight:700;margin:0;"><i class="bi bi-bell me-2" style="color:#D97706;"></i>Notifikasi</h6>
            @if($notifications->where('is_read',false)->count() > 0)
            <span class="badge rounded-pill" style="background:var(--accent);color:white;font-size:0.72rem;">{{ $notifications->where('is_read',false)->count() }} baru</span>
            @endif
        </div>
        <div class="p-3">
            @forelse($notifications->take(8) as $notif)
            @php $colors=['success'=>'#059669','danger'=>'#DC2626','warning'=>'#D97706','info'=>'#1565C0']; $nc=$colors[$notif->type??'info']??'#1565C0'; @endphp
            <div class="d-flex gap-3 p-3 rounded-3 mb-2 {{ !$notif->is_read ? '' : 'opacity-75' }}" style="background:{{ $nc }}08;border:1px solid {{ $nc }}18;">
                <div style="width:36px;height:36px;border-radius:10px;background:{{ $nc }}15;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi {{ $notif->icon ?? 'bi-bell' }}" style="color:{{ $nc }};"></i>
                </div>
                <div class="flex-grow-1">
                    <div style="font-weight:700;font-size:0.85rem;">{{ $notif->title }}@if(!$notif->is_read)<span class="badge ms-1 rounded-pill" style="background:var(--accent);color:white;font-size:0.62rem;">Baru</span>@endif</div>
                    <div style="font-size:0.8rem;color:#64748B;margin-top:3px;line-height:1.5;">{{ $notif->message }}</div>
                    <div style="font-size:0.72rem;color:#9CA3AF;margin-top:4px;">{{ $notif->created_at->locale('id')->diffForHumans() }}</div>
                </div>
                @if(!$notif->is_read)
                <form method="POST" action="{{ route('member.notification.read', $notif) }}">
                    @csrf
                    <button type="submit" title="Tandai dibaca" style="background:none;border:none;color:#9CA3AF;font-size:0.75rem;"><i class="bi bi-check2"></i></button>
                </form>
                @endif
            </div>
            @empty
            <div class="text-center py-4">
                <i class="bi bi-bell-slash" style="font-size:2rem;color:#CBD5E1;"></i>
                <p class="mt-2 mb-0" style="font-size:0.85rem;color:#94A3B8;">Tidak ada notifikasi</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
</div>
@endsection
