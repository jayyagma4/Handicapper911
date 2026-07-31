@extends('layouts.public')
@section('title', 'Handicapper911 | Expert Sports Picks & Analysis')

@push('styles')
<style>
:root{--red:#FB0208;--dark:#632324;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
*{box-sizing:border-box;}
body{font-family:var(--ar);background:#000;color:#fff;}

/* ── Keyframes ── */
@keyframes lineUp  {from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:none}}
@keyframes fadeIn  {from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes slowZoom{0%{transform:scale(1)}100%{transform:scale(1.1)}}
@keyframes fogA    {0%{transform:translate(0,0);opacity:.18}50%{opacity:.28}100%{transform:translate(6%,-4%);opacity:.18}}
@keyframes fogB    {0%{transform:translate(0,0);opacity:.12}50%{opacity:.22}100%{transform:translate(-5%,3%);opacity:.12}}
@keyframes ticker  {from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes pulse   {0%,100%{box-shadow:0 0 20px rgba(251,2,8,.35)}50%{box-shadow:0 0 45px rgba(251,2,8,.65)}}
@keyframes glow    {0%,100%{box-shadow:0 0 8px rgba(251,2,8,.2)}50%{box-shadow:0 0 22px rgba(251,2,8,.5)}}
@keyframes blink   {0%,100%{opacity:1}50%{opacity:.3}}
@keyframes ripple  {to{transform:scale(4);opacity:0}}
@keyframes ptUp    {0%{opacity:0;transform:translateY(0)}10%{opacity:.7}90%{opacity:.2}100%{opacity:0;transform:translateY(-110px) translateX(var(--dx,10px))}}
@keyframes badgeSweep{0%{left:-80%}55%,100%{left:130%}}
@keyframes badgeBorderPulse{0%,100%{border-color:rgba(251,2,8,.28)}50%{border-color:rgba(251,2,8,.65)}}
@keyframes badgeReveal{from{opacity:0;clip-path:inset(0 100% 0 0)}to{opacity:1;clip-path:inset(0 0% 0 0)}}

/* ── Scroll Reveal ── */
.rv{opacity:0;transform:translateY(36px);transition:opacity .7s cubic-bezier(.25,.46,.45,.94),transform .7s cubic-bezier(.25,.46,.45,.94);}
.rv.in{opacity:1;transform:none;}
.rv.d1{transition-delay:.1s}.rv.d2{transition-delay:.2s}.rv.d3{transition-delay:.3s}.rv.d4{transition-delay:.4s}.rv.d5{transition-delay:.5s}

/* ── Loading Screen ── */
#loadingScreen{position:fixed;inset:0;background:#000;z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:22px;transition:opacity .5s .05s;}
#loadingScreen.hide{opacity:0;pointer-events:none;}
.ls-logo img{height:72px;width:auto;display:block;}
.ls-bar-wrap{width:180px;height:3px;background:rgba(255,255,255,.1);border-radius:2px;overflow:hidden;}
.ls-bar{height:100%;background:var(--red);border-radius:2px;width:0;transition:width .85s cubic-bezier(.25,.46,.45,.94);}

/* ── Live Ticker ── */
.ticker-wrap{width:100%;background:linear-gradient(90deg,#0a0000,#140000,#0a0000);border-bottom:1px solid rgba(251,2,8,.2);overflow:hidden;height:36px;display:flex;align-items:center;}
.ticker-label{flex-shrink:0;padding:0 16px;background:var(--red);font-family:var(--ar);font-size:10.5px;font-weight:800;letter-spacing:1.5px;color:#fff;text-transform:uppercase;height:100%;display:flex;align-items:center;white-space:nowrap;z-index:2;}
.ticker-inner{overflow:hidden;flex:1;display:flex;}
.ticker-track{display:flex;width:max-content;animation:ticker 45s linear infinite;}
.tick-item{display:inline-flex;align-items:center;gap:7px;font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.65);padding:0 36px;white-space:nowrap;}
.tick-sport{font-weight:800;color:#fff;}
.tick-odds{color:var(--red);font-weight:700;}
.tick-sep{color:rgba(251,2,8,.4);}

/* ── Hero ── */
.hero{position:relative;min-height:0;display:flex;align-items:center;overflow:hidden;background:#000;}
.hero-bg{position:absolute;inset:0;background-image:url('/images/background.jpeg');background-size:cover;background-position:center 45%;filter:brightness(0.62) saturate(0.78) contrast(1.06);animation:slowZoom 22s ease-in-out infinite alternate;will-change:transform;}
.hero-fog{position:absolute;inset:0;pointer-events:none;z-index:1;}
.fog1,.fog2{position:absolute;border-radius:50%;filter:blur(50px);}
.fog1{width:65%;height:50%;top:5%;left:-8%;background:radial-gradient(ellipse,rgba(180,180,200,.14) 0%,transparent 70%);animation:fogA 20s ease-in-out infinite alternate;}
.fog2{width:55%;height:45%;bottom:0;right:-5%;background:radial-gradient(ellipse,rgba(160,160,180,.1) 0%,transparent 70%);animation:fogB 25s ease-in-out infinite alternate;}
.hero-ov{position:absolute;inset:0;z-index:2;background:linear-gradient(180deg,rgba(0,0,0,.80) 0%,rgba(0,0,0,.10) 25%,rgba(0,0,0,.14) 65%,rgba(0,0,0,.96) 100%),linear-gradient(90deg,rgba(0,0,0,.62) 0%,rgba(0,0,0,.08) 55%,rgba(0,0,0,0) 100%);}
.hero-fade{position:absolute;bottom:0;left:0;right:0;height:80px;background:linear-gradient(transparent,#000);z-index:3;pointer-events:none;}
.h-pt{position:absolute;border-radius:50%;background:var(--red);pointer-events:none;z-index:2;animation:ptUp linear infinite;}

.hero-inner{position:relative;z-index:4;max-width:1280px;margin:0 auto;padding:150px 60px 40px;width:100%;display:grid;grid-template-columns:1fr 400px;gap:56px;align-items:center;}

/* Hero left */
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(12,4,4,.72);border:1px solid rgba(251,2,8,.28);border-radius:4px;padding:7px 16px;margin-bottom:20px;font-family:var(--ar);font-size:11px;font-weight:800;color:#ff9090;letter-spacing:1.2px;text-transform:uppercase;opacity:0;position:relative;overflow:hidden;animation:badgeReveal .7s .2s cubic-bezier(.22,1,.36,1) forwards,badgeBorderPulse 2.4s 1.2s ease-in-out infinite;backdrop-filter:blur(8px);}
.hero-badge::after{content:'';position:absolute;top:0;left:-80%;width:45%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.12),transparent);animation:badgeSweep 3.2s 1.5s ease-in-out infinite;}
.badge-dot{width:6px;height:6px;border-radius:50%;background:var(--red);box-shadow:0 0 5px var(--red);animation:blink 1.4s ease-in-out infinite;flex-shrink:0;}
.hero-h1{font-family:var(--bk);line-height:1.0;letter-spacing:1.5px;margin-bottom:18px;font-size:clamp(46px,5vw,80px);}
.hero-h1 .l1{display:block;color:#ffffff;-webkit-text-fill-color:#ffffff;background:none;opacity:0;animation:lineUp .6s cubic-bezier(.22,1,.36,1) .3s forwards;}
.hero-h1 .l2{display:block;color:#FB0208;-webkit-text-fill-color:#FB0208;background:none;opacity:0;animation:lineUp .6s cubic-bezier(.22,1,.36,1) .55s forwards;}
.hero-sub{font-family:var(--ar);font-size:15.5px;color:rgba(255,255,255,.62);line-height:1.7;max-width:480px;margin-bottom:28px;opacity:0;animation:fadeIn .6s .8s forwards;}

.trust-badges{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:28px;opacity:0;animation:fadeIn .6s .95s forwards;}
.t-badge{display:flex;align-items:center;gap:6px;font-family:var(--ar);font-size:11.5px;font-weight:700;color:rgba(255,255,255,.82);background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:6px;padding:7px 11px;}

.hero-btns{display:flex;gap:13px;flex-wrap:wrap;align-items:center;margin-bottom:24px;opacity:0;animation:fadeIn .6s 1.1s forwards;}
.hero-members{font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.4);opacity:0;animation:fadeIn .5s 1.3s forwards;}
.hero-members strong{color:rgba(255,255,255,.75);}

/* Hero right – dashboard card */
.hero-card{background:rgba(6,6,6,.88);backdrop-filter:blur(20px);border:1px solid rgba(251,2,8,.22);border-radius:16px;overflow:hidden;opacity:0;animation:fadeIn .9s .7s forwards;box-shadow:0 20px 60px rgba(0,0,0,.55),0 0 40px rgba(251,2,8,.06);}
.hc-hdr{padding:13px 17px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,.07);background:rgba(251,2,8,.07);}
.hc-live{display:flex;align-items:center;gap:7px;font-family:var(--ar);font-size:11px;font-weight:800;color:var(--red);text-transform:uppercase;letter-spacing:.5px;}
.hc-dot{width:7px;height:7px;border-radius:50%;background:var(--red);animation:blink 1s infinite;}
.hc-badge{font-family:var(--ar);font-size:10px;font-weight:700;padding:3px 10px;border-radius:4px;background:rgba(255,255,255,.08);color:rgba(255,255,255,.55);letter-spacing:.5px;}
.hc-body{padding:16px;}
.hc-date{font-family:var(--ar);font-size:11px;color:#555;margin-bottom:13px;}
.hc-teams{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;gap:8px;}
.hc-team{display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;}
.hc-logo{width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.05);border:1.5px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-family:var(--bk);font-size:12px;color:#555;}
.hc-tname{font-family:var(--ar);font-size:11px;font-weight:700;color:#fff;text-align:center;}
.hc-proj{font-family:var(--bk);font-size:13px;color:#444;}
.hc-vs{font-family:var(--bk);font-size:18px;color:#2a2a2a;}
.hc-conf-row{display:flex;justify-content:space-between;margin-bottom:5px;}
.hc-conf-lbl{font-family:var(--ar);font-size:10.5px;color:#555;}
.hc-conf-pct{font-family:var(--ar);font-size:11.5px;font-weight:800;color:var(--red);}
.hc-bar{height:5px;background:#181818;border-radius:4px;overflow:hidden;margin-bottom:14px;}
.hc-bar-fill{height:100%;background:linear-gradient(90deg,var(--dark),var(--red));border-radius:4px;width:0;transition:width 1.6s cubic-bezier(.25,.46,.45,.94) 1.2s;}
.hc-meta{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-bottom:13px;}
.hc-meta-item{background:rgba(255,255,255,.04);border-radius:7px;padding:9px 11px;}
.hc-meta-lbl{font-family:var(--ar);font-size:9.5px;color:#444;margin-bottom:3px;letter-spacing:.4px;text-transform:uppercase;}
.hc-meta-val{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;}
.hc-meta-val.red{color:var(--red);}
.hc-results{display:flex;align-items:center;gap:4px;padding-top:11px;border-top:1px solid rgba(255,255,255,.06);}
.hc-rl{font-family:var(--ar);font-size:10px;color:#444;margin-right:3px;}
.hc-r{width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:800;}
.hc-r.w{background:rgba(34,197,94,.12);color:#4ade80;border:1px solid rgba(34,197,94,.2);}
.hc-r.l{background:rgba(251,2,8,.1);color:#ff5555;border:1px solid rgba(251,2,8,.2);}

/* ── Buttons ── */
.btn-red{position:relative;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 34px;background:var(--red);color:#fff;font-family:var(--ar);font-size:14px;font-weight:700;border:2px solid var(--red);border-radius:50px;text-decoration:none;cursor:pointer;transition:transform .2s,box-shadow .2s,background .2s;animation:pulse 2.8s ease-in-out infinite;}
.btn-red:hover{background:#d90007;transform:translateY(-2px) scale(1.04);box-shadow:0 8px 28px rgba(251,2,8,.45);color:#fff;}
.btn-outline{display:inline-flex;align-items:center;justify-content:center;padding:14px 34px;background:transparent;color:#fff;font-family:var(--ar);font-size:14px;font-weight:700;border:2px solid rgba(255,255,255,.25);border-radius:50px;text-decoration:none;cursor:pointer;transition:border-color .2s,background .2s,transform .2s;}
.btn-outline:hover{border-color:#fff;background:rgba(255,255,255,.07);transform:translateY(-2px);color:#fff;}
.btn-red .rip{position:absolute;border-radius:50%;background:rgba(255,255,255,.32);transform:scale(0);animation:ripple .6s linear;pointer-events:none;}

/* ── Trust Strip ── */
.trust-strip{background:linear-gradient(180deg,#000,#080000,#000);border-top:1px solid rgba(251,2,8,.15);border-bottom:1px solid rgba(251,2,8,.15);padding:16px 0;}
.trust-grid{display:grid;grid-template-columns:repeat(4,1fr);}
.trust-item{display:flex;flex-direction:column;align-items:center;padding:6px 16px;border-right:1px solid rgba(255,255,255,.06);text-align:center;opacity:1!important;transform:none!important;}
.trust-item:last-child{border-right:none;}
.trust-stars{color:#FFB800;font-size:12px;letter-spacing:2px;margin-bottom:2px;}
.trust-num{font-family:var(--bk);font-size:clamp(20px,2.2vw,30px);color:#fff;line-height:1;margin-bottom:2px;}
.trust-num span{color:var(--red);}
.trust-lbl{font-family:var(--ar);font-size:11px;color:#555;font-weight:600;}

/* ── Section helpers ── */
.sec{padding:56px 0;}
.sec.dark{background:#060606;}
.sec-hdr{margin-bottom:44px;}
.sec-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:36px;}
.sec-ttl{font-family:var(--bk);font-size:clamp(28px,3.5vw,46px);line-height:1;letter-spacing:1px;margin-bottom:7px;}
.sec-ttl .wh{color:#fff;}.sec-ttl .rd{color:var(--red);}
.sec-sub{font-family:var(--ar);font-size:14px;color:#555;line-height:1.65;max-width:540px;}
.sec-link{font-family:var(--ar);font-size:13px;font-weight:600;color:#555;text-decoration:none;transition:color .2s;white-space:nowrap;}
.sec-link:hover{color:var(--red);}

/* ── Stats ── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
.stat-card{background:#0a0a0a;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:26px 20px;display:flex;flex-direction:column;align-items:center;text-align:center;transition:transform .3s,border-color .3s,box-shadow .3s;position:relative;overflow:hidden;}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--red),transparent);opacity:0;transition:opacity .3s;}
.stat-card:hover{transform:translateY(-5px);border-color:rgba(251,2,8,.35);box-shadow:0 14px 40px rgba(251,2,8,.1);}
.stat-card:hover::before{opacity:1;}
.stat-icon{width:40px;height:40px;border-radius:10px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.15);display:flex;align-items:center;justify-content:center;margin-bottom:12px;}
.stat-lbl{font-family:var(--ar);font-size:10.5px;font-weight:700;color:var(--red);text-transform:uppercase;letter-spacing:.8px;margin-bottom:6px;}
.stat-num{font-family:var(--bk);font-size:clamp(32px,3vw,48px);color:#fff;line-height:1;margin-bottom:5px;}
.stat-num.red{color:var(--red);}
.stat-desc{font-family:var(--ar);font-size:11px;color:#444;}

/* ── Articles ── */
.arts-grid{display:grid;grid-template-columns:58% 1fr;gap:3px;border-radius:16px;overflow:hidden;min-height:500px;}
.art-feat{position:relative;display:flex;flex-direction:column;text-decoration:none;overflow:hidden;background:#0d0d0d;}
.art-feat:hover .art-fi{transform:scale(1.05);}
.art-fi{position:absolute;inset:0;background-size:cover;background-position:center;transition:transform .6s ease;}
.art-fi-ov{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.97) 0%,rgba(0,0,0,.55) 45%,rgba(0,0,0,.08) 100%);}
.art-feat-body{position:relative;z-index:2;margin-top:auto;padding:30px;}
.art-feat-date{display:inline-flex;align-items:center;gap:9px;background:#FB0208;border-radius:5px;padding:5px 13px;margin-bottom:16px;}
.art-feat-date .fd-day{font-family:var(--bk);font-size:22px;color:#fff;line-height:1;}
.art-feat-date .fd-sep{width:1px;height:16px;background:rgba(255,255,255,.4);}
.art-feat-date .fd-mo{font-family:var(--ar);font-size:10.5px;font-weight:700;color:rgba(255,255,255,.9);text-transform:uppercase;letter-spacing:.6px;}
.art-feat-tags{display:flex;gap:5px;margin-bottom:11px;flex-wrap:wrap;}
.art-feat-tag{font-family:var(--ar);font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.8px;padding:2px 8px;border-radius:3px;background:rgba(255,255,255,.1);color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.14);}
.art-feat-ttl{font-family:var(--ar);font-size:22px;font-weight:800;color:#fff;line-height:1.28;margin-bottom:9px;}
.art-feat-exc{font-size:13.5px;color:rgba(255,255,255,.45);line-height:1.6;}
.art-feat-read{display:inline-flex;align-items:center;gap:7px;margin-top:18px;font-family:var(--ar);font-size:12.5px;font-weight:700;color:#FB0208;letter-spacing:.3px;}
.art-feat-read span{transition:transform .2s;display:inline-block;}
.art-feat:hover .art-feat-read span{transform:translateX(5px);}
.arts-side{display:flex;flex-direction:column;background:#0d0d0d;}
.art-sm{display:flex;text-decoration:none;background:transparent;gap:0;overflow:hidden;flex:1;transition:background .2s;}
.art-sm:hover{background:rgba(255,255,255,.03);}
.art-sm-thumb{width:120px;flex-shrink:0;position:relative;overflow:hidden;}
.art-sm-thumb-img{position:absolute;inset:0;background-size:cover;background-position:center;transition:transform .5s;}
.art-sm:hover .art-sm-thumb-img{transform:scale(1.08);}
.art-sm-body{flex:1;padding:20px 18px;display:flex;flex-direction:column;justify-content:center;min-width:0;}
.art-sm-date{display:inline-flex;align-items:center;gap:6px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.3);border-radius:4px;padding:3px 10px;margin-bottom:10px;width:fit-content;}
.art-sm-date .sd-day{font-family:var(--bk);font-size:17px;color:#FB0208;line-height:1;}
.art-sm-date .sd-sep{width:1px;height:12px;background:rgba(251,2,8,.35);}
.art-sm-date .sd-mo{font-family:var(--ar);font-size:9.5px;font-weight:700;color:rgba(251,2,8,.75);text-transform:uppercase;letter-spacing:.4px;}
.art-sm-tags{display:flex;gap:4px;margin-bottom:7px;flex-wrap:wrap;}
.art-sm-tag{font-family:var(--ar);font-size:8.5px;font-weight:800;text-transform:uppercase;letter-spacing:.6px;padding:2px 7px;border-radius:3px;background:rgba(255,255,255,.07);color:rgba(255,255,255,.45);border:1px solid rgba(255,255,255,.1);}
.art-sm-ttl{font-family:var(--ar);font-size:14px;font-weight:700;color:#fff;line-height:1.35;margin-bottom:5px;}
.art-sm-exc{font-size:11.5px;color:rgba(255,255,255,.35);line-height:1.5;}
.art-sm-div{height:1px;background:rgba(255,255,255,.05);margin:0;}
.arts-more{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:18px;}
.art-extra{border-radius:12px;overflow:hidden;background:#0d0d0d;text-decoration:none;display:flex;flex-direction:column;border:1px solid rgba(255,255,255,.07);transition:border-color .2s,transform .2s;}
.art-extra:hover{border-color:rgba(251,2,8,.3);transform:translateY(-4px);}
.art-extra-img{height:150px;background-size:cover;background-position:center;position:relative;}
.art-extra-date{position:absolute;bottom:10px;left:10px;display:inline-flex;align-items:center;gap:5px;background:#FB0208;border-radius:4px;padding:3px 9px;}
.art-extra-date .ed-day{font-family:var(--bk);font-size:16px;color:#fff;line-height:1;}
.art-extra-date .ed-mo{font-family:var(--ar);font-size:9px;font-weight:700;color:rgba(255,255,255,.9);text-transform:uppercase;}
.art-extra-body{padding:14px 16px;}
.art-extra-tag{display:inline-block;font-family:var(--ar);font-size:8.5px;font-weight:800;text-transform:uppercase;letter-spacing:.6px;padding:2px 7px;border-radius:3px;background:rgba(251,2,8,.12);color:#ff7070;border:1px solid rgba(251,2,8,.2);margin-bottom:8px;}
.art-extra-ttl{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;line-height:1.35;}

/* ── Recent Results ── */
.results-list{display:flex;flex-direction:column;gap:9px;}
.res-row{display:flex;align-items:center;gap:13px;background:#0a0a0a;border:1px solid rgba(255,255,255,.07);border-radius:10px;padding:13px 16px;transition:border-color .2s,transform .2s;}
.res-row:hover{transform:translateX(5px);border-color:rgba(255,255,255,.15);}
.res-ico{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0;}
.res-ico.w{background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.22);}
.res-ico.l{background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.2);}
.res-info{flex:1;}
.res-teams{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;margin-bottom:2px;}
.res-pick{font-family:var(--ar);font-size:11.5px;color:#555;}
.res-units{font-family:var(--bk);font-size:22px;min-width:72px;text-align:right;}
.res-units.w{color:#4ade80;}.res-units.l{color:#ff5555;}
.res-date{font-family:var(--ar);font-size:11px;color:#3a3a3a;white-space:nowrap;}

/* ── Picks ── */
@keyframes confFill{from{stroke-dashoffset:var(--sd-start)}to{stroke-dashoffset:var(--sd-end)}}
@keyframes pickGlow{0%,100%{box-shadow:0 0 0 0 rgba(251,2,8,0)}50%{box-shadow:0 0 28px 4px rgba(251,2,8,.18)}}
.picks-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:22px;}
.pick-card{background:linear-gradient(160deg,#111 0%,#0a0a0a 60%,#0d0505 100%);border:1px solid rgba(255,255,255,.08);border-radius:18px;overflow:hidden;display:flex;flex-direction:column;transition:transform .3s,box-shadow .3s,border-color .3s;position:relative;}
.pick-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.5),transparent);opacity:0;transition:opacity .3s;}
.pick-card:hover{transform:translateY(-6px);box-shadow:0 24px 64px rgba(251,2,8,.14),0 4px 20px rgba(0,0,0,.6);border-color:rgba(251,2,8,.25);}
.pick-card:hover::before{opacity:1;}
/* header bar */
.pick-hdr{display:flex;align-items:center;justify-content:space-between;padding:13px 18px;background:rgba(255,255,255,.03);border-bottom:1px solid rgba(255,255,255,.06);}
.pick-league{display:flex;align-items:center;gap:8px;}
.pick-lem{width:28px;height:28px;border-radius:8px;background:rgba(255,255,255,.07);display:flex;align-items:center;justify-content:center;font-size:14px;}
.pick-lname{font-family:var(--ar);font-size:12px;font-weight:800;color:#fff;letter-spacing:.4px;text-transform:uppercase;}
.pick-date{font-family:var(--ar);font-size:11px;color:#555;}
.pick-status{font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;padding:3px 9px;border-radius:4px;display:flex;align-items:center;gap:4px;}
.pick-status.s{background:rgba(251,2,8,.15);color:#ff6060;border:1px solid rgba(251,2,8,.3);}
.pick-status.a{background:rgba(34,197,94,.1);color:#4ade80;border:1px solid rgba(34,197,94,.25);}
.pick-status .sdot{width:5px;height:5px;border-radius:50%;background:currentColor;animation:blink 1.2s infinite;}
/* matchup */
.pick-matchup{display:flex;align-items:center;justify-content:space-between;padding:22px 24px 16px;gap:8px;}
.pick-team{display:flex;flex-direction:column;align-items:center;gap:9px;flex:1;}
.pick-logo{width:72px;height:72px;border-radius:50%;background:#111;border:2px solid rgba(255,255,255,.09);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#333;overflow:hidden;transition:border-color .3s,box-shadow .3s;}
.pick-card:hover .pick-logo{border-color:rgba(251,2,8,.28);box-shadow:0 0 18px rgba(251,2,8,.1);}
.pick-logo img{width:52px;height:52px;object-fit:contain;}
.pick-tname{font-family:var(--ar);font-size:12px;font-weight:700;color:rgba(255,255,255,.85);text-align:center;line-height:1.3;}
/* confidence ring */
.pick-vs-wrap{display:flex;flex-direction:column;align-items:center;gap:5px;flex-shrink:0;}
.pick-ring{position:relative;width:64px;height:64px;}
.pick-ring svg{transform:rotate(-90deg);}
.pick-ring-bg{fill:none;stroke:#1a1a1a;stroke-width:4;}
.pick-ring-fill{fill:none;stroke:url(#rg);stroke-width:4;stroke-linecap:round;stroke-dasharray:163;stroke-dashoffset:163;transition:stroke-dashoffset 1.6s cubic-bezier(.25,.46,.45,.94) .4s;}
.pick-ring-txt{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;}
.pick-ring-pct{font-family:var(--bk);font-size:15px;color:#fff;line-height:1;}
.pick-ring-lbl{font-family:var(--ar);font-size:7.5px;color:#555;letter-spacing:.3px;margin-top:1px;}
.pick-vs-label{font-family:var(--bk);font-size:10px;color:#333;letter-spacing:2px;}
/* info row */
.pick-info{display:grid;grid-template-columns:1fr 1px 1fr 1px 1fr;gap:0;border-top:1px solid rgba(255,255,255,.06);margin:0 18px;padding:12px 0;}
.pick-info-div{background:rgba(255,255,255,.06);}
.pick-inf{display:flex;flex-direction:column;align-items:center;gap:3px;padding:0 8px;}
.pick-inf-lbl{font-family:var(--ar);font-size:9px;color:#444;text-transform:uppercase;letter-spacing:.5px;}
.pick-inf-val{font-family:var(--ar);font-size:13px;font-weight:800;color:#fff;}
.pick-inf-val.hot{color:var(--red);}
/* CTA */
.pick-cta{padding:14px 18px 18px;}
.pick-btn{display:block;width:100%;padding:13px;border-radius:10px;font-family:var(--ar);font-size:14px;font-weight:800;text-align:center;cursor:pointer;border:none;transition:all .2s;letter-spacing:.2px;}
.pick-btn.locked{background:linear-gradient(135deg,#FB0208,#8b0000);color:#fff;box-shadow:0 4px 18px rgba(251,2,8,.3);}
.pick-btn.locked:hover{box-shadow:0 6px 24px rgba(251,2,8,.5);transform:translateY(-1px);}
.pick-btn.open{background:rgba(255,255,255,.06);color:#fff;border:1px solid rgba(255,255,255,.12);}
.pick-btn.open:hover{background:rgba(255,255,255,.1);}

/* ── Chart Section ── */
.chart-sec{background:#060606;padding:100px 0;}
.chart-wrap{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;}
.chart-stats{display:flex;flex-direction:column;gap:20px;}
.cs-item{display:flex;align-items:center;gap:14px;}
.cs-icon{width:48px;height:48px;border-radius:12px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;}
.cs-num{font-family:var(--bk);font-size:clamp(26px,2.5vw,38px);color:#fff;line-height:1;}
.cs-lbl{font-family:var(--ar);font-size:12px;color:#555;}
.chart-lbl-row{display:flex;justify-content:space-between;margin-top:8px;}
.chart-lbl-row span{font-family:var(--ar);font-size:10.5px;color:#333;}

/* ── Testimonials ── */
.testi-wrap{overflow:hidden;}
.testi-track{display:flex;gap:22px;transition:transform .5s cubic-bezier(.25,.46,.45,.94);}
.testi-slide{flex:0 0 calc(33.333% - 15px);}
.testi-card{background:#0a0a0a;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:26px;display:flex;flex-direction:column;gap:13px;transition:border-color .3s,transform .3s;height:100%;}
.testi-card:hover{border-color:rgba(251,2,8,.28);transform:translateY(-4px);}
.testi-stars{color:#FFB800;font-size:14px;letter-spacing:3px;}
.testi-q{font-family:var(--ar);font-size:14px;color:rgba(255,255,255,.75);line-height:1.65;flex:1;font-style:italic;}
.testi-author{display:flex;align-items:center;gap:11px;}
.testi-av{width:38px;height:38px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;font-family:var(--bk);font-size:18px;color:#fff;flex-shrink:0;}
.testi-name{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;}
.testi-role{font-family:var(--ar);font-size:11px;color:#444;}
.car-dots{display:flex;gap:8px;justify-content:center;margin-top:20px;}
.car-dot{width:8px;height:8px;border-radius:50%;background:#222;cursor:pointer;transition:background .25s,transform .25s;border:none;outline:none;appearance:none;-webkit-appearance:none;padding:0;display:block;}
.car-dot.active{background:var(--red);transform:scale(1.4);}

/* ── Packages ── */
@keyframes pkgShine{0%{left:-80%}60%,100%{left:130%}}
.pkgs-section-bg{position:relative;overflow:hidden;}
.pkgs-section-bg::before{content:'';position:absolute;top:-200px;left:50%;transform:translateX(-50%);width:700px;height:400px;background:radial-gradient(ellipse,rgba(251,2,8,.08) 0%,transparent 70%);pointer-events:none;}
.pkgs-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;align-items:stretch;}
.pkg-card.featured::before{display:none!important;content:none!important;}
/* base card */
.pkg-card{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.09);border-radius:20px;padding:0;display:flex;flex-direction:column;position:relative;overflow:hidden;transition:transform .3s,box-shadow .3s,border-color .3s;}
.pkg-card:hover{transform:translateY(-6px);box-shadow:0 24px 60px rgba(0,0,0,.5);border-color:rgba(255,255,255,.18);}
/* featured card */
.pkg-card.featured{background:linear-gradient(160deg,#1a0202 0%,#0d0000 60%,#110000 100%);border-color:rgba(251,2,8,.4);box-shadow:0 8px 40px rgba(251,2,8,.18);}
.pkg-card.featured:hover{transform:translateY(-8px);box-shadow:0 28px 70px rgba(251,2,8,.28);}
.pkg-card.featured::after{content:'';position:absolute;top:0;left:-80%;width:50%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.06),transparent);animation:pkgShine 3.5s 1s ease-in-out infinite;}
/* popular badge — full width banner */
.pkg-popular{display:flex;align-items:center;justify-content:center;gap:6px;width:100%;background:linear-gradient(90deg,#8b0000,#FB0208,#8b0000);color:#fff;font-family:var(--ar);font-size:11px;font-weight:900;letter-spacing:1.5px;padding:8px 16px;text-transform:uppercase;position:static;border-radius:0;box-shadow:none;}
/* card top accent bar */
.pkg-accent{height:3px;background:rgba(255,255,255,.1);}
.pkg-card.featured .pkg-accent{height:0;}
/* card body */
.pkg-body{padding:24px 24px 22px;flex:1;display:flex;flex-direction:column;}
/* header row */
.pkg-hdr{display:flex;align-items:center;gap:12px;margin-bottom:20px;}
.pkg-hico{width:40px;height:40px;flex-shrink:0;}
.pkg-hico img{width:40px;height:40px;object-fit:contain;}
.pkg-htxt{}
.pkg-name{font-family:var(--ar);font-size:16px;font-weight:800;color:#fff;letter-spacing:.2px;}
.pkg-dur-tag{font-family:var(--ar);font-size:10px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.6px;margin-top:2px;}
.pkg-card.featured .pkg-dur-tag{color:rgba(255,120,120,.85);}
/* price */
.pkg-price-row{margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid rgba(255,255,255,.08);}
.pkg-price{font-family:var(--bk);font-size:54px;color:#fff;line-height:1;letter-spacing:-1px;}
.pkg-card.featured .pkg-price{color:#fff;}
.pkg-price sup{font-family:var(--ar);font-size:22px;font-weight:700;vertical-align:super;line-height:0;color:rgba(255,255,255,.7);}
.pkg-price-free{font-family:var(--bk);font-size:52px;color:#4ade80;line-height:1;}
.pkg-period{font-family:var(--ar);font-size:12px;color:#666;margin-top:5px;}
.pkg-card.featured .pkg-period{color:rgba(255,130,130,.75);}
/* features */
.pkg-feats{list-style:none;display:flex;flex-direction:column;gap:11px;margin-bottom:24px;flex:1;}
.pkg-feats li{display:flex;align-items:center;gap:10px;font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.75);}
.pkg-feats li::before{content:'';width:16px;height:16px;border-radius:50%;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);flex-shrink:0;display:flex;align-items:center;justify-content:center;background-image:url("data:image/svg+xml,%3Csvg width='10' height='8' viewBox='0 0 10 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 4L3.5 6.5L9 1' stroke='%23555' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:center;}
.pkg-card.featured .pkg-feats li{color:rgba(255,255,255,.82);}
.pkg-card.featured .pkg-feats li::before{background-color:rgba(251,2,8,.15);border-color:rgba(251,2,8,.3);background-image:url("data:image/svg+xml,%3Csvg width='10' height='8' viewBox='0 0 10 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 4L3.5 6.5L9 1' stroke='%23FB0208' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");}
/* CTA */
.pkg-cta-btn{display:block;width:100%;padding:14px;border-radius:10px;font-family:var(--ar);font-size:14px;font-weight:800;text-align:center;text-decoration:none;cursor:pointer;border:none;transition:all .22s;letter-spacing:.2px;}
.pkg-cta-btn.ghost{background:rgba(255,255,255,.06);color:rgba(255,255,255,.8);border:1px solid rgba(255,255,255,.12);}
.pkg-cta-btn.ghost:hover{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.25);}
.pkg-cta-btn.red{background:linear-gradient(135deg,#FB0208,#8b0000);color:#fff;box-shadow:0 4px 20px rgba(251,2,8,.35);}
.pkg-cta-btn.red:hover{box-shadow:0 6px 28px rgba(251,2,8,.55);transform:translateY(-1px);}
.pkg-cta-btn.green{background:linear-gradient(135deg,#22c55e,#15803d);color:#fff;box-shadow:0 4px 16px rgba(34,197,94,.3);}
.pkg-cta-btn.green:hover{box-shadow:0 6px 22px rgba(34,197,94,.5);transform:translateY(-1px);}
.pkg-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:13px;}
.pkg-logo{width:34px;height:34px;display:flex;align-items:center;justify-content:center;}
.pkg-dur{font-family:var(--ar);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;padding:4px 10px;border-radius:20px;background:#f0f0f0;color:#888;border:1px solid #e5e5e5;}
.pkg-dur.free{background:#fff0f0;color:var(--red);border-color:rgba(251,2,8,.2);}
.pkg-name{font-family:var(--ar);font-size:15px;font-weight:700;color:var(--red);margin-bottom:3px;}
.pkg-price{font-family:var(--ar);font-size:36px;font-weight:900;color:var(--red);line-height:1.05;margin-bottom:2px;}
.pkg-price sup{font-size:18px;vertical-align:super;line-height:0;}
.pkg-period{font-family:var(--ar);font-size:11px;color:#aaa;margin-bottom:11px;}
.pkg-div{height:1px;background:#eee;margin:11px 0;}
.pkg-feats{list-style:none;flex:1;margin-bottom:15px;display:flex;flex-direction:column;gap:8px;}
.pkg-feats li{display:flex;align-items:center;gap:8px;font-family:var(--ar);font-size:12.5px;color:#444;line-height:1.4;}
.pkg-feats li::before{content:'✔';color:var(--red);font-size:11px;flex-shrink:0;font-weight:900;}
.pkg-btn{display:block;text-align:center;padding:12px 20px;border-radius:50px;font-family:var(--ar);font-size:13px;font-weight:700;border:2px solid #ddd;color:#666;background:#fff;text-decoration:none;cursor:pointer;transition:all .25s;}
.pkg-btn:hover{background:var(--red);border-color:var(--red);color:#fff;}
.pkg-btn.fbt{background:var(--red);border-color:var(--red);color:#fff;animation:glow 2s ease-in-out infinite;}
.pkg-btn.fbt:hover{background:#d90007;}

/* ── Trust footer bar ── */
.tf-bar{background:#0a0a0a;border-top:1px solid rgba(255,255,255,.05);padding:18px 0;}
.tf-items{display:flex;align-items:center;justify-content:center;gap:32px;flex-wrap:wrap;}
.tf-item{display:flex;align-items:center;gap:7px;font-family:var(--ar);font-size:12px;color:#444;font-weight:600;}
.tf-ico{font-size:15px;}

/* ── Responsive ── */
@media(max-width:1100px){.hero-inner{grid-template-columns:1fr}.hero-card{display:none}}
@media(max-width:900px){.stats-grid{grid-template-columns:repeat(2,1fr)}.picks-grid{grid-template-columns:1fr}.testi-slide{flex:0 0 calc(50% - 11px)}.pkgs-grid{grid-template-columns:repeat(2,1fr)}.chart-wrap{grid-template-columns:1fr}}
@media(max-width:640px){.hero-inner{padding:130px 20px 60px}.arts-outer{padding:0 56px}.testi-slide{flex:0 0 100%}.pkgs-grid{grid-template-columns:1fr}.trust-grid{grid-template-columns:repeat(2,1fr)}.pkg-card.featured{transform:scale(1)}.tf-items{gap:16px}}
</style>
@endpush

@section('content')
<script>document.body.classList.add('has-hero');</script>
{{-- LOADING SCREEN --}}
<div id="loadingScreen">
    <div class="ls-logo"><img src="{{ asset('images/H logo.png') }}" alt="Handicapper911"></div>
    <div class="ls-bar-wrap"><div class="ls-bar" id="lsBar"></div></div>
</div>


{{-- HERO --}}
<section class="hero" id="hero">
    <div class="hero-bg" id="heroBg"></div>
    <div class="hero-fog"><div class="fog1"></div><div class="fog2"></div></div>
    <div class="hero-ov"></div>
    <div class="h-pt" style="width:3px;height:3px;left:12%;bottom:25%;animation-duration:8s;animation-delay:0s;--dx:14px;"></div>
    <div class="h-pt" style="width:2px;height:2px;left:28%;bottom:35%;animation-duration:11s;animation-delay:2s;--dx:-9px;opacity:.5;"></div>
    <div class="h-pt" style="width:3px;height:3px;left:65%;bottom:20%;animation-duration:7s;animation-delay:.8s;--dx:18px;opacity:.6;"></div>
    <div class="h-pt" style="width:2px;height:2px;left:80%;bottom:30%;animation-duration:9s;animation-delay:1.5s;--dx:-12px;opacity:.4;"></div>

    <div class="hero-inner">
        <div class="hero-left">
            <div class="hero-badge"><span class="badge-dot"></span> Live Picks Available Now</div>
            <h1 class="hero-h1">
                <span class="l1">HANDICAPPER MODEL UP</span>
                <span class="l2">+150 UNITS OVER 3 YEARS</span>
            </h1>
            <p class="hero-sub">Daily expert analysis, live odds, and proven models across every major league. Join thousands of winning bettors.</p>
            <div class="trust-badges">
                <div class="t-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 010-5H6"/><path d="M18 9h1.5a2.5 2.5 0 000-5H18"/><path d="M18 2H6v7a6 6 0 0012 0V2z"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/></svg> 67.8% Win Rate</div>
                <div class="t-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg> +150 Units Since 2023</div>
                <div class="t-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Verified Results</div>
                <div class="t-badge"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> 4.9 / 5 Rating</div>
            </div>
            <div class="hero-btns">
                @auth
                    <a href="/subscriber/dashboard" class="btn-red">Join Now</a>
                    <a href="{{ route('picks') }}" class="btn-outline">See Today's Picks</a>
                @else
                    <button onclick="openModal('join')" class="btn-red">Join Now, It's Free</button>
                    <a href="{{ route('picks') }}" class="btn-outline">See Today's Picks</a>
                @endauth
            </div>
            <p class="hero-members">Trusted by <strong>12,000+</strong> sports bettors worldwide</p>
        </div>

        <div class="hero-card">
            <div class="hc-hdr">
                <div class="hc-live"><div class="hc-dot"></div> Premium Pick</div>
                <span class="hc-badge">NBA</span>
            </div>
            <div class="hc-body">
                <div class="hc-date"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:5px;display:inline-block"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Today · {{ now()->format('M d, Y') }}</div>
                <div class="hc-teams">
                    <div class="hc-team">
                        <div class="hc-logo">GSW</div>
                        <div class="hc-tname">Golden State Warriors</div>
                        <div class="hc-proj">Proj. 118</div>
                    </div>
                    <div class="hc-vs">VS</div>
                    <div class="hc-team">
                        <div class="hc-logo">LAL</div>
                        <div class="hc-tname">Los Angeles Lakers</div>
                        <div class="hc-proj">Proj. 110</div>
                    </div>
                </div>
                <div class="hc-conf-row"><span class="hc-conf-lbl">Confidence</span><span class="hc-conf-pct">87%</span></div>
                <div class="hc-bar"><div class="hc-bar-fill" id="hcFill" data-w="87"></div></div>
                <div class="hc-meta">
                    <div class="hc-meta-item"><div class="hc-meta-lbl">Pick</div><div class="hc-meta-val red">Warriors -6.5</div></div>
                    <div class="hc-meta-item"><div class="hc-meta-lbl">Odds</div><div class="hc-meta-val">-110</div></div>
                </div>
                <div class="hc-results">
                    <span class="hc-rl">Last 10:</span>
                    <div class="hc-r w">W</div><div class="hc-r w">W</div><div class="hc-r l">L</div><div class="hc-r w">W</div><div class="hc-r w">W</div>
                    <div class="hc-r w">W</div><div class="hc-r l">L</div><div class="hc-r w">W</div><div class="hc-r w">W</div><div class="hc-r w">W</div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-fade"></div>
</section>

{{-- TRUST STRIP --}}
<div class="trust-strip">
    <div class="container">
        <div class="trust-grid">
            <div class="trust-item"><div class="trust-stars">★★★★★</div><div class="trust-num"><span id="tc1">0</span>+</div><div class="trust-lbl">Winning Members</div></div>
            <div class="trust-item"><div class="trust-num"><span id="tc2">0</span>%</div><div class="trust-lbl">Win Rate 2023 to 2026</div></div>
            <div class="trust-item"><div class="trust-num">+<span id="tc3">0</span></div><div class="trust-lbl">Units Won Since 2023</div></div>
            <div class="trust-item"><div class="trust-num"><span id="tc4">0</span>%</div><div class="trust-lbl">Renewal Rate</div></div>
        </div>
    </div>
</div>

{{-- STATS CARDS --}}
<section class="sec">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card rv" data-rv><div class="stat-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 010-5H6"/><path d="M18 9h1.5a2.5 2.5 0 000-5H18"/><path d="M18 2H6v7a6 6 0 0012 0V2z"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/></svg></div><div class="stat-lbl">$100 Bettor Won</div><div class="stat-num" id="s1">$0</div><div class="stat-desc">Following our picks</div></div>
            <div class="stat-card rv d1" data-rv><div class="stat-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div><div class="stat-lbl">$500 Bettor Won</div><div class="stat-num" id="s2">$0</div><div class="stat-desc">Following our picks</div></div>
            <div class="stat-card rv d2" data-rv><div class="stat-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div><div class="stat-lbl">$1000 Bettor Won</div><div class="stat-num" id="s3">$0</div><div class="stat-desc">Following our picks</div></div>
            <div class="stat-card rv d3" data-rv><div class="stat-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div><div class="stat-lbl">Expert Analysis</div><div class="stat-num red">24/7</div><div class="stat-desc">Live updates daily</div></div>
        </div>
    </div>
</section>

{{-- ARTICLES EDITORIAL GRID --}}
@if(isset($articles) && $articles->count() > 0)
@php
    $featArt  = $articles->first();
    $sideArts = $articles->skip(1)->take(2);
    $moreArts = $articles->skip(3)->take(3);
    $featPub  = $featArt->published_at ?? $featArt->created_at;
@endphp
<section class="sec dark">
    <div class="container">
        <div class="sec-row rv" data-rv>
            <div>
                <h2 class="sec-ttl"><span class="wh">EXCLUSIVE </span><span class="rd">ARTICLES AND ANALYSIS</span></h2>
                <p class="sec-sub">In-depth insights, market trends, and expert perspectives to keep you ahead.</p>
            </div>
            <a href="#" class="sec-link">View all Articles →</a>
        </div>

        {{-- Main 2-col editorial grid --}}
        <div class="arts-grid rv" data-rv>
            {{-- Featured large card --}}
            <a href="{{ route('article.show',$featArt) }}" class="art-feat">
                @if($featArt->featured_image)
                    <div class="art-fi" style="background-image:url('{{ asset('storage/'.$featArt->featured_image) }}')"></div>
                @else
                    <div class="art-fi" style="background:linear-gradient(160deg,#1a0000,#0a0202 60%,#120000)"></div>
                @endif
                <div class="art-fi-ov"></div>
                <div class="art-feat-body">
                    <div class="art-feat-date">
                        <span class="fd-day">{{ $featPub?->format('d') ?? date('d') }}</span>
                        <span class="fd-sep"></span>
                        <span class="fd-mo">{{ $featPub?->format('M Y') ?? date('M Y') }}</span>
                    </div>
                    @if($featArt->sport)
                    <div class="art-feat-tags">
                        <span class="art-feat-tag">{{ $featArt->sport }}</span>
                        @if($featArt->category)<span class="art-feat-tag">{{ $featArt->category }}</span>@endif
                    </div>
                    @endif
                    <h3 class="art-feat-ttl">{{ Str::limit($featArt->title, 72) }}</h3>
                    <p class="art-feat-exc">{{ Str::limit(strip_tags($featArt->excerpt ?? ''), 120) }}</p>
                    <span class="art-feat-read">Read Article <span>→</span></span>
                </div>
            </a>

            {{-- Side stacked cards --}}
            <div class="arts-side">
            @foreach($sideArts as $art)
            @php $pub = $art->published_at ?? $art->created_at; @endphp
            <a href="{{ route('article.show',$art) }}" class="art-sm">
                <div class="art-sm-thumb">
                    @if($art->featured_image)
                        <div class="art-sm-thumb-img" style="background-image:url('{{ asset('storage/'.$art->featured_image) }}')"></div>
                    @else
                        <div class="art-sm-thumb-img" style="background:linear-gradient(160deg,#1a0000,#0a0202)"></div>
                    @endif
                </div>
                <div class="art-sm-body">
                    <div class="art-sm-date">
                        <span class="sd-day">{{ $pub?->format('d') ?? date('d') }}</span>
                        <span class="sd-sep"></span>
                        <span class="sd-mo">{{ $pub?->format('M Y') ?? date('M Y') }}</span>
                    </div>
                    @if($art->sport)
                    <div class="art-sm-tags">
                        <span class="art-sm-tag">{{ $art->sport }}</span>
                        @if($art->category)<span class="art-sm-tag">{{ $art->category }}</span>@endif
                    </div>
                    @endif
                    <h3 class="art-sm-ttl">{{ Str::limit($art->title, 60) }}</h3>
                    <p class="art-sm-exc">{{ Str::limit(strip_tags($art->excerpt ?? ''), 80) }}</p>
                </div>
            </a>
            @if(!$loop->last)<div class="art-sm-div"></div>@endif
            @endforeach
            </div>
        </div>

        {{-- Additional row of 3 --}}
        @if($moreArts->count() > 0)
        <div class="arts-more">
            @foreach($moreArts as $art)
            @php $pub = $art->published_at ?? $art->created_at; @endphp
            <a href="{{ route('article.show',$art) }}" class="art-extra rv" data-rv>
                <div class="art-extra-img" style="{{ $art->featured_image ? 'background-image:url(\''.asset('storage/'.$art->featured_image).'\')' : 'background:linear-gradient(160deg,#1a0000,#0a0202)' }}">
                    <div class="art-extra-date">
                        <span class="ed-day">{{ $pub?->format('d') ?? date('d') }}</span>
                        <span class="ed-mo">{{ $pub?->format('M') ?? date('M') }}</span>
                    </div>
                </div>
                <div class="art-extra-body">
                    @if($art->sport)<span class="art-extra-tag">{{ $art->sport }}</span>@endif
                    <h3 class="art-extra-ttl">{{ Str::limit($art->title, 55) }}</h3>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif


{{-- FEATURED PICKS --}}
@php
$dPicks = isset($expertPicks) ? $expertPicks->take(2) : collect();
$demoPicks = [
    ['sport'=>'NBA','em'=>'🏀','t1'=>'Golden State Warriors','t2'=>'Los Angeles Lakers','conf'=>87,'pick'=>'Warriors -6.5','odds'=>'-110','time'=>'7:30 PM','date'=>now()->format('M d'),'live'=>true],
    ['sport'=>'NFL','em'=>'🏈','t1'=>'Kansas City Chiefs','t2'=>'Baltimore Ravens','conf'=>74,'pick'=>'Chiefs -3','odds'=>'-108','time'=>'8:15 PM','date'=>now()->format('M d'),'live'=>false],
];
@endphp
<section class="sec dark">
    <div class="container">
        <div class="sec-row rv" data-rv>
            <div><h2 class="sec-ttl"><span class="wh">TODAY'S </span><span class="rd">FEATURED PICKS</span></h2><p class="sec-sub">Current picks. Log in to access complete breakdowns, performance insights, and expert analysis.</p></div>
            <a href="{{ route('picks') }}" class="sec-link">View all Picks →</a>
        </div>
        <div class="picks-grid">
        @if($dPicks->count() > 0)
            @foreach($dPicks as $pick)
            @php
                $t1=strtoupper(substr($pick->team1_name??'TM1',0,3));$t2=strtoupper(substr($pick->team2_name??'TM2',0,3));
                $conf=(int)($pick->team1_percent??87);
                try{$rawT=$pick->game_time?(string)$pick->game_time:'00:00:00';$timeS=strlen($rawT)===5?$rawT.':00':substr($rawT,0,8);$gs=\Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$pick->game_date->format('Y-m-d').' '.$timeS,'America/New_York');$isS=\Carbon\Carbon::now('America/New_York')->gte($gs)&&$pick->result==='pending';}catch(Exception $e){$isS=false;}
                $em=['MLB'=>'⚾','NFL'=>'🏈','NBA'=>'🏀','NHL'=>'🏒','NCAAF'=>'🏈','NCAAB'=>'🏀','MMA'=>'🥊','GOLF'=>'⛳'][$pick->sport??'']??'🏅';
                $sdEnd=round(163-(163*$conf/100));
            @endphp
            <div class="pick-card rv d{{ $loop->index+1 }}" data-rv>
                <div class="pick-hdr">
                    <div class="pick-league"><div class="pick-lem">{{ $em }}</div><span class="pick-lname">{{ $pick->sport??'Sport' }}</span><span class="pick-date" style="margin-left:6px;">· {{ $pick->game_date?->format('M d')??'TBD' }}</span></div>
                    <span class="pick-status {{ $isS?'s':'a' }}"><span class="sdot"></span>{{ $isS?'Live':'Premium' }}</span>
                </div>
                <div class="pick-matchup">
                    <div class="pick-team"><div class="pick-logo">@if($pick->team1_logo)<img src="{{ asset('storage/'.$pick->team1_logo) }}" alt="{{ $pick->team1_name }}" onerror="this.parentElement.textContent='{{ $t1 }}'">@else{{ $t1 }}@endif</div><span class="pick-tname">{{ $pick->team1_name??'Team 1' }}</span></div>
                    <div class="pick-vs-wrap">
                        <div class="pick-ring"><svg width="64" height="64" viewBox="0 0 64 64"><defs><linearGradient id="rg{{ $loop->index }}" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#632324"/><stop offset="100%" stop-color="#FB0208"/></linearGradient></defs><circle class="pick-ring-bg" cx="32" cy="32" r="26"/><circle class="pick-ring-fill" cx="32" cy="32" r="26" stroke="url(#rg{{ $loop->index }})" data-offset="{{ $sdEnd }}"/></svg><div class="pick-ring-txt"><span class="pick-ring-pct">{{ $conf }}%</span><span class="pick-ring-lbl">CONF</span></div></div>
                        <span class="pick-vs-label">VS</span>
                    </div>
                    <div class="pick-team"><div class="pick-logo">@if($pick->team2_logo)<img src="{{ asset('storage/'.$pick->team2_logo) }}" alt="{{ $pick->team2_name }}" onerror="this.parentElement.textContent='{{ $t2 }}'">@else{{ $t2 }}@endif</div><span class="pick-tname">{{ $pick->team2_name??'Team 2' }}</span></div>
                </div>
                <div class="pick-info"><div class="pick-inf"><span class="pick-inf-lbl">Pick</span><span class="pick-inf-val hot">{{ $pick->pick_label??'TBD' }}</span></div><div class="pick-info-div"></div><div class="pick-inf"><span class="pick-inf-lbl">Odds</span><span class="pick-inf-val">{{ $pick->odds??'N/A' }}</span></div><div class="pick-info-div"></div><div class="pick-inf"><span class="pick-inf-lbl">Time</span><span class="pick-inf-val">{{ $pick->game_time?\Carbon\Carbon::parse($pick->game_time)->format('g:i A'):'TBD' }}</span></div></div>
                <div class="pick-cta">@auth<a href="{{ route('picks') }}" class="pick-btn open">View Full Analysis →</a>@else<button onclick="openModal('join')" class="pick-btn locked"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:5px;display:inline-block"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg> Unlock This Pick</button>@endauth</div>
            </div>
            @endforeach
        @else
            @foreach($demoPicks as $i => $dp)
            @php $sdEnd = round(163 - (163 * $dp['conf'] / 100)); @endphp
            <div class="pick-card rv d{{ $i+1 }}" data-rv>
                <div class="pick-hdr">
                    <div class="pick-league"><div class="pick-lem">{{ $dp['em'] }}</div><span class="pick-lname">{{ $dp['sport'] }}</span><span class="pick-date" style="margin-left:6px;">· {{ $dp['date'] }}</span></div>
                    <span class="pick-status {{ $dp['live']?'s':'a' }}"><span class="sdot"></span>{{ $dp['live']?'Live':'Premium' }}</span>
                </div>
                <div class="pick-matchup">
                    <div class="pick-team"><div class="pick-logo" style="font-size:10px;font-weight:800;color:#555;">{{ strtoupper(substr($dp['t1'],0,3)) }}</div><span class="pick-tname">{{ $dp['t1'] }}</span></div>
                    <div class="pick-vs-wrap">
                        <div class="pick-ring"><svg width="64" height="64" viewBox="0 0 64 64"><defs><linearGradient id="rg_d{{ $i }}" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#632324"/><stop offset="100%" stop-color="#FB0208"/></linearGradient></defs><circle class="pick-ring-bg" cx="32" cy="32" r="26"/><circle class="pick-ring-fill" cx="32" cy="32" r="26" stroke="url(#rg_d{{ $i }})" data-offset="{{ $sdEnd }}"/></svg><div class="pick-ring-txt"><span class="pick-ring-pct">{{ $dp['conf'] }}%</span><span class="pick-ring-lbl">CONF</span></div></div>
                        <span class="pick-vs-label">VS</span>
                    </div>
                    <div class="pick-team"><div class="pick-logo" style="font-size:10px;font-weight:800;color:#555;">{{ strtoupper(substr($dp['t2'],0,3)) }}</div><span class="pick-tname">{{ $dp['t2'] }}</span></div>
                </div>
                <div class="pick-info"><div class="pick-inf"><span class="pick-inf-lbl">Pick</span><span class="pick-inf-val hot">{{ $dp['pick'] }}</span></div><div class="pick-info-div"></div><div class="pick-inf"><span class="pick-inf-lbl">Odds</span><span class="pick-inf-val">{{ $dp['odds'] }}</span></div><div class="pick-info-div"></div><div class="pick-inf"><span class="pick-inf-lbl">Time</span><span class="pick-inf-val">{{ $dp['time'] }}</span></div></div>
                <div class="pick-cta"><button onclick="openModal('join')" class="pick-btn locked"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:5px;display:inline-block"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg> Unlock This Pick</button></div>
            </div>
            @endforeach
        @endif
        </div>
    </div>
</section>

{{-- WIN RATE CHART --}}
<section class="chart-sec">
    <div class="container">
        <div class="chart-wrap">
            <div class="rv" data-rv>
                <h2 class="sec-ttl" style="margin-bottom:30px"><span class="wh">OUR </span><span class="rd">WIN RATE & PROFIT</span></h2>
                <div class="chart-stats">
                    <div class="cs-item"><div class="cs-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div><div><div class="cs-num" id="cr1">0 Units</div><div class="cs-lbl">Total Units Won</div></div></div>
                    <div class="cs-item"><div class="cs-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg></div><div><div class="cs-num" id="cr2">0%</div><div class="cs-lbl">Overall Win Rate</div></div></div>
                    <div class="cs-item"><div class="cs-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 010-5H6"/><path d="M18 9h1.5a2.5 2.5 0 000-5H18"/><path d="M18 2H6v7a6 6 0 0012 0V2z"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/></svg></div><div><div class="cs-num" id="cr3">0 Picks</div><div class="cs-lbl">Total Picks Made</div></div></div>
                </div>
            </div>
            <div class="rv d2" data-rv>
                <svg viewBox="0 0 400 200" style="width:100%;height:auto;overflow:visible">
                    <defs><linearGradient id="cg" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#FB0208" stop-opacity=".28"/><stop offset="100%" stop-color="#FB0208" stop-opacity="0"/></linearGradient></defs>
                    <line x1="0" y1="160" x2="400" y2="160" stroke="rgba(255,255,255,.05)" stroke-width="1"/>
                    <line x1="0" y1="120" x2="400" y2="120" stroke="rgba(255,255,255,.05)" stroke-width="1"/>
                    <line x1="0" y1="80"  x2="400" y2="80"  stroke="rgba(255,255,255,.05)" stroke-width="1"/>
                    <line x1="0" y1="40"  x2="400" y2="40"  stroke="rgba(255,255,255,.05)" stroke-width="1"/>
                    <path d="M0,160 L55,145 L110,130 L165,115 L220,95 L275,75 L330,55 L385,30 L385,200 L0,200 Z" fill="url(#cg)"/>
                    <path id="chartLine" d="M0,160 L55,145 L110,130 L165,115 L220,95 L275,75 L330,55 L385,30" fill="none" stroke="#FB0208" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="stroke-dasharray:800;stroke-dashoffset:800;transition:stroke-dashoffset 2.2s cubic-bezier(.25,.46,.45,.94)"/>
                </svg>
                <div class="chart-lbl-row"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span><span>Aug</span></div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="sec">
    <div class="container">
        <div class="rv" data-rv style="text-align:center;margin-bottom:42px">
            <h2 class="sec-ttl"><span class="wh">MEMBER </span><span class="rd">SUCCESS STORIES</span></h2>
            <p class="sec-sub" style="margin:8px auto 0">Real results from real members. No bots, no fake reviews.</p>
        </div>
        <div class="testi-wrap rv" data-rv><div class="testi-track" id="testiTrack">
            @php $ts=[
['B','BetKing22','Member · 4 Months','"okay so i was literally about to cancel and then hit 5 in a row last week. wife doesn\'t know i\'m still subscribed but she\'s getting a nice dinner soon 😂"'],
['S','SharpPicks','Pro Member · 7 Months','"ngl i\'ve tried 3 other services and this is the first one where i actually learned something. the breakdowns before the game are actually useful not just picks"'],
['M','MoneyLineMike','Member · 2 Months','"first month was rough but i stuck with it and month 2 i\'m up +28. starting to understand the system now. patience is key fr"'],
['W','WinningEdge','Elite Member · 1 Year','"what got me was that they posted the losses too. most services disappear on a bad week, these guys were upfront about it. that\'s rare"'],
['O','OddsHunter','Member · 5 Months','"my guy at work thought i was making up my picks. showed him the history. now he\'s asking me for tips every monday 💀"'],
['B','BankrollBuilder','Sharp Member · 9 Months','"up over 80 units since joining. i\'m not gonna sit here and say every week is a winner but overall i\'m way ahead. that\'s all that matters"'],
]; @endphp
            @foreach($ts as $i=>$t)
            <div class="testi-slide"><div class="testi-card rv d{{ ($i%4)+1 }}" data-rv>
                <div class="testi-stars">★★★★★</div>
                <p class="testi-q">{{ $t[3] }}</p>
                <div class="testi-author"><div class="testi-av">{{ $t[0] }}</div><div><div class="testi-name">{{ $t[1] }}</div><div class="testi-role">{{ $t[2] }}</div></div></div>
            </div></div>
            @endforeach
        </div></div>
        <div class="car-dots" id="testiDots" style="margin-top:22px"></div>
    </div>
</section>

{{-- PACKAGES --}}
@php
$featuredPkgs = [
    ['slug'=>'free-trial','name'=>'Starter','label'=>'FREE TRIAL','price'=>null,'free'=>true,'dur'=>'7 Days','period'=>'No credit card required','featured'=>false,'btn'=>'green','feats'=>['All Sports Picks (7 days)','Simulation Model Access','Daily Consensus Data','Betting Trends & Analysis','Email Pick Alerts']],
    ['slug'=>'2-weeks','name'=>'Elite Pro','label'=>'MOST POPULAR','price'=>'49.99','free'=>false,'dur'=>'2 Weeks','period'=>'per 2 weeks','featured'=>true,'btn'=>'red','feats'=>['All Sports Picks','Advanced Simulation Model','Live Consensus Data','Betting Trends & Analytics','Priority Email Support','Win Rate Tracking']],
    ['slug'=>'monthly','name'=>'Pro','label'=>'BEST VALUE','price'=>'99.99','free'=>false,'dur'=>'1 Month','period'=>'per month','featured'=>false,'btn'=>'ghost','feats'=>['Everything in Elite Pro','Monthly Performance Report','Full Historical Data Access','24/7 Support','Early Access to New Models','VIP Discord Community']],
];
@endphp
<section class="sec dark pkgs-section-bg">
    <div class="container">
        {{-- Section header --}}
        <div class="rv" data-rv style="text-align:center;margin-bottom:52px;">
            <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.22);border-radius:20px;padding:5px 14px;margin-bottom:16px;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(251,2,8,0.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 010-5H6"/><path d="M18 9h1.5a2.5 2.5 0 000-5H18"/><path d="M18 2H6v7a6 6 0 0012 0V2z"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/></svg>
                <span style="font-family:var(--ar);font-size:10px;font-weight:800;color:rgba(251,2,8,.9);letter-spacing:1px;text-transform:uppercase;">Membership Plans</span>
            </div>
            <h2 class="sec-ttl" style="text-align:center;border:none;padding:0;margin-bottom:10px;"><span class="wh">CHOOSE YOUR </span><span class="rd">PLAN</span></h2>
            <p style="font-family:var(--ar);font-size:15px;color:#555;max-width:440px;margin:0 auto;">Start free. Upgrade anytime. Cancel anytime. Join 12,000+ winning bettors.</p>
        </div>

        {{-- 3 featured cards --}}
        <div class="pkgs-grid">
            @foreach($featuredPkgs as $i => $pk)
            @php $db = isset($packages) ? $packages->firstWhere('slug', $pk['slug']) : null;
                 $price = $db ? number_format($db->price, 2) : $pk['price'];
            @endphp
            <div class="pkg-card {{ $pk['featured'] ? 'featured' : '' }} rv d{{ $i+1 }}" data-rv>
                @if($pk['featured'])<div class="pkg-popular"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;display:inline-block;margin-right:4px"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> Most Popular</div>@endif
                <div class="pkg-accent"></div>
                <div class="pkg-body">
                    {{-- Header --}}
                    <div class="pkg-hdr">
                        <div class="pkg-hico"><img src="{{ asset('images/H logo.png') }}" alt="H911"></div>
                        <div class="pkg-htxt">
                            <div class="pkg-name">{{ $db->name ?? $pk['name'] }}</div>
                            <div class="pkg-dur-tag">{{ $pk['dur'] }}</div>
                        </div>
                    </div>
                    {{-- Price --}}
                    <div class="pkg-price-row">
                        @if($pk['free'])
                            <div class="pkg-price-free">FREE</div>
                            <div class="pkg-period">{{ $pk['period'] }}</div>
                        @else
                            <div class="pkg-price"><sup>$</sup>{{ $price }}</div>
                            <div class="pkg-period">{{ $pk['period'] }}</div>
                        @endif
                    </div>
                    {{-- Features --}}
                    <ul class="pkg-feats">
                        @foreach($pk['feats'] as $feat)
                        <li>{{ $feat }}</li>
                        @endforeach
                    </ul>
                    {{-- CTA --}}
                    @auth
                        <a href="{{ route('cashier') }}" class="pkg-cta-btn {{ $pk['btn'] }}">{{ $pk['free'] ? 'Start Free Trial →' : 'Get Started →' }}</a>
                    @else
                        <button onclick="openModal('join')" class="pkg-cta-btn {{ $pk['btn'] }}">{{ $pk['free'] ? 'Start Free Trial →' : 'Get Started →' }}</button>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        {{-- Bottom trust row --}}
        <div class="rv" data-rv style="display:flex;align-items:center;justify-content:center;gap:32px;margin-top:36px;flex-wrap:wrap;">
            <span style="font-family:var(--ar);font-size:12px;color:#444;display:flex;align-items:center;gap:7px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg><span>SSL Secured Checkout</span></span>
            <span style="font-family:var(--ar);font-size:12px;color:#444;display:flex;align-items:center;gap:7px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg><span>Cancel Anytime</span></span>
            <span style="font-family:var(--ar);font-size:12px;color:#444;display:flex;align-items:center;gap:7px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg><span>All Major Cards Accepted</span></span>
            <a href="{{ route('join') }}" style="font-family:var(--ar);font-size:12px;font-weight:700;color:var(--red);text-decoration:none;">View all 6 plans →</a>
        </div>
    </div>
</section>


@endsection

@push('scripts')
<script>
/* Loading — only show once per browser session */
(function(){
    var s=document.getElementById('loadingScreen'),b=document.getElementById('lsBar');
    if(!s)return;
    if(sessionStorage.getItem('h911Loaded')==='1'){
        s.style.display='none';
        return;
    }
    sessionStorage.setItem('h911Loaded','1');
    setTimeout(function(){b.style.width='100%';},60);
    setTimeout(function(){s.classList.add('hide');},1000);
    setTimeout(function(){s.style.display='none';},1600);
})();

/* Scroll reveal */
(function(){
    var els=document.querySelectorAll('[data-rv]');
    if(!('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in');});return;}
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:.08,rootMargin:'0px 0px -30px 0px'});
    els.forEach(function(e){io.observe(e);});
})();

/* Counter */
function cnt(el,target,pre,suf,dur){
    if(!el)return;
    var st=null;function ease(t){return 1-Math.pow(1-t,3);}
    requestAnimationFrame(function step(ts){
        if(!st)st=ts;var p=Math.min((ts-st)/dur,1);
        el.textContent=pre+Math.floor(ease(p)*target).toLocaleString()+suf;
        if(p<1)requestAnimationFrame(step);else el.textContent=pre+target.toLocaleString()+suf;
    });
}

/* Trust strip */
(function(){
    var ran=false;
    function run(){
        if(ran)return;var s=document.querySelector('.trust-strip');
        if(!s||s.getBoundingClientRect().top>window.innerHeight*.9)return;
        ran=true;
        cnt(document.getElementById('tc1'),15000,'','',1800);
        cnt(document.getElementById('tc2'),67,'','',1500);
        cnt(document.getElementById('tc3'),150,'','',1400);
        cnt(document.getElementById('tc4'),98,'','',1300);
    }
    window.addEventListener('scroll',run,{passive:true});run();
})();

/* Stats */
(function(){
    var ran=false;
    function run(){
        if(ran)return;var s=document.querySelector('.sec');
        if(!s||s.getBoundingClientRect().top>window.innerHeight*.9)return;
        ran=true;
        setTimeout(function(){cnt(document.getElementById('s1'),15000,'$','',1600);},0);
        setTimeout(function(){cnt(document.getElementById('s2'),75000,'$','',1700);},120);
        setTimeout(function(){cnt(document.getElementById('s3'),150000,'$','',1800);},240);
    }
    window.addEventListener('scroll',run,{passive:true});run();
})();

/* Chart */
(function(){
    var ran=false;
    function run(){
        if(ran)return;var s=document.querySelector('.chart-sec');
        if(!s||s.getBoundingClientRect().top>window.innerHeight*.85)return;
        ran=true;
        cnt(document.getElementById('cr1'),150,'+', ' Units',1600);
        setTimeout(function(){var e=document.getElementById('cr2');if(e)e.textContent='67.8%';},1400);
        cnt(document.getElementById('cr3'),847,'',' Picks',1700);
        var l=document.getElementById('chartLine');if(l)l.style.strokeDashoffset='0';
    }
    window.addEventListener('scroll',run,{passive:true});run();
})();

/* Hero card bar */
setTimeout(function(){var f=document.getElementById('hcFill');if(f)f.style.width=(f.dataset.w||'87')+'%';},1800);

/* Confidence rings */
(function(){
    var rings=document.querySelectorAll('.pick-ring-fill');if(!rings.length)return;
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.style.strokeDashoffset=e.target.dataset.offset;io.unobserve(e.target);}});},{threshold:.3});
    rings.forEach(function(r){io.observe(r);});
})();

/* Parallax */
(function(){
    var bg=document.getElementById('heroBg');if(!bg)return;
    window.addEventListener('scroll',function(){var y=window.pageYOffset;if(y<900)bg.style.transform='translateY('+(y*.12)+'px) scale(1.1)';},{passive:true});
})();

/* Mouse move */
(function(){
    var hero=document.getElementById('hero'),bg=document.getElementById('heroBg');
    if(!hero||!bg)return;
    hero.addEventListener('mousemove',function(e){
        var r=hero.getBoundingClientRect(),mx=(e.clientX-r.left)/r.width-.5,my=(e.clientY-r.top)/r.height-.5;
        bg.style.transform='translate('+(mx*10)+'px,'+(my*7)+'px) scale(1.06)';
    });
    hero.addEventListener('mouseleave',function(){bg.style.transform='';});
})();

/* 3D tilt */
document.querySelectorAll('.pick-card,.stat-card').forEach(function(c){
    c.addEventListener('mousemove',function(e){var r=c.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;c.style.transform='perspective(600px) rotateX('+(-y*5)+'deg) rotateY('+(x*5)+'deg) translateY(-4px)';});
    c.addEventListener('mouseleave',function(){c.style.transform='';});
});

/* Button ripple */
document.querySelectorAll('.btn-red').forEach(function(btn){
    btn.addEventListener('click',function(e){
        var r=btn.getBoundingClientRect(),s=Math.max(r.width,r.height),sp=document.createElement('span');
        sp.className='rip';sp.style.cssText='width:'+s+'px;height:'+s+'px;left:'+(e.clientX-r.left-s/2)+'px;top:'+(e.clientY-r.top-s/2)+'px;';
        btn.appendChild(sp);setTimeout(function(){sp.remove();},700);
    });
});


/* Testimonials auto-slider */
(function(){
    var track=document.getElementById('testiTrack');if(!track)return;
    var slides=track.querySelectorAll('.testi-slide'),total=slides.length;if(!total)return;
    var pv=window.innerWidth<=640?1:window.innerWidth<=900?2:3,cur=0,max=Math.max(0,total-pv);
    var dots=document.getElementById('testiDots');
    for(var i=0;i<=max;i++){(function(idx){var b=document.createElement('button');b.className='car-dot'+(idx===0?' active':'');b.onclick=function(){go(idx);};dots.appendChild(b);})(i);}
    function go(n){cur=Math.max(0,Math.min(n,max));var w=(slides[0].getBoundingClientRect().width||300)+22;track.style.transform='translateX(-'+(cur*w)+'px)';dots.querySelectorAll('.car-dot').forEach(function(d,i){d.classList.toggle('active',i===cur);});}
    var timer=setInterval(function(){go(cur>=max?0:cur+1);},5000);
    track.addEventListener('mouseenter',function(){clearInterval(timer);});
    track.addEventListener('mouseleave',function(){timer=setInterval(function(){go(cur>=max?0:cur+1);},5000);});
})();

/* Nav scroll shadow */
(function(){
    var nav=document.querySelector('nav,.navbar,header');if(!nav)return;
    window.addEventListener('scroll',function(){
        if(window.pageYOffset>30){nav.style.boxShadow='0 4px 30px rgba(0,0,0,.8)';nav.style.backdropFilter='blur(12px)';}
        else{nav.style.boxShadow='';nav.style.backdropFilter='';}
    },{passive:true});
})();
</script>
@endpush
