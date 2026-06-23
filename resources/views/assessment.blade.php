@extends('layouts.app')

@section('content')
    @include('partials.navbar')

    {{-- ═══════════════════════════════════════════════════
         HERO SECTION  (teal background)
    ═══════════════════════════════════════════════════ --}}
    <section class="assessment-hero">
        <div class="assessment-hero-inner">

            {{-- Left: text content --}}
            <div class="assessment-hero-text">
                <p class="assessment-pill">MENTAL WELLBEING</p>
                <h1 class="assessment-heading">
                    Personality &amp;<br>Wellbeing Assessment
                </h1>
                <p class="assessment-sub">
                    Discover your personality type and gain deeper insight into your
                    mental wellbeing. Enhanced with multiple dimensions for greater accuracy.
                </p>
                <a href="#" class="btn-assessment-cta">Take the Assessment</a>

                <div class="assessment-stats">
                    <div class="stat-item">
                        <i class="bi bi-people-fill"></i>
                        <span><strong>12,480</strong> assessments taken</span>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-bar-chart-fill"></i>
                        <span>Most common type: <a href="#">INFP</a></span>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-patch-check-fill"></i>
                        <span><strong>91.4%</strong> results rated as accurate</span>
                    </div>
                </div>
            </div>

            {{-- Right: animation --}}
            <div class="assessment-hero-visual">
                <iframe src="https://animationwerta.netlify.app/"
                        frameborder="0"
                        scrolling="no"
                        allowtransparency="true">
                </iframe>
            </div>

        </div>

        {{-- Wave divider --}}
        <div class="wave-divider">
            <svg viewBox="0 0 1440 90" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,40 C240,90 480,0 720,45 C960,90 1200,10 1440,50 L1440,90 L0,90 Z" fill="#F5EFE0"/>
            </svg>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════
         FEATURES SECTION  (cream background)
    ═══════════════════════════════════════════════════ --}}
    <section class="assessment-features">
        <div class="assessment-features-inner">

            <p class="pill-label" style="text-align:center; margin-bottom:0.6rem;">WHY TAKE IT</p>
            <h2 class="features-heading">
                Fuel your personal growth with<br>Werta's Assessment
            </h2>

            {{-- Feature row 1 --}}
            <div class="feature-row">
                <div class="feature-text">
                    <h3>Deepen your self-awareness</h3>
                    <p>
                        Dive deeper into your personality and discover your strengths and weaknesses,
                        motivations, natural talents, and more with a comprehensive Werta profile.
                    </p>
                </div>
                <div class="feature-visual">
                    {{-- Character illustration placeholder --}}
                    <div class="visual-placeholder">
                        <i class="bi bi-person-bounding-box"></i>
                    </div>
                </div>
            </div>

            <hr class="section-divider" style="margin: 3rem 0;">

            {{-- Feature row 2 --}}
            <div class="feature-row feature-row-reverse">
                <div class="feature-visual">
                    <div class="visual-placeholder">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="feature-text">
                    <h3>Understand yourself and others</h3>
                    <p>
                        Fast-track your self-discovery journey and forge deeper connections with others
                        using our toolkit, which contains 25+ specialized personal growth, relationship,
                        and personality assessments.
                    </p>
                </div>
            </div>

            <hr class="section-divider" style="margin: 3rem 0;">

            {{-- Feature row 3 --}}
            <div class="feature-row">
                <div class="feature-text">
                    <h3>Track your wellbeing over time</h3>
                    <p>
                        Monitor changes in your mental wellbeing across multiple sessions.
                        Werta keeps a history so you can see how far you've come on your wellness journey.
                    </p>
                </div>
                <div class="feature-visual">
                    <div class="visual-placeholder">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('partials.footer')

    <style>
        /* ── HERO ─────────────────────────────────────────── */
        .assessment-hero {
            background: #3AACB8;
            position: relative;
            padding: 80px 0 0;
        }

        .assessment-hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem 80px;
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .assessment-hero-text {
            flex: 1;
            min-width: 0;
        }

        /* ── HERO VISUAL (animation) ──────────────────────── */
        .assessment-hero-visual {
            flex: 1.6;
            min-width: 0;
            display: flex;
            align-items: flex-start;
            justify-content: center;
        }

        .assessment-hero-visual iframe {
            width: 100%;
            height: 520px;
            border-radius: 16px;
            background: transparent;
        }

        .assessment-pill {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.85);
            background: rgba(255,255,255,0.15);
            padding: 0.3rem 0.9rem;
            border-radius: 20px;
            margin-bottom: 1.2rem;
        }

        .assessment-heading {
            font-family: 'IM Fell English', serif;
            font-size: 2.8rem;
            line-height: 1.2;
            color: #ffffff;
            margin-bottom: 1rem;
        }

        .assessment-sub {
            font-size: 1rem;
            color: rgba(255,255,255,0.88);
            line-height: 1.7;
            max-width: 480px;
            margin-bottom: 2rem;
        }

        .btn-assessment-cta {
            display: inline-block;
            background: var(--primary-dark);
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.85rem 2.2rem;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.2s;
            margin-bottom: 2rem;
        }

        .btn-assessment-cta:hover {
            background: var(--dark);
            color: #fff;
        }

        .assessment-stats {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: rgba(255,255,255,0.9);
            font-size: 0.88rem;
        }

        .stat-item i {
            font-size: 1rem;
            color: #fff;
        }

        .stat-item a {
            color: #fff;
            font-weight: 700;
            text-decoration: underline;
        }


        /* ── WAVE DIVIDER ─────────────────────────────────── */
        .wave-divider {
            line-height: 0;
            overflow: hidden;
        }

        .wave-divider svg {
            display: block;
            width: 100%;
            height: 90px;
        }

        /* ── FEATURES SECTION ─────────────────────────────── */
        .assessment-features {
            background: var(--cream);
            padding: 70px 0 80px;
        }

        .assessment-features-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .features-heading {
            font-family: 'IM Fell English', serif;
            font-size: 2rem;
            color: #3AACB8;
            text-align: center;
            margin-bottom: 3.5rem;
            line-height: 1.3;
        }

        .feature-row {
            display: flex;
            align-items: center;
            gap: 4rem;
        }

        .feature-row-reverse {
            flex-direction: row-reverse;
        }

        .feature-text {
            flex: 1;
        }

        .feature-text h3 {
            font-family: 'IM Fell English', serif;
            font-size: 1.4rem;
            color: var(--primary-dark);
            margin-bottom: 0.8rem;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .feature-text p {
            font-size: 0.95rem;
            color: var(--muted);
            line-height: 1.75;
            max-width: 420px;
        }

        /* ── VISUAL PLACEHOLDER (for character illustration) ── */
        .feature-visual {
            flex: 0 0 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-placeholder {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(58,172,184,0.1);
            border: 2px dashed rgba(58,172,184,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(58,172,184,0.5);
            font-size: 3rem;
        }
    </style>
@endsection
