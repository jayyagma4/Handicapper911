@extends('layouts.public')
@section('title', 'About | Handicapper911')

@section('content')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}

@keyframes fadeUp   { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:none} }
@keyframes slideIn  { from{opacity:0;transform:translateX(-14px)} to{opacity:1;transform:none} }
@keyframes countUp  { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }

/* ── HERO ── */
.ab-hero{background:#000;padding:64px 0 56px;text-align:center;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-hero::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#FB0208 30%,#f87171 50%,#FB0208 70%,transparent);}
.ab-hero::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 70% 60% at 50% 0%,rgba(251,2,8,.05),transparent);pointer-events:none;}
.ab-hero-inner{max-width:1100px;margin:0 auto;padding:0 24px;position:relative;z-index:1;}
.ab-eyebrow{font-family:var(--ar);font-size:11px;font-weight:800;letter-spacing:2.5px;text-transform:uppercase;color:var(--red);margin-bottom:14px;display:inline-flex;align-items:center;gap:8px;animation:slideIn .5s ease both;}
.ab-eyebrow::before,.ab-eyebrow::after{content:'';display:block;width:20px;height:2px;background:var(--red);}
.ab-hero h1{font-family:var(--bk);font-size:clamp(50px,7vw,88px);letter-spacing:3px;color:#fff;line-height:1;margin:0 0 18px;animation:fadeUp .5s .1s ease both;}
.ab-hero-sub{font-family:var(--ar);font-size:16px;color:rgba(255,255,255,.38);line-height:1.75;max-width:640px;margin:0 auto;animation:fadeUp .5s .2s ease both;}
.ab-hero-sub strong{color:#fff;}

/* ── FEATURE CARDS ── */
.ab-features{background:#000;padding:0 0 0;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-features-inner{max-width:1100px;margin:0 auto;padding:0 24px;}
.ab-feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:rgba(255,255,255,.06);}
@media(max-width:700px){.ab-feat-grid{grid-template-columns:1fr;}}
.ab-feat-card{background:#000;padding:36px 28px;position:relative;overflow:hidden;transition:background .2s;}
.ab-feat-card:hover{background:#0a0a0a;}
.ab-feat-ico{width:44px;height:44px;border-radius:10px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;margin-bottom:16px;}
.ab-feat-ico svg{width:22px;height:22px;stroke:var(--red);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round;}
.ab-feat-label{font-family:var(--ar);font-size:10px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:8px;}
.ab-feat-title{font-family:var(--bk);font-size:22px;letter-spacing:1px;color:#fff;margin-bottom:10px;line-height:1.1;}
.ab-feat-text{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.35);line-height:1.75;margin-bottom:20px;}
.ab-feat-stats{display:flex;gap:20px;flex-wrap:wrap;}
.ab-feat-stat-val{font-family:var(--bk);font-size:26px;letter-spacing:1px;color:var(--red);line-height:1;}
.ab-feat-stat-label{font-family:var(--ar);font-size:10px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:rgba(255,255,255,.25);margin-top:3px;}
.ab-feat-cta{display:inline-block;padding:10px 22px;background:var(--red);color:#fff;border-radius:8px;font-family:var(--ar);font-weight:800;font-size:13px;text-decoration:none;transition:opacity .15s;}
.ab-feat-cta:hover{opacity:.88;color:#fff;}

/* ── OUR STORY ── */
.ab-story{background:#000;padding:80px 0;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-story-inner{max-width:1100px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:380px 1fr;gap:56px;align-items:center;}
@media(max-width:860px){.ab-story-inner{grid-template-columns:1fr;gap:32px;}}
.ab-story-img-wrap{border-radius:14px;overflow:hidden;border:1px solid rgba(255,255,255,.1);aspect-ratio:4/3;position:relative;}
.ab-story-img-bg{position:absolute;inset:0;background-size:cover;background-position:center;}
.ab-story-img-overlay{position:absolute;inset:0;background:linear-gradient(160deg,rgba(0,0,0,.55) 0%,rgba(0,0,0,.3) 50%,rgba(251,2,8,.12) 100%);}
.ab-story-img-content{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:flex-end;padding:28px;}
.ab-story-stat-row{display:flex;gap:24px;}
.ab-story-stat-box{background:rgba(0,0,0,.65);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:14px 20px;}
.ab-story-stat-val{font-family:var(--bk);font-size:32px;letter-spacing:1px;color:var(--red);line-height:1;}
.ab-story-stat-lbl{font-family:var(--ar);font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-top:4px;}
.ab-section-eyebrow{font-family:var(--ar);font-size:10px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:var(--red);margin-bottom:10px;display:flex;align-items:center;gap:8px;}
.ab-section-eyebrow::before{content:'';display:block;width:20px;height:2px;background:var(--red);}
.ab-section-title{font-family:var(--bk);font-size:clamp(34px,4vw,52px);letter-spacing:2px;color:#fff;line-height:1.05;margin:0 0 18px;}
.ab-story-text{font-family:var(--ar);font-size:14.5px;color:rgba(255,255,255,.42);line-height:1.85;}
.ab-story-text p{margin-bottom:14px;}
.ab-story-text strong{color:rgba(255,255,255,.75);}

/* ── HOW IT WORKS ── */
.ab-how{background:#060606;padding:80px 0;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-how-inner{max-width:1100px;margin:0 auto;padding:0 24px;}
.ab-how-head{text-align:center;margin-bottom:48px;}
.ab-how-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;background:rgba(255,255,255,.06);border-radius:14px;overflow:hidden;}
@media(max-width:700px){.ab-how-grid{grid-template-columns:1fr;}}
.ab-how-step{background:#060606;padding:40px 28px;position:relative;transition:background .2s;}
.ab-how-step:hover{background:#0c0c0c;}
.ab-step-num{font-family:var(--ar);font-size:11px;font-weight:800;letter-spacing:1px;color:rgba(255,255,255,.15);margin-bottom:16px;}
.ab-step-ico{width:42px;height:42px;border-radius:10px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;margin-bottom:14px;}
.ab-step-ico svg{width:20px;height:20px;stroke:var(--red);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round;}
.ab-step-label{font-family:var(--ar);font-size:10px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:6px;}
.ab-step-title{font-family:var(--bk);font-size:24px;letter-spacing:1px;color:#fff;margin-bottom:10px;}
.ab-step-text{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.35);line-height:1.75;}
.ab-step-arrow{position:absolute;top:50%;right:-1px;transform:translateY(-50%);width:24px;height:24px;color:rgba(251,2,8,.25);}
@media(max-width:700px){.ab-step-arrow{display:none;}}

/* ── WHY CHOOSE ── */
.ab-why{background:#000;padding:80px 0;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-why-inner{max-width:1100px;margin:0 auto;padding:0 24px;}
.ab-why-head{text-align:center;margin-bottom:48px;}
.ab-why-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;}
@media(max-width:860px){.ab-why-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:480px){.ab-why-grid{grid-template-columns:1fr;}}
.ab-why-card{background:#0a0a0a;border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:28px 22px;text-align:center;transition:border-color .2s,transform .2s;}
.ab-why-card:hover{border-color:rgba(251,2,8,.22);transform:translateY(-3px);}
.ab-why-ico{width:52px;height:52px;border-radius:12px;background:rgba(251,2,8,.08);border:1px solid rgba(251,2,8,.14);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
.ab-why-ico svg{width:24px;height:24px;stroke:var(--red);fill:none;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round;}
.ab-why-title{font-family:var(--ar);font-size:13px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;color:var(--red);margin-bottom:8px;}
.ab-why-text{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.35);line-height:1.7;}

/* ── OUR COMMITMENT ── */
.ab-commit{background:#060606;padding:80px 0;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-commit-inner{max-width:780px;margin:0 auto;padding:0 24px;text-align:center;}
.ab-commit-inner .ab-section-title{margin-bottom:18px;}
.ab-commit-text{font-family:var(--ar);font-size:15px;color:rgba(255,255,255,.42);line-height:1.85;}
.ab-commit-text strong{color:#fff;}
.ab-commit-guarantee{margin-top:32px;background:#0c0c0c;border:1px solid rgba(251,2,8,.18);border-radius:12px;padding:24px 28px;display:flex;align-items:flex-start;gap:16px;text-align:left;}
.ab-commit-guarantee-ico{width:44px;height:44px;border-radius:10px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;margin-top:2px;}
.ab-commit-guarantee-title{font-family:var(--ar);font-size:14px;font-weight:800;color:#fff;margin-bottom:5px;}
.ab-commit-guarantee-text{font-family:var(--ar);font-size:13.5px;color:rgba(255,255,255,.38);line-height:1.7;}
.ab-commit-guarantee-text strong{color:#fff;}

/* ── EXPERTS ── */
.ab-experts{background:#000;padding:80px 0;border-bottom:1px solid rgba(255,255,255,.06);}
.ab-experts-inner{max-width:1100px;margin:0 auto;padding:0 24px;}
.ab-experts-head{text-align:center;margin-bottom:40px;}
.ab-experts-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(260px,100%),1fr));gap:18px;}
.ab-exp-card{background:#0a0a0a;border:1px solid rgba(255,255,255,.07);border-radius:12px;padding:28px 22px;display:flex;flex-direction:column;align-items:center;text-align:center;transition:border-color .2s,transform .2s;cursor:pointer;}
.ab-exp-card:hover{border-color:rgba(251,2,8,.25);transform:translateY(-2px);}
.ab-exp-avatar{width:80px;height:80px;border-radius:12px;object-fit:cover;border:2px solid rgba(251,2,8,.25);margin-bottom:16px;}
.ab-exp-avatar-fallback{width:80px;height:80px;border-radius:12px;background:rgba(251,2,8,.1);border:2px solid rgba(251,2,8,.2);display:flex;align-items:center;justify-content:center;font-family:var(--ar);font-size:28px;font-weight:800;color:var(--red);margin-bottom:16px;}
.ab-exp-name{font-family:var(--ar);font-size:15px;font-weight:800;color:#fff;margin-bottom:3px;}
.ab-exp-spec{font-family:var(--ar);font-size:10.5px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--red);margin-bottom:10px;}
.ab-exp-bio{font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.32);line-height:1.65;margin-bottom:16px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;flex:1;}
.ab-exp-link{font-family:var(--ar);font-size:12px;font-weight:700;color:rgba(255,255,255,.4);text-decoration:none;border:1px solid rgba(255,255,255,.1);border-radius:7px;padding:7px 18px;transition:all .15s;display:inline-block;}
.ab-exp-link:hover{color:#fff;border-color:rgba(251,2,8,.4);}

/* ── CTA ── */
.ab-cta{background:#060606;padding:72px 0;}
.ab-cta-inner{max-width:600px;margin:0 auto;padding:0 24px;text-align:center;}
.ab-cta h2{font-family:var(--bk);font-size:clamp(38px,5vw,64px);letter-spacing:2px;color:#fff;line-height:1;margin:0 0 14px;}
.ab-cta p{font-family:var(--ar);font-size:15px;color:rgba(255,255,255,.35);margin:0 0 28px;line-height:1.65;}
.ab-cta-btn{display:inline-block;padding:15px 44px;background:var(--red);color:#fff;border-radius:8px;font-family:var(--ar);font-weight:800;font-size:15px;text-decoration:none;transition:opacity .15s;box-shadow:0 0 24px rgba(251,2,8,.25);}
.ab-cta-btn:hover{opacity:.88;color:#fff;}
</style>

{{-- HERO --}}
<div class="ab-hero">
    <div class="ab-hero-inner">
        <div class="ab-eyebrow">About Us</div>
        <h1>Handicapper911</h1>
        <p class="ab-hero-sub">
            The premier sports handicapping service built for serious bettors.
            Our team of expert handicappers and data scientists have <strong>years of experience</strong>
            and unmatched passion for United States sports.
        </p>
    </div>
</div>

{{-- FEATURE CARDS --}}
<div class="ab-features">
    <div class="ab-features-inner">
        <div class="ab-feat-grid">

            {{-- Our Simulation Model --}}
            <div class="ab-feat-card">
                <div class="ab-feat-ico">
                    <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div class="ab-feat-label">01</div>
                <div class="ab-feat-title">Our Simulation Model</div>
                <p class="ab-feat-text">We simulate every NFL, NBA, MLB, and NHL game thousands of times to find an edge before it happens.</p>
                <div class="ab-feat-stats">
                    <div>
                        <div class="ab-feat-stat-val">+150</div>
                        <div class="ab-feat-stat-label">Units, 3 Years</div>
                    </div>
                    <div>
                        <div class="ab-feat-stat-val">$15K+</div>
                        <div class="ab-feat-stat-label">On a $100 Bettor</div>
                    </div>
                    <div>
                        <div class="ab-feat-stat-val">$150K+</div>
                        <div class="ab-feat-stat-label">On a $1,000 Bettor</div>
                    </div>
                </div>
            </div>

            {{-- What We Offer --}}
            <div class="ab-feat-card">
                <div class="ab-feat-ico">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                </div>
                <div class="ab-feat-label">02</div>
                <div class="ab-feat-title">What We Offer</div>
                <p class="ab-feat-text">Picks on NFL, NBA, MLB, NHL, XFL, PGA Golf, and NCAA Basketball &amp; Football — plus consensus data, betting trends, and expert analysis.</p>
                <p class="ab-feat-text" style="color:rgba(255,255,255,.2);font-size:12px;">Packages start at just <strong style="color:rgba(255,255,255,.5);">$24.99</strong> / month to start</p>
                <a href="{{ route('join') }}" class="ab-feat-cta">View Packages</a>
            </div>

            {{-- No Credit Card Needed --}}
            <div class="ab-feat-card">
                <div class="ab-feat-ico">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="ab-feat-label">03</div>
                <div class="ab-feat-title">No Credit Card Needed</div>
                <p class="ab-feat-text">Start your free 7-day trial and explore winning picks, analytics, and betting tools with no commitment. Without needing of credit card.</p>
                <button onclick="openModal('join')" class="ab-feat-cta" style="border:none;cursor:pointer;">Join Now</button>
            </div>

        </div>
    </div>
</div>

{{-- OUR STORY --}}
<div class="ab-story">
    <div class="ab-story-inner">
        <div class="ab-story-img-wrap">
            <div class="ab-story-img-bg" style="background-image:url('{{ asset('images/Background.jpeg') }}');"></div>
            <div class="ab-story-img-overlay"></div>
            <div class="ab-story-img-content">
                <div style="font-family:var(--bk);font-size:13px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:14px;">Proven Track Record</div>
                <div class="ab-story-stat-row">
                    <div class="ab-story-stat-box">
                        <div class="ab-story-stat-val">+150</div>
                        <div class="ab-story-stat-lbl">Units Won</div>
                    </div>
                    <div class="ab-story-stat-box">
                        <div class="ab-story-stat-val">$15K+</div>
                        <div class="ab-story-stat-lbl">$100 Bettor Profit</div>
                    </div>
                    <div class="ab-story-stat-box">
                        <div class="ab-story-stat-val">3 Yrs</div>
                        <div class="ab-story-stat-lbl">Track Record</div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="ab-section-eyebrow">Our Story</div>
            <div class="ab-section-title">Built by Bettors,<br>For Bettors</div>
            <div class="ab-story-text">
                <p>Handicapper911 was founded with a single mission: give everyday sports bettors access to the same data-driven edge that professional syndicates have always used.</p>
                <p>Our simulation model runs every game <strong>thousands of times</strong> before the opening whistle — analyzing matchups, line value, weather, injuries, and historical trends to surface only the highest-confidence plays.</p>
                <p>Over the past three years our model has been up over <strong>150 units</strong>. A $100 bettor following our picks would have netted <strong>$15,000+ in profit</strong>. A $1,000 bettor, over $150,000.</p>
                <p>We're not a tipster site. We're a technology-backed handicapping service committed to long-term profitability for our members.</p>
            </div>
        </div>
    </div>
</div>

{{-- HOW IT WORKS --}}
<div class="ab-how">
    <div class="ab-how-inner">
        <div class="ab-how-head">
            <div class="ab-section-eyebrow" style="justify-content:center;">Process</div>
            <div class="ab-section-title">How It Works</div>
        </div>
        <div class="ab-how-grid">
            <div class="ab-how-step">
                <div class="ab-step-num">01</div>
                <div class="ab-step-ico">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </div>
                <div class="ab-step-label">Simulate</div>
                <div class="ab-step-title">Run the Model</div>
                <p class="ab-step-text">Every game is run thousands of times through our model before it's played — uncovering real value in the lines.</p>
            </div>
            <div class="ab-how-step">
                <div class="ab-step-num">02</div>
                <div class="ab-step-ico">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <div class="ab-step-label">Analyze</div>
                <div class="ab-step-title">Expert Review</div>
                <p class="ab-step-text">Handicappers cross-check simulation output against live odds and betting trends before any pick is released.</p>
            </div>
            <div class="ab-how-step">
                <div class="ab-step-num">03</div>
                <div class="ab-step-ico">
                    <svg viewBox="0 0 24 24"><polyline points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </div>
                <div class="ab-step-label">Deliver</div>
                <div class="ab-step-title">You Get the Pick</div>
                <p class="ab-step-text">You get the pick, the confidence level, and the reasoning — no black box, no mystery lines.</p>
            </div>
        </div>
    </div>
</div>

{{-- WHY CHOOSE US --}}
<div class="ab-why">
    <div class="ab-why-inner">
        <div class="ab-why-head">
            <div class="ab-section-eyebrow" style="justify-content:center;">Why Us</div>
            <div class="ab-section-title">Why Choose Handicapper911?</div>
        </div>
        <div class="ab-why-grid">
            <div class="ab-why-card">
                <div class="ab-why-ico">
                    <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div class="ab-why-title">Data-Driven</div>
                <p class="ab-why-text">Every pick starts as a simulation, not a hunch. Numbers first, always.</p>
            </div>
            <div class="ab-why-card">
                <div class="ab-why-ico">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <div class="ab-why-title">Transparent</div>
                <p class="ab-why-text">Public, verifiable track record — no cherry-picked wins, no hidden losses.</p>
            </div>
            <div class="ab-why-card">
                <div class="ab-why-ico">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="ab-why-title">Risk-Free</div>
                <p class="ab-why-text">Sign up securely and start your 7-day free trial — no credit card required.</p>
            </div>
            <div class="ab-why-card">
                <div class="ab-why-ico">
                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div class="ab-why-title">Expert-Led</div>
                <p class="ab-why-text">Handicappers with years of experience review every result and refine the model.</p>
            </div>
        </div>
    </div>
</div>

{{-- OUR COMMITMENT --}}
<div class="ab-commit">
    <div class="ab-commit-inner">
        <div class="ab-section-eyebrow" style="justify-content:center;margin-bottom:10px;">Our Commitment</div>
        <div class="ab-section-title">We Stand Behind Our Picks</div>
        <p class="ab-commit-text">Our team is committed to providing you with the highest level of customer service and support. From our user-friendly platform to our <strong>24/7 customer service</strong>, we are here to help you succeed.</p>
        <div class="ab-commit-guarantee">
            <div class="ab-commit-guarantee-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="width:100%;height:100%;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
            <div>
                <div class="ab-commit-guarantee-title">Performance Guarantee</div>
                <div class="ab-commit-guarantee-text">If you purchase a package and do not show a net profit at the end of your time period, your package will automatically renew for <strong>FREE</strong> until you are a winning player following our selections.</div>
            </div>
        </div>
    </div>
</div>

{{-- MEET OUR EXPERTS --}}
@if($experts->count() > 0)
<div class="ab-experts">
    <div class="ab-experts-inner">
        <div class="ab-experts-head">
            <div class="ab-section-eyebrow" style="justify-content:center;margin-bottom:10px;">The Team</div>
            <div class="ab-section-title">Meet Our Experts</div>
            <p style="font-family:var(--ar);font-size:14px;color:rgba(255,255,255,.32);margin-top:10px;">Professional handicappers bringing decades of combined experience to every pick.</p>
        </div>
        <div class="ab-experts-grid">
            @foreach($experts as $expert)
            <div class="ab-exp-card" onclick="window.location='{{ route('expert.profile', $expert->slug) }}'">
                @if($expert->avatarUrl)
                    <img src="{{ $expert->avatarUrl }}" alt="{{ $expert->name }}" class="ab-exp-avatar"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="ab-exp-avatar-fallback" style="display:none;">{{ strtoupper(substr($expert->name,0,1)) }}</div>
                @else
                    <div class="ab-exp-avatar-fallback">{{ strtoupper(substr($expert->name,0,1)) }}</div>
                @endif
                <div class="ab-exp-name">{{ $expert->name }}</div>
                @if($expert->specialty)
                <div class="ab-exp-spec">{{ $expert->specialty }}</div>
                @endif
                @if($expert->bio)
                <div class="ab-exp-bio">{{ $expert->bio }}</div>
                @endif
                <a href="{{ route('expert.profile', $expert->slug) }}" class="ab-exp-link" onclick="event.stopPropagation();">View Profile →</a>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- CTA --}}
<div class="ab-cta">
    <div class="ab-cta-inner">
        <h2>Ready to Start Winning?</h2>
        <p>Join Handicapper911 and get expert picks, simulation model results, and full betting data access — starting free.</p>
        <a href="{{ route('join') }}" class="ab-cta-btn">Open a Package →</a>
    </div>
</div>

@endsection
