@extends('layouts.public')
@section('title', 'Live Odds - Handicapper911')

@push('styles')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
body{background:#000;}

/* ── Hero ── */
.lo-hero{background:#000;padding:52px 0 36px;border-bottom:1px solid rgba(255,255,255,.05);position:relative;overflow:hidden;}
.lo-hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.7) 30%,var(--red) 50%,rgba(251,2,8,.7) 70%,transparent);}
.lo-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
.lo-hero h1{font-family:var(--bk);font-size:clamp(2.8rem,6vw,5rem);color:#fff;letter-spacing:2px;line-height:1;margin-bottom:8px;}
.lo-hero h1 span{color:var(--red);}
.lo-hero p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:15px;}

/* ── Body ── */
.lo-body{background:#000;padding:36px 0 80px;}
.lo-inner{max-width:1200px;margin:0 auto;padding:0 24px;}

/* ── Mock badge ── */
.lo-mock-badge{display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:6px;font-size:10px;font-weight:700;letter-spacing:.6px;background:rgba(251,2,8,.1);color:var(--red);border:1px solid rgba(251,2,8,.3);text-transform:uppercase;margin-left:10px;vertical-align:middle;}

/* ── Sport filter ── */
.lo-filter{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;}
.lo-filter a{font-family:var(--ar);padding:7px 18px;border-radius:6px;font-size:12.5px;font-weight:600;background:#0d0d0d;border:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.45);text-decoration:none;transition:all .18s;letter-spacing:.3px;}
.lo-filter a:hover{color:#fff;border-color:rgba(255,255,255,.2);}
.lo-filter a.active{color:var(--red);border-color:var(--red);background:rgba(251,2,8,.08);}

/* ── Market toggle ── */
.lo-market-toggle{display:flex;gap:6px;margin-bottom:20px;flex-wrap:wrap;}
.lo-mkt-btn{font-family:var(--ar);padding:8px 22px;border-radius:6px;font-size:12.5px;font-weight:600;background:#0d0d0d;border:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.45);cursor:pointer;transition:all .18s;letter-spacing:.3px;}
.lo-mkt-btn:hover{color:#fff;border-color:rgba(255,255,255,.2);}
.lo-mkt-btn.active{color:var(--red);border-color:var(--red);background:rgba(251,2,8,.08);}

/* ── Sync note ── */
.lo-sync{font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.25);text-align:right;margin-bottom:14px;}

/* ── Odds grid ── */
.lo-grid{display:flex;flex-direction:column;gap:10px;}

/* ── Odds card ── */
.lo-card{background:#0d0d0d;border:1px solid rgba(255,255,255,.06);border-radius:12px;overflow:hidden;transition:border-color .2s;}
.lo-card:hover{border-color:rgba(251,2,8,.3);}

.lo-card-hdr{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;border-bottom:1px solid rgba(255,255,255,.05);flex-wrap:wrap;gap:8px;}

.lo-sport-badge{display:inline-block;padding:2px 9px;border-radius:5px;font-size:10px;font-weight:700;letter-spacing:.3px;font-family:var(--ar);}

.lo-team-badge{display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:50%;font-size:9.5px;font-weight:800;flex-shrink:0;font-family:var(--ar);}
.lo-team-badge-sm{width:20px;height:20px;font-size:8.5px;}

.lo-matchup{font-family:var(--ar);font-size:14px;font-weight:600;color:#fff;display:inline-flex;align-items:center;flex-wrap:wrap;gap:0;}
.lo-matchup-team{display:inline-flex;align-items:center;gap:7px;}
.lo-matchup-at{color:rgba(255,255,255,.2);font-weight:400;margin:0 8px;}

.lo-time{display:flex;align-items:center;gap:5px;font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.3);font-weight:500;flex-shrink:0;}

/* ── Odds table ── */
.lo-table-wrap{overflow-x:auto;}
.lo-table{width:100%;border-collapse:collapse;min-width:480px;}
.lo-table th,.lo-table td{padding:10px 14px;text-align:center;font-size:13px;font-weight:600;white-space:nowrap;border-bottom:1px solid rgba(255,255,255,.03);font-family:var(--ar);}
.lo-table th{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:rgba(255,255,255,.25);padding:8px 14px;}
.lo-table td:first-child,.lo-table th:first-child{text-align:left;font-size:13px;font-weight:600;color:#fff;text-transform:none;letter-spacing:0;position:sticky;left:0;background:#0d0d0d;}
.lo-table tr:last-child td{border-bottom:none;}
.lo-cell-price{color:rgba(255,255,255,.45);}
.lo-cell-best{color:var(--red);font-weight:700;}
.lo-cell-best::after{content:'★';font-size:9px;margin-left:3px;vertical-align:middle;opacity:.7;}
.lo-cell-na{color:rgba(255,255,255,.15);}
.lo-team-cell{display:flex;align-items:center;gap:7px;}

.lo-market-block{display:none;}
.lo-market-block.active{display:table-row-group;}

/* ── Empty state ── */
.lo-empty{text-align:center;padding:80px 0;}
.lo-empty-icon{width:64px;height:64px;border-radius:50%;background:rgba(251,2,8,.07);border:1.5px solid rgba(251,2,8,.2);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;}
.lo-empty h3{font-family:var(--bk);font-size:1.8rem;color:#fff;margin-bottom:8px;letter-spacing:1px;}
.lo-empty p{font-family:var(--ar);color:rgba(255,255,255,.35);font-size:14px;}

/* ── CTA strip ── */
.lo-cta{text-align:center;margin-top:36px;}
.lo-cta-btn{display:inline-block;font-family:var(--bk);font-size:18px;letter-spacing:1.5px;padding:14px 40px;background:var(--red);color:#fff;border-radius:8px;text-decoration:none;transition:opacity .18s;}
.lo-cta-btn:hover{opacity:.88;color:#fff;}

@media(max-width:600px){
    .lo-card-hdr{padding:10px 14px;}
    .lo-table th,.lo-table td{padding:8px 10px;font-size:12px;}
    .lo-hero{padding:36px 0 24px;}
}
</style>
@endpush

@section('content')
{{-- Hero --}}
<div class="lo-hero">
    <div class="lo-hero-inner">
        <h1>Live <span>Odds</span>
            @if(!$liveConfigured)
                <span class="lo-mock-badge">Preview Data</span>
            @endif
        </h1>
        <p>Real-time lines compared across top sportsbooks. Find the best number, fast.</p>
    </div>
</div>

{{-- Body --}}
<div class="lo-body">
    <div class="lo-inner">

        {{-- Sport filter --}}
        <div class="lo-filter">
            <a href="{{ route('odds') }}" class="{{ !$sport ? 'active' : '' }}">All Sports</a>
            @foreach($sports as $s)
                <a href="{{ route('odds', ['sport' => $s]) }}" class="{{ $sport === $s ? 'active' : '' }}">{{ $s }}</a>
            @endforeach
        </div>

        {{-- Market toggle --}}
        <div class="lo-market-toggle">
            <button type="button" class="lo-mkt-btn active" data-market="h2h" onclick="setOddsMarket('h2h',this)">Moneyline</button>
            <button type="button" class="lo-mkt-btn" data-market="spreads" onclick="setOddsMarket('spreads',this)">Spread</button>
            <button type="button" class="lo-mkt-btn" data-market="totals" onclick="setOddsMarket('totals',this)">Total</button>
        </div>

        @if($lastSync)
        <div class="lo-sync">Updated {{ $lastSync->diffForHumans() }}</div>
        @endif

        @if($games->count() > 0)
        <div class="lo-grid">
            @foreach($games as $game)
            @php
                $sportColors=['NFL'=>['#3b82f6','rgba(59,130,246,.12)'],'NBA'=>['#ef4444','rgba(239,68,68,.12)'],'MLB'=>['#22c55e','rgba(34,197,94,.12)'],'NHL'=>['#a855f7','rgba(168,85,247,.12)'],'NCAAF'=>['#f97316','rgba(249,115,22,.12)'],'NCAAB'=>['#f97316','rgba(249,115,22,.12)']];
                $sc=$sportColors[$game['sport_title']]??['#FB0208','rgba(251,2,8,.12)'];
            @endphp
            <div class="lo-card">
                <div class="lo-card-hdr">
                    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                        <span class="lo-sport-badge" style="background:{{ $sc[1] }};color:{{ $sc[0] }};border:1px solid {{ $sc[0] }}55;">{{ $game['sport_title'] }}</span>
                        <span class="lo-matchup">
                            <span class="lo-matchup-team">
                                <span class="lo-team-badge" style="background:{{ $game['away_brand']['bg'] }};color:{{ $game['away_brand']['fg'] }};">{{ $game['away_brand']['abbr'] }}</span>
                                {{ $game['away_team'] }}
                            </span>
                            <span class="lo-matchup-at">@</span>
                            <span class="lo-matchup-team">
                                <span class="lo-team-badge" style="background:{{ $game['home_brand']['bg'] }};color:{{ $game['home_brand']['fg'] }};">{{ $game['home_brand']['abbr'] }}</span>
                                {{ $game['home_team'] }}
                            </span>
                        </span>
                    </div>
                    <div class="lo-time">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        {{ $game['commence_time']?->format('M d · g:i A') ?? 'TBD' }} ET
                    </div>
                </div>

                <div class="lo-table-wrap">
                    <table class="lo-table">
                        <thead>
                            <tr>
                                <th></th>
                                @foreach($game['books'] as $book)
                                    <th>{{ $book }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="lo-market-block active" data-market="h2h">
                            @foreach($game['markets']['h2h'] as $row)
                            @php $brand=$row['label']===$game['away_team']?$game['away_brand']:$game['home_brand']; @endphp
                            <tr>
                                <td>
                                    <span class="lo-team-cell">
                                        <span class="lo-team-badge lo-team-badge-sm" style="background:{{ $brand['bg'] }};color:{{ $brand['fg'] }};">{{ $brand['abbr'] }}</span>
                                        {{ $row['label'] }}
                                    </span>
                                </td>
                                @foreach($row['cells'] as $cell)
                                <td>
                                    @if($cell['price']===null)
                                        <span class="lo-cell-na">—</span>
                                    @else
                                        <span class="{{ $cell['is_best']?'lo-cell-best':'lo-cell-price' }}">{{ $cell['price']>0?'+'.$cell['price']:$cell['price'] }}</span>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                        <tbody class="lo-market-block" data-market="spreads">
                            @foreach($game['markets']['spreads'] as $row)
                            @php $brand=$row['label']===$game['away_team']?$game['away_brand']:$game['home_brand']; @endphp
                            <tr>
                                <td>
                                    <span class="lo-team-cell">
                                        <span class="lo-team-badge lo-team-badge-sm" style="background:{{ $brand['bg'] }};color:{{ $brand['fg'] }};">{{ $brand['abbr'] }}</span>
                                        {{ $row['label'] }}
                                    </span>
                                </td>
                                @foreach($row['cells'] as $cell)
                                <td>
                                    @if($cell['price']===null)
                                        <span class="lo-cell-na">—</span>
                                    @else
                                        <span class="{{ $cell['is_best']?'lo-cell-best':'lo-cell-price' }}">
                                            {{ $cell['point']>0?'+'.$cell['point']:$cell['point'] }}
                                            <small style="opacity:.5;">({{ $cell['price']>0?'+'.$cell['price']:$cell['price'] }})</small>
                                        </span>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                        <tbody class="lo-market-block" data-market="totals">
                            @foreach($game['markets']['totals'] as $row)
                            <tr>
                                <td>
                                    <span class="lo-team-cell">
                                        <span class="lo-team-badge lo-team-badge-sm" style="background:{{ $sc[1] }};color:{{ $sc[0] }};">{{ $row['label']==='Over'?'O':'U' }}</span>
                                        {{ $row['label'] }} {{ $row['cells'][0]['point'] ?? '' }}
                                    </span>
                                </td>
                                @foreach($row['cells'] as $cell)
                                <td>
                                    @if($cell['price']===null)
                                        <span class="lo-cell-na">—</span>
                                    @else
                                        <span class="{{ $cell['is_best']?'lo-cell-best':'lo-cell-price' }}">{{ $cell['price']>0?'+'.$cell['price']:$cell['price'] }}</span>
                                    @endif
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="lo-empty">
            <div class="lo-empty-icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="filter:drop-shadow(0 0 8px rgba(251,2,8,.55))"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
            <h3>No Live Odds Right Now</h3>
            <p>Check back when games are scheduled. Lines update in real time.</p>
        </div>
        @endif

        <div class="lo-cta">
            <a href="{{ route('consensus') }}" class="lo-cta-btn">View Consensus Data</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setOddsMarket(market,btn){
    document.querySelectorAll('.lo-mkt-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.lo-market-block').forEach(b=>b.classList.toggle('active',b.dataset.market===market));
}
</script>
@endpush
