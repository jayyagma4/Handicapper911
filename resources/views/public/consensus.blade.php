@extends('layouts.public')
@section('title', 'Consensus Data - Handicapper911')

@push('styles')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
body{background:#000;}

/* ── Hero ── */
.cd-hero{background:#000;padding:52px 0 36px;border-bottom:1px solid rgba(255,255,255,.05);position:relative;overflow:hidden;}
.cd-hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.7) 30%,var(--red) 50%,rgba(251,2,8,.7) 70%,transparent);}
.cd-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
.cd-hero h1{font-family:var(--bk);font-size:clamp(2.8rem,6vw,5rem);color:#fff;letter-spacing:2px;line-height:1;margin-bottom:8px;}
.cd-hero h1 span{color:var(--red);}
.cd-hero p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:15px;}

/* ── Body ── */
.cd-body{background:#000;padding:36px 0 80px;}
.cd-inner{max-width:1200px;margin:0 auto;padding:0 24px;}

/* ── Sport filter ── */
.cd-filter{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:28px;}
.cd-filter a{font-family:var(--ar);padding:7px 18px;border-radius:6px;font-size:12.5px;font-weight:600;background:#0d0d0d;border:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.45);text-decoration:none;transition:all .18s;letter-spacing:.3px;}
.cd-filter a:hover{color:#fff;border-color:rgba(255,255,255,.2);}
.cd-filter a.active{color:var(--red);border-color:var(--red);background:rgba(251,2,8,.08);}

/* ── Card ── */
.cd-card{background:#0d0d0d;border:1px solid rgba(255,255,255,.06);border-radius:12px;overflow:hidden;transition:border-color .2s;margin-bottom:10px;}
.cd-card:hover{border-color:rgba(251,2,8,.25);}

.cd-card-hdr{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;border-bottom:1px solid rgba(255,255,255,.05);flex-wrap:wrap;gap:8px;}

.cd-sport-badge{display:inline-block;padding:2px 9px;border-radius:5px;font-size:10px;font-weight:700;letter-spacing:.3px;font-family:var(--ar);}
.cd-matchup{font-family:var(--ar);font-size:14px;font-weight:600;color:#fff;}
.cd-matchup-at{color:rgba(255,255,255,.2);font-weight:400;margin:0 6px;}
.cd-time{display:flex;align-items:center;gap:5px;font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.3);flex-shrink:0;}

/* ── Body grid ── */
.cd-body-grid{display:grid;grid-template-columns:200px repeat(3,1fr) 190px 190px;gap:0;}
@media(max-width:1100px){.cd-body-grid{grid-template-columns:150px repeat(3,1fr) 155px 155px;}}
@media(max-width:900px){.cd-body-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){
    .cd-body-grid{grid-template-columns:1fr;}
    .cd-col{border-left:none!important;border-top:1px solid rgba(255,255,255,.04);}
    .cd-col:first-child{border-top:none;}
    .cd-card-hdr{padding:10px 14px;}
}

.cd-col{display:flex;flex-direction:column;border-left:1px solid rgba(255,255,255,.05);}
.cd-col:first-child{border-left:none;}

.cd-col-hdr{font-family:var(--ar);font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:rgba(255,255,255,.22);padding:7px 16px;border-bottom:1px solid rgba(255,255,255,.04);white-space:nowrap;}

.cd-val{display:flex;align-items:center;padding:10px 16px;font-family:var(--ar);font-size:13px;font-weight:600;white-space:nowrap;color:#fff;}
.cd-val.dim{color:rgba(255,255,255,.4);}
.cd-val:first-of-type{border-bottom:1px solid rgba(255,255,255,.04);}
.cd-team-tag{font-size:10px;color:rgba(255,255,255,.25);font-weight:700;width:28px;}

/* ── Percentage bar ── */
.cd-pct-wrap{padding:10px 16px;display:flex;flex-direction:column;justify-content:center;gap:5px;height:100%;}
.cd-pct-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:4px;}
.cd-pct-lbl{font-family:var(--ar);font-size:11px;color:rgba(255,255,255,.3);}
.cd-pct-num{font-family:var(--ar);font-size:13px;font-weight:700;}
.cd-pct-bar{height:5px;background:rgba(255,255,255,.08);border-radius:3px;overflow:hidden;}
.cd-pct-fill{height:100%;border-radius:3px;transition:width .3s;}
.cd-pct-footer{display:flex;justify-content:space-between;margin-top:3px;}
.cd-pct-footer span{font-family:var(--ar);font-size:10px;color:rgba(255,255,255,.2);}

/* ── Empty ── */
.cd-empty{text-align:center;padding:80px 0;}
.cd-empty h3{font-family:var(--bk);font-size:1.8rem;color:#fff;margin-bottom:8px;letter-spacing:1px;}
.cd-empty p{font-family:var(--ar);color:rgba(255,255,255,.35);font-size:14px;}
</style>
@endpush

@section('content')
<div class="cd-hero">
    <div class="cd-hero-inner">
        <h1>Consensus <span>Data</span></h1>
        <p>Where the public is betting and where the sharp money is flowing. Updated in real time.</p>
    </div>
</div>

<div class="cd-body">
    <div class="cd-inner">

        <div class="cd-filter">
            <a href="{{ route('consensus') }}" class="{{ !$sport ? 'active' : '' }}">All Sports</a>
            <a href="{{ route('consensus', ['sport' => 'NFL']) }}" class="{{ $sport === 'NFL' ? 'active' : '' }}">NFL</a>
            <a href="{{ route('consensus', ['sport' => 'NCAAF']) }}" class="{{ $sport === 'NCAAF' ? 'active' : '' }}">NCAAF</a>
            <a href="{{ route('consensus', ['sport' => 'NBA']) }}" class="{{ $sport === 'NBA' ? 'active' : '' }}">NBA</a>
            <a href="{{ route('consensus', ['sport' => 'NCAAB']) }}" class="{{ $sport === 'NCAAB' ? 'active' : '' }}">NCAAB</a>
            <a href="{{ route('consensus', ['sport' => 'MLB']) }}" class="{{ $sport === 'MLB' ? 'active' : '' }}">MLB</a>
            <a href="{{ route('consensus', ['sport' => 'NHL']) }}" class="{{ $sport === 'NHL' ? 'active' : '' }}">NHL</a>
        </div>

        @forelse($consensus as $game)
        @php
            $sportColors=['NFL'=>['#3b82f6','rgba(59,130,246,.12)'],'NBA'=>['#ef4444','rgba(239,68,68,.12)'],'MLB'=>['#22c55e','rgba(34,197,94,.12)'],'NHL'=>['#a855f7','rgba(168,85,247,.12)'],'NCAAF'=>['#f97316','rgba(249,115,22,.12)'],'NCAAB'=>['#f97316','rgba(249,115,22,.12)']];
            $sc=$sportColors[$game->league]??['#FB0208','rgba(251,2,8,.12)'];
            $pub=$game->public_pct_home??0;
            $mon=$game->money_pct_home??0;
            $pubColor=$pub>=60?'#22c55e':($pub>=45?'#f97316':'#ef4444');
            $monColor=$mon>=60?'#22c55e':($mon>=45?'#f97316':'#ef4444');
            $mlA=$game->moneyline_away??'—';
            $mlH=$game->moneyline_home??'—';
            $mlAPos=is_numeric(str_replace('+','',$mlA))&&(int)str_replace('+','',$mlA)>0;
            $mlHPos=is_numeric(str_replace('+','',$mlH))&&(int)str_replace('+','',$mlH)>0;
        @endphp
        <div class="cd-card">
            <div class="cd-card-hdr">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span class="cd-sport-badge" style="background:{{ $sc[1] }};color:{{ $sc[0] }};border:1px solid {{ $sc[0] }}55;">{{ $game->league }}</span>
                    <span class="cd-matchup">{{ $game->away_team }}<span class="cd-matchup-at">@</span>{{ $game->home_team }}</span>
                </div>
                <div class="cd-time">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    {{ $game->game_date?->format('M d') ?? 'TBD' }}
                    @if($game->game_date && $game->game_date->format('g:i A') !== '12:00 AM') · {{ $game->game_date->format('g:i A') }} ET @else · TBD @endif
                </div>
            </div>

            <div class="cd-body-grid">
                {{-- Matchup --}}
                <div class="cd-col">
                    <div class="cd-col-hdr">Matchup</div>
                    <div class="cd-val"><span class="cd-team-tag">AWY</span>{{ $game->away_team }}</div>
                    <div class="cd-val"><span class="cd-team-tag">HME</span>{{ $game->home_team }}</div>
                </div>
                {{-- Moneyline --}}
                <div class="cd-col">
                    <div class="cd-col-hdr">Moneyline</div>
                    <div class="cd-val" style="color:{{ $mlAPos?'#22c55e':'rgba(255,255,255,.75)' }};">{{ $mlA }}</div>
                    <div class="cd-val" style="color:{{ $mlHPos?'#22c55e':'rgba(255,255,255,.75)' }};">{{ $mlH }}</div>
                </div>
                {{-- Spread --}}
                <div class="cd-col">
                    <div class="cd-col-hdr">Spread</div>
                    <div class="cd-val dim">{{ $game->spread_away ?? '—' }}</div>
                    <div class="cd-val dim">{{ $game->spread_home ?? '—' }}</div>
                </div>
                {{-- Total --}}
                <div class="cd-col">
                    <div class="cd-col-hdr">Total</div>
                    <div class="cd-val" style="color:#22c55e;">{{ $game->total_over ?? '—' }}</div>
                    <div class="cd-val" style="color:#ef4444;">{{ $game->total_under ?? '—' }}</div>
                </div>
                {{-- Public % --}}
                <div class="cd-col">
                    <div class="cd-col-hdr">Public Bettors %</div>
                    <div class="cd-pct-wrap">
                        <div class="cd-pct-row">
                            <span class="cd-pct-lbl">Home</span>
                            <span class="cd-pct-num" style="color:{{ $pubColor }}">{{ $pub }}%</span>
                        </div>
                        <div class="cd-pct-bar"><div class="cd-pct-fill" style="width:{{ $pub }}%;background:{{ $pubColor }};"></div></div>
                        <div class="cd-pct-footer"><span>Away {{ 100-$pub }}%</span><span>Home {{ $pub }}%</span></div>
                    </div>
                </div>
                {{-- Money % --}}
                <div class="cd-col">
                    <div class="cd-col-hdr">Sharp Money %</div>
                    @if($mon)
                    <div class="cd-pct-wrap">
                        <div class="cd-pct-row">
                            <span class="cd-pct-lbl">Home</span>
                            <span class="cd-pct-num" style="color:{{ $monColor }}">{{ $mon }}%</span>
                        </div>
                        <div class="cd-pct-bar"><div class="cd-pct-fill" style="width:{{ $mon }}%;background:{{ $monColor }};"></div></div>
                        <div class="cd-pct-footer"><span>Away {{ 100-$mon }}%</span><span>Home {{ $mon }}%</span></div>
                    </div>
                    @else
                    <div class="cd-val dim">—</div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="cd-empty">
            <h3>No Consensus Data Yet</h3>
            <p>Check back once games are on the board. Data updates continuously.</p>
        </div>
        @endforelse

        <div style="margin-top:20px;">{{ $consensus->links() }}</div>
    </div>
</div>
@endsection
