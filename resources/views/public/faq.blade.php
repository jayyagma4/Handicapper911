@extends('layouts.public')
@section('title', "FAQ's - Handicapper911")

@push('styles')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}
body{background:#000;}

/* ── Hero ── */
.fq-hero{background:#000;padding:52px 0 36px;border-bottom:1px solid rgba(255,255,255,.05);position:relative;overflow:hidden;}
.fq-hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.7) 30%,var(--red) 50%,rgba(251,2,8,.7) 70%,transparent);}
.fq-hero-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
.fq-hero h1{font-family:var(--bk);font-size:clamp(2.8rem,6vw,5rem);color:#fff;letter-spacing:2px;line-height:1;margin-bottom:8px;}
.fq-hero h1 span{color:var(--red);}
.fq-hero p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:15px;}

/* ── Body ── */
.fq-body{background:#000;padding:48px 0 80px;}
.fq-inner{max-width:860px;margin:0 auto;padding:0 24px;}

/* ── Category label ── */
.fq-cat{font-family:var(--bk);font-size:1.4rem;letter-spacing:1.5px;color:#fff;margin-bottom:4px;margin-top:44px;padding-left:14px;border-left:3px solid var(--red);}
.fq-cat:first-of-type{margin-top:0;}
.fq-cat-sub{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.3);margin-bottom:16px;padding-left:17px;}

/* ── Accordion ── */
.fq-item{background:#0d0d0d;border:1px solid rgba(255,255,255,.07);border-radius:10px;margin-bottom:8px;overflow:hidden;transition:border-color .2s;}
.fq-item:hover{border-color:rgba(251,2,8,.2);}
.fq-item.open{border-color:rgba(251,2,8,.3);}

.fq-q{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;cursor:pointer;gap:14px;user-select:none;}
.fq-q-text{font-family:var(--ar);font-size:14.5px;font-weight:600;color:#fff;line-height:1.45;}
.fq-q-ico{width:22px;height:22px;border-radius:50%;border:1px solid rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:all .22s;}
.fq-q-ico svg{stroke:rgba(255,255,255,.4);transition:transform .22s;}
.fq-item.open .fq-q-ico{background:rgba(251,2,8,.12);border-color:rgba(251,2,8,.3);}
.fq-item.open .fq-q-ico svg{stroke:var(--red);transform:rotate(45deg);}

.fq-a{max-height:0;overflow:hidden;transition:max-height .3s cubic-bezier(.4,0,.2,1);}
.fq-item.open .fq-a{max-height:400px;}
.fq-a-inner{padding:0 20px 18px;font-family:var(--ar);font-size:14px;color:rgba(255,255,255,.5);line-height:1.75;border-top:1px solid rgba(255,255,255,.05);}
.fq-a-inner a{color:var(--red);text-decoration:none;}
.fq-a-inner a:hover{text-decoration:underline;}

/* ── Bottom CTA ── */
.fq-cta{background:linear-gradient(135deg,#0f0f0f 0%,#1a0000 100%);border:1px solid rgba(251,2,8,.15);border-radius:14px;padding:40px 32px;text-align:center;position:relative;overflow:hidden;margin-top:56px;}
.fq-cta::before{content:'';position:absolute;top:-60px;left:50%;transform:translateX(-50%);width:300px;height:150px;background:radial-gradient(ellipse,rgba(251,2,8,.12) 0%,transparent 70%);}
.fq-cta h2{font-family:var(--bk);font-size:2rem;letter-spacing:2px;color:#fff;margin-bottom:10px;position:relative;}
.fq-cta p{font-family:var(--ar);color:rgba(255,255,255,.45);font-size:14px;margin-bottom:22px;position:relative;}
.fq-cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;position:relative;}
.fq-btn-red{display:inline-block;font-family:var(--bk);font-size:18px;letter-spacing:1.5px;padding:13px 36px;background:var(--red);color:#fff;border-radius:8px;text-decoration:none;transition:opacity .18s;}
.fq-btn-red:hover{opacity:.88;color:#fff;}
.fq-btn-out{display:inline-block;font-family:var(--bk);font-size:18px;letter-spacing:1.5px;padding:13px 36px;background:transparent;color:rgba(255,255,255,.7);border:1.5px solid rgba(255,255,255,.15);border-radius:8px;text-decoration:none;transition:all .18s;}
.fq-btn-out:hover{border-color:var(--red);color:#fff;}
</style>
@endpush

@section('content')
<div class="fq-hero">
    <div class="fq-hero-inner">
        <h1>Frequently Asked <span>Questions</span></h1>
        <p>Everything you need to know about Handicapper911 picks, packages, and how it all works.</p>
    </div>
</div>

<div class="fq-body">
    <div class="fq-inner">

        {{-- About the Service --}}
        <div class="fq-cat">About the Service</div>
        <div class="fq-cat-sub">What Handicapper911 is and how we operate</div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">What is Handicapper911?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Handicapper911 is a premium sports betting advisory service. We provide professionally researched picks, consensus betting data, live odds comparisons, and betting tools to help you make sharper, more informed wagers. Our team analyzes thousands of data points daily across NFL, NBA, MLB, NHL, and college sports.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">How are your picks selected?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Our picks are the result of a multi-layer process: quantitative modeling, sharp money tracking, line movement analysis, injury and weather data, and situational trends. We only release plays that meet a strict confidence threshold. Each pick is rated 1-10 stars based on how strong the edge is.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">Do you guarantee wins?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">No. No legitimate service can guarantee wins in sports betting. What we guarantee is transparent, data-driven analysis backed by a verified long-term track record. Our results are tracked and published publicly. Anyone promising guaranteed wins is misleading you.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">How is Handicapper911 different from other pick services?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Three things set us apart: verified track record (not cherry-picked wins), sharp money alignment (our picks follow professional money, not public sentiment), and tools that give you full transparency including live odds, consensus data, and betting calculators. We work with you, not just sell to you.</div></div>
        </div>

        {{-- Picks & Packages --}}
        <div class="fq-cat">Picks and Packages</div>
        <div class="fq-cat-sub">Understanding access levels, stars, and what is included</div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">What do the star ratings mean?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Stars represent our confidence level from 1 (good play) to 10 (highest conviction). Higher star plays have historically shown stronger ROI but are released less frequently. Your package determines which star tiers you can access. For example, a monthly package unlocks picks up to 4 stars.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">What is a Whale Package?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">The Whale Package is our elite tier. It unlocks every pick we release including 9 and 10-star plays, priority delivery before the line moves, and direct access to the full model output. Whale members also get personal attention from our team when they have questions about specific plays.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">Can I try before I buy?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Yes. We offer a free trial package that gives you access to 1-star picks. This lets you see how our platform works, review our interface, and evaluate our style before committing to a paid tier. No credit card required for the free trial.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">How often are picks released?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">It depends on the schedule and how many games meet our threshold. During peak season (NFL Sunday, NBA/NHL night slates) we typically release multiple picks. During off-season periods there will be fewer plays. Quality always takes priority over volume. We never force picks to fill a quota.</div></div>
        </div>

        {{-- Billing and Payments --}}
        <div class="fq-cat">Billing and Payments</div>
        <div class="fq-cat-sub">Subscriptions, cancellations, and refunds</div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">What payment methods do you accept?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">We accept all major credit and debit cards (Visa, Mastercard, American Express, Discover) as well as cryptocurrency (Bitcoin and Ethereum) for members who prefer privacy. Crypto deposits are confirmed on-chain and credited to your account within minutes.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">How do I cancel my subscription?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">You can cancel anytime from your account dashboard under Subscription Settings. Your access continues through the end of your current billing period. There are no cancellation fees. If you have trouble, email us at <a href="mailto:support@handicapper911.com">support@handicapper911.com</a> and we will handle it immediately.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">Do you offer refunds?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Refunds are handled on a case-by-case basis. If you experience a technical issue that prevented you from accessing content you paid for, we will make it right. We do not offer refunds based on pick outcomes as sports betting always carries inherent variance. See our full <a href="{{ route('refund-policy') }}">Refund Policy</a> for details.</div></div>
        </div>

        {{-- Technical --}}
        <div class="fq-cat">Technical</div>
        <div class="fq-cat-sub">Account, delivery, and platform questions</div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">How are picks delivered?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Picks are published directly to your subscriber dashboard the moment they are released. You can access them via any browser on desktop or mobile. Email notifications are also sent for high-star plays so you never miss a time-sensitive release.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">I forgot my password. What do I do?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Click "Forgot Password" on the login page and we will send a reset link to your registered email address. If you do not receive it within a few minutes, check your spam folder. Still no luck? Email us at <a href="mailto:support@handicapper911.com">support@handicapper911.com</a> and we will get you back in.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">Can I access the site on my phone?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Yes. The Handicapper911 platform is fully responsive and optimized for mobile. Every feature including picks, odds, consensus data, and account management works seamlessly on phones and tablets. No app download required.</div></div>
        </div>

        <div class="fq-item">
            <div class="fq-q" onclick="fqToggle(this)">
                <span class="fq-q-text">Still have a question?</span>
                <span class="fq-q-ico"><svg width="12" height="12" fill="none" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
            </div>
            <div class="fq-a"><div class="fq-a-inner">Reach out through our <a href="{{ route('contact') }}">Communications Center</a>. You can send a support ticket, start a live chat, or call us directly at 610-870-4799. Our team typically responds within a few hours.</div></div>
        </div>

        {{-- CTA --}}
        <div class="fq-cta">
            <h2>Ready to Get Started?</h2>
            <p>Join thousands of members already winning with Handicapper911.</p>
            <div class="fq-cta-btns">
                <a href="{{ route('join') }}" class="fq-btn-red">View Packages</a>
                <a href="{{ route('contact') }}" class="fq-btn-out">Contact Us</a>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function fqToggle(btn){
    var item=btn.closest('.fq-item');
    var isOpen=item.classList.contains('open');
    document.querySelectorAll('.fq-item.open').forEach(function(el){el.classList.remove('open');});
    if(!isOpen)item.classList.add('open');
}
</script>
@endpush
