<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CourierMS — Fast & Reliable Delivery</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #0f0e0d;
            --bg-2:         #161513;
            --bg-3:         #1c1b19;
            --border:       rgba(255,255,255,0.07);
            --border-hover: rgba(255,255,255,0.14);
            --text:         #f0efe9;
            --text-2:       #c8c7c2;
            --text-3:       #888784;
            --accent:       #e8e4d9;
            --gold:         #d4a853;
            --gold-dim:     rgba(212,168,83,0.15);
            --font:         'Geist', system-ui, sans-serif;
            --font-mono:    'Geist Mono', monospace;
            --radius:       12px;
            --radius-lg:    20px;
            --nav-h:        64px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ── NAV ── */
        .nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            height: var(--nav-h);
            display: flex; align-items: center;
            padding: 0 2.5rem;
            background: rgba(15,14,13,0.88);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }

        .nav-logo {
            display: flex; align-items: center; gap: 0.6rem;
            text-decoration: none; margin-right: auto;
        }

        .nav-logo__icon {
            width: 34px; height: 34px; background: var(--bg-3);
            border: 1px solid var(--border-hover); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }

        .nav-logo__icon svg {
            width: 16px; height: 16px; stroke: var(--gold); fill: none;
            stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
        }

        .nav-logo__name { font-size: 1rem; font-weight: 600; color: var(--text); letter-spacing: -0.02em; }
        .nav-logo__name span { color: var(--text-3); font-weight: 400; }

        .nav-links {
            display: flex; align-items: center; gap: 0.25rem;
            list-style: none; margin-right: 1.5rem;
        }

        .nav-links a {
            font-size: 0.83rem; font-weight: 500; color: var(--text-3);
            text-decoration: none; padding: 0.4rem 0.8rem; border-radius: 8px;
            transition: color 0.15s, background 0.15s;
        }

        .nav-links a:hover { color: var(--text); background: rgba(255,255,255,0.06); }

        .nav-actions { display: flex; align-items: center; gap: 0.5rem; }

        .btn-ghost {
            font-size: 0.83rem; font-weight: 500; font-family: var(--font);
            color: var(--text-2); background: transparent;
            border: 1px solid var(--border-hover); padding: 0.45rem 1rem;
            border-radius: 8px; cursor: pointer; text-decoration: none; transition: all 0.15s;
        }

        .btn-ghost:hover { color: var(--text); border-color: rgba(255,255,255,0.25); background: rgba(255,255,255,0.05); }

        .btn-primary {
            font-size: 0.83rem; font-weight: 500; font-family: var(--font);
            color: #0f0e0d; background: var(--accent); border: none;
            padding: 0.45rem 1.1rem; border-radius: 8px; cursor: pointer;
            text-decoration: none; transition: all 0.15s;
        }

        .btn-primary:hover { background: #fff; transform: translateY(-1px); }

        /* Mobile nav hamburger */
        .nav-hamburger {
            display: none; flex-direction: column; gap: 5px;
            background: none; border: none; cursor: pointer; padding: 4px;
            margin-left: 0.75rem;
        }

        .nav-hamburger span {
            display: block; width: 22px; height: 1.5px;
            background: var(--text-2); border-radius: 2px; transition: all 0.25s;
        }

        /* ── HERO ── */
        .hero { position: relative; min-height: 100vh; display: flex; align-items: center; overflow: hidden; }

        .hero-bg {
            position: absolute; inset: 0;
            background-image: url('{{ asset('images/hero-bg.jpg') }}');
            background-size: cover; background-position: center;
            filter: brightness(0.32) saturate(0.6);
            transform: scale(1.05);
            animation: heroZoom 14s ease-in-out infinite alternate;
        }

        @keyframes heroZoom {
            from { transform: scale(1.05); }
            to   { transform: scale(1.12); }
        }

        .hero-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(15,14,13,0.95) 0%, rgba(15,14,13,0.55) 50%, rgba(15,14,13,0.88) 100%);
        }

        .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse 80% 60% at 30% 50%, black 40%, transparent 100%);
        }

        .hero-content {
            position: relative; z-index: 2;
            max-width: 1200px; margin: 0 auto; width: 100%;
            padding: calc(var(--nav-h) + 5rem) 2.5rem 6rem;
            display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
        }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            font-size: 0.72rem; font-weight: 500; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--gold); background: var(--gold-dim);
            border: 1px solid rgba(212,168,83,0.25); padding: 0.35rem 0.9rem;
            border-radius: 999px; margin-bottom: 1.75rem;
            animation: fadeUp 0.6s ease both;
        }

        .hero-badge::before {
            content: ''; width: 5px; height: 5px; border-radius: 50%;
            background: var(--gold); animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .hero h1 {
            font-size: clamp(2.4rem, 5vw, 4.2rem);
            font-weight: 600; letter-spacing: -0.04em; line-height: 1.06;
            color: var(--text); margin-bottom: 1.4rem;
            animation: fadeUp 0.6s ease 0.1s both;
        }

        .hero h1 em { font-style: normal; color: var(--gold); }

        .hero p {
            font-size: 1rem; color: var(--text-3); line-height: 1.75;
            margin-bottom: 2.25rem; animation: fadeUp 0.6s ease 0.2s both;
        }

        .hero-actions {
            display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;
            animation: fadeUp 0.6s ease 0.3s both;
        }

        .btn-hero {
            font-size: 0.9rem; font-weight: 500; font-family: var(--font);
            color: #0f0e0d; background: var(--accent); border: none;
            padding: 0.8rem 1.75rem; border-radius: 10px; cursor: pointer;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;
            transition: all 0.2s;
        }

        .btn-hero:hover { background: #fff; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.5); }

        .btn-hero-ghost {
            font-size: 0.9rem; font-weight: 500; font-family: var(--font);
            color: var(--text-2); background: transparent;
            border: 1px solid var(--border-hover); padding: 0.8rem 1.75rem;
            border-radius: 10px; cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.5rem; transition: all 0.2s;
        }

        .btn-hero-ghost:hover { color: var(--text); border-color: rgba(255,255,255,0.3); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

        .btn-hero svg, .btn-hero-ghost svg {
            width: 15px; height: 15px; stroke: currentColor; fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        /* Hero cards */
        .hero-right {
            display: flex; flex-direction: column; gap: 1rem;
            animation: fadeUp 0.6s ease 0.35s both;
        }

        .hero-card {
            background: rgba(22,21,19,0.88); backdrop-filter: blur(12px);
            border: 1px solid var(--border-hover); border-radius: var(--radius-lg);
            padding: 1.25rem 1.4rem; transition: border-color 0.2s, transform 0.2s;
        }

        .hero-card:hover { border-color: rgba(212,168,83,0.25); transform: translateY(-2px); }

        .hero-card__label {
            font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em;
            text-transform: uppercase; color: var(--text-3); margin-bottom: 0.65rem;
        }

        .hero-card__row { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; }

        .hero-card__title { font-size: 0.82rem; font-weight: 600; color: var(--text); font-family: var(--font-mono); }
        .hero-card__sub { font-size: 0.74rem; color: var(--text-3); margin-top: 0.15rem; }

        .status-pill {
            font-size: 0.65rem; font-weight: 600; letter-spacing: 0.04em;
            padding: 0.25rem 0.65rem; border-radius: 999px; white-space: nowrap; flex-shrink: 0;
        }

        .status-delivered { background: #edfaf3; color: #166534; }
        .status-transit   { background: #fef9ec; color: #b45309; }
        .status-booked    { background: #eff6ff; color: #1d4ed8; }

        .hero-card__progress {
            margin-top: 0.85rem; height: 3px;
            background: rgba(255,255,255,0.07); border-radius: 2px; overflow: hidden;
        }

        .hero-card__progress-fill { height: 100%; border-radius: 2px; background: var(--gold); }

        .hero-card__steps { display: flex; justify-content: space-between; margin-top: 0.45rem; }
        .hero-card__step { font-size: 0.58rem; color: var(--text-3); font-family: var(--font-mono); }
        .hero-card__step.done { color: var(--gold); }

        /* ── STATS ── */
        .stats-strip {
            display: flex; border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border); background: var(--bg-2);
        }

        .stat-item {
            flex: 1; text-align: center; padding: 2rem 1rem;
            border-right: 1px solid var(--border); transition: background 0.2s;
        }

        .stat-item:last-child { border-right: none; }
        .stat-item:hover { background: var(--bg-3); }

        .stat-item__num {
            font-size: 2.2rem; font-weight: 600; letter-spacing: -0.04em;
            color: var(--text); font-family: var(--font-mono);
        }

        .stat-item__num span { color: var(--gold); }
        .stat-item__label { font-size: 0.75rem; color: var(--text-3); margin-top: 0.3rem; letter-spacing: 0.04em; text-transform: uppercase; }

        /* ── SECTIONS ── */
        .section { max-width: 1200px; margin: 0 auto; padding: 6rem 2.5rem; }

        .section-tag {
            display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.7rem; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--gold); margin-bottom: 1rem;
        }

        .section-tag::before { content: ''; width: 20px; height: 1px; background: var(--gold); }

        .section h2 {
            font-size: clamp(1.8rem, 4vw, 3rem); font-weight: 600;
            letter-spacing: -0.035em; color: var(--text); line-height: 1.1; margin-bottom: 1rem;
        }

        .section h2 em { font-style: normal; color: var(--text-3); }
        .section-sub { font-size: 1rem; color: var(--text-3); line-height: 1.7; max-width: 520px; margin-bottom: 3.5rem; }

        /* ── FEATURES ── */
        .features-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 1px; background: var(--border);
            border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden;
        }

        .feature-card {
            background: var(--bg-2); padding: 1.75rem;
            transition: background 0.2s; position: relative; overflow: hidden;
        }

        .feature-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold-dim), transparent);
            opacity: 0; transition: opacity 0.3s;
        }

        .feature-card:hover { background: var(--bg-3); }
        .feature-card:hover::before { opacity: 1; }

        .feature-icon {
            width: 40px; height: 40px; background: var(--bg-3);
            border: 1px solid var(--border-hover); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.1rem; transition: border-color 0.2s;
        }

        .feature-card:hover .feature-icon { border-color: rgba(212,168,83,0.3); }

        .feature-icon svg {
            width: 17px; height: 17px; stroke: var(--gold); fill: none;
            stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round;
        }

        .feature-card h3 { font-size: 0.92rem; font-weight: 600; color: var(--text); margin-bottom: 0.45rem; }
        .feature-card p { font-size: 0.83rem; color: var(--text-3); line-height: 1.65; }

        /* ── ABOUT SPLIT ── */
        .about-split { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }

        .about-img-wrap {
            position: relative; border-radius: var(--radius-lg); overflow: hidden; aspect-ratio: 4/3;
        }

        .about-img-wrap img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.72) saturate(0.65); transition: transform 0.6s ease, filter 0.4s;
        }

        .about-img-wrap:hover img { transform: scale(1.04); filter: brightness(0.85) saturate(0.8); }

        .about-img-wrap::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(212,168,83,0.07) 0%, transparent 60%);
            pointer-events: none;
        }

        .about-img-stat {
            position: absolute; bottom: 1.1rem; left: 1.1rem;
            background: rgba(15,14,13,0.92); backdrop-filter: blur(12px);
            border: 1px solid var(--border-hover); border-radius: var(--radius);
            padding: 0.8rem 1rem; display: flex; align-items: center; gap: 0.7rem;
        }

        .about-img-stat__icon {
            width: 30px; height: 30px; background: var(--gold-dim);
            border: 1px solid rgba(212,168,83,0.25); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }

        .about-img-stat__icon svg {
            width: 13px; height: 13px; stroke: var(--gold); fill: none;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        .about-img-stat__num { font-size: 1rem; font-weight: 600; color: var(--text); font-family: var(--font-mono); line-height: 1; }
        .about-img-stat__label { font-size: 0.65rem; color: var(--text-3); margin-top: 0.15rem; }

        .about-content p { font-size: 0.93rem; color: var(--text-3); line-height: 1.75; margin-bottom: 1.2rem; }

        .about-steps { margin-top: 1.75rem; }

        .about-step {
            display: flex; align-items: flex-start; gap: 0.9rem;
            padding: 0.85rem 0; border-bottom: 1px solid var(--border);
        }

        .about-step:last-child { border-bottom: none; }

        .about-step__num {
            width: 26px; height: 26px; border-radius: 50%; background: var(--gold-dim);
            border: 1px solid rgba(212,168,83,0.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.66rem; font-weight: 600; color: var(--gold);
            font-family: var(--font-mono); flex-shrink: 0; margin-top: 1px;
        }

        .about-step__title { font-size: 0.87rem; font-weight: 600; color: var(--text); margin-bottom: 0.18rem; }
        .about-step__desc { font-size: 0.79rem; color: var(--text-3); line-height: 1.55; }

        .about-pills { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1.75rem; }

        .pill {
            font-size: 0.74rem; font-weight: 500; color: var(--text-2);
            background: var(--bg-3); border: 1px solid var(--border-hover);
            padding: 0.32rem 0.82rem; border-radius: 999px; transition: all 0.15s;
        }

        .pill:hover { border-color: rgba(212,168,83,0.3); color: var(--gold); }

        /* ── TRACK CTA ── */
        .track-cta { background: var(--bg-2); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }

        .track-cta__inner {
            max-width: 1200px; margin: 0 auto; padding: 4rem 2.5rem;
            display: flex; align-items: center; justify-content: space-between; gap: 2rem; flex-wrap: wrap;
        }

        .track-cta h2 { font-size: 1.55rem; font-weight: 600; letter-spacing: -0.03em; color: var(--text); }
        .track-cta p { font-size: 0.88rem; color: var(--text-3); margin-top: 0.4rem; }

        .track-form { display: flex; gap: 0.5rem; flex-wrap: wrap; }

        .track-input {
            font-family: var(--font-mono); font-size: 0.85rem; color: var(--text);
            background: var(--bg-3); border: 1px solid var(--border-hover);
            padding: 0.7rem 1.1rem; border-radius: 10px; outline: none;
            min-width: 240px; transition: border-color 0.15s;
        }

        .track-input:focus { border-color: rgba(212,168,83,0.4); }
        .track-input::placeholder { color: var(--text-3); }

        .track-btn {
            font-family: var(--font); font-size: 0.85rem; font-weight: 500;
            color: #0f0e0d; background: var(--accent); border: none;
            padding: 0.7rem 1.4rem; border-radius: 10px; cursor: pointer; transition: all 0.15s;
        }

        .track-btn:hover { background: #fff; transform: translateY(-1px); }

        /* ── FAQ SPLIT ── */
        .faq-split { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: start; }

        .faq-img-wrap {
            position: relative; border-radius: var(--radius-lg); overflow: hidden; aspect-ratio: 3/4;
        }

        .faq-img-wrap img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.62) saturate(0.6); transition: transform 0.6s ease;
        }

        .faq-img-wrap:hover img { transform: scale(1.04); }

        .faq-img-wrap::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(180deg, transparent 50%, rgba(15,14,13,0.7) 100%);
            pointer-events: none;
        }

        .faq-item { border-bottom: 1px solid var(--border); overflow: hidden; }
        .faq-item:first-child { border-top: 1px solid var(--border); }

        .faq-trigger {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            gap: 1rem; padding: 1.3rem 0; background: none; border: none; cursor: pointer;
            font-family: var(--font); font-size: 0.9rem; font-weight: 500;
            color: var(--text); text-align: left; transition: color 0.15s;
        }

        .faq-trigger:hover { color: var(--gold); }

        .faq-icon {
            width: 22px; height: 22px; flex-shrink: 0;
            border: 1px solid var(--border-hover); border-radius: 50%;
            display: flex; align-items: center; justify-content: center; transition: all 0.25s;
        }

        .faq-icon svg {
            width: 10px; height: 10px; stroke: var(--text-3); fill: none;
            stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; transition: transform 0.25s;
        }

        .faq-item.open .faq-icon { background: var(--gold-dim); border-color: rgba(212,168,83,0.3); }
        .faq-item.open .faq-icon svg { stroke: var(--gold); transform: rotate(45deg); }

        .faq-body { max-height: 0; overflow: hidden; transition: max-height 0.35s ease; }
        .faq-body p { font-size: 0.875rem; color: var(--text-3); line-height: 1.75; padding-bottom: 1.3rem; }
        .faq-item.open .faq-body { max-height: 300px; }

        /* ── FOOTER ── */
        .footer { background: var(--bg-2); border-top: 1px solid var(--border); }

        .footer__inner {
            max-width: 1200px; margin: 0 auto; padding: 3.5rem 2.5rem 2rem;
            display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 3rem;
        }

        .footer-brand p { font-size: 0.83rem; color: var(--text-3); line-height: 1.7; margin-top: 0.75rem; max-width: 280px; }

        .footer-col h4 { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-3); margin-bottom: 1rem; }
        .footer-col a { display: block; font-size: 0.845rem; color: var(--text-3); text-decoration: none; margin-bottom: 0.6rem; transition: color 0.15s; }
        .footer-col a:hover { color: var(--text); }

        .footer__bottom {
            max-width: 1200px; margin: 0 auto; padding: 1.5rem 2.5rem;
            border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;
        }

        .footer__bottom p { font-size: 0.775rem; color: var(--text-3); font-family: var(--font-mono); }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.65s ease, transform 0.65s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.12s; }
        .reveal-delay-2 { transition-delay: 0.22s; }

        /* ── HAMBURGER ── */
.nav-hamburger {
    display: none; flex-direction: column; justify-content: center;
    gap: 5px; width: 36px; height: 36px;
    background: transparent; border: 1px solid var(--border-hover);
    border-radius: 8px; cursor: pointer; padding: 6px; margin-left: 0.75rem;
    flex-shrink: 0;
}

.nav-hamburger span {
    display: block; width: 100%; height: 1.5px;
    background: var(--text-2); border-radius: 2px; transition: all 0.25s ease;
}

.nav-hamburger.is-open span:nth-child(1) { transform: translateY(6.5px) rotate(45deg); }
.nav-hamburger.is-open span:nth-child(2) { opacity: 0; }
.nav-hamburger.is-open span:nth-child(3) { transform: translateY(-6.5px) rotate(-45deg); }

/* ── MOBILE DRAWER (compact dropdown) ── */
.nav-drawer {
    display: none; flex-direction: column;
    position: fixed; top: calc(var(--nav-h) + 8px); right: 1.25rem; left: auto;
    width: 220px;
    background: rgba(22,21,19,0.98); backdrop-filter: blur(20px);
    border: 1px solid var(--border-hover); border-radius: var(--radius);
    padding: 0.5rem; z-index: 99;
    box-shadow: 0 8px 32px rgba(0,0,0,0.5);
    animation: drawerIn 0.18s ease both;
}

.nav-drawer.is-open { display: flex; }

@keyframes drawerIn {
    from { opacity: 0; transform: translateY(-6px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

.drawer-link {
    font-size: 0.875rem; font-weight: 500; color: var(--text-2);
    text-decoration: none; padding: 0.6rem 0.75rem;
    border-bottom: none; border-radius: 8px;
    transition: color 0.15s, background 0.15s;
}

.drawer-link:hover { color: var(--text); background: rgba(255,255,255,0.07); }

.drawer-divider { height: 1px; background: var(--border); margin: 0.35rem 0; }

.drawer-btn-ghost {
    font-size: 0.85rem; font-weight: 500; font-family: var(--font);
    color: var(--text-2); text-decoration: none; text-align: center;
    padding: 0.6rem 0.75rem; border-radius: 8px;
    border: 1px solid var(--border-hover); margin-bottom: 0.35rem;
    transition: all 0.15s;
}

.drawer-btn-ghost:hover { color: var(--text); border-color: rgba(255,255,255,0.25); background: rgba(255,255,255,0.05); }

.drawer-btn-primary {
    font-size: 0.85rem; font-weight: 500; font-family: var(--font);
    color: #0f0e0d; background: var(--accent); text-decoration: none;
    text-align: center; padding: 0.6rem 0.75rem; border-radius: 8px;
    transition: all 0.15s;
}

.drawer-btn-primary:hover { background: #fff; }


        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .nav-links { display: none; }
    .nav-actions { display: none; }
    .nav-hamburger { display: flex; }
        }

        /* Tablet */
  @media (max-width: 900px) {
            .hero-content { grid-template-columns: 1fr; gap: 2.5rem; }
            .hero-right { display: flex; flex-direction: column; gap: 0.85rem; }
            .about-split { grid-template-columns: 1fr; gap: 2.5rem; }
            .faq-split { grid-template-columns: 1fr; gap: 2.5rem; }
            .faq-img-wrap { display: block; aspect-ratio: 16/7; order: -1; }
            .footer__inner { grid-template-columns: 1fr 1fr; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
        }

        /* Mobile */
        @media (max-width: 640px) {
            .nav { padding: 0 1.25rem; }

            .hero-content { padding: calc(var(--nav-h) + 2.5rem) 1.5rem 3.5rem; gap: 2rem; }
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 0.9rem; }

            /* Stack hero cards vertically and show all on mobile */
            .hero-right { gap: 0.75rem; }
            .hero-card { padding: 1rem 1.15rem; }
            .hero-card__title { font-size: 0.75rem; }

            .stats-strip { flex-direction: column; }
            .stat-item { border-right: none; border-bottom: 1px solid var(--border); padding: 1.5rem 1rem; }
            .stat-item:last-child { border-bottom: none; }

            .section { padding: 3.5rem 1.25rem; }

            .faq-img-wrap { aspect-ratio: 16/8; }

            .track-cta__inner { flex-direction: column; align-items: flex-start; padding: 2.5rem 1.25rem; }
            .track-input { min-width: 100%; }
            .track-form { width: 100%; flex-direction: column; }
            .track-btn { width: 100%; text-align: center; padding: 0.85rem; }

            .footer__inner { grid-template-columns: 1fr; gap: 2rem; padding: 2.5rem 1.25rem 1.5rem; }
            .footer__bottom { padding: 1.25rem; flex-direction: column; align-items: flex-start; }

            .hero-actions { flex-direction: column; align-items: stretch; }
            .btn-hero, .btn-hero-ghost { text-align: center; justify-content: center; }
        }

        @media (max-width: 400px) {
            .hero h1 { font-size: 1.9rem; }
            .hero-card__step { font-size: 0.52rem; }
        }
        /* ── FOOTER SOCIAL ── */
.footer-social {
    display: flex; align-items: center; gap: 0.5rem; margin-top: 1.1rem;
}

.social-link {
    width: 34px; height: 34px;
    display: flex; align-items: center; justify-content: center;
    background: var(--bg-3); border: 1px solid var(--border-hover);
    border-radius: 8px; color: var(--text-3);
    text-decoration: none; transition: all 0.15s;
    flex-shrink: 0;
}

.social-link svg { width: 15px; height: 15px; }

.social-link:hover {
    color: var(--text); border-color: rgba(255,255,255,0.25);
    background: rgba(255,255,255,0.07); transform: translateY(-2px);
}

.social-link--wa:hover {
    color: #25d366; border-color: rgba(37,211,102,0.35);
    background: rgba(37,211,102,0.08);
}

.footer-bottom-social {
    display: flex; align-items: center; gap: 0.4rem;
}
    </style>
</head>
<body>

   {{-- ── NAVBAR ── --}}
<nav class="nav">
    <a href="#" class="nav-logo">
        <div class="nav-logo__icon">
            <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <span class="nav-logo__name">CourierMS <span>/ Delivery</span></span>
    </a>

    <ul class="nav-links">
        <li><a href="#features">Features</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#faq">FAQ</a></li>
    </ul>

    <div class="nav-actions">
        <a href="{{ route('login') }}" class="btn-ghost">Sign In</a>
        <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
    </div>

    <button class="nav-hamburger" id="nav-hamburger" aria-label="Toggle menu">
        <span></span><span></span><span></span>
    </button>
</nav>

{{-- ── MOBILE DRAWER ── --}}
<div class="nav-drawer" id="nav-drawer">
    <a href="#features" class="drawer-link" onclick="closeDrawer()">Features</a>
    <a href="#about" class="drawer-link" onclick="closeDrawer()">About</a>
    <a href="#faq" class="drawer-link" onclick="closeDrawer()">FAQ</a>
    <div class="drawer-divider"></div>
    <a href="{{ route('login') }}" class="drawer-btn-ghost">Sign In</a>
    <a href="{{ route('register') }}" class="drawer-btn-primary">Get Started</a>
</div>

    {{-- ── HERO ── --}}
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>
        <div class="hero-grid"></div>
        <div class="hero-content">
            <div class="hero-left">
                <div class="hero-badge">Pakistan's Smart Courier Platform</div>
                <h1>Fast & <em>Reliable</em><br>Delivery,<br>Simplified</h1>
                <p>CourierMS connects senders, agents, and customers in one seamless platform. Track parcels in real time, manage shipments, and get instant notifications.</p>
                <div class="hero-actions">
                    <a href="{{ route('register') }}" class="btn-hero">
                        Start Shipping
                        <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <a href="#features" class="btn-hero-ghost">
                        See How It Works
                        <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </a>
                </div>
            </div>
            <div class="hero-right">
                <div class="hero-card">
                    <div class="hero-card__label">Live Shipment</div>
                    <div class="hero-card__row">
                        <div>
                            <div class="hero-card__title">CMS-2026-8B4KRTD</div>
                            <div class="hero-card__sub">Karachi → Lahore</div>
                        </div>
                        <span class="status-pill status-transit">In Transit</span>
                    </div>
                    <div class="hero-card__progress">
                        <div class="hero-card__progress-fill" style="width:60%"></div>
                    </div>
                    <div class="hero-card__steps">
                        <span class="hero-card__step done">Booked</span>
                        <span class="hero-card__step done">Picked Up</span>
                        <span class="hero-card__step done">In Transit</span>
                        <span class="hero-card__step">Delivered</span>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card__label">Delivered Today</div>
                    <div class="hero-card__row">
                        <div>
                            <div class="hero-card__title">CMS-2026-3X9PLMK</div>
                            <div class="hero-card__sub">Islamabad → Rawalpindi</div>
                        </div>
                        <span class="status-pill status-delivered">Delivered</span>
                    </div>
                    <div class="hero-card__progress">
                        <div class="hero-card__progress-fill" style="width:100%;background:#22c55e"></div>
                    </div>
                    <div class="hero-card__steps">
                        <span class="hero-card__step done">Booked</span>
                        <span class="hero-card__step done">Picked Up</span>
                        <span class="hero-card__step done">In Transit</span>
                        <span class="hero-card__step done">Delivered</span>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card__label">Just Booked</div>
                    <div class="hero-card__row">
                        <div>
                            <div class="hero-card__title">CMS-2026-7MNQRTS</div>
                            <div class="hero-card__sub">Peshawar → Karachi</div>
                        </div>
                        <span class="status-pill status-booked">Booked</span>
                    </div>
                    <div class="hero-card__progress">
                        <div class="hero-card__progress-fill" style="width:15%"></div>
                    </div>
                    <div class="hero-card__steps">
                        <span class="hero-card__step done">Booked</span>
                        <span class="hero-card__step">Picked Up</span>
                        <span class="hero-card__step">In Transit</span>
                        <span class="hero-card__step">Delivered</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── STATS ── --}}
    <div class="stats-strip reveal">
        <div class="stat-item">
            <div class="stat-item__num">10<span>K+</span></div>
            <div class="stat-item__label">Parcels Delivered</div>
        </div>
        <div class="stat-item">
            <div class="stat-item__num">99<span>%</span></div>
            <div class="stat-item__label">On-Time Rate</div>
        </div>
        <div class="stat-item">
            <div class="stat-item__num">50<span>+</span></div>
            <div class="stat-item__label">Cities Covered</div>
        </div>
        <div class="stat-item">
            <div class="stat-item__num">24<span>/7</span></div>
            <div class="stat-item__label">Live Tracking</div>
        </div>
    </div>

    {{-- ── FEATURES ── --}}
    <section class="section" id="features">
        <div class="reveal">
            <div class="section-tag">Features</div>
            <h2>Everything you need<br><em>in one platform</em></h2>
            <p class="section-sub">From booking to delivery, CourierMS handles the entire shipment lifecycle with precision and transparency.</p>
        </div>
        <div class="features-grid reveal reveal-delay-1">
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg></div>
                <h3>Real-Time Tracking</h3>
                <p>Track any shipment instantly using the consignment number. Full timeline from booking to delivery.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                <h3>Email Notifications</h3>
                <p>Automatic emails at every status change — booked, in transit, out for delivery, and delivered.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></div>
                <h3>Multi-Role Dashboard</h3>
                <p>Separate dashboards for Admin, Agents, and Customers — each with exactly what they need.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div>
                <h3>Shipment Management</h3>
                <p>Create, assign, update and manage shipments with full audit trail and agent assignment.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                <h3>Reports & Exports</h3>
                <p>Download detailed CSV reports, print shipment receipts and track delivery performance.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <h3>Secure & Reliable</h3>
                <p>Role-based access control ensures each user only sees what they're authorized for.</p>
            </div>
        </div>
    </section>

    {{-- ── TRACK CTA ── --}}
    <div class="track-cta reveal">
        <div class="track-cta__inner">
            <div>
                <h2>Track your parcel now</h2>
                <p>Enter your consignment number for instant status updates</p>
            </div>
            <form class="track-form" action="{{ route('tracking.index') }}" method="GET">
                <input type="text" name="consignment_no" class="track-input" placeholder="e.g. CMS-2026-XXXXXXXX">
                <button type="submit" class="track-btn">Track Shipment</button>
            </form>
        </div>
    </div>

    {{-- ── ABOUT ── --}}
    <section class="section" id="about">
        <div class="about-split">
            <div class="about-img-wrap reveal">
                <img src="{{ asset('images/about.jpg') }}" alt="Courier warehouse operations" loading="lazy">
                <div class="about-img-stat">
                    <div class="about-img-stat__icon">
                        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </div>
                    <div>
                        <div class="about-img-stat__num">10K+</div>
                        <div class="about-img-stat__label">Parcels Shipped</div>
                    </div>
                </div>
            </div>
            <div class="about-content reveal reveal-delay-1">
                <div class="section-tag">About Us</div>
                <h2>Built for <em>modern</em><br>courier operations</h2>
                <p>CourierMS was built to solve the real challenges faced by courier companies in Pakistan — lack of transparency, missed updates, and manual tracking headaches.</p>
                <p>Our platform brings together admins, field agents, and customers into one connected system where every parcel has a digital identity and every update is automatic.</p>
                <div class="about-steps">
                    <div class="about-step">
                        <div class="about-step__num">01</div>
                        <div><div class="about-step__title">Admin Books Shipment</div><div class="about-step__desc">Admin creates the shipment with full sender, receiver, and parcel details.</div></div>
                    </div>
                    <div class="about-step">
                        <div class="about-step__num">02</div>
                        <div><div class="about-step__title">Agent Picks Up & Ships</div><div class="about-step__desc">Assigned agent updates status through the delivery workflow.</div></div>
                    </div>
                    <div class="about-step">
                        <div class="about-step__num">03</div>
                        <div><div class="about-step__title">Customer Stays Informed</div><div class="about-step__desc">Automatic emails at every step — no manual checking needed.</div></div>
                    </div>
                    <div class="about-step">
                        <div class="about-step__num">04</div>
                        <div><div class="about-step__title">Delivered & Confirmed</div><div class="about-step__desc">Parcel delivered with proof, customer gets final confirmation email.</div></div>
                    </div>
                </div>
                <div class="about-pills">
                    <span class="pill">Pakistan-wide</span>
                    <span class="pill">Real-time tracking</span>
                    <span class="pill">Email notifications</span>
                    <span class="pill">Multi-role access</span>
                    <span class="pill">Printable receipts</span>
                    <span class="pill">CSV exports</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FAQs ── --}}
    <section class="section" id="faq" style="padding-top:0;">
        <div class="faq-split">
            <div>
                <div class="reveal">
                    <div class="section-tag">FAQ</div>
                    <h2>Frequently asked<br><em>questions</em></h2>
                    <p class="section-sub">Everything you need to know about CourierMS.</p>
                </div>
                <div class="faq-list reveal reveal-delay-1">
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFaq(this)">How do I track my shipment?<div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                        <div class="faq-body"><p>Enter your consignment number (e.g. CMS-2026-XXXXXXXX) in the Track box. You'll see the full status history instantly — no login required.</p></div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFaq(this)">How do I create a customer account?<div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                        <div class="faq-body"><p>Click "Get Started" and fill in your name, email, and password. Once registered you can track shipments and view your full delivery history.</p></div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFaq(this)">Will I get notified about my shipment?<div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                        <div class="faq-body"><p>Yes! You automatically receive email notifications when your shipment is booked, in transit, out for delivery, and delivered.</p></div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFaq(this)">Can I track without an account?<div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                        <div class="faq-body"><p>Yes, the public tracking page allows anyone with a consignment number to check status — no login required.</p></div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFaq(this)">How do agents update shipment status?<div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                        <div class="faq-body"><p>Agents log in to their panel, view assigned shipments, and update status through a guided workflow: In Transit → Out for Delivery → Delivered or Returned.</p></div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-trigger" onclick="toggleFaq(this)">Is my data secure?<div class="faq-icon"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div></button>
                        <div class="faq-body"><p>Absolutely. Role-based access control ensures customers only see their own shipments, agents only see assigned shipments, and all routes are protected.</p></div>
                    </div>
                </div>
            </div>
            <div class="faq-img-wrap reveal reveal-delay-2">
                <img src="{{ asset('images/faq.jpg') }}" alt="Courier delivery boxes" loading="lazy">
            </div>
        </div>
    </section>

    {{-- ── FOOTER ── --}}
<footer class="footer">
    <div class="footer__inner">
        <div class="footer-brand">
            <a href="#" class="nav-logo" style="margin-right:0;">
                <div class="nav-logo__icon">
                    <svg viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <span class="nav-logo__name">CourierMS</span>
            </a>
            <p>Pakistan's fast and reliable courier management platform. Connecting senders, agents, and customers seamlessly.</p>
            <div class="footer-social">
                <a href="https://wa.me/923272007787?text=Hello%20CourierMS!%20I%20want%20to%20book%20a%20shipment.%20Please%20guide%20me." target="_blank" rel="noopener" aria-label="WhatsApp" class="social-link social-link--wa">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.121 1.531 5.849L.057 23.571a.5.5 0 0 0 .613.612l5.77-1.474A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.882a9.877 9.877 0 0 1-5.031-1.371l-.361-.214-3.733.954.983-3.641-.235-.374A9.861 9.861 0 0 1 2.118 12C2.118 6.533 6.533 2.118 12 2.118c5.466 0 9.882 4.415 9.882 9.882 0 5.466-4.416 9.882-9.882 9.882z"/></svg>
</a>
                <a href="https://facebook.com/yourpage" target="_blank" rel="noopener" aria-label="Facebook" class="social-link">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.235 2.686.235v2.97h-1.513c-1.491 0-1.956.931-1.956 1.886v2.269h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
                </a>
                <a href="https://instagram.com/yourhandle" target="_blank" rel="noopener" aria-label="Instagram" class="social-link">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                </a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Platform</h4>
            <a href="#features">Features</a>
            <a href="#about">About</a>
            <a href="#faq">FAQ</a>
            <a href="{{ route('tracking.index') }}">Track Parcel</a>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            <a href="{{ route('login') }}">Sign In</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
    <div class="footer__bottom">
        <p>© {{ date('Y') }} CourierMS. All rights reserved.</p>
        <div class="footer-bottom-social">
            <a href="https://wa.me/923272007787" target="_blank" rel="noopener" aria-label="WhatsApp" class="social-link social-link--wa">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.558 4.121 1.531 5.849L.057 23.571a.5.5 0 0 0 .613.612l5.77-1.474A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.882a9.877 9.877 0 0 1-5.031-1.371l-.361-.214-3.733.954.983-3.641-.235-.374A9.861 9.861 0 0 1 2.118 12C2.118 6.533 6.533 2.118 12 2.118c5.466 0 9.882 4.415 9.882 9.882 0 5.466-4.416 9.882-9.882 9.882z"/></svg>
            </a>
            <a href="https://facebook.com/yourpage" target="_blank" rel="noopener" aria-label="Facebook" class="social-link">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.235 2.686.235v2.97h-1.513c-1.491 0-1.956.931-1.956 1.886v2.269h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
            </a>
            <a href="https://instagram.com/yourhandle" target="_blank" rel="noopener" aria-label="Instagram" class="social-link">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
            </a>
        </div>
    </div>
</footer>
   <script>
    /* ── Hamburger / Drawer ── */
    const hamburger = document.getElementById('nav-hamburger');
    const drawer    = document.getElementById('nav-drawer');

    hamburger.addEventListener('click', () => {
        const isOpen = drawer.classList.toggle('is-open');
        hamburger.classList.toggle('is-open', isOpen);
        hamburger.setAttribute('aria-expanded', isOpen);
    });

    function closeDrawer() {
        drawer.classList.remove('is-open');
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', false);
    }

    /* Close drawer when clicking outside */
    document.addEventListener('click', (e) => {
        if (!drawer.contains(e.target) && !hamburger.contains(e.target)) {
            closeDrawer();
        }
    });

    /* Close drawer on Escape key */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeDrawer();
    });

    /* ── FAQ accordion ── */
    function toggleFaq(btn) {
        const item   = btn.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    /* ── Scroll reveal ── */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>