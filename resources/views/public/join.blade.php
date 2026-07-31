@extends('layouts.public')
@section('title', 'Packages | Handicapper911')

@section('content')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}

@keyframes fadeUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:none} }
@keyframes whaleBob { 0%,100%{transform:translateY(0) rotate(-2deg)} 50%{transform:translateY(-7px) rotate(2deg)} }
@keyframes popIn    { 0%{opacity:0;transform:scale(.95) translateY(10px)} 100%{opacity:1;transform:none} }
@keyframes shimmer  { 0%{left:-100%} 100%{left:200%} }

/* ── PAGE HEADER ── */
.jh-bar{background:#000;border-bottom:1px solid rgba(255,255,255,.07);padding:32px 0;}
.jh-inner{max-width:1200px;margin:0 auto;padding:0 28px;display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;}
.jh-left h1{font-family:var(--bk);font-size:clamp(30px,4vw,48px);letter-spacing:2px;color:#fff;line-height:1;margin:0 0 7px;}
.jh-left p{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.3);margin:0;}
.jh-stat{background:#0c0c0c;border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:18px 24px;display:flex;align-items:center;gap:24px;animation:fadeUp .5s ease both;}
.jh-stat-divider{width:1px;height:38px;background:rgba(255,255,255,.07);}
.jh-track{font-family:var(--ar);font-size:9px;font-weight:800;letter-spacing:1.8px;text-transform:uppercase;color:rgba(255,255,255,.22);margin-bottom:6px;}
.jh-units{font-family:var(--bk);font-size:38px;letter-spacing:1px;color:var(--red);line-height:1;display:flex;align-items:baseline;gap:6px;}
.jh-units-label{font-family:var(--ar);font-size:14px;font-weight:700;color:rgba(255,255,255,.4);letter-spacing:0;}
.jh-desc{font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.28);line-height:1.65;max-width:220px;}

/* ── WHALE CARD ── */
.whale-section{background:#000;width:100%;}
.whale-wrap{max-width:1200px;margin:0 auto;padding:28px 28px 0;}
.whale-card{border-radius:16px;overflow:hidden;border:1px solid rgba(251,2,8,.35);position:relative;background:#0f0f0f;animation:fadeUp .5s .1s ease both;}
.whale-card-stripe{height:3px;background:linear-gradient(90deg,transparent,var(--red) 30%,#f87171 50%,var(--red) 70%,transparent);}
.whale-card-inner{padding:28px 32px;display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;}
.whale-card-inner::after{content:'';position:absolute;top:0;right:0;width:35%;height:100%;background:radial-gradient(ellipse at right center,rgba(251,2,8,.07),transparent);pointer-events:none;}
.whale-left{display:flex;align-items:center;gap:20px;position:relative;z-index:1;}
.whale-circle{width:64px;height:64px;border-radius:50%;background:rgba(251,2,8,.1);border:1.5px solid rgba(251,2,8,.3);display:flex;align-items:center;justify-content:center;font-size:1.9rem;flex-shrink:0;animation:whaleBob 3s ease-in-out infinite;}
.whale-tag{font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:7px;}
.whale-title{font-family:var(--bk);font-size:clamp(22px,3vw,34px);letter-spacing:2px;color:#fff;line-height:1;margin-bottom:6px;}
.whale-sub{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.4);margin-bottom:14px;}
.whale-pills{display:flex;gap:8px;flex-wrap:wrap;}
.whale-pill{font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:.7px;text-transform:uppercase;border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.6);border-radius:20px;padding:4px 12px;display:flex;align-items:center;gap:5px;transition:border-color .15s,color .15s;}
.whale-pill:hover{border-color:rgba(251,2,8,.45);color:#fff;}
.whale-right{text-align:center;flex-shrink:0;position:relative;z-index:1;}
.whale-price-big{font-family:var(--bk);font-size:clamp(40px,5vw,60px);letter-spacing:2px;color:#fff;line-height:1;margin-bottom:4px;}
.whale-perday{font-family:var(--ar);font-size:11.5px;color:rgba(255,255,255,.3);margin-bottom:18px;}
.whale-cta-btn{display:inline-block;padding:12px 30px;background:var(--red);color:#fff;border-radius:9px;font-family:var(--ar);font-weight:800;font-size:14px;cursor:pointer;border:none;transition:opacity .15s;text-decoration:none;position:relative;overflow:hidden;}
.whale-cta-btn::after{content:'';position:absolute;top:0;left:-100%;width:50%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.15),transparent);animation:shimmer 2.5s ease-in-out 1s infinite;}
.whale-cta-btn:hover{opacity:.88;color:#fff;}

/* ── BILLING NOTICE ── */
.billing-section{background:#000;width:100%;border-top:1px solid rgba(255,255,255,.06);border-bottom:1px solid rgba(255,255,255,.06);}
.billing-bar{max-width:1200px;margin:0 auto;padding:14px 28px;text-align:center;font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.25);}
.billing-bar strong{color:rgba(255,255,255,.5);}
.billing-bar a{color:var(--red);text-decoration:none;}

/* ── PACKAGE GRID ── */
.pkg-section{background:#000;width:100%;padding:24px 0 64px;}
.pkg-container{max-width:1200px;margin:0 auto;padding:0 28px;}
.pkg-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;}
@media(max-width:900px){.pkg-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:540px){.pkg-grid{grid-template-columns:1fr;}}

/* ── PACKAGE CARD ── */
.pkg-card{
    background:#0d0d0d;
    border:1px solid rgba(255,255,255,.09);
    border-radius:14px;padding:0;
    display:flex;flex-direction:column;position:relative;overflow:hidden;
    transition:border-color .2s,transform .2s,box-shadow .2s;
    animation:popIn .45s ease both;
}
.pkg-card:hover{border-color:rgba(251,2,8,.3);transform:translateY(-3px);box-shadow:0 16px 40px rgba(0,0,0,.5);}
.pkg-card-accent{height:3px;width:100%;background:var(--red);}
.pkg-card-accent-green{background:#16a34a;}

.pkg-card-top-badge{
    position:absolute;top:3px;left:50%;transform:translateX(-50%);
    background:var(--red);color:#fff;
    font-family:var(--ar);font-size:9px;font-weight:800;letter-spacing:.7px;text-transform:uppercase;
    padding:4px 14px;border-radius:0 0 8px 8px;white-space:nowrap;z-index:2;
}

.pkg-card-head{padding:16px 16px 0;display:flex;align-items:center;justify-content:space-between;}
.pkg-card-logo{width:28px;height:28px;object-fit:contain;opacity:.7;filter:brightness(0) invert(1);}
.pkg-tier-badge{font-family:var(--ar);font-size:9px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;background:rgba(251,2,8,.15);color:var(--red);border:1px solid rgba(251,2,8,.25);border-radius:20px;padding:3px 10px;white-space:nowrap;}
.pkg-tier-badge-green{background:rgba(22,163,74,.12);color:#16a34a;border-color:rgba(22,163,74,.25);}

.pkg-card-body{padding:14px 16px 18px;flex:1;display:flex;flex-direction:column;}
.pkg-card-name{font-family:var(--ar);font-size:17px;font-weight:900;color:var(--red);margin-bottom:2px;line-height:1;}
.pkg-card-name-green{color:#16a34a;}
.pkg-card-access{font-family:var(--ar);font-size:11px;color:rgba(255,255,255,.28);margin-bottom:14px;}
.pkg-card-price{font-family:var(--bk);font-size:40px;letter-spacing:1px;color:#fff;line-height:1;margin-bottom:2px;}
.pkg-card-perday{font-family:var(--ar);font-size:11px;color:rgba(255,255,255,.2);margin-bottom:14px;}
.pkg-card-divider{height:1px;background:rgba(255,255,255,.07);margin:0 -16px 14px;}

/* CTA buttons */
.pkg-btn{display:block;width:100%;text-align:center;padding:11px;border-radius:8px;font-family:var(--ar);font-weight:800;font-size:13px;cursor:pointer;transition:all .15s;text-decoration:none;margin-bottom:14px;border:1.5px solid var(--red);}
.pkg-btn-outline{background:transparent;color:var(--red);}
.pkg-btn-outline:hover{background:var(--red);color:#fff;}
.pkg-btn-fill{background:var(--red);color:#fff;}
.pkg-btn-fill:hover{opacity:.88;color:#fff;}
.pkg-btn-green{border-color:#16a34a;color:#16a34a;background:transparent;}
.pkg-btn-green:hover{background:#16a34a;color:#fff;}
.pkg-btn-locked{background:transparent;color:rgba(255,255,255,.2);border-color:rgba(255,255,255,.1);cursor:default;}

/* Feature list */
.pkg-feats{list-style:none;padding:0;margin:0;flex:1;}
.pkg-feat-row{display:flex;align-items:center;gap:9px;padding:5.5px 0;font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.55);border-bottom:1px solid rgba(255,255,255,.05);}
.pkg-feat-row:last-child{border-bottom:none;}

/* footnote */
.pkg-footnote{text-align:center;font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.2);margin-top:28px;line-height:1.7;}
.pkg-footnote a{color:var(--red);text-decoration:none;}
.pkg-footnote button{background:none;border:none;color:var(--red);font-size:12px;cursor:pointer;font-family:var(--ar);}

@media(max-width:768px){
    .whale-card-inner{flex-direction:column;text-align:center;}
    .whale-left{flex-direction:column;text-align:center;}
    .whale-pills{justify-content:center;}
    .jh-inner{flex-direction:column;gap:20px;}
    .whale-wrap{padding:20px 20px 0;}
    .pkg-container{padding:0 20px;}
}
</style>

@php
$starsMap = [
    'free-trial'=>1,'1-week'=>2,'2-weeks'=>3,'monthly'=>4,
    '2-months'=>4,'quarterly'=>5,'semi-annual'=>5,
    '9-months'=>7,'12-months'=>10,'whale-package'=>10,
];
$whale = $whalePackages->first();
$freeTrialPkg = $packages->firstWhere('slug','free-trial');
$paidPkgs = $packages->reject(fn($p) => $p->slug === 'free-trial')->values();
@endphp

{{-- PAGE HEADER --}}
<div class="jh-bar">
    <div class="jh-inner">
        <div class="jh-left">
            <h1>Membership Packages</h1>
            <p>Start free. Upgrade anytime. No contracts.</p>
        </div>
        <div class="jh-stat">
            <div>
                <div class="jh-track">3 Years Track Record</div>
                <div class="jh-units">+150 <span class="jh-units-label">Units</span></div>
            </div>
            <div class="jh-stat-divider"></div>
            <div class="jh-desc">A $100 bettor turned $15,000+ in profit following our picks.</div>
        </div>
    </div>
</div>

{{-- WHALE CARD --}}
<div class="whale-section"><div class="whale-wrap">
    <div class="whale-card">
        <div class="whale-card-stripe"></div>
        <div class="whale-card-inner">
            <div class="whale-left">
                <div class="whale-circle">🐋</div>
                <div>
                    <div class="whale-tag">Ultimate Access</div>
                    <div class="whale-title">Whale Package</div>
                    <div class="whale-sub">Every pick. Every star tier. One price, for a full year.</div>
                    <div class="whale-pills">
                        <span class="whale-pill"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;display:inline-block;margin-right:4px"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> All Star Picks 1 to 10</span>
                        <span class="whale-pill"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;display:inline-block;margin-right:4px"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> Priority Support</span>
                        @if($whale)<span class="whale-pill"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;display:inline-block;margin-right:4px"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> {{ $whale->duration ?? '1 Year' }} Access</span>@else<span class="whale-pill"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;display:inline-block;margin-right:4px"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> 1 Year Access</span>@endif
                        <span class="whale-pill">✓ No Recurring Charges</span>
                    </div>
                </div>
            </div>
            <div class="whale-right">
                <div class="whale-price-big">${{ $whale ? number_format($whale->price,2) : '999.99' }}</div>
                <div class="whale-perday">
                    @if($whale && $whale->duration_days)
                        ~${{ number_format($whale->price / $whale->duration_days, 2) }} per day. One-time charge.
                    @else
                        ~$2.74 per day. One-time charge.
                    @endif
                </div>
                @auth
                <a href="{{ route('cashier', ['package'=>'whale-package']) }}" class="whale-cta-btn">Become a Whale</a>
                @else
                <button onclick="openModal('join')" class="whale-cta-btn">Become a Whale</button>
                @endauth
            </div>
        </div>
    </div>
</div></div>{{-- close whale-wrap + whale-section --}}

{{-- BILLING NOTICE --}}
<div class="billing-section">
    <div class="billing-bar">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;display:inline-block;margin-right:5px"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> All packages are <strong>one-time charges</strong>. No auto-renewal. No surprises. &nbsp;|&nbsp;
        <a href="{{ route('refund-policy') }}">Refund Policy</a> &nbsp;|&nbsp;
        <a href="{{ route('cancellation-policy') }}">Cancellation</a> &nbsp;|&nbsp;
        <a href="{{ route('delivery-policy') }}">Delivery Policy</a>
    </div>
</div>

{{-- PACKAGES --}}
<div class="pkg-section">
    <div class="pkg-container">
        <div class="pkg-grid">

            {{-- Free Trial --}}
            @if($freeTrialPkg)
            @php
                $fFeats = is_array($freeTrialPkg->features) ? $freeTrialPkg->features
                        : ['Full access for 7 days','All Sport Picks','Simulation Model Access','Daily Consensus Data','No credit card required'];
            @endphp
            <div class="pkg-card" style="animation-delay:0ms;border-color:rgba(22,163,74,.2);">
                <div class="pkg-card-accent pkg-card-accent-green"></div>
                <div class="pkg-card-head">
                    <img src="{{ asset('images/Logo.png') }}" class="pkg-card-logo" alt="H911"
                         onerror="this.style.display='none';">
                    <span class="pkg-tier-badge pkg-tier-badge-green">1 Star Picks Access</span>
                </div>
                <div class="pkg-card-body">
                    <div class="pkg-card-name pkg-card-name-green">Free Trial</div>
                    <div class="pkg-card-access">7 Days Access. No card needed.</div>
                    <div class="pkg-card-price">$0</div>
                    <div class="pkg-card-perday">Free for 7 days</div>
                    @auth
                    <div class="pkg-btn pkg-btn-locked" style="display:flex;align-items:center;justify-content:center;gap:6px;">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" stroke="rgba(255,255,255,.2)" stroke-width="2"/><path stroke="rgba(255,255,255,.2)" stroke-width="2" stroke-linecap="round" d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        Trial Already Used
                    </div>
                    @else
                    <button onclick="openModal('join')" class="pkg-btn pkg-btn-green">Start Free Trial</button>
                    @endauth
                    <div class="pkg-card-divider"></div>
                    <ul class="pkg-feats">
                        @foreach($fFeats as $feat)
                        <li class="pkg-feat-row">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" style="flex-shrink:0;"><circle cx="8" cy="8" r="8" fill="rgba(22,163,74,.18)"/><polyline points="5,8.5 7,10.5 11,6" stroke="#16a34a" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
                            {{ $feat }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Paid Packages --}}
            @foreach($paidPkgs as $i => $pkg)
            @php
                $stars    = $starsMap[$pkg->slug] ?? 4;
                $perDay   = ($pkg->duration_days && $pkg->duration_days > 0)
                            ? number_format($pkg->price / $pkg->duration_days, 2) : null;
                $feats    = is_array($pkg->features) ? $pkg->features
                          : ['Full access for '.$pkg->duration,'All Sport Picks','Simulation Model Access','Daily Consensus Data','No credit card required'];
                $isPopular = $pkg->slug === 'monthly';
                $isBest    = in_array($pkg->slug, ['semi-annual','12-months']);
                $isGreat   = in_array($pkg->slug, ['quarterly','9-months']);
                $delay     = ($i + ($freeTrialPkg ? 1 : 0)) * 55;
            @endphp
            <div class="pkg-card" style="animation-delay:{{ $delay }}ms;{{ $isPopular ? 'border-color:rgba(251,2,8,.35);' : '' }}">

                @if($isPopular)<div class="pkg-card-top-badge">Most Popular</div>
                @elseif($isBest)<div class="pkg-card-top-badge" style="background:#0ea5e9;">Best Value</div>
                @elseif($isGreat)<div class="pkg-card-top-badge" style="background:#7c3aed;">Great Value</div>
                @endif

                <div class="pkg-card-accent"></div>

                <div class="pkg-card-head" style="{{ ($isPopular||$isBest||$isGreat) ? 'margin-top:6px;' : '' }}">
                    <img src="{{ asset('images/Logo.png') }}" class="pkg-card-logo" alt="H911"
                         onerror="this.style.display='none';">
                    <span class="pkg-tier-badge">
                        {{ $stars >= 10 ? 'All Picks 1 to 10 Stars' : '1 to '.$stars.' Star Picks' }}
                    </span>
                </div>

                <div class="pkg-card-body">
                    <div class="pkg-card-name">{{ $pkg->name }}</div>
                    <div class="pkg-card-access">{{ $pkg->duration ?? '' }} Access</div>
                    <div class="pkg-card-price">${{ number_format($pkg->price, 2) }}</div>
                    <div class="pkg-card-perday">{{ $perDay ? '~$'.$perDay.' per day' : '' }}</div>

                    @auth
                    <a href="{{ route('cashier', ['package' => $pkg->slug]) }}"
                       class="pkg-btn {{ $isPopular ? 'pkg-btn-fill' : 'pkg-btn-outline' }}">
                        Get Started
                    </a>
                    @else
                    <button onclick="openModal('join')"
                            class="pkg-btn {{ $isPopular ? 'pkg-btn-fill' : 'pkg-btn-outline' }}">
                        Get Started
                    </button>
                    @endauth

                    <div class="pkg-card-divider"></div>

                    <ul class="pkg-feats">
                        @foreach($feats as $feat)
                        <li class="pkg-feat-row">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" style="flex-shrink:0;"><circle cx="8" cy="8" r="8" fill="rgba(251,2,8,.12)"/><polyline points="5,8.5 7,10.5 11,6" stroke="#FB0208" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
                            {{ $feat }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach

        </div>

        <p class="pkg-footnote">
            All packages are one-time charges. No auto-renewal. Ever. &nbsp;|&nbsp;
            Questions? <a href="{{ route('contact') }}">Contact Support</a>
            &nbsp;|&nbsp; Already have an account?
            <button onclick="openModal()">Log in here</button>
        </p>
    </div>
</div>

@endsection
