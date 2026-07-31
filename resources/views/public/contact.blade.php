@extends('layouts.public')
@section('title', 'Contact | Handicapper911')

@section('content')
<style>
:root{--red:#FB0208;--bk:'Bebas Neue','Barlow Condensed',sans-serif;--ar:'Archivo','Inter',sans-serif;}

@keyframes fadeUp  { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:none} }
@keyframes slideIn { from{opacity:0;transform:translateX(-14px)} to{opacity:1;transform:none} }
@keyframes popIn   { 0%{opacity:0;transform:scale(.95) translateY(10px)} 100%{opacity:1;transform:none} }

/* ── HERO ── */
.cm-hero{background:#000;padding:60px 0 52px;text-align:center;position:relative;overflow:hidden;border-bottom:1px solid rgba(255,255,255,.06);}
.cm-hero::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,#FB0208 30%,#f87171 50%,#FB0208 70%,transparent);}
.cm-hero::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 70% 50% at 50% 0%,rgba(251,2,8,.05),transparent);pointer-events:none;}
.cm-hero-inner{position:relative;z-index:1;padding:0 24px;}
.cm-hero h1{font-family:var(--bk);font-size:clamp(40px,6vw,72px);letter-spacing:3px;color:#fff;line-height:1;margin:0 0 14px;animation:fadeUp .5s ease both;}
.cm-hero p{font-family:var(--ar);font-size:15px;color:rgba(255,255,255,.4);margin:0 auto;max-width:540px;line-height:1.7;text-transform:uppercase;letter-spacing:.5px;font-weight:600;animation:fadeUp .5s .1s ease both;}

/* ── BODY ── */
.cm-body{background:#000;padding:48px 0 80px;}
.cm-container{max-width:1100px;margin:0 auto;padding:0 24px;}

/* ── SUCCESS ── */
.cm-success{background:rgba(0,209,91,.07);border:1px solid rgba(0,209,91,.22);border-radius:12px;padding:16px 20px;margin-bottom:36px;display:flex;align-items:center;gap:12px;}
.cm-success strong{font-family:var(--ar);font-size:14px;font-weight:700;color:#00D15B;display:block;}
.cm-success span{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.38);}

/* ── SECTION HEADING ── */
.cm-section-head{font-family:var(--bk);font-size:clamp(22px,3vw,34px);letter-spacing:2px;color:#fff;margin-bottom:20px;display:flex;align-items:center;gap:14px;}
.cm-section-head::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.07);}

/* ── PRIMARY 3-CARD GRID ── */
.cm-primary-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:40px;}
@media(max-width:780px){.cm-primary-grid{grid-template-columns:1fr;}}

.cm-pcard{background:#0d0d0d;border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:26px 22px;display:flex;flex-direction:column;gap:0;position:relative;overflow:hidden;transition:border-color .2s,transform .2s,box-shadow .2s;animation:popIn .45s ease both;}
.cm-pcard:hover{border-color:rgba(251,2,8,.3);transform:translateY(-3px);box-shadow:0 16px 40px rgba(0,0,0,.5);}
.cm-pcard::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:var(--red);opacity:0;transition:opacity .2s;}
.cm-pcard:hover::before{opacity:1;}

.cm-pcard-top{display:flex;align-items:center;gap:12px;margin-bottom:14px;}
.cm-pcard-ico{width:42px;height:42px;border-radius:10px;background:rgba(251,2,8,.12);border:1px solid rgba(251,2,8,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.cm-pcard-ico svg{width:20px;height:20px;stroke:var(--red);fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;}
.cm-pcard-label{font-family:var(--ar);font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.35);}
.cm-pcard-title{font-family:var(--bk);font-size:22px;letter-spacing:1px;color:#fff;line-height:1.1;margin-bottom:10px;}
.cm-pcard-desc{font-family:var(--ar);font-size:13px;color:rgba(255,255,255,.38);line-height:1.75;flex:1;margin-bottom:20px;}
.cm-pcard-btn{display:block;width:100%;text-align:center;padding:12px;background:transparent;color:rgba(255,255,255,.75);border-radius:9px;font-family:var(--bk);font-size:18px;letter-spacing:1px;cursor:pointer;border:1.5px solid rgba(255,255,255,.15);text-decoration:none;transition:all .15s;}
.cm-pcard-btn:hover{border-color:var(--red);color:#fff;background:rgba(251,2,8,.08);}
.cm-pcard-btn-primary{background:var(--red);color:#fff;border-color:var(--red);}
.cm-pcard-btn-primary:hover{opacity:.88;background:var(--red);}

/* ── SECONDARY LIST CARD ── */
.cm-list-card{background:#0d0d0d;border:1px solid rgba(255,255,255,.08);border-radius:14px;overflow:hidden;margin-bottom:40px;animation:popIn .45s .1s ease both;}
.cm-list-row{display:flex;align-items:center;gap:18px;padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.06);transition:background .15s;}
.cm-list-row:last-child{border-bottom:none;}
.cm-list-row:hover{background:rgba(255,255,255,.02);}
.cm-list-ico{width:46px;height:46px;border-radius:10px;background:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.cm-list-ico svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;}
.cm-list-ico-dim{background:rgba(255,255,255,.07);}
.cm-list-ico-dim svg{stroke:rgba(255,255,255,.3);}
.cm-list-text{flex:1;}
.cm-list-title{font-family:var(--bk);font-size:22px;letter-spacing:1px;color:#fff;line-height:1;}
.cm-list-sub{font-family:var(--ar);font-size:11.5px;color:rgba(255,255,255,.3);margin-top:3px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;}
.cm-list-action{flex-shrink:0;}
.cm-list-btn{display:inline-block;padding:10px 24px;background:var(--red);color:#fff;border-radius:8px;font-family:var(--bk);font-size:17px;letter-spacing:.5px;text-decoration:none;border:none;cursor:pointer;transition:opacity .15s;white-space:nowrap;}
.cm-list-btn:hover{opacity:.88;color:#fff;}
.cm-list-btn-dim{background:#1a1a1a;color:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.07);cursor:default;}
.cm-list-btn-dim:hover{opacity:1;}
.cm-list-btn-outline{background:transparent;color:var(--red);border:1.5px solid rgba(251,2,8,.4);}
.cm-list-btn-outline:hover{background:rgba(251,2,8,.08);opacity:1;}

/* ── TICKET FORM ── */
.cm-ticket-form{background:#111;border-top:1px solid rgba(255,255,255,.06);padding:20px 24px;}
.cm-tinput{width:100%;background:#0c0c0c;border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:11px 14px;color:#fff;font-family:var(--ar);font-size:14px;outline:none;transition:border-color .2s;box-sizing:border-box;}
.cm-tinput:focus{border-color:rgba(251,2,8,.4);}
.cm-tlabel{display:block;font-family:var(--ar);font-size:10px;color:rgba(255,255,255,.28);text-transform:uppercase;letter-spacing:.8px;margin-bottom:6px;font-weight:700;}
.cm-terrors{background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.18);border-radius:8px;padding:10px 14px;margin-bottom:12px;font-family:var(--ar);font-size:13px;color:#ef4444;}

/* ── INFO ROW STRIP ── */
.cm-info-strip{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:40px;}
.cm-info-item{display:flex;align-items:center;gap:12px;padding:14px 18px;background:#0d0d0d;border:1px solid rgba(255,255,255,.07);border-radius:10px;text-decoration:none;flex:1;min-width:200px;transition:border-color .15s;}
.cm-info-item:hover{border-color:rgba(251,2,8,.25);}
.cm-info-ico{width:36px;height:36px;border-radius:8px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.cm-info-ico svg{width:16px;height:16px;stroke:var(--red);fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;}
.cm-info-label{font-family:var(--ar);font-size:13px;font-weight:700;color:#fff;}
.cm-info-sub{font-family:var(--ar);font-size:11px;color:rgba(255,255,255,.28);margin-top:2px;}

/* ── CTA ── */
.cm-cta{background:#0d0d0d;border:1px solid rgba(255,255,255,.07);border-radius:14px;padding:40px 32px;text-align:center;position:relative;overflow:hidden;}
.cm-cta::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,rgba(251,2,8,.5),transparent);}
.cm-cta h2{font-family:var(--bk);font-size:clamp(30px,4vw,50px);letter-spacing:2px;color:#fff;margin:0 0 10px;}
.cm-cta p{font-family:var(--ar);font-size:14px;color:rgba(255,255,255,.35);margin:0 0 22px;}
.cm-cta-btn{display:inline-block;padding:13px 40px;background:var(--red);color:#fff;border-radius:8px;font-family:var(--ar);font-weight:800;font-size:15px;text-decoration:none;transition:opacity .15s;}
.cm-cta-btn:hover{opacity:.88;color:#fff;}
</style>

{{-- HERO --}}
<div class="cm-hero">
    <div class="cm-hero-inner">
        <h1>Communications Center</h1>
        <p>We're here to help. Choose the best way to reach us and we'll get back to you fast.</p>
    </div>
</div>

<div class="cm-body">
    <div class="cm-container">

        {{-- Success --}}
        @if(session('ticket_success'))
        <div class="cm-success">
            <div style="width:36px;height:36px;border-radius:8px;background:rgba(0,209,91,.12);display:flex;align-items:center;justify-content:center;color:#00D15B;font-size:16px;font-weight:800;flex-shrink:0;">✓</div>
            <div>
                <strong>Ticket submitted successfully</strong>
                <span>We'll follow up at {{ session('ticket_email') }} within 24 hours.</span>
            </div>
        </div>
        @endif

        {{-- PRIMARY 3 CARDS --}}
        <div class="cm-primary-grid">

            {{-- Live Chat --}}
            <div class="cm-pcard" style="animation-delay:0ms;">
                <div class="cm-pcard-top">
                    <div class="cm-pcard-ico">
                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                    </div>
                    <div class="cm-pcard-label">Live Support</div>
                </div>
                <div class="cm-pcard-title">Chat with an Agent</div>
                <p class="cm-pcard-desc">Connect directly with a customer service representative for real-time help. Click below to open a live chat window with our support team.</p>
                <a href="mailto:support@handicapper911.com" class="cm-pcard-btn cm-pcard-btn-primary">Start a Live Chat</a>
            </div>

            {{-- AI Assistant --}}
            <div class="cm-pcard" style="animation-delay:60ms;">
                <div class="cm-pcard-top">
                    <div class="cm-pcard-ico">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/><circle cx="19" cy="8" r="2"/><path d="M19 6V4"/><path d="M19 10v2"/></svg>
                    </div>
                    <div class="cm-pcard-label">Available 24/7</div>
                </div>
                <div class="cm-pcard-title">Handicapper 911 Assistant</div>
                <p class="cm-pcard-desc">Get instant answers about picks, packages, and how the site works. Our AI assistant is available around the clock with no waiting.</p>
                <button onclick="toggleChat()" class="cm-pcard-btn">Open Chat Bot</button>
            </div>

            {{-- Phone --}}
            <div class="cm-pcard" style="animation-delay:120ms;">
                <div class="cm-pcard-top">
                    <div class="cm-pcard-ico">
                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z" transform="translate(1 1)"/></svg>
                    </div>
                    <div class="cm-pcard-label">Phone Call</div>
                </div>
                <div class="cm-pcard-title">Talk with Us</div>
                <p class="cm-pcard-desc">Reach us directly on your preferred platform. We're available by phone (610-870-4799) and messaging apps.</p>
                <a href="tel:+16108704799" class="cm-pcard-btn">Call Now</a>
            </div>

        </div>

        {{-- SECONDARY SECTION --}}
        <div class="cm-section-head">Other Ways to Reach Us</div>

        <div class="cm-list-card" id="contact-list">

            {{-- Email --}}
            <div class="cm-list-row">
                <div class="cm-list-ico">
                    <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <div class="cm-list-text">
                    <div class="cm-list-title">Email Us</div>
                    <div class="cm-list-sub">Responds within 24 hours</div>
                </div>
                <div class="cm-list-action">
                    <a href="mailto:support@handicapper911.com" class="cm-list-btn">support@handicapper911.com</a>
                </div>
            </div>

            {{-- Ticket --}}
            <div class="cm-list-row" id="ticket">
                <div class="cm-list-ico">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                </div>
                <div class="cm-list-text">
                    <div class="cm-list-title">Send a Ticket</div>
                    <div class="cm-list-sub">Responds within 24 hours</div>
                </div>
                <div class="cm-list-action">
                    <button onclick="toggleTicketForm(this)" id="ticketToggleBtn" class="cm-list-btn cm-list-btn-outline">Open a Ticket</button>
                </div>
            </div>
            <div id="ticketFormInner" style="display:none;">
                <div class="cm-ticket-form">
                    <form method="POST" action="{{ route('contact.ticket') }}">
                        @csrf
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                            <div>
                                <label class="cm-tlabel">Your Name *</label>
                                <input type="text" name="customer_name" required class="cm-tinput"
                                       value="{{ auth()->user()->name ?? old('customer_name') }}" placeholder="Full name">
                            </div>
                            <div>
                                <label class="cm-tlabel">Email *</label>
                                <input type="email" name="customer_email" required class="cm-tinput"
                                       value="{{ auth()->user()->email ?? old('customer_email') }}" placeholder="your@email.com">
                            </div>
                        </div>
                        <div style="margin-bottom:12px;">
                            <label class="cm-tlabel">Subject *</label>
                            <input type="text" name="subject" required class="cm-tinput"
                                   value="{{ old('subject') }}" placeholder="e.g. I can't access my picks">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label class="cm-tlabel">Message *</label>
                            <textarea name="message" required rows="4" class="cm-tinput"
                                      style="resize:vertical;" placeholder="Describe your issue in detail...">{{ old('message') }}</textarea>
                        </div>
                        @if($errors->any())
                        <div class="cm-terrors">
                            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                        </div>
                        @endif
                        <button type="submit" class="cm-list-btn" style="padding:11px 28px;">Submit Ticket</button>
                    </form>
                </div>
            </div>

            {{-- FAQ --}}
            <div class="cm-list-row">
                <div class="cm-list-ico cm-list-ico-dim">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div class="cm-list-text">
                    <div class="cm-list-title" style="color:rgba(255,255,255,.4);">FAQ's</div>
                    <div class="cm-list-sub">Answers to common pick and package questions</div>
                </div>
                <div class="cm-list-action">
                    <span class="cm-list-btn cm-list-btn-dim">Coming Soon</span>
                </div>
            </div>

            {{-- WhatsApp --}}
            <div class="cm-list-row">
                <div class="cm-list-ico cm-list-ico-dim">
                    <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                </div>
                <div class="cm-list-text">
                    <div class="cm-list-title" style="color:rgba(255,255,255,.4);">WhatsApp</div>
                    <div class="cm-list-sub">Message us on your preferred app</div>
                </div>
                <div class="cm-list-action">
                    <span class="cm-list-btn cm-list-btn-dim">Coming Soon</span>
                </div>
            </div>

            {{-- Telegram --}}
            <div class="cm-list-row">
                <div class="cm-list-ico cm-list-ico-dim">
                    <svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </div>
                <div class="cm-list-text">
                    <div class="cm-list-title" style="color:rgba(255,255,255,.4);">Telegram</div>
                    <div class="cm-list-sub">Message us on your preferred app</div>
                </div>
                <div class="cm-list-action">
                    <span class="cm-list-btn cm-list-btn-dim">Coming Soon</span>
                </div>
            </div>

        </div>

        {{-- HOURS AND LEGAL STRIP --}}
        <div class="cm-section-head">Hours and Legal</div>
        <div class="cm-info-strip">
            <div class="cm-info-item" style="cursor:default;">
                <div class="cm-info-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                <div><div class="cm-info-label">Mon to Sun</div><div class="cm-info-sub">8:00 AM to 10:00 PM Eastern</div></div>
            </div>
            <a href="{{ route('terms') }}" class="cm-info-item">
                <div class="cm-info-ico"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <div><div class="cm-info-label">Terms and Conditions</div><div class="cm-info-sub">Read our terms of service</div></div>
            </a>
            <a href="{{ route('privacy') }}" class="cm-info-item">
                <div class="cm-info-ico"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <div><div class="cm-info-label">Privacy Policy</div><div class="cm-info-sub">How we handle your data</div></div>
            </a>
            <a href="{{ route('refund-policy') }}" class="cm-info-item">
                <div class="cm-info-ico"><svg viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
                <div><div class="cm-info-label">Refund Policy</div><div class="cm-info-sub">Eligibility and how to request</div></div>
            </a>
            <a href="{{ route('cancellation-policy') }}" class="cm-info-item">
                <div class="cm-info-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></div>
                <div><div class="cm-info-label">Cancellation Policy</div><div class="cm-info-sub">No auto-renewal, ever</div></div>
            </a>
            <div class="cm-info-item" style="cursor:default;">
                <div class="cm-info-ico"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
                <div><div class="cm-info-label">Mailing Address</div><div class="cm-info-sub">Handicapper911.com, Bryn Mawr, PA</div></div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="cm-cta">
            <h2>Need Premium Picks?</h2>
            <p>Join Handicapper911 and get expert picks, simulation model results, and full betting data access.</p>
            <a href="{{ route('join') }}" class="cm-cta-btn">Get Started Free</a>
        </div>

    </div>
</div>

<script>
function toggleTicketForm(btn) {
    var form = document.getElementById('ticketFormInner');
    var isOpen = form.style.display === 'block';
    form.style.display = isOpen ? 'none' : 'block';
    btn.textContent = isOpen ? 'Open a Ticket' : 'Close Form';
}
if (window.location.hash === '#ticket') {
    var form = document.getElementById('ticketFormInner');
    var btn  = document.getElementById('ticketToggleBtn');
    if (form) { form.style.display = 'block'; btn.textContent = 'Close Form'; }
    setTimeout(function(){ document.getElementById('ticket').scrollIntoView({behavior:'smooth',block:'start'}); }, 200);
}
</script>

@endsection
