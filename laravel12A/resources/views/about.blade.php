<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile['name'] }} — Company Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:  '#2563EB',
                        bright:   '#3B82F6',
                        sky:      '#BAE6FD',
                        ice:      '#EFF6FF',
                        navy:     '#1E3A5F',
                        slate:    '#64748B',
                        ink:      '#0F172A',
                    },
                    fontFamily: {
                        jakarta: ['"Plus Jakarta Sans"', 'sans-serif'],
                        dm:      ['"DM Sans"', 'sans-serif'],
                        mono:    ['"DM Mono"', 'monospace'],
                    },
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #F0F6FF; }

        /* ── LANDING HERO ── */
        .landing-hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        .landing-hero-bg {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80');
            background-size: cover;
            background-position: center;
            transform: scale(1.05);
            transition: transform 8s ease;
        }
        .landing-hero-bg.loaded { transform: scale(1); }
        .landing-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(15,23,42,0.82) 0%,
                rgba(29,78,216,0.55) 60%,
                rgba(37,99,235,0.3) 100%
            );
        }
        .landing-hero-content {
            position: relative;
            z-index: 10;
            max-width: 56rem;
            margin: 0 auto;
            padding: 0 1.5rem;
            width: 100%;
        }

        .hero-eyebrow {
            font-family: 'DM Mono', monospace;
            font-size: 0.7rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #93C5FD;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .hero-eyebrow::before {
            content: '';
            width: 32px; height: 2px;
            background: #3B82F6;
            border-radius: 2px;
        }

        .landing-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(2.4rem, 6vw, 4.5rem);
            color: #fff;
            line-height: 1.08;
            letter-spacing: -0.02em;
            margin-bottom: 1.4rem;
        }
        .landing-title span {
            background: linear-gradient(90deg, #60A5FA, #93C5FD);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .landing-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 1.1rem;
            color: rgba(186,230,253,0.85);
            max-width: 520px;
            line-height: 1.75;
            margin-bottom: 2.4rem;
        }

        .hero-cta-row { display: flex; flex-wrap: wrap; gap: 0.9rem; align-items: center; }

        .cta-primary {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            background: #2563EB;
            color: #fff;
            padding: 0.8rem 1.8rem;
            border-radius: 12px;
            text-decoration: none;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 20px rgba(37,99,235,0.4);
        }
        .cta-primary:hover { background: #1D4ED8; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(37,99,235,0.5); }

        .cta-ghost {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 0.8rem 1.8rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.07);
            transition: background 0.2s, color 0.2s;
        }
        .cta-ghost:hover { background: rgba(255,255,255,0.14); color: #fff; }

        .hero-stats {
            position: absolute;
            bottom: 3rem;
            right: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            z-index: 10;
        }
        .hero-stat-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 14px;
            padding: 0.9rem 1.3rem;
            text-align: center;
            min-width: 90px;
        }
        .hero-stat-num { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.6rem; color: #fff; line-height: 1; }
        .hero-stat-label { font-family: 'DM Mono', monospace; font-size: 0.58rem; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(186,230,253,0.65); margin-top: 0.2rem; }

        .scroll-hint {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.3rem;
            opacity: 0.5;
            animation: bounce 2s infinite;
        }
        .scroll-hint span { font-family: 'DM Mono', monospace; font-size: 0.6rem; letter-spacing: 0.15em; text-transform: uppercase; color: #fff; }

        /* ── CARDS ── */
        .card {
            background: #fff;
            border: 1px solid #E2EEFF;
            border-radius: 16px;
            transition: box-shadow 0.25s, transform 0.25s, border-color 0.25s;
        }
        .card:hover { box-shadow: 0 12px 40px rgba(37,99,235,0.12); transform: translateY(-4px); border-color: #93C5FD; }

        .badge {
            background: rgba(219,234,254,0.8);
            color: #1D4ED8;
            border: 1px solid #BFDBFE;
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            padding: 0.3rem 0.9rem;
            border-radius: 999px;
        }

        .section-tag {
            font-family: 'DM Mono', monospace;
            font-size: 0.68rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #2563EB;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            margin-bottom: 1.5rem;
        }
        .section-tag::before { content: ''; width: 28px; height: 2px; background: #2563EB; border-radius: 2px; flex-shrink: 0; }

        .skill-chip {
            font-family: 'DM Mono', monospace;
            font-size: 0.75rem;
            background: #EFF6FF;
            color: #1D4ED8;
            border: 1px solid #BFDBFE;
            padding: 0.3rem 0.85rem;
            border-radius: 8px;
            transition: background 0.2s, border-color 0.2s, color 0.2s;
        }
        .skill-chip:hover { background: #2563EB; color: #fff; border-color: #2563EB; }

        .contact-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-family: 'DM Mono', monospace;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            padding: 0.4rem 1rem;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            background: rgba(255,255,255,0.07);
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }
        .contact-link:hover { background: rgba(255,255,255,0.18); color: #fff; border-color: rgba(255,255,255,0.5); }

        .dl-btn { display: inline-flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.4rem; border-radius: 14px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s; font-family: 'Plus Jakarta Sans', sans-serif; }
        .dl-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .dl-btn-dark  { background: #0F172A; color: #fff; border: 1px solid #1e293b; }
        .dl-btn-white { background: #fff; color: #0F172A; border: 1px solid #E2EEFF; }
        .dl-btn-icon  { font-size: 1.6rem; line-height: 1; }
        .dl-btn-label { font-size: 0.6rem; opacity: 0.7; letter-spacing: 0.05em; text-transform: uppercase; display: block; }
        .dl-btn-store { font-size: 0.95rem; font-weight: 700; line-height: 1.2; display: block; }

        .stat-box { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18); border-radius: 12px; padding: 1rem 1.4rem; backdrop-filter: blur(4px); }
        .divider   { height: 1px; background: linear-gradient(90deg, #DBEAFE, transparent); }


        /* ── MARQUEE SCROLL ── */
        .marquee-wrapper {
            overflow: hidden;
            width: 100%;
            position: relative;
        }
        .marquee-wrapper::before,
        .marquee-wrapper::after {
            content: '';
            position: absolute;
            top: 0; bottom: 0;
            width: 80px;
            z-index: 2;
            pointer-events: none;
        }
        .marquee-wrapper::before { left: 0;  background: linear-gradient(to right, #F0F6FF, transparent); }
        .marquee-wrapper::after  { right: 0; background: linear-gradient(to left,  #F0F6FF, transparent); }

        .marquee-track {
            display: flex;
            gap: 2rem;
            width: max-content;
            animation: marquee 25s linear infinite;
        }
        .marquee-track:hover { animation-play-state: paused; }

        @keyframes marquee {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        .partner-logo-card {
            background: #fff;
            border: 1px solid #E2EEFF;
            border-radius: 14px;
            width: 160px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            flex-shrink: 0;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .partner-logo-card:hover {
            border-color: #93C5FD;
            box-shadow: 0 4px 20px rgba(37,99,235,0.1);
        }
        .partner-logo-card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            filter: grayscale(30%);
            transition: filter 0.2s;
        }
        .partner-logo-card:hover img { filter: grayscale(0%); }
        @keyframes fadeDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeUp   { from { opacity: 0; transform: translateY(24px);  } to { opacity: 1; transform: translateY(0); } }
        @keyframes bounce   { 0%, 100% { transform: translateX(-50%) translateY(0); } 50% { transform: translateX(-50%) translateY(6px); } }
        .anim-down { animation: fadeDown 0.7s cubic-bezier(.22,.68,0,1.2) both; }
        .anim-up   { animation: fadeUp  0.7s cubic-bezier(.22,.68,0,1.2) both; }
    </style>
</head>

<body class="min-h-screen">

    {{-- ══ LANDING HERO (foto rumah) ══ --}}
    <section class="landing-hero">
        <div class="landing-hero-bg" id="heroBg"></div>
        <div class="landing-hero-overlay"></div>

        <div class="landing-hero-content">
            <p class="hero-eyebrow">Home Renovation Simulation</p>
            <h1 class="landing-title">
                Visualize Your<br>
                <span>Dream Home</span><br>
                Before You Build
            </h1>
            <p class="landing-sub">
                Simulate your renovation, estimate material costs with up to 90% accuracy, and make confident decisions — all from your phone.
            </p>
            <div class="hero-cta-row">
                <a href="#download" class="cta-primary">Download Free →</a>
                <a href="#about" class="cta-ghost">Learn More</a>
            </div>

            {{-- Contact links --}}
            <div class="mt-6">
                <p class="font-mono text-[0.65rem] tracking-[0.2em] uppercase text-white/40 mb-2">Contact Us</p>
                <div class="flex flex-wrap gap-2">
                    @if($profile['email'])
                        <a href="mailto:{{ $profile['email'] }}" class="contact-link">✉ Email</a>
                    @endif
                    @if($profile['github'])
                        <a href="{{ $profile['github'] }}" target="_blank" rel="noopener" class="contact-link">⌥ GitHub</a>
                    @endif
                    @if($profile['linkedin'])
                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener" class="contact-link">in LinkedIn</a>
                    @endif
                    @if($profile['portfolio'])
                        <a href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener" class="contact-link">↗ Portfolio</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Floating stats --}}
        <div class="hero-stats">
            <div class="hero-stat-card">
                <div class="hero-stat-num">90%</div>
                <div class="hero-stat-label">Accuracy</div>
            </div>
            <div class="hero-stat-card">
                <div class="hero-stat-num">3D</div>
                <div class="hero-stat-label">Simulation</div>
            </div>
            <div class="hero-stat-card">
                <div class="hero-stat-num">Free</div>
                <div class="hero-stat-label">To Try</div>
            </div>
        </div>

        {{-- Scroll hint --}}
        <div class="scroll-hint">
            <span>Scroll</span>
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </section>

    {{-- Wave ke konten --}}
    <svg viewBox="0 0 1440 40" xmlns="http://www.w3.org/2000/svg" class="block w-full" style="background:#1a2a40; margin-bottom:-2px;">
        <path d="M0,20 C360,0 1080,40 1440,20 L1440,40 L0,40 Z" fill="#F0F6FF"/>
    </svg>

    {{-- ══ 3. MAIN CONTENT ══ --}}
    <div class="max-w-4xl mx-auto px-6 pb-16" style="background: #F0F6FF;">

        {{-- ABOUT --}}
        <section class="pt-12 pb-10 anim-up" id="about" style="animation-delay:.1s">
            <p class="section-tag">About Us</p>
            <div class="card p-7">
                <p class="font-dm text-ink/80 leading-relaxed text-[1rem] italic">
                    {{ $custom_about }}
                </p>
                <div class="mt-5 pt-5 border-t border-blue-50 flex flex-wrap gap-3">
                    <span class="skill-chip">🏠 Home Simulation</span>
                    <span class="skill-chip">💰 Cost Estimation</span>
                    <span class="skill-chip">📐 90% Accuracy</span>
                    <span class="skill-chip">📱 Mobile App</span>
                </div>
            </div>
        </section>

        <div class="divider mb-10"></div>

        {{-- SERVICES --}}
        <section class="pb-10 anim-up" id="services" style="animation-delay:.2s">
            <p class="section-tag">Our Services</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($interests as $item)
                <div class="card p-6 cursor-default">
                    <span class="text-3xl block mb-3">{{ $item['icon'] }}</span>
                    <p class="font-jakarta font-bold text-ink text-[0.97rem] mb-1">{{ $item['title'] }}</p>
                    <p class="font-dm text-slate text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <div class="divider mb-10"></div>


        {{-- PARTNERSHIP --}}
        <section class="pb-10 anim-up" id="partnership" style="animation-delay:.25s">
            <p class="section-tag">Our Partnership</p>

            @if($partners->isEmpty())
            <div class="card p-10 text-center">
                <p class="text-3xl mb-2">🤝</p>
                <p class="text-slate-400 text-sm">No partners yet. Add partners from the <a href="{{ route('admin.partners.index') }}" class="text-blue-500 hover:underline">admin panel</a>.</p>
            </div>
            @else
            <div class="marquee-wrapper py-2">
                <div class="marquee-track">
                    {{-- Duplikat untuk efek loop seamless --}}
                    @foreach($partners as $partner)
                    <div class="partner-logo-card" title="{{ $partner->name }}">
                        @if($partner->website)
                            <a href="{{ $partner->website }}" target="_blank" rel="noopener" class="flex items-center justify-center w-full h-full">
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}">
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}">
                        @endif
                    </div>
                    @endforeach
                    {{-- Duplikat kedua untuk seamless loop --}}
                    @foreach($partners as $partner)
                    <div class="partner-logo-card" title="{{ $partner->name }}">
                        @if($partner->website)
                            <a href="{{ $partner->website }}" target="_blank" rel="noopener" class="flex items-center justify-center w-full h-full">
                                <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}">
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}">
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </section>

        <div class="divider mb-10"></div>

        {{-- DOWNLOAD --}}
        <section class="pb-10 anim-up" id="download" style="animation-delay:.3s">
            <p class="section-tag">Download Now</p>
            <div class="card p-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                    <div class="flex-1">
                        <h2 class="font-jakarta font-extrabold text-ink text-2xl leading-tight mb-2">
                            Available on all platforms
                        </h2>
                        <p class="font-dm text-slate text-sm leading-relaxed max-w-sm">
                            Download RenovaSIMS now and start simulating your dream home. Free to try.
                        </p>
                    </div>
                    <div class="flex flex-col gap-3">
                        <a href="#" class="dl-btn dl-btn-dark">
                            <span class="dl-btn-icon">▶</span>
                            <span>
                                <span class="dl-btn-label">Download on</span>
                                <span class="dl-btn-store">Google Play</span>
                            </span>
                        </a>
                        <a href="#" class="dl-btn dl-btn-white">
                            <span class="dl-btn-icon"></span>
                            <span>
                                <span class="dl-btn-label">Download on</span>
                                <span class="dl-btn-store">App Store</span>
                            </span>
                        </a>
                    </div>
                </div>
                <div class="mt-7 pt-6 border-t border-blue-50 flex flex-wrap gap-3 items-center">
                    <span class="skill-chip">⭐ 4.9 Rating</span>
                    <span class="skill-chip">🆓 Free</span>
                    <span class="skill-chip">📲 Android & iOS</span>
                    <span class="skill-chip">🔄 Regular Updates</span>
                </div>
            </div>
        </section>

    </div>

    {{-- FOOTER --}}
    <footer style="background: #1E3A5F;" class="py-7 text-center">
        <p class="font-mono text-xs tracking-wide" style="color: rgba(186,230,253,0.5);">
            &copy; {{ date('Y') }} {{ $profile['name'] }} &mdash; Built with Laravel &amp; ♥ from {{ $profile['location'] }}
        </p>
    </footer>

    <script>
        window.addEventListener('load', () => {
            document.getElementById('heroBg').classList.add('loaded');
        });
    </script>

</body>
</html>