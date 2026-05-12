@extends('admin.layouts.app')
@section('title', 'Data Member')
@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1 class="page-title">Data Member</h1>
        <p class="page-subtitle">Kelola dan verifikasi akun member VOCAFIT</p>
    </div>
</div>

<!-- Filter Tabs -->
<div class="d-flex gap-2 mb-4 flex-wrap">
    @foreach(['all'=>'Semua','pending'=>'Pending','active'=>'Aktif','inactive'=>'Nonaktif'] as $key => $label)
    <a href="{{ request()->fullUrlWithQuery(['status' => $key]) }}"
       class="btn btn-sm {{ request('status', 'all') === $key ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
        {{ $label }}
        @if($key === 'pending')
        <span class="badge bg-warning text-dark ms-1">{{ $members->where('status','pending')->count() }}</span>
        @endif
    </a>
    @endforeach
</div>

<div class="card-vocafit p-0 overflow-hidden">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background:#FAFBFF;">
        <span style="font-size:0.85rem;color:#64748B;">Total: <strong>{{ $members->count() }}</strong> member</span>
    </div>
    <div class="table-responsive">
        <table class="table table-vocafit mb-0" id="membersTable">
            <thead>
                <tr>
                    <th class="px-3">#</th>
                    <th>Member</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Membership</th>
                    <th>Bergabung</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $i => $member)
                @php
                $filterStatus = request('status', 'all');
                if ($filterStatus !== 'all' && $member->status !== $filterStatus) continue;
                @endphp
                <tr>
                    <td class="px-3 text-muted" style="font-size:0.8rem;">{{ $i+1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:36px;height:36px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:0.8rem;flex-shrink:0;">
                                {{ strtoupper(substr($member->name,0,1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:0.88rem;">{{ $member->name }}</div>
                                <div style="font-size:0.75rem;color:#9CA3AF;">{{ $member->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span style="font-size:0.82rem;">{{ $member->category_label }}</span></td>
                    <td>
                        @php $sc = ['pending'=>'badge-status-pending','active'=>'badge-status-active','inactive'=>'badge-status-inactive']; @endphp
                        <span class="badge {{ $sc[$member->status] ?? '' }}">{{ $member->status_label }}</span>
                    </td>
                    <td>
                        @if($member->memberships->where('status','active')->first())
                        <span class="badge badge-status-active">Aktif</span>
                        @else
                        <span style="font-size:0.8rem;color:#9CA3AF;">-</span>
                        @endif
                    </td>
                    <td style="font-size:0.82rem;color:#64748B;">{{ $member->created_at->locale('id')->diffForHumans() }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-sm btn-outline-primary rounded-2" title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if($member->status === 'pending')
                        <form method="POST" action="{{ route('admin.members.verify', $member) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success rounded-2" title="Verifikasi">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada member terdaftar</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('#membersTable').DataTable({ language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' }, pageLength: 25 });
});
</script>
@endpush
