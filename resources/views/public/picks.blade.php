@extends('layouts.public')
@section('title', 'Expert Picks | Handicapper911')

@section('content')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}

/* ── Keyframes ── */
@keyframes fadeUp   { from{opacity:0;transform:translateY(22px)} to{opacity:1;transform:none} }
@keyframes slideIn  { from{opacity:0;transform:translateX(-16px)} to{opacity:1;transform:none} }
@keyframes barFill  { from{width:0} to{width:var(--w)} }
@keyframes pulse    { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.55;transform:scale(.85)} }
@keyframes popIn    { 0%{opacity:0;transform:scale(.88) translateY(10px)} 100%{opacity:1;transform:none} }
@keyframes shimmer  { 0%{background-position:-400px 0} 100%{background-position:400px 0} }
@keyframes countUp  { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }
@keyframes borderPulse { 0%,100%{box-shadow:0 0 0 0 rgba(251,2,8,.35)} 50%{box-shadow:0 0 0 6px rgba(251,2,8,0)} }

/* ── Page Header ── */
.pk-header{background:#000;padding:48px 0 0;border-bottom:1px solid rgba(255,255,255,.06);position:relative;overflow:hidden;}
.pk-header::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 80% at 80% 50%,rgba(251,2,8,.04),transparent);pointer-events:none;}
.pk-header-inner{max-width:1280px;margin:0 auto;padding:0 24px 32px;display:flex;align-items:flex-end;justify-content:space-between;gap:32px;flex-wrap:wrap;position:relative;z-index:1;}
.pk-eyebrow{font-family:var(--ar);font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--red);margin-bottom:8px;display:flex;align-items:center;gap:8px;animation:slideIn .5s ease both;}
.pk-eyebrow::before{content:'';display:block;width:24px;height:2px;background:var(--red);}
.pk-page-title{font-family:var(--bk);font-size:clamp(40px,5vw,64px);letter-spacing:2px;color:#fff;line-height:1;margin-bottom:12px;animation:fadeUp .5s .1s ease both;}
.pk-page-sub{font-family:var(--ar);font-size:14px;color:rgba(255,255,255,.38);font-weight:400;animation:fadeUp .5s .2s ease both;}

/* ── Stats Bar ── */
.pk-stats-bar{display:flex;gap:0;animation:popIn .5s .15s ease both;}
.pk-stat{text-align:center;padding:8px 24px;border-left:1px solid rgba(255,255,255,.07);}
.pk-stat:first-child{border-left:none;padding-left:0;}
.pk-stat-val{font-family:var(--bk);font-size:32px;letter-spacing:1px;line-height:1;animation:countUp .6s .3s ease both;opacity:0;animation-fill-mode:both;}
.pk-stat-label{font-family:var(--ar);font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:rgba(255,255,255,.3);margin-top:4px;}
.pk-stat-sub{font-family:var(--ar);font-size:10.5px;color:rgba(255,255,255,.22);margin-top:2px;}

/* ── Filter Bar ── */
.pk-filter-bar{background:#000;border-bottom:1px solid rgba(255,255,255,.06);position:sticky;top:82px;z-index:50;}
.pk-filter-inner{max-width:1280px;margin:0 auto;padding:0 24px;display:flex;gap:0;overflow-x:auto;}
.pk-filter-inner::-webkit-scrollbar{display:none;}
.pf-tab{font-family:var(--ar);font-size:12.5px;font-weight:600;letter-spacing:.3px;color:rgba(255,255,255,.32);text-decoration:none;padding:14px 18px;border-bottom:2px solid transparent;white-space:nowrap;transition:color .15s,border-color .15s;}
.pf-tab:hover{color:rgba(255,255,255,.7);}
.pf-tab.active{color:#fff;border-bottom-color:var(--red);}

/* ── Guest Banner ── */
.pk-guest-banner{background:rgba(251,2,8,.05);border:1px solid rgba(251,2,8,.18);border-radius:12px;padding:16px 22px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;animation:fadeUp .4s ease both;}
.pk-guest-banner strong{font-family:var(--ar);font-size:14px;font-weight:700;color:#fff;}
.pk-guest-banner span{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.4);}
.pk-btn-login{padding:9px 22px;background:transparent;color:#fff;border:1px solid rgba(255,255,255,.25);border-radius:8px;font-family:var(--ar);font-weight:600;cursor:pointer;font-size:13px;transition:border-color .15s,background .15s;}
.pk-btn-login:hover{border-color:rgba(255,255,255,.5);background:rgba(255,255,255,.05);}
.pk-btn-join{padding:9px 22px;background:var(--red);color:#fff;border-radius:8px;font-family:var(--ar);font-weight:700;text-decoration:none;font-size:13px;transition:opacity .15s;}
.pk-btn-join:hover{opacity:.88;}

/* ── Body ── */
.pk-body{background:#000;min-height:60vh;padding:36px 0 80px;}
.pk-container{max-width:1280px;margin:0 auto;padding:0 24px;}
.pk-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;}

/* ── Pick Card ── */
.pk-card{
    background:#0c0c0c;border:1px solid rgba(255,255,255,.07);border-radius:14px;
    overflow:hidden;display:flex;flex-direction:column;
    opacity:0;animation:fadeUp .45s ease both;
    transition:border-color .2s,box-shadow .2s,transform .2s;
}
.pk-card:hover{border-color:rgba(251,2,8,.28);box-shadow:0 0 0 1px rgba(251,2,8,.08),0 16px 48px rgba(0,0,0,.6);transform:translateY(-3px);}

/* Card top accent stripe by status */
.pk-card-stripe{height:3px;width:100%;}
.pk-card-stripe.active{background:linear-gradient(90deg,transparent,#00D15B,transparent);}
.pk-card-stripe.started{background:linear-gradient(90deg,transparent,#FB0208,transparent);animation:borderPulse 2s infinite;}
.pk-card-stripe.graded{background:rgba(255,255,255,.06);}

.pk-card-head{padding:18px 20px 14px;display:flex;align-items:flex-start;justify-content:space-between;gap:12px;border-bottom:1px solid rgba(255,255,255,.05);}
.pk-sport-icon{width:42px;height:42px;border-radius:10px;background:#141414;border:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.pk-head-left{display:flex;align-items:center;gap:12px;}
.pk-sport-name{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;letter-spacing:.3px;}
.pk-head-badges{display:flex;gap:6px;margin-top:5px;flex-wrap:wrap;}
.pk-badge{font-family:var(--ar);font-size:10px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;padding:3px 9px;border-radius:5px;}
.pk-badge-active{background:rgba(0,209,91,.12);border:1px solid rgba(0,209,91,.3);color:#00D15B;}
.pk-badge-started{background:rgba(251,2,8,.12);border:1px solid rgba(251,2,8,.3);color:#FB0208;}
.pk-badge-graded{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.4);}
.pk-badge-whale{background:rgba(255,200,0,.1);border:1px solid rgba(255,200,0,.2);color:#ffd000;}

/* Stars */
.pk-stars{text-align:right;flex-shrink:0;}
.pk-stars-label{font-family:var(--ar);font-size:9.5px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:rgba(255,255,255,.25);margin-bottom:4px;}
.pk-stars-row{display:flex;gap:2px;justify-content:flex-end;}
.pk-star-on{color:#FB0208;font-size:13px;}
.pk-star-off{color:rgba(255,255,255,.1);font-size:13px;}
.pk-star-whale{font-family:var(--bk);font-size:16px;letter-spacing:1px;color:#ffd000;}

/* Matchup */
.pk-matchup{padding:16px 20px;display:flex;align-items:center;gap:0;border-bottom:1px solid rgba(255,255,255,.05);}
.pk-team{display:flex;flex-direction:column;align-items:center;flex:1;gap:8px;}
.pk-team-logo{width:44px;height:44px;border-radius:10px;background:#141414;border:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:center;overflow:hidden;font-family:var(--ar);font-size:11px;font-weight:800;color:rgba(255,255,255,.3);}
.pk-team-logo img{width:34px;height:34px;object-fit:contain;}
.pk-team-name{font-family:var(--ar);font-size:12.5px;font-weight:600;color:rgba(255,255,255,.75);text-align:center;line-height:1.2;}
.pk-vs{padding:0 16px;font-family:var(--bk);font-size:20px;letter-spacing:1px;color:rgba(255,255,255,.15);flex-shrink:0;}
.pk-game-time{text-align:center;padding:0 0 12px 0;font-family:var(--ar);font-size:11.5px;color:rgba(255,255,255,.28);display:flex;align-items:center;justify-content:center;gap:6px;}
.pk-live-dot{width:7px;height:7px;border-radius:50%;background:var(--red);flex-shrink:0;animation:pulse 1.4s infinite;}

/* Confidence */
.pk-confidence{padding:12px 20px 0;}
.pk-conf-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px;}
.pk-conf-label{font-family:var(--ar);font-size:11px;font-weight:600;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.8px;}
.pk-conf-val{font-family:var(--bk);font-size:18px;letter-spacing:1px;color:var(--red);}
.pk-conf-bar{height:4px;background:rgba(255,255,255,.06);border-radius:3px;overflow:hidden;margin-bottom:16px;}
.pk-conf-fill{height:100%;border-radius:3px;background:linear-gradient(90deg,#8B0000,var(--red));animation:barFill .8s .4s ease both;}

/* Pick Reveal */
.pk-pick-box{margin:0 20px 16px;border-radius:10px;padding:14px 16px;}
.pk-pick-box-unlocked{background:rgba(251,2,8,.06);border:1px solid rgba(251,2,8,.2);}
.pk-pick-box-locked{background:#0e0e0e;border:1px solid rgba(255,255,255,.07);}
.pk-pick-box-upgrade{background:#0e0e0e;border:1px solid rgba(255,255,255,.07);}
.pk-pick-tag{font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:6px;opacity:.8;}
.pk-pick-text{font-family:var(--bk);font-size:22px;letter-spacing:1px;color:#fff;}
.pk-pick-result{font-family:var(--ar);font-size:12px;font-weight:700;margin-top:6px;}
.pk-lock-icon{display:flex;align-items:center;justify-content:center;margin-bottom:8px;}
.pk-lock-title{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;margin-bottom:4px;}
.pk-lock-sub{font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.3);margin-bottom:12px;}
.pk-lock-btns{display:flex;gap:8px;justify-content:center;}
.pk-lock-btn-outline{padding:8px 18px;background:transparent;color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.15);border-radius:7px;font-family:var(--ar);font-weight:600;cursor:pointer;font-size:12px;transition:all .15s;}
.pk-lock-btn-outline:hover{border-color:rgba(255,255,255,.35);color:#fff;}
.pk-lock-btn-fill{padding:8px 18px;background:var(--red);color:#fff;border-radius:7px;font-family:var(--ar);font-weight:700;border:none;cursor:pointer;font-size:12px;text-decoration:none;display:inline-block;transition:opacity .15s;}
.pk-lock-btn-fill:hover{opacity:.85;}
.pk-upgrade-tag{font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.25);margin-bottom:6px;}
.pk-upgrade-title{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;margin-bottom:3px;}
.pk-upgrade-sub{font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.3);margin-bottom:12px;line-height:1.5;}

/* Card Footer */
.pk-card-foot{padding:12px 20px;border-top:1px solid rgba(255,255,255,.05);display:flex;align-items:center;gap:8px;}
.pk-expert-avatar{width:26px;height:26px;border-radius:7px;background:rgba(251,2,8,.12);border:1px solid rgba(251,2,8,.2);display:flex;align-items:center;justify-content:center;font-family:var(--ar);font-size:10px;font-weight:800;color:var(--red);flex-shrink:0;}
.pk-expert-name{font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.32);font-weight:500;}

/* ── Empty ── */
.pk-empty{text-align:center;padding:80px 0;grid-column:1/-1;}
.pk-empty-icon{width:64px;height:64px;border-radius:16px;background:#111;border:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.6rem;}
.pk-empty h3{font-family:var(--bk);font-size:28px;letter-spacing:1px;color:#fff;margin-bottom:8px;}
.pk-empty p{font-family:var(--ar);font-size:13.5px;color:rgba(255,255,255,.3);}

/* ── Pagination ── */
.pk-pagination{margin-top:48px;display:flex;justify-content:center;}
.pk-pagination .pagination{display:flex;gap:6px;list-style:none;align-items:center;}
.pk-pagination .page-item .page-link{font-family:var(--ar);font-size:13px;font-weight:600;color:rgba(255,255,255,.4);background:#111;border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 14px;text-decoration:none;transition:all .15s;display:block;}
.pk-pagination .page-item.active .page-link{background:var(--red);border-color:var(--red);color:#fff;}
.pk-pagination .page-item .page-link:hover{color:#fff;border-color:rgba(255,255,255,.2);}

/* ── Responsive ── */
@media(max-width:900px){ .pk-grid{grid-template-columns:1fr;} }
@media(max-width:640px){
    .pk-header-inner{flex-direction:column;align-items:flex-start;gap:20px;}
    .pk-stats-bar{flex-wrap:wrap;gap:16px;}
    .pk-stat{border-left:none;padding-left:0;}
}
</style>

{{-- Page Header --}}
<div class="pk-header">
    <div class="pk-header-inner">
        <div>
            <div class="pk-eyebrow">Today's Picks</div>
            <h1 class="pk-page-title">Expert Picks</h1>
            <p class="pk-page-sub">Professional sports betting picks from our handicapping team — graded and tracked</p>
        </div>

        @if($record->total > 0)
        <div class="pk-stats-bar">
            <div class="pk-stat">
                <div class="pk-stat-val" style="color:{{ $totalUnits >= 0 ? '#00D15B' : '#ef4444' }};">{{ $totalUnits >= 0 ? '+' : '' }}{{ number_format($totalUnits, 1) }}</div>
                <div class="pk-stat-label">Units</div>
                <div class="pk-stat-sub">{{ $sport ?: 'All Sports' }}</div>
            </div>
            <div class="pk-stat">
                <div class="pk-stat-val" style="color:#fff;">{{ $winRate }}%</div>
                <div class="pk-stat-label">Win Rate</div>
                <div class="pk-stat-sub">{{ $record->wins }}W – {{ $record->losses }}L</div>
            </div>
            <div class="pk-stat">
                <div class="pk-stat-val" style="color:var(--red);">
                    {{ $totalUnits >= 0 ? '+' : '-' }}${{ number_format(abs($totalUnits * 100), 0) }}
                </div>
                <div class="pk-stat-label">Profit</div>
                <div class="pk-stat-sub">$100/bet bettor</div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Filter Bar --}}
<div class="pk-filter-bar">
    <div class="pk-filter-inner">
        <a href="{{ route('picks') }}" class="pf-tab {{ !$sport ? 'active' : '' }}">All Sports</a>
        @foreach(['NFL','NCAAF','NBA','NCAAB','MLB','NHL'] as $s)
        <a href="{{ route('picks', ['sport' => $s]) }}" class="pf-tab {{ $sport === $s ? 'active' : '' }}">{{ $s }}</a>
        @endforeach
    </div>
</div>

{{-- Body --}}
<div class="pk-body">
    <div class="pk-container">

        {{-- Guest Banner --}}
        @guest
        <div class="pk-guest-banner">
            <div>
                <strong>Subscribe to see full pick details.</strong>
                <span> Game info and matchups are visible to everyone.</span>
            </div>
            <div style="display:flex;gap:10px;flex-shrink:0;">
                <button onclick="openModal()" class="pk-btn-login">Log In</button>
                <a href="{{ route('join') }}" class="pk-btn-join">Start Free Trial</a>
            </div>
        </div>
        @endguest

        @if($picks->count() > 0)
        <div class="pk-grid">
            @foreach($picks as $i => $pick)
            @php
                $rawTime = $pick->game_time ? (string)$pick->game_time : '00:00:00';
                $timeStr = strlen($rawTime) === 5 ? $rawTime.':00' : substr($rawTime, 0, 8);
                $gameStart = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pick->game_date->format('Y-m-d').' '.$timeStr, 'America/New_York');
                $now = \Carbon\Carbon::now('America/New_York');
                $status = $pick->result !== 'pending' ? 'graded' : ($now->gte($gameStart) ? 'started' : 'active');
                $sportEmojis = ['MLB'=>'⚾','NFL'=>'🏈','NBA'=>'🏀','NHL'=>'🏒','NCAAF'=>'🏈','NCAAB'=>'🏀','MMA'=>'🥊','GOLF'=>'⛳'];
                $sEmoji = $sportEmojis[$pick->sport] ?? '🏅';
                $t1init = strtoupper(substr($pick->team1_name ?? 'TM', 0, 3));
                $t2init = strtoupper(substr($pick->team2_name ?? 'TM', 0, 3));
                $conf = $pick->team1_percent;
                $delay = $i * 60;
            @endphp

            <div class="pk-card" style="animation-delay:{{ $delay }}ms;">

                {{-- Top stripe --}}
                <div class="pk-card-stripe {{ $status }}"></div>

                {{-- Header --}}
                <div class="pk-card-head">
                    <div class="pk-head-left">
                        <div class="pk-sport-icon">{{ $sEmoji }}</div>
                        <div>
                            <div class="pk-sport-name">{{ $pick->sport }}</div>
                            <div class="pk-head-badges">
                                <span class="pk-badge pk-badge-{{ $status }}">{{ ucfirst($status) }}</span>
                                @if($pick->is_whale_exclusive)<span class="pk-badge pk-badge-whale">🐋 Whale</span>@endif
                            </div>
                        </div>
                    </div>
                    <div class="pk-stars">
                        <div class="pk-stars-label">Confidence</div>
                        @if($pick->stars === 10)
                            <div class="pk-star-whale">10★ WHALE</div>
                        @else
                            <div class="pk-stars-row">
                                @for($s=1;$s<=5;$s++)
                                    <span class="{{ $s <= $pick->stars ? 'pk-star-on' : 'pk-star-off' }}">★</span>
                                @endfor
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Game time --}}
                <div class="pk-game-time">
                    @if($status === 'started')<span class="pk-live-dot"></span> LIVE NOW — @endif
                    {{ $pick->game_date?->format('M d, Y') }}
                    @if($pick->game_time) · {{ \Carbon\Carbon::parse($pick->game_time)->format('g:i A') }} ET @endif
                    @if($pick->venue) · {{ $pick->venue }} @endif
                </div>

                {{-- Matchup --}}
                <div class="pk-matchup">
                    <div class="pk-team">
                        <div class="pk-team-logo">
                            @if($pick->team1_logo)
                                <img src="{{ asset('storage/'.$pick->team1_logo) }}" alt="{{ $pick->team1_name }}" onerror="this.parentElement.innerHTML='<span style=\'font-size:10px;font-weight:800;color:rgba(255,255,255,.3)\'>{{ $t1init }}</span>'">
                            @else
                                {{ $t1init }}
                            @endif
                        </div>
                        <div class="pk-team-name">{{ $pick->team1_name }}</div>
                    </div>
                    <div class="pk-vs">VS</div>
                    <div class="pk-team">
                        <div class="pk-team-logo">
                            @if($pick->team2_logo)
                                <img src="{{ asset('storage/'.$pick->team2_logo) }}" alt="{{ $pick->team2_name }}" onerror="this.parentElement.innerHTML='<span style=\'font-size:10px;font-weight:800;color:rgba(255,255,255,.3)\'>{{ $t2init }}</span>'">
                            @else
                                {{ $t2init }}
                            @endif
                        </div>
                        <div class="pk-team-name">{{ $pick->team2_name }}</div>
                    </div>
                </div>

                {{-- Confidence Bar --}}
                @if($conf)
                <div class="pk-confidence">
                    <div class="pk-conf-row">
                        <span class="pk-conf-label">Model Confidence</span>
                        <span class="pk-conf-val">{{ $conf }}%</span>
                    </div>
                    <div class="pk-conf-bar">
                        <div class="pk-conf-fill" style="--w:{{ $conf }}%;width:0;"></div>
                    </div>
                </div>
                @endif

                {{-- Pick Box --}}
                @auth
                    @if(auth()->user()->canViewPick($pick))
                    <div class="pk-pick-box pk-pick-box-unlocked">
                        <div class="pk-pick-tag">The Pick</div>
                        <div class="pk-pick-text">{{ $pick->pick }}</div>
                        @if($pick->units_result !== null)
                        <div class="pk-pick-result" style="color:{{ $pick->result==='win'?'#00D15B':($pick->result==='loss'?'#ef4444':'rgba(255,255,255,.35)') }};">
                            {{ $pick->result==='win'?'+':'' }}{{ $pick->units_result }} units
                            @if($pick->result !== 'pending') · {{ ucfirst($pick->result) }} @endif
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="pk-pick-box pk-pick-box-upgrade" style="text-align:center;">
                        <div class="pk-upgrade-tag">Upgrade Required</div>
                        <div class="pk-upgrade-title">{{ $pick->stars }}★ Pick — Higher Tier Needed</div>
                        <div class="pk-upgrade-sub">Your plan unlocks up to <strong style="color:#fff;">{{ auth()->user()->maxAccessibleStars() }}★</strong> picks. Upgrade to access {{ $pick->stars }}★ picks.</div>
                        <a href="{{ route('join') }}" class="pk-lock-btn-fill">Upgrade Plan</a>
                    </div>
                    @endif
                @else
                <div class="pk-pick-box pk-pick-box-locked" style="text-align:center;">
                    <div class="pk-lock-icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="rgba(251,2,8,0.85)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="filter:drop-shadow(0 0 6px rgba(251,2,8,.4))"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg></div>
                    <div class="pk-lock-title">Members Only</div>
                    <div class="pk-lock-sub">Subscribe to unlock this pick and all daily picks from our team</div>
                    <div class="pk-lock-btns">
                        <button onclick="openModal()" class="pk-lock-btn-outline">Log In</button>
                        <button onclick="openModal('join')" class="pk-lock-btn-fill">Subscribe</button>
                    </div>
                </div>
                @endauth

                {{-- Footer --}}
                @if($pick->expert_name)
                <div class="pk-card-foot">
                    <div class="pk-expert-avatar">{{ strtoupper(substr($pick->expert_name,0,1)) }}</div>
                    <span class="pk-expert-name">{{ $pick->expert_name }}</span>
                </div>
                @endif

            </div>
            @endforeach
        </div>

        @if($picks->hasPages())
        <div class="pk-pagination">{{ $picks->links() }}</div>
        @endif

        @else
        <div class="pk-grid">
            <div class="pk-empty">
                <div class="pk-empty-icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter:drop-shadow(0 0 8px rgba(251,2,8,.55))"><path d="M6 9H4.5a2.5 2.5 0 010-5H6"/><path d="M18 9h1.5a2.5 2.5 0 000-5H18"/><path d="M18 2H6v7a6 6 0 0012 0V2z"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/></svg></div>
                <h3>No Picks Yet Today</h3>
                <p>Our handicapping team is working on today's picks. Check back soon.</p>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
