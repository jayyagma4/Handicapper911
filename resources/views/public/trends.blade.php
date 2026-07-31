@extends('layouts.public')
@section('title', 'Betting Trends - Handicapper911')

@push('styles')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
body{background:#000;}

/* ── Hero ── */
.tr-hero{background:#000;padding:52px 0 36px;border-bottom:1px solid rgba(255,255,255,.05);position:relative;overflow:hidden;}
.tr-hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.7) 30%,var(--red) 50%,rgba(251,2,8,.7) 70%,transparent);}
.tr-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
.tr-hero h1{font-family:var(--bk);font-size:clamp(2.8rem,6vw,5rem);color:#fff;letter-spacing:2px;line-height:1;margin-bottom:8px;}
.tr-hero h1 span{color:var(--red);}
.tr-hero p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:15px;}

/* ── Body ── */
.tr-body{background:#000;padding:48px 0 80px;}
.tr-inner{max-width:1200px;margin:0 auto;padding:0 24px;}

/* ── Section label ── */
.tr-label{font-family:var(--bk);font-size:1.5rem;letter-spacing:1.5px;color:#fff;margin-bottom:4px;padding-left:14px;border-left:3px solid var(--red);}
.tr-label-sub{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.35);margin-bottom:24px;padding-left:17px;}

/* ── Hot streak cards ── */
.tr-streak-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:48px;}
@media(max-width:900px){.tr-streak-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){.tr-streak-grid{grid-template-columns:1fr;}}

.tr-streak-card{background:#0d0d0d;border:1px solid rgba(255,255,255,.07);border-left:3px solid var(--red);border-radius:10px;padding:20px;transition:border-color .2s;}
.tr-streak-card:hover{border-color:rgba(251,2,8,.5);}

.tr-streak-hdr{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;}
.tr-streak-sport{font-family:var(--bk);font-size:1.3rem;letter-spacing:1px;color:#fff;}
.tr-streak-badge{font-family:var(--ar);font-size:11px;font-weight:700;background:rgba(251,2,8,.12);color:var(--red);border:1px solid rgba(251,2,8,.3);padding:3px 10px;border-radius:5px;letter-spacing:.3px;}

.tr-streak-row{display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid rgba(255,255,255,.04);}
.tr-streak-row:last-child{border-bottom:none;}
.tr-streak-lbl{font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.35);}
.tr-streak-val{font-family:var(--ar);font-size:12.5px;font-weight:600;color:rgba(255,255,255,.75);}
.tr-streak-val.grn{color:#22c55e;}
.tr-streak-val.red{color:var(--red);}

/* ── Table ── */
.tr-table-wrap{overflow-x:auto;margin-bottom:48px;}
.tr-table{width:100%;border-collapse:collapse;background:#0d0d0d;border:1px solid rgba(255,255,255,.06);border-radius:10px;overflow:hidden;}
.tr-table th{background:#090909;color:rgba(255,255,255,.25);padding:11px 15px;text-align:left;font-family:var(--ar);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;border-bottom:1px solid rgba(255,255,255,.06);}
.tr-table td{padding:11px 15px;border-bottom:1px solid rgba(255,255,255,.04);font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.7);}
.tr-table tr:last-child td{border-bottom:none;}
.tr-table tr:hover td{background:rgba(255,255,255,.02);}
.tr-table td:first-child{color:#fff;font-weight:600;}
.tr-hot-badge{font-size:10px;font-weight:700;background:rgba(251,2,8,.12);color:var(--red);border:1px solid rgba(251,2,8,.25);padding:2px 9px;border-radius:5px;letter-spacing:.3px;}
.tr-cold-badge{font-size:10px;color:rgba(255,255,255,.2);background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);padding:2px 9px;border-radius:5px;}

/* ── Info cards ── */
.tr-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:40px;}
@media(max-width:700px){.tr-info-grid{grid-template-columns:1fr;}}

.tr-info-card{background:#0d0d0d;border:1px solid rgba(255,255,255,.07);border-radius:10px;padding:24px;transition:border-color .2s;}
.tr-info-card:hover{border-color:rgba(251,2,8,.25);}
.tr-info-card h3{font-family:var(--bk);font-size:1.2rem;letter-spacing:1px;color:#fff;margin-bottom:8px;}
.tr-info-card p{font-family:var(--ar);color:rgba(255,255,255,.4);font-size:13.5px;line-height:1.65;margin-bottom:14px;}
.tr-info-link{display:inline-block;font-family:var(--ar);font-size:12.5px;font-weight:600;color:var(--red);text-decoration:none;border:1px solid rgba(251,2,8,.3);border-radius:6px;padding:7px 16px;transition:background .18s;}
.tr-info-link:hover{background:rgba(251,2,8,.08);color:var(--red);}

/* ── CTA ── */
.tr-cta{background:linear-gradient(135deg,#0f0f0f 0%,#1a0000 100%);border:1px solid rgba(251,2,8,.15);border-radius:14px;padding:40px 32px;text-align:center;position:relative;overflow:hidden;}
.tr-cta::before{content:'';position:absolute;top:-60px;left:50%;transform:translateX(-50%);width:300px;height:150px;background:radial-gradient(ellipse,rgba(251,2,8,.12) 0%,transparent 70%);}
.tr-cta h2{font-family:var(--bk);font-size:2.2rem;letter-spacing:2px;color:#fff;margin-bottom:10px;position:relative;}
.tr-cta p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:14px;margin-bottom:22px;position:relative;}
.tr-cta-btn{display:inline-block;font-family:var(--bk);font-size:18px;letter-spacing:1.5px;padding:13px 40px;background:var(--red);color:#fff;border-radius:8px;text-decoration:none;transition:opacity .18s;}
.tr-cta-btn:hover{opacity:.88;color:#fff;}
</style>
@endpush

@section('content')
<div class="tr-hero">
    <div class="tr-hero-inner">
        <h1>Betting <span>Trends</span></h1>
        <p>Hot streaks, winning patterns, and ATS data across every major sport.</p>
    </div>
</div>

<div class="tr-body">
    <div class="tr-inner">

        {{-- Hot Streaks --}}
        @if(!empty($hotStreaks) && count($hotStreaks) > 0)
        <div class="tr-label">Hot Streaks</div>
        <div class="tr-label-sub">Current winning runs across all sports</div>
        <div class="tr-streak-grid">
            @foreach($hotStreaks as $hot)
            <div class="tr-streak-card">
                <div class="tr-streak-hdr">
                    <span class="tr-streak-sport">{{ $hot['sport'] }}</span>
                    <span class="tr-streak-badge">{{ $hot['streak'] }}W STREAK</span>
                </div>
                <div class="tr-streak-row"><span class="tr-streak-lbl">Period</span><span class="tr-streak-val">{{ str_replace('_',' ',ucfirst($hot['period'])) }}</span></div>
                <div class="tr-streak-row"><span class="tr-streak-lbl">Win Rate</span><span class="tr-streak-val grn">{{ $hot['win_rate'] }}%</span></div>
                <div class="tr-streak-row"><span class="tr-streak-lbl">Record</span><span class="tr-streak-val">{{ $hot['total_wins'] }}W-{{ $hot['total_losses'] }}L-{{ $hot['total_pushes'] }}P</span></div>
                <div class="tr-streak-row"><span class="tr-streak-lbl">Units</span><span class="tr-streak-val {{ $hot['units']>=0?'grn':'red' }}">{{ $hot['units']>=0?'+':'' }}{{ number_format($hot['units'],1) }}</span></div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Streak Table --}}
        @if(!empty($streaks))
        <div class="tr-label">Streak Details</div>
        <div class="tr-label-sub">Performance breakdown by sport and period</div>
        <div class="tr-table-wrap">
            <table class="tr-table">
                <thead>
                    <tr>
                        <th>Sport</th>
                        <th>Period</th>
                        <th>Current Streak</th>
                        <th>Best Streak</th>
                        <th>Win Rate</th>
                        <th>Record</th>
                        <th>Units</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($streaks as $sport => $periods)
                        @foreach($periods as $period => $data)
                        <tr>
                            <td>{{ $sport }}</td>
                            <td>{{ str_replace('_',' ',ucfirst($period)) }}</td>
                            <td>{{ $data['current_streak'] }}W</td>
                            <td>{{ $data['best_streak'] }}W</td>
                            <td><span style="color:{{ $data['win_rate']>=50?'#22c55e':'#ef4444' }};font-weight:700;">{{ $data['win_rate'] }}%</span></td>
                            <td>{{ $data['total_wins'] }}-{{ $data['total_losses'] }}-{{ $data['total_pushes'] }}</td>
                            <td><span style="color:{{ $data['total_units']>=0?'#22c55e':'#ef4444' }};font-weight:600;">{{ $data['total_units']>=0?'+':'' }}{{ number_format($data['total_units'],1) }}</span></td>
                            <td>@if($data['is_hot'])<span class="tr-hot-badge">HOT</span>@else<span class="tr-cold-badge">—</span>@endif</td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Info Cards --}}
        <div class="tr-label">Trend Insights</div>
        <div class="tr-label-sub" style="margin-bottom:20px;">Key indicators to understand before placing a bet</div>
        <div class="tr-info-grid">
            <div class="tr-info-card">
                <h3>Public Betting Splits</h3>
                <p>See where the majority of public bettors are putting their money. Heavy one-sided action often signals a trap or sharp counter-move.</p>
                <a href="{{ route('consensus') }}" class="tr-info-link">View Consensus Data</a>
            </div>
            <div class="tr-info-card">
                <h3>Sharp vs. Public</h3>
                <p>When the money percentage diverges sharply from public percentage, professional bettors may be on the other side. That is where the edge lives.</p>
                <a href="{{ route('consensus') }}" class="tr-info-link">View Money Flow</a>
            </div>
            <div class="tr-info-card">
                <h3>ATS Trends</h3>
                <p>Against-the-spread records for teams in specific situations. Favorites at home, divisional underdogs, revenge games. Patterns matter.</p>
            </div>
            <div class="tr-info-card">
                <h3>Over / Under Trends</h3>
                <p>Total betting patterns and scoring trends. Identify when a total may be mispriced based on recent pace, weather, and line movement.</p>
            </div>
        </div>

        {{-- CTA --}}
        <div class="tr-cta">
            <h2>Full Trends Access</h2>
            <p>Subscribers unlock our full database of trends, model outputs, and daily analysis from our team.</p>
            <a href="{{ route('join') }}" class="tr-cta-btn">View Packages</a>
        </div>

    </div>
</div>
@endsection
