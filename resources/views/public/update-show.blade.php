@extends('public.layouts.app')
@section('title', $article->title)
@push('styles')
<style>
    .article-hero {
        position: relative;
        min-height: 400px;
        display: flex;
        align-items: flex-end;
        overflow: hidden;
    }
    .article-hero-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .article-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.1) 100%);
    }
    .article-hero-gradient {
        position: absolute;
        inset: 0;
        background: var(--gradient);
    }
    .article-hero-gradient::after {
        content: '';
        position: absolute;
        inset: 0;
        background: url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80') center/cover;
        opacity: 0.1;
    }
    .article-content {
        font-size: 1.05rem;
        line-height: 2;
        color: #374151;
    }
    .article-content p {
        margin-bottom: 1.5rem;
    }
    .related-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid var(--border);
        transition: all 0.3s;
    }
    .related-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow);
    }
    .related-card-img {
        height: 140px;
        object-fit: cover;
        width: 100%;
        display: block;
    }
    .related-card-fallback {
        height: 140px;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.25);
        font-size: 2.5rem;
    }
    .share-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        color: var(--muted);
        transition: all 0.3s;
        text-decoration: none;
        font-size: 1rem;
    }
    .share-btn:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="article-hero" style="margin-top:-1px;">
    @if($article->image)
        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="article-hero-img">
        <div class="article-hero-overlay"></div>
    @else
        <div class="article-hero-gradient"></div>
    @endif
    <div class="container position-relative pb-5 pt-5" style="z-index:2;" data-aos="fade-up">
        <a href="{{ route('update') }}" class="btn btn-sm rounded-pill mb-4" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);backdrop-filter:blur(8px);">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Berita
        </a>
        <div class="d-flex flex-wrap gap-2 mb-3">
            @php $catColors = ['berita'=>'#3B82F6','tips'=>'#059669','pengumuman'=>'#D97706','event'=>'#FF6B35']; @endphp
            <span class="badge px-3 py-2" style="background:{{ $catColors[$article->category] ?? 'var(--primary)' }};border-radius:50px;font-size:0.75rem;">{{ $article->category_label }}</span>
            @if($article->is_pinned)
                <span class="badge px-3 py-2" style="background:var(--gradient-accent);border-radius:50px;font-size:0.75rem;">📌 Dipin</span>
            @endif
        </div>
        <h1 style="font-size:clamp(1.8rem,4vw,2.8rem);font-weight:900;color:white;line-height:1.25;max-width:800px;">{{ $article->title }}</h1>
        <div class="d-flex flex-wrap align-items-center gap-3 mt-3" style="font-size:0.85rem;color:rgba(255,255,255,0.7);">
            <span><i class="bi bi-person-circle me-1"></i>{{ $article->author->name ?? 'Admin VOCAFIT' }}</span>
            <span><i class="bi bi-calendar3 me-1"></i>{{ $article->published_at?->locale('id')->isoFormat('D MMMM Y') }}</span>
            <span><i class="bi bi-clock me-1"></i>{{ ceil(str_word_count(strip_tags($article->content)) / 200) }} menit baca</span>
        </div>
    </div>
</section>

{{-- CONTENT --}}
<section class="section-py" style="background:#F8FAFC;">
    <div class="container">
        <div class="row g-5">
            {{-- Article Body --}}
            <div class="col-lg-8" data-aos="fade-up">
                <div class="bg-white rounded-4 p-4 p-md-5" style="border:1px solid var(--border);box-shadow:0 4px 20px rgba(0,0,0,0.04);">
                    @if($article->excerpt)
                        <div class="mb-4 p-4 rounded-3" style="background:rgba(21,101,192,0.04);border-left:4px solid var(--primary);">
                            <p style="font-size:1.05rem;color:var(--text);line-height:1.8;margin:0;font-style:italic;">{{ $article->excerpt }}</p>
                        </div>
                    @endif

                    <div class="article-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    {{-- Tags / Share --}}
                    <hr class="my-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <span style="font-size:0.85rem;color:var(--muted);font-weight:600;">Bagikan:</span>
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . route('update.show', $article->slug)) }}" target="_blank" class="share-btn" title="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('update.show', $article->slug)) }}" target="_blank" class="share-btn" title="Twitter">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                            <button onclick="navigator.clipboard.writeText('{{ route('update.show', $article->slug) }}');this.innerHTML='<i class=\'bi bi-check-lg\'></i>';setTimeout(()=>this.innerHTML='<i class=\'bi bi-link-45deg\'></i>',2000);" class="share-btn" title="Salin Link">
                                <i class="bi bi-link-45deg"></i>
                            </button>
                        </div>
                        <div style="font-size:0.8rem;color:var(--muted);">
                            <i class="bi bi-clock-history me-1"></i>Diperbarui {{ $article->updated_at->locale('id')->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                {{-- Author Card --}}
                <div class="bg-white rounded-4 p-4 mb-4" style="border:1px solid var(--border);">
                    <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-person-circle me-2" style="color:var(--primary);"></i>Penulis</h6>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:50px;height:50px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-person-fill text-white fs-5"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:0.95rem;">{{ $article->author->name ?? 'Admin VOCAFIT' }}</div>
                            <div style="font-size:0.8rem;color:var(--muted);">{{ ucfirst($article->author->role ?? 'admin') }} VOCAFIT</div>
                        </div>
                    </div>
                </div>

                {{-- Related Articles --}}
                @if($relatedArticles->count() > 0)
                <div class="bg-white rounded-4 p-4" style="border:1px solid var(--border);">
                    <h6 style="font-weight:700;margin-bottom:1rem;"><i class="bi bi-collection me-2" style="color:var(--accent);"></i>Artikel Terkait</h6>
                    <div class="d-flex flex-column gap-3">
                        @foreach($relatedArticles as $related)
                        <a href="{{ route('update.show', $related->slug) }}" class="text-decoration-none">
                            <div class="related-card">
                                @if($related->image)
                                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="related-card-img">
                                @else
                                    <div class="related-card-fallback"><i class="bi bi-newspaper"></i></div>
                                @endif
                                <div class="p-3">
                                    <h6 style="font-weight:700;font-size:0.85rem;line-height:1.4;margin-bottom:0.3rem;color:var(--text);">{{ Str::limit($related->title, 60) }}</h6>
                                    <span style="font-size:0.72rem;color:var(--muted);">{{ $related->published_at?->locale('id')->diffForHumans() }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Back to Updates --}}
                <div class="mt-4">
                    <a href="{{ route('update') }}" class="btn btn-primary-v w-100">
                        <i class="bi bi-newspaper me-2"></i>Semua Berita & Update
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
