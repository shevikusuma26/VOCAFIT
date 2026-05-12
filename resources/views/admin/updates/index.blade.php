@extends('admin.layouts.app')
@section('title', 'Update & Berita')
@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div><h1 class="page-title">Update & Berita</h1><p class="page-subtitle">Kelola konten berita dan informasi VOCAFIT</p></div>
    <a href="{{ route('admin.updates.create') }}" class="btn" style="background:var(--gradient-accent);color:white;border:none;border-radius:50px;padding:8px 20px;font-size:0.85rem;">
        <i class="bi bi-plus-lg me-1"></i>Tulis Artikel
    </a>
</div>

<div class="card-vocafit p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-vocafit mb-0">
            <thead><tr><th class="px-3">#</th><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
                @forelse($updates as $i => $item)
                <tr>
                    <td class="px-3 text-muted">{{ $i+1 }}</td>
                    <td>
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:8px;border:2px solid var(--border, #e2e8f0);">
                        @else
                            <div style="width:50px;height:50px;border-radius:8px;background:var(--gradient);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-image text-white" style="font-size:1.1rem;opacity:0.6;"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:0.88rem;">{{ $item->title }}</div>
                        @if($item->is_pinned)<span class="badge" style="background:rgba(255,107,53,0.1);color:var(--accent);font-size:0.7rem;">📌 Pin</span>@endif
                    </td>
                    <td>
                        @php $catColors=['berita'=>['rgba(21,101,192,0.1)','var(--primary)'],'tips'=>['rgba(5,150,105,0.1)','#059669'],'pengumuman'=>['rgba(217,119,6,0.1)','#D97706'],'event'=>['rgba(255,107,53,0.1)','var(--accent)']]; $cc=$catColors[$item->category]??['rgba(21,101,192,0.1)','var(--primary)']; @endphp
                        <span class="badge" style="background:{{ $cc[0] }};color:{{ $cc[1] }};">{{ $item->category_label }}</span>
                    </td>
                    <td><span class="badge {{ $item->status==='published' ? 'badge-status-active' : 'badge-status-inactive' }}">{{ $item->status==='published' ? 'Publik' : 'Draft' }}</span></td>
                    <td style="font-size:0.82rem;color:#9CA3AF;">{{ $item->published_at?->locale('id')->isoFormat('D MMM Y') ?? '-' }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.updates.edit', $item) }}" class="btn btn-sm btn-outline-primary rounded-2"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.updates.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-2"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada artikel. <a href="{{ route('admin.updates.create') }}" style="color:var(--primary);font-weight:600;">Tulis sekarang →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
