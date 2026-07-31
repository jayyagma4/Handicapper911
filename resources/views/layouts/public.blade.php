<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- Announcement bar flash prevention: runs before first paint -->
    <script>try{if(localStorage.getItem('annBarDismissed')==='1')document.documentElement.classList.add('ann-gone');}catch(e){}</script>
    <style>
    html.ann-gone #announcementBar{display:none!important;}
    html.ann-gone .header{top:0!important;}
    html.ann-gone body:not(.has-hero){padding-top:90px!important;}
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Handicapper911 | Expert Sports Picks & Analysis')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/Logo.png') }}">
    <meta name="description" content="@yield('meta', 'Handicapper911 - Professional sports handicapping, expert picks, live odds, and betting analysis for NFL, NBA, MLB, NHL.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Archivo:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@400;500;600;700;800&family=Barlow+Condensed:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== DESIGN TOKENS ===== */
        :root {
            --black:       #0a0a0a;
            --black-soft:  #161616;
            --black-border:#222222;
            --black-hover: #3a3a3a;
            --gold:        #DC2626;
            --gold-light:  #f87171;
            --gold-dark:   #b91c1c;
            --gold-glow:   rgba(220,38,38,0.25);
            --white:       #FFFFFF;
            --surface:     #161616;
            --surface-2:   #222222;
            --text:        #FFFFFF;
            --text-muted:  #9a9a9a;
            --text-dim:    #6e6e6e;
        }

        /* ===== BASE ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { overflow-x: hidden; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0a0a0a; color: #FFFFFF; line-height: 1.6; overflow-x: hidden; max-width: 100vw; padding-top: 123px; }
        body.has-hero { padding-top: 0; }
        a { color: var(--text); text-decoration: none; transition: color 0.15s; }
        a:hover { color: var(--gold); }
        img { max-width: 100%; }

        .mobile-only-nav-item { display: none; }

        /* ===== HEADER AUTH (right side) ===== */
        .header-auth { display: flex; gap: 18px; align-items: center; flex-shrink: 0; }
        .header-login { color: rgba(255,255,255,.72); font-size: 13.5px; font-weight: 500; font-family: 'Inter', sans-serif; text-decoration: none; transition: color 0.15s; cursor: pointer; background: none; border: none; padding: 0; }
        .header-login:hover { color: #FFFFFF; }
        .header-login-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border: 1px solid rgba(255,255,255,.16); border-radius: 50px; color: rgba(255,255,255,.85); font-size: 13.5px; font-weight: 600; font-family: 'Inter', sans-serif; text-decoration: none; transition: all 0.18s; white-space: nowrap; background: rgba(255,255,255,.04); cursor: pointer; }
        .header-login-btn:hover { background: rgba(255,255,255,.10); border-color: rgba(255,255,255,.35); color: #FFFFFF; }
        .header-signup { display: inline-block; padding: 8px 22px; border: 1.5px solid #FB0208; border-radius: 50px; color: #FFFFFF; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: all 0.18s; white-space: nowrap; background: #FB0208; letter-spacing: .2px; cursor: pointer; }
        .header-signup:hover { background: #e00007; border-color: #e00007; color: #FFFFFF; box-shadow: 0 4px 16px rgba(251,2,8,.35); transform: translateY(-1px); }
        .header-user-name { color: #a1a1aa; font-size: 13px; }
        .header-dash-link { color: #d4d4d8; font-size: 13px; font-weight: 600; text-decoration: none; transition: color .15s; }
        .header-dash-link:hover { color: var(--gold); }
        .header-logout-btn { background: none; border: none; color: #71717a; font-size: 13px; font-weight: 600; cursor: pointer; padding: 0; transition: color .15s; }
        .header-logout-btn:hover { color: #ef4444; }

        /* ===== HEADER ===== */
        /* Default (all non-hero pages): solid dark */
        .header { background: #080808; border-bottom: 1px solid rgba(255,255,255,.06); position: fixed; top: 33px; left: 0; right: 0; z-index: 100; transition: background 0.35s ease, border-color 0.35s ease, backdrop-filter 0.35s ease, box-shadow 0.35s ease; backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
        .header::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 1px; background: transparent; }
        /* Hero/landing page: transparent → darkens on scroll */
        body.has-hero .header { background: transparent; border-bottom-color: transparent; backdrop-filter: none; -webkit-backdrop-filter: none; }
        body.has-hero .header::after { background: transparent; }
        body.has-hero .header.scrolled { background: rgba(8,8,8,0.94); border-bottom-color: rgba(255,252,238,.07); backdrop-filter: blur(22px); -webkit-backdrop-filter: blur(22px); box-shadow: 0 4px 28px rgba(0,0,0,.6); }
        body.has-hero .header.scrolled::after { background: linear-gradient(90deg, transparent 0%, #FB0208 30%, #f87171 50%, #FB0208 70%, transparent 100%); }
        .header .wrap { max-width: 1280px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; }
        .logo { padding: 8px 0; }
        .logo img { height: 46px; width: auto; }

        /* ===== NAV ===== */
        .nav { display: flex; gap: 0; list-style: none; flex-wrap: wrap; transform: none; visibility: visible; align-items: stretch; }
        .nav > li { display: flex; align-items: stretch; }
        .nav a { display: flex; align-items: center; padding: 0 14px; color: rgba(255,255,255,.82); font-size: 13.5px; font-weight: 500; font-family: 'Inter', sans-serif; text-transform: none; letter-spacing: 0.1px; transition: color 0.18s; border-bottom: 2px solid transparent; position: relative; height: 56px; }
        .nav a:hover { color: #FFFFFF; }
        .nav a.active { color: #FFFFFF; border-bottom-color: #FB0208; }
        .nav a.active::after, .nav a:hover::after { content: ''; position: absolute; bottom: -1px; left: 50%; transform: translateX(-50%); width: 60%; height: 2px; background: linear-gradient(90deg, transparent, var(--gold), transparent); border-radius: 2px; }
        .nav a.active::after { width: 80%; }

        /* ── Tools sub-bar (second row inside header) ── */
        #toolsBar {
            border-top: 1px solid rgba(255,255,255,.07);
            height: 34px; display: flex; align-items: center; justify-content: center;
            overflow: hidden; background: #040404;
        }
        body.has-hero #toolsBar { background: transparent; }
        .tools-bar-inner { display: flex; align-items: center; gap: 0; }
        .tb-item {
            font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600;
            color: rgba(255,255,255,.58); padding: 0 16px; white-space: nowrap;
            text-decoration: none; transition: color .18s, border-color .18s;
            display: flex; align-items: center; gap: 5px;
            height: 34px; letter-spacing: 0.7px; text-transform: uppercase;
            border-bottom: 2px solid transparent; position: relative;
        }
        .tb-item:hover { color: rgba(255,255,255,.92); }
        .tb-item.tb-active { color: #FB0208; border-bottom-color: #FB0208; }
        .tb-sep { width: 1px; height: 12px; background: rgba(255,255,255,.15); flex-shrink: 0; }

        /* ===== CONTAINER ===== */
        .container { max-width: 1280px; margin: 0 auto; padding: 0 20px; }

        /* ===== HERO ===== */
        .hero { background: radial-gradient(ellipse at 50% -20%, #0d0d0d 0%, var(--black) 55%); padding: 80px 0 72px; text-align: center; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23f59e0b' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); opacity: 1; }
        .hero::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, transparent 0%, rgba(185,28,28,.8) 20%, #DC2626 40%, #ef4444 50%, #DC2626 60%, rgba(185,28,28,.8) 80%, transparent 100%); }
        .hero h1 { font-size: 2.75rem; color: var(--white); margin-bottom: 18px; font-weight: 900; letter-spacing: -0.75px; line-height: 1.2; position: relative; }
        .hero h1 span { background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 50%, var(--gold-dark) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .hero p { color: #a1a1aa; max-width: 640px; margin: 0 auto 36px; font-size: 16px; line-height: 1.75; position: relative; }
        .hero-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; position: relative; }

        /* ===== BUTTONS ===== */
        .btn { display: inline-block; padding: 13px 30px; border-radius: 9px; font-weight: 700; font-size: 15px; cursor: pointer; border: none; transition: all 0.2s; text-align: center; letter-spacing: 0.1px; }
        .btn-red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #fff; box-shadow: 0 4px 14px rgba(220,38,38,0.3); }
        .btn-red:hover { background: linear-gradient(135deg, #f87171 0%, #ef4444 100%); box-shadow: 0 6px 20px rgba(220,38,38,0.4); transform: translateY(-1px); color: #fff; }
        .btn-yellow { background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%); color: var(--black); box-shadow: 0 4px 14px var(--gold-glow); }
        .btn-yellow:hover { background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%); box-shadow: 0 6px 20px rgba(220,38,38,0.4); transform: translateY(-1px); color: var(--black); }
        .btn-green { background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); color: #fff; }
        .btn-green:hover { background: linear-gradient(135deg, #86efac 0%, #4ade80 100%); transform: translateY(-1px); color: #fff; }
        .btn-blue { background: #2563eb; color: #fff; }
        .btn-blue:hover { background: #1d4ed8; color: #fff; }
        .btn-outline { background: transparent; color: var(--white); border: 1.5px solid rgba(255,255,255,0.2); backdrop-filter: blur(4px); }
        .btn-outline:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.4); color: var(--white); }
        .btn-outline-dark { background: transparent; color: var(--text-muted); border: 1px solid var(--surface-2); border-radius: 8px; }
        .btn-outline-dark:hover { background: var(--surface-2); color: var(--text); }

        /* ===== SECTIONS ===== */
        .section { padding: 60px 0; background: #0a0a0a; }
        .section-alt { background: #111111; }
        .section-title { font-family: 'Barlow Condensed', sans-serif; font-size: 1.85rem; color: #FFFFFF; margin-bottom: 8px; font-weight: 500; padding-left: 16px; border-left: 4px solid #DC2626; letter-spacing: -0.2px; }
        .section-sub { color: #6e6e6e; margin-bottom: 36px; font-size: 15px; padding-left: 20px; }

        /* ===== GRID ===== */
        .grid { display: grid; gap: 24px; }
        .grid-2 { grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); }
        .grid-3 { grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); }
        .grid-4 { grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }

        /* ===== CARDS ===== */
        .card { background: #161616; border: 1px solid rgba(255,252,238,.08); border-radius: 12px; overflow: hidden; transition: box-shadow 0.25s, transform 0.2s, border-color 0.25s; }
        .card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.5); transform: translateY(-3px); border-color: rgba(220,38,38,0.3); }
        .card-body { padding: 24px; }
        .card h3 { color: #FFFFFF; margin-bottom: 8px; font-size: 1.05rem; font-weight: 600; font-family: 'Barlow Condensed', sans-serif; }
        .card p { color: #9a9a9a; font-size: 14px; }
        .card-meta { display: flex; gap: 12px; font-size: 12px; color: #6e6e6e; margin-top: 12px; }
        .card-meta span { display: flex; align-items: center; gap: 4px; }

        /* ===== BADGES ===== */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px; }
        .badge-nfl { background: #dbeafe; color: #1d4ed8; }
        .badge-nba { background: #fee2e2; color: #dc2626; }
        .badge-mlb { background: #dcfce7; color: #16a34a; }
        .badge-nhl { background: #f3e8ff; color: #9333ea; }
        .badge-ncaa { background: #fef3c7; color: #b45309; }
        .badge-ncaaf { background: #fef3c7; color: #b45309; }
        .badge-ncaab { background: #fef3c7; color: #b45309; }
        .badge-general { background: var(--surface); color: var(--text-muted); }
        .badge-premium { background: #fef3c7; color: #92400e; }
        .badge-free { background: #f0fdf4; color: #16a34a; }
        .badge-consensus { background: #dcfce7; color: #16a34a; }
        .badge-trends { background: #f3e8ff; color: #9333ea; }
        .badge-analysis { background: #fefce8; color: #92400e; }
        .badge-picks { background: #fefce8; color: #92400e; }
        .badge-news { background: var(--surface); color: var(--text-muted); }

        /* ===== TABLES ===== */
        .c-table { width: 100%; border-collapse: collapse; background: #161616; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,252,238,.08); }
        .c-table th { background: #0a0a0a; color: #DC2626; padding: 13px 16px; text-align: left; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.6px; border-bottom: 1px solid #222222; font-weight: 700; }
        .c-table td { padding: 12px 16px; border-bottom: 1px solid #2a2a2a; font-size: 14px; color: #FFFFFF; }
        .c-table tr:last-child td { border-bottom: none; }
        .c-table tr:hover td { background: #262626; }
        .pct-bar { height: 6px; border-radius: 4px; background: #222222; overflow: hidden; width: 80px; }
        .pct-fill { height: 100%; border-radius: 4px; }
        .pct-green { background: linear-gradient(90deg, #4ade80, #22c55e); }
        .pct-red { background: linear-gradient(90deg, #f87171, #dc2626); }

        /* ===== PACKAGES (legacy class) ===== */
        .pkg-card { background: var(--white); border: 1.5px solid var(--surface-2); border-radius: 16px; padding: 32px; text-align: center; transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s; }
        .pkg-card:hover { border-color: var(--gold); box-shadow: 0 8px 28px var(--gold-glow); transform: translateY(-2px); }
        .pkg-card.featured { border-color: var(--black); position: relative; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .pkg-card.featured::before { content: 'POPULAR'; position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, var(--black-soft), var(--black)); color: var(--gold); padding: 4px 16px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; }
        .pkg-card h3 { color: var(--text); font-size: 1.25rem; margin-bottom: 4px; }
        .pkg-price { font-size: 2.5rem; font-weight: 900; color: var(--text); margin: 16px 0; }
        .pkg-price sup { font-size: 1rem; color: var(--text-muted); }
        .pkg-duration { color: var(--text-muted); font-size: 14px; margin-bottom: 20px; }
        .pkg-features { list-style: none; text-align: left; margin: 20px 0; }
        .pkg-features li { padding: 8px 0; font-size: 14px; color: var(--text-muted); border-bottom: 1px solid var(--surface); }
        .pkg-features li:last-child { border-bottom: none; }
        .pkg-features li::before { content: '✓'; color: var(--gold); margin-right: 8px; font-weight: 700; }

        /* ===== CTA ===== */
        .cta { background: linear-gradient(135deg, var(--black) 0%, #0d0d0d 60%, var(--black) 100%); padding: 60px 40px; text-align: center; border-radius: 20px; margin: 32px 0; border: 1px solid var(--black-border); position: relative; overflow: hidden; }
        .cta::before { content: ''; position: absolute; top: -80px; left: 50%; transform: translateX(-50%); width: 400px; height: 200px; background: radial-gradient(ellipse, rgba(220,38,38,0.12) 0%, transparent 70%); pointer-events: none; }
        .cta::after { content: ''; position: absolute; bottom: 0; left: 10%; right: 10%; height: 1px; background: linear-gradient(90deg, transparent, var(--black-border), transparent); }
        .cta h2 { color: var(--white); font-size: 1.85rem; margin-bottom: 14px; font-weight: 900; letter-spacing: -0.3px; position: relative; }
        .cta p { color: #a1a1aa; margin-bottom: 28px; font-size: 16px; position: relative; }
        .cta .btn { background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%); color: var(--black); font-weight: 800; box-shadow: 0 4px 18px var(--gold-glow); position: relative; }
        .cta .btn:hover { background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%); box-shadow: 0 6px 24px rgba(220,38,38,0.45); transform: translateY(-2px); }

        /* ===== FOOTER ===== */
        .footer { background: #0a0a0a; padding: 40px 0; margin-top: 0; border-top: 1px solid rgba(255,252,238,.06); position: relative; }
        .footer::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent 0%, var(--gold-dark) 25%, var(--gold) 50%, var(--gold-dark) 75%, transparent 100%); }
        .footer .wrap { max-width: 1280px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
        .footer-links { display: flex; gap: 20px; list-style: none; flex-wrap: wrap; }
        .footer-links a { color: #52525b; font-size: 13px; transition: color 0.15s; }
        .footer-links a:hover { color: var(--gold); }
        .footer-copy { color: #3f3f46; font-size: 13px; }
        .social-icons { display: flex; gap: 10px; align-items: center; }
        .social-icons a { display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; background: var(--black-soft); border: 1px solid var(--black-border); transition: all 0.2s; }
        .social-icons a:hover { background: var(--black-hover); border-color: var(--gold); box-shadow: 0 0 10px var(--gold-glow); }
        .social-icons img { width: 18px; height: 18px; }

        /* ===== PAGE ===== */
        .page { max-width: 900px; margin: 0 auto; padding: 52px 20px; background: #0a0a0a; min-height: 60vh; }
        .page h1 { font-family: 'Barlow Condensed', sans-serif; color: #FFFFFF; font-size: 2rem; margin-bottom: 24px; font-weight: 500; }
        .page h2 { font-family: 'Barlow Condensed', sans-serif; color: #FFFFFF; font-size: 1.4rem; margin: 32px 0 12px; font-weight: 500; }
        .page p { color: #9a9a9a; margin-bottom: 16px; line-height: 1.8; }

        /* ===== ARTICLE DETAIL ===== */
        .article-detail { max-width: 800px; margin: 0 auto; padding: 52px 20px; background: #0a0a0a; min-height: 60vh; }
        .article-detail h1 { font-family: 'Barlow Condensed', sans-serif; color: #FFFFFF; font-size: 2rem; margin-bottom: 16px; line-height: 1.3; font-weight: 500; }
        .article-detail .meta { display: flex; gap: 16px; font-size: 13px; color: #6e6e6e; margin-bottom: 28px; }
        .article-detail .content { color: #c0c0c0; line-height: 1.85; }
        .article-detail .content p { margin-bottom: 16px; }
        .article-detail .content h2, .article-detail .content h3 { color: #FFFFFF; font-family: 'Barlow Condensed', sans-serif; font-weight: 500; margin: 28px 0 14px; }
        .article-detail .content a { color: #DC2626; }
        .article-detail .content strong { color: #FFFFFF; }
        .article-detail .content ul, .article-detail .content ol { padding-left: 20px; margin-bottom: 16px; }
        .article-detail .content li { margin-bottom: 6px; }
        /* ── Article tables (Betting Analysis etc) ── */
        .article-detail .content table { width: 100%; border-collapse: collapse; margin: 24px 0; border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,252,238,.08); }
        .article-detail .content table thead tr { background: #1e1e1e; }
        .article-detail .content table thead th { padding: 11px 16px; text-align: left; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #DC2626; border-bottom: 1px solid rgba(255,252,238,.1); white-space: nowrap; }
        .article-detail .content table tbody tr { background: #161616; transition: background .15s; }
        .article-detail .content table tbody tr:nth-child(even) { background: #111111; }
        .article-detail .content table tbody tr:hover { background: #272727; }
        .article-detail .content table tbody td { padding: 10px 16px; font-size: 13.5px; color: #c0c0c0; border-bottom: 1px solid rgba(255,252,238,.05); }
        .article-detail .content table tbody tr:last-child td { border-bottom: none; }
        .article-detail .content table tbody td:first-child { color: #FFFFFF; font-weight: 600; }

        /* ===== PAGINATION ===== */
        .pagination { display: flex; gap: 4px; justify-content: center; margin-top: 32px; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 8px 14px; border-radius: 8px; font-size: 14px; }
        .pagination a { background: #161616; border: 1px solid #222222; color: #9a9a9a; transition: all 0.15s; }
        .pagination a:hover { background: #2a2a2a; border-color: #DC2626; color: #FFFFFF; }
        .pagination .active { background: #DC2626; color: #0a0a0a; border-color: #DC2626; font-weight: 700; }
        .pagination .disabled { opacity: 0.3; pointer-events: none; }

        /* ===== SPORT FILTER ===== */
        .sport-filter { display: flex; gap: 8px; margin-bottom: 28px; flex-wrap: wrap; }
        .sport-filter a { padding: 8px 18px; border-radius: 50px; font-size: 13px; font-weight: 500; font-family: 'Inter', sans-serif; background: #161616; border: 1px solid #222222; color: #9a9a9a; transition: all 0.18s; }
        .sport-filter a:hover { background: #2a2a2a; border-color: #3a3a3a; color: #FFFFFF; }
        .sport-filter a.active { background: transparent; border-color: #DC2626; color: #DC2626; box-shadow: 0 0 12px rgba(220,38,38,0.15); }

        /* ===== ADMIN (unchanged — admin pages only) ===== */
        .admin-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .admin-card h1 { color: #0f172a; margin-bottom: 20px; font-size: 1.5rem; }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th { background: #f8fafc; padding: 10px 14px; text-align: left; font-size: 12px; color: #64748b; text-transform: uppercase; font-weight: 700; border-bottom: 2px solid #e2e8f0; }
        .admin-table td { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .admin-table tr:hover { background: #f8fafc; }
        .admin-btn { display: inline-block; padding: 8px 16px; background: #f1f5f9; color: #475569; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 13px; font-weight: 500; }
        .admin-btn:hover { background: #e2e8f0; }
        .admin-btn-primary { background: #2563eb; color: #fff; }
        .admin-btn-primary:hover { background: #1d4ed8; }
        .admin-btn-danger { background: #dc2626; color: #fff; }
        .admin-btn-danger:hover { background: #b91c1c; }
        .admin-form-group { margin-bottom: 16px; }
        .admin-form-group label { display: block; font-weight: 500; margin-bottom: 4px; font-size: 14px; color: #374151; }
        .admin-form-group input, .admin-form-group select, .admin-form-group textarea { width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .admin-form-group input:focus, .admin-form-group select:focus, .admin-form-group textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .admin-form-row { display: flex; gap: 16px; }
        .admin-form-row .admin-form-group { flex: 1; }
        .admin-form-actions { display: flex; gap: 8px; margin-top: 24px; }
        .admin-alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .admin-alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .admin-alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .metric { display: inline-block; background: #eff6ff; color: #1d4ed8; border-radius: 8px; padding: 8px 16px; margin-right: 8px; margin-bottom: 8px; font-weight: 700; font-size: 14px; }

        /* ===== HAMBURGER ===== */
        .hamburger { display: none; flex-direction: column; justify-content: center; gap: 5px; cursor: pointer; padding: 8px 6px; background: none; border: 1px solid var(--black-border); border-radius: 8px; z-index: 201; }
        .hamburger span { display: block; width: 22px; height: 2px; background: #a1a1aa; border-radius: 2px; transition: all 0.3s; }
        .hamburger:hover span { background: var(--gold); }
        .hamburger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); background: var(--gold); }
        .hamburger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .hamburger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); background: var(--gold); }

        /* Mobile nav overlay — must stay below header (z-index:100) so nav links are clickable */
        .nav-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.55); z-index: 99; }
        .nav-overlay.open { display: block; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            /* Header */
            .header .wrap { padding: 0 16px; }
            .logo img { height: 40px; }
            .header-auth { display: none; }
            .mobile-only-nav-item { display: block; }

            /* Hamburger on, nav off by default */
            .hamburger { display: flex; }
            .nav {
                position: fixed;
                top: 0; right: 0;
                width: 280px; height: 100vh;
                background: var(--black);
                border-left: 1px solid var(--black-border);
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                z-index: 101;
                transform: translateX(100%);
                transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
                padding-top: 92px;
                box-shadow: -8px 0 40px rgba(0,0,0,0.5);
                overflow-y: auto;
                visibility: hidden;
            }
            .nav.open { transform: translateX(0); visibility: visible; }
            .nav > li { display: block; }
            .nav a { height: auto; padding: 16px 24px; font-size: 13px; border-bottom: 1px solid var(--black-border); margin-bottom: 0; }
            .nav a.active::after, .nav a:hover::after { display: none; }
            #toolsBar { overflow-x: auto; justify-content: flex-start; }
            #toolsBar::-webkit-scrollbar { display: none; }
            .tools-bar-inner { padding: 0 16px; }

            /* Hero */
            .hero { padding: 44px 0 36px; }
            .hero h1 { font-size: 1.65rem; letter-spacing: -0.3px; }
            .hero p { font-size: 14px; }
            .hero-actions { gap: 10px; }
            .btn { padding: 12px 22px; font-size: 14px; }

            /* Sections */
            .section { padding: 40px 0; }
            .section-title { font-size: 1.45rem; }
            .container { padding: 0 16px; }

            /* Grids */
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }

            /* Admin */
            .admin-form-row { flex-direction: column; }

            /* CTA */
            .cta { padding: 36px 20px; border-radius: 14px; }
            .cta h2 { font-size: 1.45rem; }

            /* Footer */
            .footer .wrap { flex-direction: column; gap: 24px; }
            .footer-links { gap: 12px; }

            /* Modal */
            .modal-box { padding: 24px 20px; width: 95%; }
        }

        @media (max-width: 480px) {
            .hero h1 { font-size: 1.4rem; }
            .hero p { font-size: 13.5px; }
            .section-title { font-size: 1.3rem; }
            .top-bar .auth { gap: 10px; }
            /* Page & article detail */
            .page { padding: 32px 16px; }
            .article-detail { padding: 32px 16px; }
            .article-detail h1 { font-size: 1.5rem; }
            /* Tables horizontal scroll */
            .c-table { display: block; overflow-x: auto; -webkit-overflow-scrolling: touch; }
            /* Sport filter wrap */
            .sport-filter { gap: 6px; }
            .sport-filter a { padding: 6px 12px; font-size: 12px; }
            /* Footer */
            .footer-copy { font-size: 11px; }
        }

        /* ===== CHAT WIDGET MOBILE ===== */
        @media (max-width: 520px) {
            #chatPanel {
                right: 0; left: 0; bottom: 0;
                width: 100%; max-height: 75vh;
                border-radius: 20px 20px 0 0;
                border-left: none; border-right: none; border-bottom: none;
            }
            #chatBtn { bottom: 16px; right: 16px; width: 50px; height: 50px; }
        }
    </style>
    @stack('styles')
    <style>
        /* ===== MODAL — dark Figma theme ===== */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.85); z-index: 1000; display: none; align-items: flex-start; justify-content: center; backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); overflow-y: auto; padding: 24px 16px; }
        .modal-overlay.active { display: flex; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.94) translateY(16px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        .modal-box {
            background: #111111;
            border: 1px solid rgba(220,38,38,0.2);
            border-radius: 20px;
            padding: 36px 32px 32px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 0 60px rgba(220,38,38,0.08), 0 32px 80px rgba(0,0,0,0.7);
            animation: modalIn 0.22s cubic-bezier(0.34,1.56,0.64,1);
            position: relative;
            overflow: visible;
            margin: auto;
        }
        .modal-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #DC2626, transparent);
        }
        .modal-logo { text-align: center; margin-bottom: 6px; }
        .modal-logo img { height: 40px; width: auto; }
        .modal-title { font-family: 'Barlow Condensed', sans-serif; font-size: 1.4rem; font-weight: 500; color: #FFFFFF; text-align: center; margin-bottom: 6px; }
        .modal-subtitle { font-size: 13px; color: #6e6e6e; text-align: center; margin-bottom: 24px; }
        .modal-tabs { display: flex; margin-bottom: 24px; border-radius: 50px; overflow: hidden; border: 1px solid rgba(255,252,238,.1); gap: 0; background: #111; padding: 4px; }
        .modal-tab { flex: 1; padding: 9px; background: transparent; border: none; font-family: 'Inter', sans-serif; font-weight: 600; cursor: pointer; transition: all 0.2s; color: #6e6e6e; border-radius: 50px; font-size: 13.5px; }
        .modal-tab.active { background: #DC2626; color: #0a0a0a; }
        .modal-tab-content { display: none; text-align: left; }
        .modal-tab-content.active { display: block; }
        .modal-input {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid rgba(255,252,238,.1);
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            margin-bottom: 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #111;
            color: #FFFFFF;
        }
        .modal-input::placeholder { color: #4a4a4a; }
        .modal-input:focus { outline: none; border-color: #DC2626; box-shadow: 0 0 0 3px rgba(220,38,38,0.12); }
        .modal-btn {
            width: 100%;
            padding: 14px;
            background: #DC2626;
            color: #0a0a0a;
            border: none;
            border-radius: 50px;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            margin-top: 6px;
            transition: all 0.2s;
            letter-spacing: 0.1px;
            box-shadow: 0 0 20px rgba(220,38,38,0.3);
        }
        .modal-btn:hover { background: #ffc62a; box-shadow: 0 0 30px rgba(220,38,38,0.5); transform: translateY(-1px); }
        .modal-remember { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
        .modal-remember input[type=checkbox] { width: 16px; height: 16px; accent-color: #DC2626; cursor: pointer; flex-shrink: 0; }
        .modal-remember label { font-size: 13px; color: #9a9a9a; cursor: pointer; user-select: none; }
        .modal-divider { display: flex; align-items: center; gap: 10px; margin: 14px 0; }
        .modal-divider span { font-size: 12px; color: #4a4a4a; white-space: nowrap; }
        .modal-divider::before, .modal-divider::after { content: ''; flex: 1; height: 1px; background: rgba(255,252,238,.08); }
        .modal-error { color: #ef4444; font-size: 13px; margin-top: 6px; display: none; }
        .modal-link { color: #DC2626; font-size: 13px; text-decoration: none; transition: opacity .15s; }
        .modal-link:hover { opacity: 0.8; color: #DC2626; }
        .modal-close {
            position: absolute; top: 14px; right: 14px;
            background: rgba(255,252,238,.05);
            border: 1px solid rgba(255,252,238,.08);
            border-radius: 50%;
            width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: #6e6e6e; font-size: 18px; line-height: 1;
            transition: all 0.15s;
        }
        .modal-close:hover { background: rgba(255,252,238,.1); color: #FFFFFF; }
    </style>
</head>
<body>
    {{-- Flash notifications --}}
    @if(session('info'))
    <div id="flash-info" style="position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;background:#111111;border:1px solid rgba(220,38,38,.3);border-radius:50px;padding:12px 24px;display:flex;align-items:center;gap:10px;box-shadow:0 8px 32px rgba(0,0,0,.5);">
        <span style="font-size:16px;">📧</span>
        <span style="font-size:13px;font-weight:600;color:#fff;white-space:nowrap;">{{ session('info') }}</span>
    </div>
    <script>setTimeout(function(){var t=document.getElementById('flash-info');if(t){t.style.transition='opacity .4s';t.style.opacity='0';setTimeout(function(){t.remove()},400);}},5000);</script>
    @endif
    @if(session('error'))
    <div id="flash-error" style="position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;background:#111111;border:1px solid rgba(239,68,68,.3);border-radius:50px;padding:12px 24px;display:flex;align-items:center;gap:10px;box-shadow:0 8px 32px rgba(0,0,0,.5);">
        <span style="font-size:16px;">⚠️</span>
        <span style="font-size:13px;font-weight:600;color:#f87171;white-space:nowrap;">{{ session('error') }}</span>
    </div>
    <script>setTimeout(function(){var t=document.getElementById('flash-error');if(t){t.style.transition='opacity .4s';t.style.opacity='0';setTimeout(function(){t.remove()},400);}},5000);</script>
    @endif
    {{-- Announcement bar --}}
    <style>
        #announcementBar{background:#0e0e0e;border-bottom:1px solid rgba(251,2,8,.2);height:36px;display:flex;align-items:center;justify-content:center;gap:16px;position:fixed;top:0;left:0;right:0;z-index:101;}
        .ann-text{font-family:'Archivo',sans-serif;font-size:12.5px;color:rgba(255,255,255,.6);font-weight:400;letter-spacing:.1px;}
        .ann-cta{font-family:'Archivo',sans-serif;font-size:11.5px;font-weight:700;color:#fff;text-decoration:none;border-bottom:1px solid rgba(255,255,255,.4);padding-bottom:1px;transition:border-color .18s,color .18s;}
        .ann-cta:hover{color:#FB0208;border-color:#FB0208;}
        .ann-close{position:absolute;right:16px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,.25);cursor:pointer;font-size:14px;line-height:1;padding:0;transition:color .15s;}
        .ann-close:hover{color:rgba(255,255,255,.6);}
    </style>
    <div id="announcementBar">
        <span class="ann-text">Start with a 7-day free trial. No credit card required.</span>
        <a href="{{ route('join') }}" class="ann-cta">Get Started</a>
        <button onclick="dismissAnnBar()" class="ann-close" aria-label="Close">&times;</button>
    </div>
    <script>
    function dismissAnnBar(){
        try{localStorage.setItem('annBarDismissed','1');}catch(e){}
        document.documentElement.classList.add('ann-gone');
    }
    </script>
    <div class="nav-overlay" id="navOverlay" onclick="closeNav()"></div>
    <header class="header">
        <div class="wrap">
            <a href="{{ route('home') }}" class="logo" style="text-decoration:none;">
                <img src="{{ asset('images/Logo.png') }}" alt="Handicapper911" style="height:46px;width:auto;display:block;">
            </a>
            <ul class="nav" id="mainNav">
                {{-- Primary: revenue pages --}}
                <li><a href="{{ route('articles') }}" class="{{ request()->routeIs('article*') || request()->routeIs('articles') ? 'active' : '' }}">Exclusive Articles</a></li>
                <li><a href="{{ route('picks') }}" class="{{ request()->routeIs('picks') ? 'active' : '' }}">Picks</a></li>

                <li><a href="{{ route('join') }}" class="{{ request()->routeIs('join') ? 'active' : '' }}">Packages</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>

            {{-- Right side: auth only --}}
            <div class="header-auth" id="headerAuth">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="header-dash-link">{{ Auth::user()->name }}</a>
                    @else
                        <a href="/subscriber/dashboard" class="header-dash-link">{{ Auth::user()->name }}</a>
                    @endif
                    <button type="button" onclick="doLogout()" class="header-logout-btn">Logout</button>
                @else
                    <button onclick="openModal()" class="header-login-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Log In
                    </button>
                    <button onclick="openModal('join')" class="header-signup">Subscribe</button>
                @endauth
            </div>
            <button class="hamburger" id="hamburger" onclick="toggleNav()" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        {{-- Tools sub-bar (inside header so it always tracks with it) --}}
        <div id="toolsBar">
            <div class="tools-bar-inner">
                <a href="{{ route('odds') }}" class="tb-item {{ request()->routeIs('odds') ? 'tb-active' : '' }}">Live Odds</a>
                <span class="tb-sep"></span>
                <a href="{{ route('tools') }}" class="tb-item {{ request()->routeIs('tools') ? 'tb-active' : '' }}">Betting Tools</a>
                <span class="tb-sep"></span>
                <a href="{{ route('consensus') }}" class="tb-item {{ request()->routeIs('consensus') ? 'tb-active' : '' }}">Consensus</a>
                <span class="tb-sep"></span>
                <a href="{{ route('trends') }}" class="tb-item {{ request()->routeIs('trends') ? 'tb-active' : '' }}">Trends</a>
                <span class="tb-sep"></span>
                <a href="{{ route('faq') }}" class="tb-item {{ request()->routeIs('faq') ? 'tb-active' : '' }}">FAQ's</a>
            </div>
        </div>
    </header>

    @yield('content')

    <footer style="background:#080808;position:relative;overflow:hidden;">
        {{-- Red accent top line --}}
        <div style="height:2px;background:linear-gradient(90deg,transparent 0%,#FB0208 30%,#ff6060 50%,#FB0208 70%,transparent 100%);"></div>


        <div style="max-width:1280px;margin:0 auto;padding:52px 24px 0;">

            {{-- Main footer grid --}}
            <div style="display:grid;grid-template-columns:1.5fr 1fr 1fr 1.3fr;gap:52px;padding-bottom:44px;border-bottom:1px solid rgba(255,255,255,.06);">

                {{-- Col 1: Brand --}}
                <div>
                    <a href="{{ route('home') }}" style="display:inline-block;text-decoration:none;margin-bottom:18px;">
                        <img src="{{ asset('images/H logo.png') }}" alt="Handicapper911" style="height:42px;width:auto;display:block;">
                    </a>
                    <p style="font-family:'Archivo',sans-serif;font-size:13px;color:#484848;line-height:1.75;margin-bottom:26px;max-width:260px;">
                        Expert sports picks and analysis from a dedicated team of handicappers and data scientists. Trusted by thousands of bettors across the United States.
                    </p>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <a href="https://www.facebook.com/handicapper911" target="_blank" rel="noopener" style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:6px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:#555;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#FB0208';this.style.borderColor='#FB0208';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.05)';this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#555'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/handicapper911" target="_blank" rel="noopener" style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:6px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:#555;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#FB0208';this.style.borderColor='#FB0208';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.05)';this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#555'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a href="https://twitter.com/handicapper911" target="_blank" rel="noopener" style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:6px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:#555;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#FB0208';this.style.borderColor='#FB0208';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.05)';this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#555'">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.742l7.737-8.835L1.254 2.25H8.08l4.259 5.631 5.905-5.631zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="https://www.youtube.com/handicapper911" target="_blank" rel="noopener" style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:6px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:#555;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#FB0208';this.style.borderColor='#FB0208';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.05)';this.style.borderColor='rgba(255,255,255,.08)';this.style.color='#555'">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Col 2: Explore --}}
                <div>
                    <div style="font-family:'Archivo',sans-serif;font-size:10px;font-weight:800;color:#FB0208;margin-bottom:20px;text-transform:uppercase;letter-spacing:1.2px;">Explore</div>
                    <ul style="list-style:none;display:flex;flex-direction:column;gap:13px;">
                        <li><a href="{{ route('articles') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Exclusive Articles</a></li>
                        <li><a href="{{ route('picks') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Picks</a></li>
                        <li><a href="{{ route('odds') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Live Odds</a></li>
                        <li><a href="{{ route('consensus') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Consensus</a></li>
                        <li><a href="{{ route('trends') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Trends</a></li>
                        <li><a href="{{ route('join') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Packages</a></li>
                    </ul>
                </div>

                {{-- Col 3: Company --}}
                <div>
                    <div style="font-family:'Archivo',sans-serif;font-size:10px;font-weight:800;color:#FB0208;margin-bottom:20px;text-transform:uppercase;letter-spacing:1.2px;">Company</div>
                    <ul style="list-style:none;display:flex;flex-direction:column;gap:13px;">
                        <li><a href="{{ route('about') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">About Us</a></li>
                        <li><a href="{{ route('contact') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Contact Us</a></li>
                        <li><a href="{{ route('faq') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">FAQs</a></li>
                        <li><a href="{{ route('terms') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">Privacy Policy</a></li>
                    </ul>
                </div>

                {{-- Col 4: Contact --}}
                <div>
                    <div style="font-family:'Archivo',sans-serif;font-size:10px;font-weight:800;color:#FB0208;margin-bottom:20px;text-transform:uppercase;letter-spacing:1.2px;">Get In Touch</div>
                    <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:24px;">
                        <div style="display:flex;align-items:flex-start;gap:12px;">
                            <div style="width:32px;height:32px;border-radius:6px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <div style="font-family:'Archivo',sans-serif;font-size:10px;font-weight:700;color:#333;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Hours</div>
                                <div style="font-family:'Archivo',sans-serif;font-size:13px;color:#484848;line-height:1.5;">Mon to Sun<br>8:00 AM to 10:00 PM Eastern</div>
                            </div>
                        </div>
                        <a href="tel:+16108704799" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
                            <div style="width:32px;height:32px;border-radius:6px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.06 9.81a19.79 19.79 0 01-3.07-8.72A2 2 0 012 .93h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            </div>
                            <span style="font-family:'Archivo',sans-serif;font-size:13.5px;color:#4a4a4a;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">610-870-4799</span>
                        </a>
                        <a href="mailto:help@handicapper911.com" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
                            <div style="width:32px;height:32px;border-radius:6px;background:rgba(251,2,8,.1);border:1px solid rgba(251,2,8,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <span style="font-family:'Archivo',sans-serif;font-size:13px;color:#4a4a4a;transition:color .18s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#4a4a4a'">help@handicapper911.com</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 0;flex-wrap:wrap;gap:12px;">
                <span style="font-family:'Archivo',sans-serif;font-size:12px;color:#2e2e2e;">&copy; {{ date('Y') }} Handicapper911.com. All Rights Reserved.</span>
                <div style="display:flex;gap:18px;flex-wrap:wrap;">
                    <a href="{{ route('refund-policy') }}" style="font-family:'Archivo',sans-serif;font-size:12px;color:#2e2e2e;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#555'" onmouseout="this.style.color='#2e2e2e'">Refund Policy</a>
                    <a href="{{ route('cancellation-policy') }}" style="font-family:'Archivo',sans-serif;font-size:12px;color:#2e2e2e;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#555'" onmouseout="this.style.color='#2e2e2e'">Cancellation Policy</a>
                    <a href="{{ route('delivery-policy') }}" style="font-family:'Archivo',sans-serif;font-size:12px;color:#2e2e2e;text-decoration:none;transition:color .18s;" onmouseover="this.style.color='#555'" onmouseout="this.style.color='#2e2e2e'">Delivery Policy</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ═══ STICKY CONTACT WIDGET ═══ --}}
    <style>
        #contactBtn {
            position:fixed; bottom:88px; right:24px; z-index:8998;
            width:52px; height:52px; border-radius:14px;
            background:#111; border:1px solid rgba(255,255,255,.1);
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; transition:transform .2s, box-shadow .2s, border-radius .2s, border-color .2s;
            box-shadow:0 4px 16px rgba(0,0,0,.4);
        }
        #contactBtn:hover { transform:translateY(-3px); border-color:rgba(251,2,8,.4); box-shadow:0 8px 24px rgba(0,0,0,.5); border-radius:18px; }
        #contactPanel {
            position:fixed; bottom:140px; right:24px; z-index:8997;
            width:248px; background:#0e0e0e;
            border:1px solid rgba(255,255,255,.07); border-radius:14px;
            box-shadow:0 24px 56px rgba(0,0,0,.85);
            display:none; flex-direction:column; overflow:hidden;
            animation:cpSlide .18s ease;
        }
        @keyframes cpSlide { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:none} }
        #contactPanel.open { display:flex; }
        #contactPanel-header {
            padding:12px 16px 10px;
            border-bottom:1px solid rgba(255,255,255,.05);
            background:#141414;
        }
        .cp-item {
            display:flex; align-items:center; gap:12px;
            padding:11px 16px; text-decoration:none; color:rgba(255,255,255,.7);
            font-family:'Archivo',sans-serif; font-size:13.5px; font-weight:500;
            transition:background .15s, color .15s;
            border-bottom:1px solid rgba(255,255,255,.04);
        }
        .cp-item:last-child { border-bottom:none; }
        .cp-item:hover { background:rgba(255,255,255,.04); }
        .cp-item:hover .cp-ico-wrap { transform:scale(1.06); }
        .cp-ico-wrap {
            width:36px; height:36px; border-radius:10px; display:flex;
            align-items:center; justify-content:center; flex-shrink:0;
            transition:transform .15s;
        }
        .cp-item:hover .cp-ico-wrap { transform:scale(1.08); }
        .cp-ico-wrap svg { display:block; }
        @media (max-width:520px) {
            #contactBtn { bottom:80px; right:16px; }
            #contactPanel { right:16px; bottom:134px; width:228px; }
        }
    </style>
    <button id="contactBtn" onclick="toggleContactPanel()" aria-label="Contact options" title="Contact Us">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.06 9.81a19.79 19.79 0 01-3.07-8.72A2 2 0 012 .93h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
        </svg>
    </button>
    <div id="contactPanel">
        <div id="contactPanel-header">
            <div style="font-family:'Archivo',sans-serif;font-size:11px;font-weight:700;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:1px;">Get in Touch</div>
        </div>
        <a href="tel:+16108704799" class="cp-item">
            <span class="cp-ico-wrap" style="background:rgba(251,2,8,.15);border:1px solid rgba(251,2,8,.25);">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#FB0208" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.06 9.81a19.79 19.79 0 01-3.07-8.72A2 2 0 012 .93h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            </span>
            <div>
                <div style="font-size:13.5px;color:rgba(255,255,255,.85);font-weight:600;">Call Us</div>
                <div style="font-size:10.5px;color:rgba(255,255,255,.3);margin-top:1px;">610-870-4799</div>
            </div>
        </a>
        <a href="mailto:help@handicapper911.com" class="cp-item">
            <span class="cp-ico-wrap" style="background:rgba(59,130,246,.12);border:1px solid rgba(59,130,246,.22);">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2" stroke-linecap="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg>
            </span>
            <div>
                <div style="font-size:13.5px;color:rgba(255,255,255,.85);font-weight:600;">Send Email</div>
                <div style="font-size:10.5px;color:rgba(255,255,255,.3);margin-top:1px;">help@handicapper911.com</div>
            </div>
        </a>
        <span class="cp-item" style="cursor:default;">
            <span class="cp-ico-wrap" style="background:rgba(34,158,217,.1);border:1px solid rgba(34,158,217,.18);opacity:.45;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="#229ED9"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.562 8.248-1.97 9.289c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.131.833.932z"/></svg>
            </span>
            <div style="opacity:.45;">
                <div style="font-size:13.5px;color:rgba(255,255,255,.85);font-weight:600;">Telegram</div>
                <div style="font-size:10.5px;color:rgba(255,255,255,.3);margin-top:1px;">Coming soon</div>
            </div>
        </span>
        <span class="cp-item" style="cursor:default;">
            <span class="cp-ico-wrap" style="background:rgba(37,211,102,.1);border:1px solid rgba(37,211,102,.18);opacity:.45;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </span>
            <div style="opacity:.45;">
                <div style="font-size:13.5px;color:rgba(255,255,255,.85);font-weight:600;">WhatsApp</div>
                <div style="font-size:10.5px;color:rgba(255,255,255,.3);margin-top:1px;">Coming soon</div>
            </div>
        </span>
    </div>
    <script>
    var contactPanelOpen = false;
    function toggleContactPanel() {
        contactPanelOpen = !contactPanelOpen;
        document.getElementById('contactPanel').classList.toggle('open', contactPanelOpen);
    }
    document.addEventListener('click', function(e) {
        if (contactPanelOpen && !e.target.closest('#contactPanel') && !e.target.closest('#contactBtn')) {
            contactPanelOpen = false;
            document.getElementById('contactPanel').classList.remove('open');
        }
    });
    </script>

    <!-- Login/Register Modal -->
    <div id="authModal" class="modal-overlay">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">&times;</button>

            <div class="modal-logo"><div style="font-family:'Barlow Condensed','Inter',sans-serif;font-size:20px;font-weight:900;color:#FFFFFF;letter-spacing:.5px;">HANDICAPPER<span style="color:#DC2626;">911</span></div></div>
            <div id="modalTitle" class="modal-title">Welcome Back</div>
            <div id="modalSubtitle" class="modal-subtitle">Sign in to access expert picks</div>

            <div class="modal-tabs">
                <button class="modal-tab active" id="tabLoginBtn" onclick="switchTab('login')">Log In</button>
                <button class="modal-tab" id="tabRegisterBtn" onclick="switchTab('register')">Join Now</button>
            </div>

            <!-- Login Form -->
            <div id="loginTab" class="modal-tab-content active">
                <form id="loginForm">
                    <input type="email" class="modal-input" placeholder="Email address" name="email" required autocomplete="email">
                    <div style="position:relative;margin-bottom:12px;">
                        <input type="password" id="loginPassword" class="modal-input" placeholder="Password" name="password" required autocomplete="current-password" style="margin-bottom:0;padding-right:44px;">
                        <button type="button" onclick="togglePw('loginPassword',this)" tabindex="-1" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#6e6e6e;font-size:17px;line-height:1;padding:0;" title="Show/hide password">👁</button>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                        <div class="modal-remember">
                            <input type="checkbox" id="rememberMe" name="remember">
                            <label for="rememberMe">Remember me</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="modal-link" style="font-size:12.5px;">Forgot password?</a>
                    </div>
                    <button type="submit" class="modal-btn">Log In</button>
                    <div id="loginError" class="modal-error"></div>
                    <div class="modal-divider"><span>or</span></div>
                    <p style="text-align:center;font-size:13px;color:#6e6e6e;margin:0;">
                        Don't have an account?
                        <a href="#" class="modal-link" onclick="switchTab('register');return false;">Join Now</a>
                    </p>
                </form>
            </div>

            <!-- Register Form -->
            <div id="registerTab" class="modal-tab-content">
                {{-- Step 1: Disclaimer (shown first) --}}
                <div id="registerDisclaimer">
                    <div style="background:rgba(220,38,38,.06);border:1px solid rgba(220,38,38,.2);border-radius:10px;padding:16px 18px;margin-bottom:16px;font-size:12.5px;color:#9a9a9a;line-height:1.75;">
                        <strong style="color:#DC2626;display:block;font-size:13px;margin-bottom:8px;letter-spacing:.2px;">THIS IS NOT A GAMBLING SITE</strong>
                        Information contained within this website is for news and entertainment purposes only. Use of this information in violation of State, Federal, or Local laws is strictly prohibited. Past performance is not a guarantee of future results.<br><br>
                        Do you think you may have a gambling problem? If so, please contact a specialist. We are here for entertainment purposes, but your personal mental health and financial security are very important.<br><br>
                        <strong style="color:#FFFFFF;">Billing:</strong> Packages are <strong style="color:#FFFFFF;">one-time charges</strong> for the access period selected — there is no recurring or automatic billing, and your card will not be charged again after that period ends. Any credit card charges will appear as <strong style="color:#FFFFFF;">"Handicapper911"</strong> on your statement. For issues, call 610-870-4799 or use the ticket system.
                    </div>
                    {{-- Checkboxes --}}
                    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;">
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
                            <input type="checkbox" id="agreeTerms" style="width:16px;height:16px;accent-color:#DC2626;flex-shrink:0;margin-top:2px;">
                            <span style="font-size:13px;color:#9a9a9a;line-height:1.5;">I agree to the <a href="{{ route('terms') }}" target="_blank" style="color:#DC2626;text-decoration:underline;text-underline-offset:2px;">Terms of Service</a></span>
                        </label>
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;">
                            <input type="checkbox" id="agreePrivacy" style="width:16px;height:16px;accent-color:#DC2626;flex-shrink:0;margin-top:2px;">
                            <span style="font-size:13px;color:#9a9a9a;line-height:1.5;">I agree to the <a href="{{ route('privacy') }}" target="_blank" style="color:#DC2626;text-decoration:underline;text-underline-offset:2px;">Privacy Policy</a></span>
                        </label>
                    </div>
                    <div id="checkboxError" style="color:#ef4444;font-size:12px;margin-bottom:10px;display:none;">Please agree to both the Terms of Service and Privacy Policy to continue.</div>
                    <button type="button" onclick="checkAndContinue()" class="modal-btn">I Understand — Continue</button>
                    <div class="modal-divider"><span>or</span></div>
                    <p style="text-align:center;font-size:13px;color:#6e6e6e;margin:0;">
                        Already have an account?
                        <a href="#" class="modal-link" onclick="switchTab('login');return false;">Log In</a>
                    </p>
                </div>
                {{-- Step 2: Registration form (hidden until disclaimer accepted) --}}
                <div id="registerFormFields" style="display:none;">
                    <form id="registerForm">
                        <input type="text" class="modal-input" placeholder="Full Name" name="name" required autocomplete="name">
                        <input type="email" class="modal-input" placeholder="Email address" name="email" required autocomplete="email">
                        <input type="tel" class="modal-input" placeholder="Phone (optional)" name="phone">
                        <div style="position:relative;margin-bottom:12px;">
                            <input type="password" id="regPassword" class="modal-input" placeholder="Password" name="password" required autocomplete="new-password" style="margin-bottom:0;padding-right:44px;">
                            <button type="button" onclick="togglePw('regPassword',this)" tabindex="-1" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#6e6e6e;font-size:17px;line-height:1;padding:0;" title="Show/hide password">👁</button>
                        </div>
                        <div style="position:relative;margin-bottom:12px;">
                            <input type="password" id="regPasswordConfirm" class="modal-input" placeholder="Confirm Password" name="password_confirmation" required autocomplete="new-password" style="margin-bottom:0;padding-right:44px;">
                            <button type="button" onclick="togglePw('regPasswordConfirm',this)" tabindex="-1" style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#6e6e6e;font-size:17px;line-height:1;padding:0;" title="Show/hide password">👁</button>
                        </div>
                        <button type="submit" class="modal-btn">Create Account</button>
                        <div id="registerError" class="modal-error"></div>
                        <div class="modal-divider"><span>or</span></div>
                        <p style="text-align:center;font-size:13px;color:#6e6e6e;margin:0;">
                            Already have an account?
                            <a href="#" class="modal-link" onclick="switchTab('login');return false;">Log In</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>

        function resendVerification(email) {
            var btn = document.getElementById('resendVerifyBtn');
            if (btn) { btn.disabled = true; btn.textContent = 'Sending...'; }
            fetch('/email/verification-notification', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email: email })
            })
            .then(function(r){ return r.json(); })
            .then(function(){
                if (btn) { btn.textContent = '✓ Email Resent — Check Your Inbox'; btn.style.background = 'rgba(0,209,91,.1)'; btn.style.borderColor = 'rgba(0,209,91,.3)'; btn.style.color = '#00D15B'; }
            })
            .catch(function(){
                if (btn) { btn.disabled = false; btn.textContent = '↺ Resend Verification Email'; }
            });
        }

        // Logout using fresh CSRF token from meta tag (avoids 419 errors)
        function doLogout() {
            var token = document.querySelector('meta[name="csrf-token"]');
            if (!token) { document.location = '/'; return; }
            fetch('/logout', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token.content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            }).then(function() {
                window.location.href = '/';
            }).catch(function() {
                window.location.href = '/';
            });
        }

        // Nav toggle
        function toggleNav() {
            var nav = document.getElementById('mainNav');
            var btn = document.getElementById('hamburger');
            var overlay = document.getElementById('navOverlay');
            var isOpen = nav.classList.contains('open');
            if (isOpen) {
                nav.classList.remove('open');
                btn.classList.remove('open');
                overlay.classList.remove('open');
                document.body.style.overflow = '';
            } else {
                nav.classList.add('open');
                btn.classList.add('open');
                overlay.classList.add('open');
                document.body.style.overflow = 'hidden';
            }
        }
        function closeNav() {
            document.getElementById('mainNav').classList.remove('open');
            document.getElementById('hamburger').classList.remove('open');
            document.getElementById('navOverlay').classList.remove('open');
            document.body.style.overflow = '';
        }
        // Close nav on resize back to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) closeNav();
        });

        // Header: transparent → dark on scroll; hides announcement bar on scroll
        (function() {
            var hdr = document.querySelector('.header');
            var ann = document.getElementById('announcementBar');
            function onScroll() {
                var annH = ann && ann.style.display !== 'none' ? ann.offsetHeight : 0;
                if (window.scrollY > 40) {
                    hdr.classList.add('scrolled');
                    if (ann) { ann.style.transform = 'translateY(-100%)'; ann.style.transition = 'transform .3s'; }
                    hdr.style.top = '0';
                } else {
                    hdr.classList.remove('scrolled');
                    if (ann) { ann.style.transform = ''; }
                    hdr.style.top = (ann && ann.style.display !== 'none' ? ann.offsetHeight : 0) + 'px';
                }
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();

        // Modal functions
        function openModal(tab) {
            document.getElementById('authModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            switchTab(tab === 'join' ? 'register' : 'login');
        }
        
        function closeModal() {
            document.getElementById('authModal').classList.remove('active');
            document.body.style.overflow = '';
        }
        
        function togglePw(id, btn) {
            var el = document.getElementById(id);
            el.type = el.type === 'password' ? 'text' : 'password';
            btn.style.opacity = el.type === 'text' ? '1' : '0.5';
        }

        function showRegisterForm() {
            document.getElementById('registerDisclaimer').style.display = 'none';
            document.getElementById('registerFormFields').style.display = 'block';
        }

        function checkAndContinue() {
            var terms = document.getElementById('agreeTerms');
            var privacy = document.getElementById('agreePrivacy');
            var err = document.getElementById('checkboxError');
            if (!terms.checked || !privacy.checked) {
                err.style.display = 'block';
                return;
            }
            err.style.display = 'none';
            showRegisterForm();
        }

        function switchTab(tab) {
            document.querySelectorAll('.modal-tab').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.modal-tab-content').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.modal-error').forEach(e => e.style.display = 'none');
            // Reset register disclaimer on tab switch
            var disc = document.getElementById('registerDisclaimer');
            var fields = document.getElementById('registerFormFields');
            if (disc) disc.style.display = 'block';
            if (fields) fields.style.display = 'none';
            // Uncheck checkboxes
            var t = document.getElementById('agreeTerms'); if (t) t.checked = false;
            var p = document.getElementById('agreePrivacy'); if (p) p.checked = false;
            var e = document.getElementById('checkboxError'); if (e) e.style.display = 'none';

            if (tab === 'login') {
                document.getElementById('tabLoginBtn').classList.add('active');
                document.getElementById('loginTab').classList.add('active');
                document.getElementById('modalTitle').textContent = 'Welcome Back';
                document.getElementById('modalSubtitle').textContent = 'Sign in to access expert picks';
            } else {
                document.getElementById('tabRegisterBtn').classList.add('active');
                document.getElementById('registerTab').classList.add('active');
                document.getElementById('modalTitle').textContent = 'Create Account';
                document.getElementById('modalSubtitle').textContent = 'Join Handicapper911 and start winning';
            }
        }
        
        // Modal only closes via the X button — clicking outside does nothing
        
        // Handle login form
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            if (document.getElementById('rememberMe').checked) {
                formData.set('remember', '1');
            }
            const errorDiv = document.getElementById('loginError');
            
            fetch('/login', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect || '{{ route('dashboard') }}';
                } else if (data.verified === false) {
                    // Show email verification required message inside modal
                    document.querySelector('#loginTab .modal-body, #loginTab form')?.closest('form')?.parentElement
                    errorDiv.innerHTML = '📧 <strong>Email not verified.</strong> We just resent the link — check your inbox and spam folder, then try again.';
                    errorDiv.style.display = 'block';
                } else {
                    errorDiv.textContent = data.message || 'Login failed. Please check your credentials.';
                    errorDiv.style.display = 'block';
                }
            })
            .catch(error => {
                errorDiv.textContent = 'An error occurred. Please try again.';
                errorDiv.style.display = 'block';
            });
        });

        // Handle register form
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const errorDiv = document.getElementById('registerError');
            
            fetch('/register', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Store registered email for resend
                    var regEmail = formData.get('email');
                    document.getElementById('registerFormFields').innerHTML =
                        '<div style="text-align:center;padding:10px 0;">' +
                        '<div style="font-size:3rem;margin-bottom:14px;">📧</div>' +
                        '<h3 style="color:#fff;font-size:1.15rem;font-weight:700;margin-bottom:8px;">Check Your Email</h3>' +
                        '<p style="color:rgba(255,255,255,.5);font-size:13px;line-height:1.7;margin-bottom:6px;">' +
                        'We sent a verification link to<br><strong style="color:#DC2626;">' + regEmail + '</strong>' +
                        '</p>' +
                        '<p style="color:rgba(255,255,255,.4);font-size:12px;margin-bottom:18px;">Click the link in that email to activate your account and start your <strong style="color:#fff;">7-day free trial</strong>.</p>' +
                        '<div style="background:rgba(220,38,38,.06);border:1px solid rgba(220,38,38,.15);border-radius:10px;padding:14px;margin-bottom:16px;font-size:12px;color:rgba(255,255,255,.4);text-align:left;">' +
                        '<strong style="color:#DC2626;display:block;margin-bottom:4px;">📬 Didn\'t receive it?</strong>' +
                        'Check your <strong style="color:#fff;">spam or junk folder</strong> first. If it\'s not there, click the button below to resend.' +
                        '</div>' +
                        '<button id="resendVerifyBtn" onclick="resendVerification(\'' + regEmail + '\')" ' +
                        'style="width:100%;padding:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.15);color:#fff;border-radius:50px;font-size:13px;font-weight:600;cursor:pointer;font-family:\'Inter\',sans-serif;margin-bottom:10px;">'+
                        '↺ &nbsp;Resend Verification Email' +
                        '</button>' +
                        '<p style="font-size:11px;color:rgba(255,255,255,.2);">Already verified? <a href="/" onclick="openModal();switchTab(\'login\');return false;" style="color:rgba(255,255,255,.4);">Log in here →</a></p>' +
                        '</div>';
                    document.getElementById('registerDisclaimer').style.display = 'none';
                } else {
                    errorDiv.textContent = data.message || 'Registration failed. Please try again.';
                    errorDiv.style.display = 'block';
                }
            })
            .catch(error => {
                errorDiv.textContent = 'An error occurred. Please try again.';
                errorDiv.style.display = 'block';
            });
        });
        
    </script>
    @stack('scripts')


    {{-- ═══ H911 AI CHAT WIDGET ═══ --}}
    <style>
        #chatBtn {
            position:fixed; bottom:24px; right:24px; z-index:9000;
            width:52px; height:52px; border-radius:14px;
            background:#FB0208;
            border:none; cursor:pointer;
            box-shadow:0 6px 24px rgba(251,2,8,.35);
            display:flex; align-items:center; justify-content:center;
            transition:transform .2s, box-shadow .2s, border-radius .2s;
        }
        #chatBtn:hover { transform:translateY(-3px); box-shadow:0 10px 32px rgba(251,2,8,.5); border-radius:18px; }
        #chatBadge {
            position:absolute; top:-5px; right:-5px;
            width:18px; height:18px; border-radius:50%;
            background:#fff; color:#FB0208; font-size:10px; font-weight:800;
            display:flex; align-items:center; justify-content:center;
            border:2px solid #FB0208;
        }
        #chatPanel {
            position:fixed; bottom:88px; right:24px; z-index:8999;
            width:336px; max-height:520px;
            background:#0d0d0d; border:1px solid rgba(255,255,255,.08);
            border-radius:14px; overflow:hidden;
            box-shadow:0 24px 64px rgba(0,0,0,.85);
            display:none; flex-direction:column;
            animation:chatSlideIn .2s ease;
        }
        #chatPanel.open { display:flex; }
        @keyframes chatSlideIn { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:none} }
        #chatHeader {
            background:#8B0000;
            padding:13px 14px; display:flex; align-items:center; gap:10px; flex-shrink:0;
        }
        #chatAvatar {
            width:36px; height:36px; border-radius:8px;
            background:rgba(255,255,255,.12); overflow:hidden; border:1px solid rgba(255,255,255,.18);
            display:flex; align-items:center; justify-content:center; flex-shrink:0;
        }
        #chatMessages {
            flex:1; overflow-y:auto; padding:16px; display:flex; flex-direction:column; gap:10px;
            scroll-behavior:smooth;
        }
        #chatMessages::-webkit-scrollbar { width:4px; }
        #chatMessages::-webkit-scrollbar-track { background:transparent; }
        #chatMessages::-webkit-scrollbar-thumb { background:#222222; border-radius:4px; }
        .chat-msg { display:flex; gap:8px; align-items:flex-end; }
        .chat-msg.user { flex-direction:row-reverse; }
        .chat-bubble {
            max-width:80%; min-width:60px; padding:10px 14px; border-radius:14px;
            font-size:13px; line-height:1.55; overflow-wrap:break-word; word-break:normal;
            white-space:pre-wrap;
        }
        .chat-bubble.bot {
            background:#181818; color:#b0b0b0; border:1px solid rgba(255,255,255,.07);
            border-bottom-left-radius:3px;
        }
        .chat-bubble.user {
            background:#FB0208;
            color:#fff; font-weight:600; border-bottom-right-radius:3px;
        }
        .chat-time { font-size:10px; color:#4a4a4a; margin-top:2px; text-align:center; }
        #chatTyping { display:none; align-items:center; gap:6px; padding:0 4px; }
        #chatTyping span { width:6px; height:6px; border-radius:50%; background:#DC2626; opacity:.4; animation:typingDot 1.2s infinite; }
        #chatTyping span:nth-child(2) { animation-delay:.2s; }
        #chatTyping span:nth-child(3) { animation-delay:.4s; }
        @keyframes typingDot { 0%,80%,100%{opacity:.4;transform:scale(1)} 40%{opacity:1;transform:scale(1.2)} }
        #chatInputArea {
            border-top:1px solid rgba(255,255,255,.06);
            padding:10px 12px; display:flex; gap:8px; align-items:center; flex-shrink:0;
            background:#0d0d0d;
        }
        #chatInput {
            flex:1; background:#161616; border:1px solid rgba(255,255,255,.08);
            border-radius:8px; padding:9px 14px; color:#FFFFFF; font-size:13px;
            font-family:'Archivo',sans-serif; outline:none; transition:border-color .2s;
        }
        #chatInput::placeholder { color:#3a3a3a; }
        #chatInput:focus { border-color:rgba(251,2,8,.35); }
        #chatSend {
            width:36px; height:36px; border-radius:50%; border:none; cursor:pointer;
            background:linear-gradient(135deg,#DC2626,#b91c1c); display:flex;
            align-items:center; justify-content:center; flex-shrink:0;
            transition:transform .15s, opacity .15s;
        }
        #chatSend:hover { transform:scale(1.08); }
        #chatSend:disabled { opacity:.4; cursor:default; transform:none; }
    </style>

    {{-- Chat Button --}}
    <button id="chatBtn" onclick="toggleChat()" aria-label="Open Support Chat">
        <span id="chatBadge">1</span>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
        </svg>
    </button>

    {{-- Chat Panel --}}
    <div id="chatPanel">
        <div id="chatHeader">
            <div id="chatAvatar">
                <img src="{{ asset('images/chat-bot.png') }}" alt="H911 Support" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
            </div>
            <div style="flex:1;">
                <div style="font-size:13px;font-weight:700;color:#fff;font-family:'Archivo',sans-serif;letter-spacing:.2px;">H911 Support</div>
                <div style="font-size:10px;color:rgba(255,255,255,.7);display:flex;align-items:center;gap:4px;margin-top:1px;">
                    <span style="width:5px;height:5px;border-radius:50%;background:#fff;opacity:.8;display:inline-block;"></span> Online now
                </div>
            </div>
            <button onclick="toggleChat()" style="background:rgba(0,0,0,.2);border:none;cursor:pointer;width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.7);font-size:15px;transition:background .15s;margin-left:auto;" onmouseover="this.style.background='rgba(0,0,0,.35)'" onmouseout="this.style.background='rgba(0,0,0,.2)'">&times;</button>
        </div>

        <div id="chatMessages">
            <div class="chat-msg">
                <img src="{{ asset('images/chat-bot.png') }}" alt="" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                <div>
                    <div class="chat-bubble bot">👋 Hey! I'm the H911 Support assistant. Ask me anything about picks, packages, how the site works, or your account. Happy to help!</div>
                    <div class="chat-time">Just now</div>
                </div>
            </div>
            <div id="chatTyping" class="chat-msg">
                <img src="{{ asset('images/H logo.png') }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;background:#1a0000;padding:3px;">
                <div class="chat-bubble bot" style="padding:12px 16px;">
                    <span></span><span></span><span></span>
                </div>
            </div>
        </div>

        <div id="chatInputArea">
            <input id="chatInput" type="text" placeholder="Ask about picks, packages, your account..." maxlength="400" onkeydown="if(event.key==='Enter')sendChat()">
            <button id="chatSend" onclick="sendChat()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0a0a0a" stroke-width="2.5" stroke-linecap="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>

    <script>
    var chatOpen = false;
    var chatHistory = [];
    var botAvatarHtml = '<img src="{{ asset("images/chat-bot.png") }}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;">';

    function toggleChat() {
        chatOpen = !chatOpen;
        document.getElementById('chatPanel').classList.toggle('open', chatOpen);
        document.getElementById('chatBadge').style.display = chatOpen ? 'none' : 'flex';
        sessionStorage.setItem('chatOpen', chatOpen ? '1' : '0');
        if (chatOpen) { scrollChat(); document.getElementById('chatInput').focus(); }
    }

    // Save chat to sessionStorage
    function saveChat() {
        sessionStorage.setItem('chatHistory', JSON.stringify(chatHistory));
    }

    // Restore chat from sessionStorage on page load
    function restoreChat() {
        try {
            var saved = JSON.parse(sessionStorage.getItem('chatHistory') || '[]');
            if (saved.length > 0) {
                // Clear the default welcome message first
                var msgs = document.getElementById('chatMessages');
                var typing = document.getElementById('chatTyping');
                // Remove all children except typing indicator
                while (msgs.firstChild && msgs.firstChild !== typing) {
                    msgs.removeChild(msgs.firstChild);
                }
                saved.forEach(function(m) {
                    appendMsg(m.role === 'user' ? 'user' : 'bot', m.content, m.time);
                    if (m.role === 'user') {
                        chatHistory.push({role:'user', content:m.content});
                    } else {
                        chatHistory.push({role:'assistant', content:m.content});
                    }
                });
            }
        } catch(e) {}

        // Restore open state
        if (sessionStorage.getItem('chatOpen') === '1') {
            chatOpen = true;
            document.getElementById('chatPanel').classList.add('open');
            document.getElementById('chatBadge').style.display = 'none';
            scrollChat();
        }
    }

    document.addEventListener('DOMContentLoaded', restoreChat);

    function sendChat() {
        var input = document.getElementById('chatInput');
        var msg = input.value.trim();
        if (!msg) return;

        input.value = '';
        document.getElementById('chatSend').disabled = true;

        var now = new Date();
        var msgTime = now.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});
        appendMsg('user', msg);
        chatHistory.push({role:'user', content:msg});
        // Save to sessionStorage with timestamp for restore
        var stored = JSON.parse(sessionStorage.getItem('chatHistory') || '[]');
        stored.push({role:'user', content:msg, time:msgTime});
        sessionStorage.setItem('chatHistory', JSON.stringify(stored));

        // Show typing indicator
        var typing = document.getElementById('chatTyping');
        typing.style.display = 'flex';
        scrollChat();

        fetch('{{ route("chat") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ message: msg, history: chatHistory.slice(-8) })
        })
        .then(r => r.json())
        .then(data => {
            typing.style.display = 'none';
            var reply = data.reply || 'Sorry, I had trouble with that. Please try again!';
            var repTime = new Date().toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});
            appendMsg('bot', reply);
            chatHistory.push({role:'assistant', content:reply});
            var stored2 = JSON.parse(sessionStorage.getItem('chatHistory') || '[]');
            stored2.push({role:'assistant', content:reply, time:repTime});
            sessionStorage.setItem('chatHistory', JSON.stringify(stored2));
        })
        .catch(() => {
            typing.style.display = 'none';
            appendMsg('bot', 'Having a brief connection issue. Please try again in a moment!');
        })
        .finally(() => {
            document.getElementById('chatSend').disabled = false;
            document.getElementById('chatInput').focus();
        });
    }

    function appendMsg(role, text, savedTime) {
        var msgs = document.getElementById('chatMessages');
        var typing = document.getElementById('chatTyping');

        var div = document.createElement('div');
        div.className = 'chat-msg ' + (role === 'user' ? 'user' : '');

        var now = new Date();
        var time = savedTime || now.toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});

        if (role === 'bot') {
            div.innerHTML = botAvatarHtml + '<div><div class="chat-bubble bot">' + escHtml(text) + '</div><div class="chat-time">' + time + '</div></div>';
        } else {
            div.innerHTML = '<div><div class="chat-bubble user">' + escHtml(text) + '</div><div class="chat-time" style="text-align:right;">' + time + '</div></div>';
        }

        msgs.insertBefore(div, typing);
        scrollChat();
    }

    function scrollChat() {
        var msgs = document.getElementById('chatMessages');
        msgs.scrollTop = msgs.scrollHeight;
    }

    function escHtml(t) {
        return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\n/g,'<br>');
    }
    </script>
</body>
</html>


