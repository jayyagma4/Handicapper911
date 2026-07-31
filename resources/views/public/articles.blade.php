@extends('layouts.public')
@section('title', 'Expert Articles & Analysis | Handicapper911')

@section('content')
<style>
:root { --red:#FB0208; --bk:'Bebas Neue','Barlow Condensed',sans-serif; --ar:'Archivo','Inter',sans-serif; }

/* ── Page Header ── */
.art-header {
    background:#000;
    padding:48px 0 0;
    border-bottom:1px solid rgba(255,255,255,.06);
    position:relative;
    overflow:hidden;
}
.art-header-inner {
    max-width:1280px;margin:0 auto;padding:0 24px 32px;
    display:flex;align-items:flex-end;justify-content:space-between;gap:24px;flex-wrap:wrap;
}
.art-header-left {}
.art-eyebrow {
    font-family:var(--ar);font-size:11px;font-weight:700;letter-spacing:2px;
    text-transform:uppercase;color:var(--red);margin-bottom:8px;
    display:flex;align-items:center;gap:8px;
}
.art-eyebrow::before { content:'';display:block;width:24px;height:2px;background:var(--red); }
.art-page-title {
    font-family:var(--bk);font-size:clamp(40px,5vw,64px);letter-spacing:2px;
    color:#fff;line-height:1;margin-bottom:12px;
}
.art-page-sub {
    font-family:var(--ar);font-size:14px;color:rgba(255,255,255,.38);font-weight:400;
}
.art-count-badge {
    font-family:var(--ar);font-size:12px;font-weight:600;
    color:rgba(255,255,255,.35);white-space:nowrap;padding-bottom:4px;
}

/* ── Sport Filter ── */
.art-filter-bar {
    background:#000;border-bottom:1px solid rgba(255,255,255,.06);
    position:sticky;top:82px;z-index:50;
}
.art-filter-inner {
    max-width:1280px;margin:0 auto;padding:0 24px;
    display:flex;gap:0;overflow-x:auto;
}
.art-filter-inner::-webkit-scrollbar { display:none; }
.af-tab {
    font-family:var(--ar);font-size:12.5px;font-weight:600;letter-spacing:.3px;
    color:rgba(255,255,255,.35);text-decoration:none;
    padding:14px 18px;border-bottom:2px solid transparent;
    white-space:nowrap;transition:color .15s,border-color .15s;
    display:flex;align-items:center;gap:7px;
}
.af-tab:hover { color:rgba(255,255,255,.75); }
.af-tab.active { color:#fff;border-bottom-color:var(--red); }
.af-dot {
    width:6px;height:6px;border-radius:50%;flex-shrink:0;
}

/* ── Main Content ── */
.art-body {
    background:#000;min-height:60vh;
    padding:40px 0 80px;
}
.art-container { max-width:1280px;margin:0 auto;padding:0 24px; }

/* ── Featured Article (first one) ── */
.art-featured {
    display:grid;grid-template-columns:1fr 380px;gap:0;
    border-radius:14px;overflow:hidden;background:#0c0c0c;
    border:1px solid rgba(255,255,255,.07);
    margin-bottom:40px;
    text-decoration:none;
    transition:border-color .2s,box-shadow .2s;
}
.art-featured:hover {
    border-color:rgba(251,2,8,.35);
    box-shadow:0 0 0 1px rgba(251,2,8,.12),0 20px 60px rgba(0,0,0,.6);
}
.art-feat-img {
    position:relative;overflow:hidden;min-height:340px;background:#111;
}
.art-feat-img img {
    width:100%;height:100%;object-fit:cover;display:block;
    transition:transform .5s ease;
}
.art-featured:hover .art-feat-img img { transform:scale(1.03); }
.art-feat-img-placeholder {
    width:100%;height:100%;min-height:340px;background:linear-gradient(135deg,#111,#1a0a0a);
    display:flex;align-items:center;justify-content:center;
}
.feat-sport-overlay {
    position:absolute;top:16px;left:16px;
    display:flex;gap:8px;align-items:center;
}
.feat-badge {
    font-family:var(--ar);font-size:10px;font-weight:800;letter-spacing:1px;
    text-transform:uppercase;padding:4px 10px;border-radius:4px;
}
.feat-badge-sport { background:var(--red);color:#fff; }
.feat-badge-premium { background:rgba(0,0,0,.7);border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.8); }
.art-feat-body {
    padding:36px 36px 32px;display:flex;flex-direction:column;justify-content:space-between;
}
.feat-label {
    font-family:var(--ar);font-size:10px;font-weight:800;letter-spacing:2px;
    color:var(--red);text-transform:uppercase;margin-bottom:14px;
}
.feat-title {
    font-family:var(--bk);font-size:clamp(26px,2.5vw,38px);letter-spacing:1px;
    color:#fff;line-height:1.05;margin-bottom:16px;
}
.feat-excerpt {
    font-family:var(--ar);font-size:13.5px;color:rgba(255,255,255,.45);
    line-height:1.65;flex:1;margin-bottom:24px;
}
.feat-meta {
    display:flex;align-items:center;justify-content:space-between;
    border-top:1px solid rgba(255,255,255,.07);padding-top:20px;
}
.feat-author {
    display:flex;align-items:center;gap:10px;
}
.feat-avatar {
    width:32px;height:32px;border-radius:8px;background:var(--red);
    display:flex;align-items:center;justify-content:center;
    font-family:var(--ar);font-size:12px;font-weight:800;color:#fff;flex-shrink:0;
}
.feat-author-name { font-family:var(--ar);font-size:12.5px;font-weight:600;color:rgba(255,255,255,.6); }
.feat-date {
    font-family:var(--ar);font-size:11.5px;color:rgba(255,255,255,.3);font-weight:500;
}
.feat-read-btn {
    font-family:var(--ar);font-size:12px;font-weight:700;letter-spacing:.5px;
    color:var(--red);display:flex;align-items:center;gap:6px;
    text-transform:uppercase;
}
.feat-read-btn svg { transition:transform .15s; }
.art-featured:hover .feat-read-btn svg { transform:translateX(4px); }

/* ── Article Grid ── */
.art-grid {
    display:grid;grid-template-columns:repeat(3,1fr);gap:20px;
}
.art-card {
    background:#0c0c0c;border:1px solid rgba(255,255,255,.07);border-radius:12px;
    overflow:hidden;text-decoration:none;display:flex;flex-direction:column;
    transition:border-color .2s,box-shadow .2s,transform .2s;
}
.art-card:hover {
    border-color:rgba(251,2,8,.3);
    box-shadow:0 0 0 1px rgba(251,2,8,.08),0 12px 40px rgba(0,0,0,.5);
    transform:translateY(-3px);
}
.art-card-img {
    position:relative;overflow:hidden;height:176px;background:#111;flex-shrink:0;
}
.art-card-img img {
    width:100%;height:100%;object-fit:cover;display:block;
    transition:transform .4s ease;
}
.art-card:hover .art-card-img img { transform:scale(1.05); }
.art-card-img-placeholder {
    width:100%;height:176px;background:linear-gradient(135deg,#111,#1a0a0a);
    display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.08);
    font-size:2rem;
}
.art-card-sport {
    position:absolute;top:12px;left:12px;
    font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:1px;
    text-transform:uppercase;color:#fff;background:var(--red);
    padding:3px 9px;border-radius:4px;
}
.art-card-date-overlay {
    position:absolute;bottom:0;right:0;
    background:rgba(0,0,0,.75);backdrop-filter:blur(4px);
    font-family:var(--ar);font-size:10px;font-weight:600;color:rgba(255,255,255,.55);
    padding:5px 10px;border-top-left-radius:8px;letter-spacing:.3px;
}
.art-card-body { padding:18px 18px 16px;display:flex;flex-direction:column;flex:1; }
.art-card-cat {
    font-family:var(--ar);font-size:10px;font-weight:700;letter-spacing:1.2px;
    text-transform:uppercase;color:var(--red);margin-bottom:9px;
    opacity:.75;
}
.art-card-title {
    font-family:var(--bk);font-size:22px;letter-spacing:.8px;color:#fff;
    line-height:1.1;margin-bottom:9px;flex:1;
}
.art-card-excerpt {
    font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.35);
    line-height:1.6;margin-bottom:14px;
}
.art-card-footer {
    display:flex;align-items:center;justify-content:space-between;
    border-top:1px solid rgba(255,255,255,.05);padding-top:12px;
}
.art-card-author {
    display:flex;align-items:center;gap:7px;
}
.art-card-avatar {
    width:22px;height:22px;border-radius:6px;background:#1a1a1a;border:1px solid rgba(251,2,8,.3);
    display:flex;align-items:center;justify-content:center;
    font-family:var(--ar);font-size:9px;font-weight:800;color:var(--red);flex-shrink:0;
}
.art-card-author-name { font-family:var(--ar);font-size:11.5px;color:rgba(255,255,255,.35);font-weight:500; }
.art-card-arrow {
    width:26px;height:26px;border-radius:7px;background:rgba(251,2,8,.08);
    border:1px solid rgba(251,2,8,.15);display:flex;align-items:center;justify-content:center;
    transition:background .15s,border-color .15s;flex-shrink:0;
}
.art-card:hover .art-card-arrow {
    background:rgba(251,2,8,.18);border-color:rgba(251,2,8,.4);
}

/* ── Empty State ── */
.art-empty {
    grid-column:1/-1;text-align:center;padding:80px 0;
}
.art-empty-icon {
    width:64px;height:64px;border-radius:50%;background:rgba(251,2,8,.07);border:1.5px solid rgba(251,2,8,.2);
    display:flex;align-items:center;justify-content:center;margin:0 auto 20px;
}
.art-empty h3 { font-family:var(--bk);font-size:28px;letter-spacing:1px;color:#fff;margin-bottom:8px; }
.art-empty p { font-family:var(--ar);font-size:13.5px;color:rgba(255,255,255,.3); }

/* ── Pagination ── */
.art-pagination { margin-top:48px;display:flex;justify-content:center; }
.art-pagination .pagination { display:flex;gap:6px;list-style:none;align-items:center; }
.art-pagination .page-item .page-link {
    font-family:var(--ar);font-size:13px;font-weight:600;
    color:rgba(255,255,255,.4);background:#111;border:1px solid rgba(255,255,255,.08);
    border-radius:8px;padding:8px 14px;text-decoration:none;transition:all .15s;display:block;
}
.art-pagination .page-item.active .page-link { background:var(--red);border-color:var(--red);color:#fff; }
.art-pagination .page-item .page-link:hover { color:#fff;border-color:rgba(255,255,255,.2); }

/* ── Responsive ── */
@media(max-width:1024px){
    .art-featured { grid-template-columns:1fr; }
    .art-feat-img { min-height:240px; }
    .art-feat-body { padding:24px; }
    .art-grid { grid-template-columns:repeat(2,1fr); }
}
@media(max-width:640px){
    .art-filter-bar { top:82px; }
    .art-page-title { font-size:36px; }
    .art-grid { grid-template-columns:1fr; }
    .art-header-inner { padding-bottom:20px; }
    .feat-meta { flex-direction:column;align-items:flex-start;gap:12px; }
}
</style>

{{-- Page Header --}}
<div class="art-header">
    <div class="art-header-inner">
        <div class="art-header-left">
            <div class="art-eyebrow">Handicapper911</div>
            <h1 class="art-page-title">Expert Analysis<br>&amp; Articles</h1>
            <p class="art-page-sub">In-depth breakdowns, game previews, and betting insights from our handicapping team</p>
        </div>
        <div class="art-count-badge">
            {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }}
        </div>
    </div>
</div>

{{-- Sport Filter --}}
<div class="art-filter-bar">
    <div class="art-filter-inner">
        <a href="{{ route('articles') }}" class="af-tab {{ !$sport ? 'active' : '' }}">All Sports</a>
        @foreach(['NFL','NBA','MLB','NHL','NCAAF','NCAAB'] as $s)
        <a href="{{ route('articles', ['sport' => $s]) }}" class="af-tab {{ $sport === $s ? 'active' : '' }}">{{ $s }}</a>
        @endforeach
    </div>
</div>

{{-- Body --}}
<div class="art-body">
    <div class="art-container">

        @if($articles->count())

            {{-- Featured first article --}}
            @php $featured = $articles->first(); $rest = $articles->skip(1); @endphp

            <a href="{{ route('article.show', $featured) }}" class="art-featured">
                <div class="art-feat-img">
                    @if($featured->featured_image)
                        <img src="{{ asset('storage/'.$featured->featured_image) }}" alt="{{ $featured->title }}">
                    @else
                        <div class="art-feat-img-placeholder">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="rgba(251,2,8,.2)" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                        </div>
                    @endif
                    <div class="feat-sport-overlay">
                        <span class="feat-badge feat-badge-sport">{{ $featured->sport }}</span>
                        @if($featured->is_premium)<span class="feat-badge feat-badge-premium">Premium</span>@endif
                    </div>
                </div>
                <div class="art-feat-body">
                    <div>
                        <div class="feat-label">Featured Article</div>
                        <h2 class="feat-title">{{ $featured->title }}</h2>
                        <p class="feat-excerpt">{{ Str::limit(strip_tags($featured->excerpt ?? ''), 180) }}</p>
                    </div>
                    <div class="feat-meta">
                        <div class="feat-author">
                            <div class="feat-avatar">{{ strtoupper(substr($featured->author ?? 'H', 0, 1)) }}</div>
                            <div>
                                <div class="feat-author-name">{{ $featured->author ?? 'H911 Staff' }}</div>
                                <div class="feat-date">{{ $featured->published_at?->format('M d, Y') }}</div>
                            </div>
                        </div>
                        <span class="feat-read-btn">
                            Read Article
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </div>
            </a>

            {{-- Rest of articles grid --}}
            @if($rest->count())
            <div class="art-grid">
                @foreach($rest as $article)
                <a href="{{ route('article.show', $article) }}" class="art-card">
                    <div class="art-card-img">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/'.$article->featured_image) }}" alt="{{ $article->title }}">
                        @else
                            <div class="art-card-img-placeholder">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                            </div>
                        @endif
                        @if($article->sport)
                        <span class="art-card-sport">{{ $article->sport }}</span>
                        @endif
                        <span class="art-card-date-overlay">{{ $article->published_at?->format('M d, Y') }}</span>
                    </div>
                    <div class="art-card-body">
                        @if($article->category)
                        <div class="art-card-cat">{{ $article->category }}</div>
                        @endif
                        <h3 class="art-card-title">{{ Str::limit($article->title, 70) }}</h3>
                        <p class="art-card-excerpt">{{ Str::limit(strip_tags($article->excerpt ?? ''), 95) }}</p>
                        <div class="art-card-footer">
                            <div class="art-card-author">
                                <div class="art-card-avatar">{{ strtoupper(substr($article->author ?? 'H', 0, 1)) }}</div>
                                <span class="art-card-author-name">{{ $article->author ?? 'H911 Staff' }}</span>
                            </div>
                            <div class="art-card-arrow">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(251,2,8,.8)" stroke-width="2.5" stroke-linecap="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

        @else
        <div class="art-grid">
            <div class="art-empty">
                <div class="art-empty-icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter:drop-shadow(0 0 8px rgba(251,2,8,.55))"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></div>
                <h3>No Articles Yet</h3>
                <p>Expert picks and analysis articles are coming soon. Check back shortly.</p>
            </div>
        </div>
        @endif

        {{-- Pagination --}}
        @if($articles->hasPages())
        <div class="art-pagination">
            {{ $articles->appends(request()->query())->links() }}
        </div>
        @endif

    </div>
</div>
@endsection
