@extends('layouts.public')
@section('title', ($pageTitle ?? 'Coming Soon') . ' - Handicapper911')

@push('styles')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
body{background:#000;}

@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(251,2,8,.35)}50%{box-shadow:0 0 0 14px rgba(251,2,8,0)}}
@keyframes borderGlow{0%,100%{border-color:rgba(251,2,8,.2)}50%{border-color:rgba(251,2,8,.55)}}
@keyframes scanLine{0%{top:-100%}100%{top:200%}}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes gridFade{from{opacity:0}to{opacity:1}}

.cs-wrap{
    min-height:calc(100vh - 90px);
    background:#000;
    display:flex;align-items:center;justify-content:center;
    padding:60px 20px;
    position:relative;overflow:hidden;
}

/* Background grid */
.cs-grid{
    position:absolute;inset:0;
    background-image:
        linear-gradient(rgba(251,2,8,.04) 1px,transparent 1px),
        linear-gradient(90deg,rgba(251,2,8,.04) 1px,transparent 1px);
    background-size:60px 60px;
    animation:gridFade 1.2s ease both;
}
/* Radial glow behind card */
.cs-glow{
    position:absolute;top:50%;left:50%;
    transform:translate(-50%,-50%);
    width:600px;height:400px;
    background:radial-gradient(ellipse,rgba(251,2,8,.09) 0%,transparent 70%);
    pointer-events:none;
}

/* Card */
.cs-card{
    position:relative;z-index:2;
    max-width:560px;width:100%;
    background:#0d0d0d;
    border:1px solid rgba(251,2,8,.2);
    border-radius:16px;
    padding:52px 44px 44px;
    text-align:center;
    overflow:hidden;
    animation:borderGlow 3s ease-in-out infinite;
}
/* Scan line effect */
.cs-card::before{
    content:'';position:absolute;left:0;right:0;height:2px;
    background:linear-gradient(90deg,transparent,rgba(251,2,8,.35),transparent);
    animation:scanLine 4s linear infinite;
    pointer-events:none;
}
/* Top red stripe */
.cs-card::after{
    content:'';position:absolute;top:0;left:0;right:0;height:3px;
    background:linear-gradient(90deg,transparent,var(--red) 30%,#ff6060 50%,var(--red) 70%,transparent);
}

/* Icon */
.cs-icon-wrap{
    width:80px;height:80px;border-radius:50%;
    background:rgba(251,2,8,.07);border:1.5px solid rgba(251,2,8,.22);
    display:flex;align-items:center;justify-content:center;
    margin:0 auto 28px;
    animation:float 4s ease-in-out infinite, pulse 2.4s ease-in-out infinite;
    position:relative;
}
.cs-icon-wrap::before{
    content:'';position:absolute;inset:-6px;border-radius:50%;
    border:1px solid rgba(251,2,8,.1);
}
.cs-icon-wrap svg{
    width:36px;height:36px;stroke:#fff;stroke-width:1.5;
    stroke-linecap:round;stroke-linejoin:round;fill:none;
    filter:drop-shadow(0 0 8px rgba(251,2,8,.4));
}

/* Badge */
.cs-badge{
    display:inline-flex;align-items:center;gap:7px;
    background:rgba(251,2,8,.08);border:1px solid rgba(251,2,8,.25);
    color:var(--red);font-family:var(--ar);font-size:10.5px;font-weight:800;
    text-transform:uppercase;letter-spacing:1.2px;
    padding:5px 16px;border-radius:5px;margin-bottom:22px;
    animation:fadeUp .5s .1s ease both;
}
.cs-badge-dot{
    width:5px;height:5px;border-radius:50%;background:var(--red);
    animation:blink 1.4s ease-in-out infinite;
}

/* Title */
.cs-title{
    font-family:var(--bk);font-size:clamp(2.2rem,6vw,3.6rem);
    letter-spacing:2px;color:#fff;line-height:1;
    margin-bottom:6px;
    animation:fadeUp .5s .2s ease both;
}
.cs-title span{color:var(--red);}

/* Subtitle */
.cs-sub{
    font-family:var(--bk);font-size:1.15rem;letter-spacing:1.5px;
    color:rgba(255,255,255,.25);margin-bottom:20px;
    animation:fadeUp .5s .3s ease both;
}

/* Description */
.cs-desc{
    font-family:var(--ar);font-size:14.5px;color:rgba(255,255,255,.4);
    line-height:1.75;margin-bottom:36px;
    animation:fadeUp .5s .35s ease both;
}

/* Divider */
.cs-div{
    height:1px;
    background:linear-gradient(90deg,transparent,rgba(251,2,8,.2),transparent);
    margin-bottom:32px;
    animation:fadeUp .5s .4s ease both;
}

/* Available now label */
.cs-avail-label{
    font-family:var(--ar);font-size:10.5px;font-weight:700;
    color:rgba(255,255,255,.2);text-transform:uppercase;letter-spacing:1px;
    margin-bottom:14px;
    animation:fadeUp .5s .45s ease both;
}

/* Links */
.cs-links{
    display:flex;gap:10px;justify-content:center;flex-wrap:wrap;
    animation:fadeUp .5s .5s ease both;
}
.cs-link{
    font-family:var(--ar);font-size:13px;font-weight:600;
    padding:9px 22px;border-radius:7px;text-decoration:none;
    transition:all .18s;
}
.cs-link-primary{
    background:var(--red);color:#fff;
}
.cs-link-primary:hover{opacity:.88;color:#fff;}
.cs-link-sec{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.09);
    color:rgba(255,255,255,.55);
}
.cs-link-sec:hover{background:rgba(255,255,255,.09);color:#fff;}

@media(max-width:580px){
    .cs-card{padding:40px 24px 32px;}
    .cs-title{font-size:2rem;}
}
</style>
@endpush

@section('content')
<div class="cs-wrap">
    <div class="cs-grid"></div>
    <div class="cs-glow"></div>

    <div class="cs-card">
        <div class="cs-icon-wrap">
            @switch($pageIconKey ?? 'default')
            @case('tools')
                {{-- Sliders / controls --}}
                <svg viewBox="0 0 24 24"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><circle cx="4" cy="12" r="2"/><circle cx="12" cy="10" r="2"/><circle cx="20" cy="14" r="2"/></svg>
                @break
            @case('consensus')
                {{-- Bar chart with data flow --}}
                <svg viewBox="0 0 24 24"><rect x="3" y="12" width="4" height="9" rx="1"/><rect x="10" y="6" width="4" height="15" rx="1"/><rect x="17" y="9" width="4" height="12" rx="1"/><polyline points="3 8 8 5 13 7 21 3"/></svg>
                @break
            @case('trends')
                {{-- Trend line / chart up --}}
                <svg viewBox="0 0 24 24"><polyline points="2 18 8 11 13 15 22 5"/><polyline points="16 5 22 5 22 11"/><circle cx="8" cy="11" r="1.5" fill="rgba(251,2,8,.6)" stroke="rgba(251,2,8,.9)"/><circle cx="13" cy="15" r="1.5" fill="rgba(255,255,255,.2)" stroke="rgba(255,255,255,.6)"/></svg>
                @break
            @default
                {{-- Rocket / launch --}}
                <svg viewBox="0 0 24 24"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2l2.83-2.83L7.33 13.67 4.5 16.5z"/><path d="M12 15l-3-3a22 22 0 012-3.95A12.88 12.88 0 0122 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 01-4 2z"/><circle cx="17" cy="7" r="1.5" fill="rgba(251,2,8,.5)" stroke="rgba(251,2,8,.9)"/></svg>
            @endswitch
        </div>

        <div class="cs-badge">
            <span class="cs-badge-dot"></span>
            Coming Soon
        </div>

        <div class="cs-title">{{ $pageTitle ?? 'Coming' }} <span>Soon</span></div>
        <div class="cs-sub">Handicapper 911</div>

        <p class="cs-desc">{{ $pageDesc ?? "We're putting the finishing touches on this feature. Check back soon — it'll be worth the wait." }}</p>

        <div class="cs-div"></div>

        <div class="cs-avail-label">Available Now</div>
        <div class="cs-links">
            <a href="{{ route('picks') }}" class="cs-link cs-link-primary">Expert Picks</a>
            <a href="{{ route('articles') }}" class="cs-link cs-link-sec">Articles</a>
            <a href="{{ route('join') }}" class="cs-link cs-link-sec">Packages</a>
        </div>
    </div>
</div>
@endsection
