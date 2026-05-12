@extends('public.layouts.app')
@section('title', 'Update & Berita')
@section('content')

<section style="background:var(--gradient);padding:90px 0 70px;position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;opacity:0.08;background:url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1920&q=80') center/cover;"></div>
    <div class="container position-relative text-center text-white" data-aos="fade-up">
        <span class="badge-pill mb-3" style="background:rgba(255,107,53,0.2);color:#FFB347;border:1px solid rgba(255,107,53,0.4);">📰 Update</span>
        <h1 class="display-5" style="font-weight:900;">Berita & Update VOCAFIT</h1>
        <p class="mt-3" style="color:rgba(255,255,255,0.75);max-width:580px;margin:0.75rem auto 0;">
            Tips fitness, pengumuman kelas, event gym, dan informasi terbaru seputar VOCAFIT
        </p>
    </div>
</section>

<section class="section-py">
    <div class="container">

        {{-- PINNED --}}
        @if($pinnedUpdate)
        <div class="mb-5 rounded-4 position-relative overflow-hidden" style="background:var(--gradient);" data-aos="fade-up">
            <div class="row g-0 align-items-stretch">
                {{-- Pinned Image --}}
                @if($pinnedUpdate->image)
                <div class="col-lg-4 d-none d-lg-block">
                    <img src="{{ asset('storage/' . $pinnedUpdate->image) }}" alt="{{ $pinnedUpdate->title }}" style="width:100%;height:100%;object-fit:cover;min-height:280px;">
                </div>
                @endif
                <div class="{{ $pinnedUpdate->image ? 'col-lg-8' : 'col-lg-12' }}">
                    <div style="position:absolute;inset:0;opacity:0.07;background:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80') center/cover;pointer-events:none;"></div>
                    <div class="p-5 position-relative">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge px-3 py-2" style="background:var(--gradient-accent);border-radius:50px;font-size:0.75rem;">📌 Dipin</span>
                            <span class="badge px-3 py-2" style="background:rgba(255,255,255,0.15);border-radius:50px;font-size:0.75rem;color:white;">{{ $pinnedUpdate->category_label }}</span>
                        </div>
                        <h2 style="font-size:1.8rem;font-weight:800;color:white;line-height:1.3;margin-bottom:1rem;">{{ $pinnedUpdate->title }}</h2>
                        @if($pinnedUpdate->excerpt)
                        <p style="color:rgba(255,255,255,0.8);font-size:1rem;line-height:1.7;margin-bottom:1.5rem;">{{ $pinnedUpdate->excerpt }}</p>
                        @endif
                        <div style="font-size:0.8rem;color:rgba(255,255,255,0.6);">
                            <i class="bi bi-person-circle me-1"></i>{{ $pinnedUpdate->author->name ?? 'Admin' }}
                            &nbsp;·&nbsp;
                            <i class="bi bi-clock me-1"></i>{{ $pinnedUpdate->published_at?->locale('id')->isoFormat('D MMMM Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- CATEGORY FILTER --}}
        <div class="d-flex flex-wrap gap-2 mb-5" data-aos="fade-up">
            <a href="{{ route('update') }}" class="badge-pill {{ !request('cat') ? 'badge-primary-pill' : '' }}" style="{{ !request('cat') ? 'background:var(--primary);color:white;' : 'background:var(--border);color:var(--muted);' }} cursor-pointer;text-decoration:none;">Semua</a>
            @foreach(['berita'=>'Berita','tips'=>'Tips Fitness','pengumuman'=>'Pengumuman','event'=>'Event'] as $key => $label)
            <a href="{{ route('update', ['cat'=>$key]) }}" class="badge-pill" style="{{ request('cat')===$key ? 'background:var(--primary);color:white;' : 'background:var(--border);color:var(--muted);' }} text-decoration:none;">{{ $label }}</a>
            @endforeach
        </div>

        {{-- ARTICLES --}}
        @if($updates->count() === 0)
        <div class="text-center py-5">
            <i class="bi bi-newspaper" style="font-size:4rem;color:var(--border);"></i>
            <h4 class="mt-3" style="color:var(--muted)">Belum ada artikel</h4>
            <p style="color:var(--muted);font-size:0.9rem;">Artikel dan informasi terbaru akan segera diterbitkan.</p>
        </div>
        @else
        <div class="row g-4">
            @foreach($updates as $i => $item)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i%3)*80 }}">
                <a href="{{ route('update.show', $item->slug) }}" class="text-decoration-none">
                <div class="h-100 rounded-4 overflow-hidden" style="background:white;border:1px solid var(--border);transition:all 0.3s;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 12px 40px rgba(21,101,192,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                    {{-- Thumbnail --}}
                    @if($item->image)
                        <div style="height:200px;position:relative;overflow:hidden;">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" style="width:100%;height:100%;object-fit:cover;display:block;">
                            @if($item->is_pinned)
                            <div style="position:absolute;top:12px;left:12px;">
                                <span class="badge" style="background:var(--gradient-accent);font-size:0.7rem;">📌 Dipin</span>
                            </div>
                            @endif
                        </div>
                    @else
                        <div style="height:200px;background:var(--gradient);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.25);font-size:3.5rem;position:relative;">
                            <i class="bi bi-newspaper"></i>
                            @if($item->is_pinned)
                            <div style="position:absolute;top:12px;left:12px;">
                                <span class="badge" style="background:var(--gradient-accent);font-size:0.7rem;">📌 Dipin</span>
                            </div>
                            @endif
                        </div>
                    @endif
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            @php $catColors = ['berita'=>['rgba(21,101,192,0.1)','var(--primary)'],'tips'=>['rgba(5,150,105,0.1)','#059669'],'pengumuman'=>['rgba(217,119,6,0.1)','#D97706'],'event'=>['rgba(255,107,53,0.1)','var(--accent)']]; $cc = $catColors[$item->category] ?? ['rgba(21,101,192,0.1)','var(--primary)']; @endphp
                            <span class="badge-pill" style="background:{{ $cc[0] }};color:{{ $cc[1] }};font-size:0.72rem;">{{ $item->category_label }}</span>
                            <span style="font-size:0.75rem;color:var(--muted);">{{ $item->published_at?->locale('id')->diffForHumans() }}</span>
                        </div>
                        <h5 style="font-weight:700;line-height:1.4;font-size:1rem;margin-bottom:0.5rem;color:var(--text);">{{ $item->title }}</h5>
                        @if($item->excerpt)
                        <p style="font-size:0.83rem;color:var(--muted);line-height:1.6;margin-bottom:1rem;">{{ Str::limit($item->excerpt, 100) }}</p>
                        @else
                        <p style="font-size:0.83rem;color:var(--muted);line-height:1.6;margin-bottom:1rem;">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                        @endif
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <div style="font-size:0.75rem;color:var(--muted);">
                                <i class="bi bi-person-circle me-1"></i>{{ $item->author->name ?? 'Admin VOCAFIT' }}
                            </div>
                            <span style="font-size:0.78rem;color:var(--primary);font-weight:600;">Baca selengkapnya →</span>
                        </div>
                    </div>
                </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-5">{{ $updates->links() }}</div>
        @endif
    </div>
</section>
@endsection
