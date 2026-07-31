@extends('layouts.public')
@section('title', 'Betting Tools - Handicapper911')

@push('styles')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
body{background:#000;}

/* ── Hero ── */
.bt-hero{background:#000;padding:52px 0 36px;border-bottom:1px solid rgba(255,255,255,.05);position:relative;overflow:hidden;}
.bt-hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.7) 30%,var(--red) 50%,rgba(251,2,8,.7) 70%,transparent);}
.bt-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
.bt-hero h1{font-family:var(--bk);font-size:clamp(2.8rem,6vw,5rem);color:#fff;letter-spacing:2px;line-height:1;margin-bottom:8px;}
.bt-hero h1 span{color:var(--red);}
.bt-hero p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:15px;}

/* ── Body ── */
.bt-body{background:#000;padding:48px 0 80px;}
.bt-inner{max-width:1200px;margin:0 auto;padding:0 24px;}

/* ── Section label ── */
.bt-label{font-family:var(--bk);font-size:1.5rem;letter-spacing:1.5px;color:#fff;margin-bottom:4px;padding-left:14px;border-left:3px solid var(--red);}
.bt-label-sub{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.35);margin-bottom:28px;padding-left:17px;}

/* ── Tool grid ── */
.bt-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:56px;}
@media(max-width:900px){.bt-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:600px){.bt-grid{grid-template-columns:1fr;}}

/* ── Tool card ── */
.bt-card{background:#0d0d0d;border:1px solid rgba(255,255,255,.07);border-radius:12px;overflow:hidden;transition:border-color .2s;}
.bt-card:hover{border-color:rgba(251,2,8,.3);}
.bt-card-hdr{padding:18px 20px 14px;border-bottom:1px solid rgba(255,255,255,.05);display:flex;align-items:center;gap:12px;}
.bt-card-ico{width:36px;height:36px;border-radius:8px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.bt-card-ico svg{stroke:var(--red);width:18px;height:18px;}
.bt-card-name{font-family:var(--bk);font-size:1.25rem;letter-spacing:1px;color:#fff;}
.bt-card-desc{font-family:var(--ar);font-size:12px;color:rgba(255,255,255,.35);margin-top:1px;}
.bt-card-body{padding:20px;}

/* ── Form elements ── */
.bt-field{margin-bottom:14px;}
.bt-field label{display:block;font-family:var(--ar);font-size:11.5px;font-weight:600;color:rgba(255,255,255,.45);letter-spacing:.4px;text-transform:uppercase;margin-bottom:6px;}
.bt-field input,.bt-field select{width:100%;background:#161616;border:1px solid rgba(255,255,255,.1);border-radius:7px;padding:9px 13px;font-family:var(--ar);font-size:14px;color:#fff;outline:none;transition:border-color .18s;}
.bt-field input:focus,.bt-field select:focus{border-color:var(--red);}
.bt-field select option{background:#161616;}
.bt-field-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;}

.bt-btn{width:100%;font-family:var(--bk);font-size:17px;letter-spacing:1px;padding:11px;background:var(--red);color:#fff;border:none;border-radius:7px;cursor:pointer;transition:opacity .18s;margin-top:4px;}
.bt-btn:hover{opacity:.87;}

.bt-result{margin-top:14px;background:#161616;border:1px solid rgba(255,255,255,.07);border-radius:8px;padding:14px 16px;display:none;}
.bt-result.show{display:block;}
.bt-result-row{display:flex;justify-content:space-between;align-items:center;padding:5px 0;border-bottom:1px solid rgba(255,255,255,.05);}
.bt-result-row:last-child{border-bottom:none;}
.bt-result-lbl{font-family:var(--ar);font-size:12.5px;color:rgba(255,255,255,.4);}
.bt-result-val{font-family:var(--ar);font-size:14px;font-weight:700;color:#fff;}
.bt-result-val.red{color:var(--red);}
.bt-result-val.grn{color:#22c55e;}

/* ── Parlay leg ── */
.parlay-legs{display:flex;flex-direction:column;gap:8px;margin-bottom:12px;}
.parlay-leg{display:flex;gap:8px;align-items:center;}
.parlay-leg input{flex:1;}
.parlay-leg-rm{background:rgba(251,2,8,.12);border:1px solid rgba(251,2,8,.2);color:var(--red);width:30px;height:35px;border-radius:6px;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .18s;}
.parlay-leg-rm:hover{background:rgba(251,2,8,.25);}
.parlay-add{font-family:var(--ar);font-size:12.5px;font-weight:600;color:var(--red);background:none;border:1px dashed rgba(251,2,8,.3);border-radius:6px;padding:7px;width:100%;cursor:pointer;transition:background .18s;margin-bottom:12px;}
.parlay-add:hover{background:rgba(251,2,8,.08);}

/* ── CTA banner ── */
.bt-cta{background:linear-gradient(135deg,#0f0f0f 0%,#1a0000 100%);border:1px solid rgba(251,2,8,.15);border-radius:14px;padding:40px 32px;text-align:center;position:relative;overflow:hidden;}
.bt-cta::before{content:'';position:absolute;top:-60px;left:50%;transform:translateX(-50%);width:300px;height:150px;background:radial-gradient(ellipse,rgba(251,2,8,.12) 0%,transparent 70%);}
.bt-cta h2{font-family:var(--bk);font-size:2.2rem;letter-spacing:2px;color:#fff;margin-bottom:10px;position:relative;}
.bt-cta p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:14px;margin-bottom:22px;position:relative;}
.bt-cta-btn{display:inline-block;font-family:var(--bk);font-size:18px;letter-spacing:1.5px;padding:13px 40px;background:var(--red);color:#fff;border-radius:8px;text-decoration:none;transition:opacity .18s;}
.bt-cta-btn:hover{opacity:.88;color:#fff;}
</style>
@endpush

@section('content')
{{-- Hero --}}
<div class="bt-hero">
    <div class="bt-hero-inner">
        <h1>Betting <span>Tools</span></h1>
        <p>Free calculators to sharpen your edge. Know your numbers before placing a bet.</p>
    </div>
</div>

<div class="bt-body">
    <div class="bt-inner">

        <div class="bt-label">Calculators</div>
        <div class="bt-label-sub">No sign-up required. Run the numbers instantly.</div>

        <div class="bt-grid">

            {{-- 1. Odds Converter --}}
            <div class="bt-card">
                <div class="bt-card-hdr">
                    <div class="bt-card-ico">
                        <svg fill="none" stroke-width="2" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3M3 16v3a2 2 0 002 2h3m8 0h3a2 2 0 002-2v-3"/><path d="M9 12h6M12 9v6"/></svg>
                    </div>
                    <div>
                        <div class="bt-card-name">Odds Converter</div>
                        <div class="bt-card-desc">American, Decimal, Fractional, Implied %</div>
                    </div>
                </div>
                <div class="bt-card-body">
                    <div class="bt-field">
                        <label>Format</label>
                        <select id="oc-type" onchange="ocConvert()">
                            <option value="american">American (e.g. +150 or -110)</option>
                            <option value="decimal">Decimal (e.g. 2.50)</option>
                            <option value="fractional">Fractional (e.g. 3/2)</option>
                        </select>
                    </div>
                    <div class="bt-field">
                        <label>Enter Odds</label>
                        <input id="oc-input" type="text" placeholder="+150" oninput="ocConvert()">
                    </div>
                    <div class="bt-result show" id="oc-result">
                        <div class="bt-result-row"><span class="bt-result-lbl">American</span><span class="bt-result-val" id="oc-am">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Decimal</span><span class="bt-result-val" id="oc-dec">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Fractional</span><span class="bt-result-val" id="oc-frac">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Implied Win %</span><span class="bt-result-val red" id="oc-imp">—</span></div>
                    </div>
                </div>
            </div>

            {{-- 2. Parlay Calculator --}}
            <div class="bt-card">
                <div class="bt-card-hdr">
                    <div class="bt-card-ico">
                        <svg fill="none" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <div>
                        <div class="bt-card-name">Parlay Calculator</div>
                        <div class="bt-card-desc">Add legs, get payout and implied odds</div>
                    </div>
                </div>
                <div class="bt-card-body">
                    <div class="bt-field">
                        <label>Wager ($)</label>
                        <input id="pl-wager" type="number" value="100" min="1" oninput="plCalc()">
                    </div>
                    <div class="bt-field">
                        <label>Legs (American odds)</label>
                        <div class="parlay-legs" id="pl-legs">
                            <div class="parlay-leg"><input class="pl-leg-input" type="text" placeholder="-110" oninput="plCalc()"><button class="parlay-leg-rm" onclick="plRemoveLeg(this)" title="Remove">×</button></div>
                            <div class="parlay-leg"><input class="pl-leg-input" type="text" placeholder="-110" oninput="plCalc()"><button class="parlay-leg-rm" onclick="plRemoveLeg(this)" title="Remove">×</button></div>
                        </div>
                        <button class="parlay-add" onclick="plAddLeg()">+ Add Leg</button>
                    </div>
                    <div class="bt-result" id="pl-result">
                        <div class="bt-result-row"><span class="bt-result-lbl">Total Decimal Odds</span><span class="bt-result-val" id="pl-dec">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">American Odds</span><span class="bt-result-val" id="pl-am">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Payout (incl. wager)</span><span class="bt-result-val grn" id="pl-pay">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Profit</span><span class="bt-result-val grn" id="pl-profit">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Implied Win %</span><span class="bt-result-val red" id="pl-imp">—</span></div>
                    </div>
                </div>
            </div>

            {{-- 3. Unit Sizer --}}
            <div class="bt-card">
                <div class="bt-card-hdr">
                    <div class="bt-card-ico">
                        <svg fill="none" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <div>
                        <div class="bt-card-name">Unit Sizer</div>
                        <div class="bt-card-desc">Bankroll management and risk calculator</div>
                    </div>
                </div>
                <div class="bt-card-body">
                    <div class="bt-field">
                        <label>Bankroll ($)</label>
                        <input id="us-bank" type="number" value="1000" min="1" oninput="usCalc()">
                    </div>
                    <div class="bt-field-row">
                        <div class="bt-field">
                            <label>Unit Size (%)</label>
                            <input id="us-pct" type="number" value="2" min="0.1" max="100" step="0.1" oninput="usCalc()">
                        </div>
                        <div class="bt-field">
                            <label>Stars (1-10)</label>
                            <input id="us-stars" type="number" value="3" min="1" max="10" oninput="usCalc()">
                        </div>
                    </div>
                    <div class="bt-field">
                        <label>Odds (American)</label>
                        <input id="us-odds" type="text" value="-110" oninput="usCalc()">
                    </div>
                    <div class="bt-result show" id="us-result">
                        <div class="bt-result-row"><span class="bt-result-lbl">1 Unit =</span><span class="bt-result-val" id="us-unit">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Recommended Bet</span><span class="bt-result-val red" id="us-bet">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Potential Profit</span><span class="bt-result-val grn" id="us-profit">—</span></div>
                        <div class="bt-result-row"><span class="bt-result-lbl">Bankroll at Risk</span><span class="bt-result-val" id="us-risk">—</span></div>
                    </div>
                </div>
            </div>

        </div>

        {{-- CTA --}}
        <div class="bt-cta">
            <h2>Get Our Winning Picks</h2>
            <p>Tools are free. But our picks are what move the needle. Join thousands of winning bettors today.</p>
            <a href="{{ route('join') }}" class="bt-cta-btn">View Packages</a>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
/* ── Odds Converter ── */
function amToDecimal(am){
    am=parseFloat(am);
    if(isNaN(am))return null;
    return am>=0?(am/100)+1:(100/Math.abs(am))+1;
}
function decToAm(dec){
    if(dec>=2)return '+'+(((dec-1)*100).toFixed(0));
    return ((-100)/(dec-1)).toFixed(0);
}
function decToFrac(dec){
    let n=dec-1;
    let d=1;
    while(Math.abs(Math.round(n*d)-n*d)>0.001&&d<1000)d++;
    let num=Math.round(n*d);
    let g=gcd(num,d);
    return (num/g)+'/'+(d/g);
}
function gcd(a,b){return b?gcd(b,a%b):a;}
function decToImp(dec){return ((1/dec)*100).toFixed(1)+'%';}

function ocConvert(){
    let type=document.getElementById('oc-type').value;
    let raw=document.getElementById('oc-input').value.trim();
    let dec=null;
    if(type==='american'){dec=amToDecimal(raw);}
    else if(type==='decimal'){dec=parseFloat(raw);if(isNaN(dec)||dec<=1)dec=null;}
    else if(type==='fractional'){
        let parts=raw.split('/');
        if(parts.length===2){let n=parseFloat(parts[0]),d=parseFloat(parts[1]);if(!isNaN(n)&&!isNaN(d)&&d!==0)dec=n/d+1;}
    }
    if(dec===null||dec<=1){
        ['oc-am','oc-dec','oc-frac','oc-imp'].forEach(id=>document.getElementById(id).textContent='—');
        return;
    }
    document.getElementById('oc-am').textContent=decToAm(dec);
    document.getElementById('oc-dec').textContent=dec.toFixed(3);
    document.getElementById('oc-frac').textContent=decToFrac(dec);
    document.getElementById('oc-imp').textContent=decToImp(dec);
}

/* ── Parlay Calculator ── */
function plAddLeg(){
    let legs=document.getElementById('pl-legs');
    let div=document.createElement('div');
    div.className='parlay-leg';
    div.innerHTML='<input class="pl-leg-input" type="text" placeholder="-110" oninput="plCalc()"><button class="parlay-leg-rm" onclick="plRemoveLeg(this)" title="Remove">×</button>';
    legs.appendChild(div);
    plCalc();
}
function plRemoveLeg(btn){
    let legs=document.getElementById('pl-legs');
    if(legs.children.length>1){btn.closest('.parlay-leg').remove();plCalc();}
}
function plCalc(){
    let inputs=document.querySelectorAll('.pl-leg-input');
    let wager=parseFloat(document.getElementById('pl-wager').value)||100;
    let totalDec=1;let valid=true;
    inputs.forEach(inp=>{
        let d=amToDecimal(inp.value.trim());
        if(d===null){valid=false;}else{totalDec*=d;}
    });
    let res=document.getElementById('pl-result');
    if(!valid||totalDec<=1){res.classList.remove('show');return;}
    res.classList.add('show');
    let payout=(totalDec*wager).toFixed(2);
    let profit=((totalDec-1)*wager).toFixed(2);
    let amOdds=decToAm(totalDec);
    let imp=decToImp(totalDec);
    document.getElementById('pl-dec').textContent=totalDec.toFixed(3);
    document.getElementById('pl-am').textContent=amOdds;
    document.getElementById('pl-pay').textContent='$'+payout;
    document.getElementById('pl-profit').textContent='$'+profit;
    document.getElementById('pl-imp').textContent=imp;
}

/* ── Unit Sizer ── */
function usCalc(){
    let bank=parseFloat(document.getElementById('us-bank').value)||1000;
    let pct=parseFloat(document.getElementById('us-pct').value)||2;
    let stars=parseInt(document.getElementById('us-stars').value)||3;
    let odds=document.getElementById('us-odds').value.trim();
    let unit=bank*(pct/100);
    let bet=unit*stars;
    let dec=amToDecimal(odds);
    let profit=dec?((dec-1)*bet):null;
    document.getElementById('us-unit').textContent='$'+unit.toFixed(2);
    document.getElementById('us-bet').textContent='$'+bet.toFixed(2)+' ('+stars+' units)';
    document.getElementById('us-profit').textContent=profit?'$'+profit.toFixed(2):'—';
    document.getElementById('us-risk').textContent=((bet/bank)*100).toFixed(2)+'%';
}

/* Init */
ocConvert();
usCalc();
plCalc();
</script>
@endpush
