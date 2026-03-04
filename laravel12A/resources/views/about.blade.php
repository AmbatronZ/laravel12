<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile['name'] }} — Portfolio</title>

    {{-- Google Fonts: Playfair Display + IBM Plex Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=IBM+Plex+Mono:wght@300;400;600&family=Lora:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">

    <style>
        /* ===========================
           CSS Variables & Reset
        =========================== */
        :root {
            --bg:       #0d0d0d;
            --surface:  #141414;
            --border:   #2a2a2a;
            --accent:   #c8a96e;   /* warm gold */
            --accent2:  #7a9e7e;   /* muted sage */
            --text:     #e8e0d0;
            --muted:    #7a7060;
            --mono:     'IBM Plex Mono', monospace;
            --serif:    'Playfair Display', Georgia, serif;
            --body:     'Lora', Georgia, serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--body);
            font-size: 17px;
            line-height: 1.75;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===========================
           Noise Texture Overlay
        =========================== */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
            opacity: 0.4;
        }

        /* ===========================
           Layout
        =========================== */
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* ===========================
           Header / Hero
        =========================== */
        header {
            padding: 5rem 0 3rem;
            border-bottom: 1px solid var(--border);
            animation: fadeDown 0.9s ease both;
        }

        .header-inner {
            display: flex;
            align-items: flex-start;
            gap: 2.5rem;
            flex-wrap: wrap;
        }

        .avatar-wrap {
            flex-shrink: 0;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 2px solid var(--accent);
            object-fit: cover;
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--serif);
            font-size: 2.8rem;
            color: var(--accent);
            letter-spacing: -1px;
        }

        .header-text { flex: 1; min-width: 220px; }

        .label {
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        h1 {
            font-family: var(--serif);
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 700;
            color: var(--text);
            line-height: 1.15;
            margin-bottom: 0.4rem;
        }

        .degree-badge {
            display: inline-block;
            font-family: var(--mono);
            font-size: 0.75rem;
            color: var(--accent2);
            border: 1px solid var(--accent2);
            padding: 0.15rem 0.7rem;
            border-radius: 2px;
            margin-bottom: 1rem;
            letter-spacing: 0.08em;
        }

        .location {
            font-family: var(--mono);
            font-size: 0.8rem;
            color: var(--muted);
            margin-top: 0.5rem;
        }

        .location::before { content: '📍 '; }

        /* Social links */
        .socials {
            display: flex;
            gap: 1rem;
            margin-top: 1.2rem;
            flex-wrap: wrap;
        }

        .social-link {
            font-family: var(--mono);
            font-size: 0.78rem;
            color: var(--muted);
            text-decoration: none;
            border-bottom: 1px solid var(--border);
            padding-bottom: 1px;
            letter-spacing: 0.05em;
            transition: color 0.2s, border-color 0.2s;
        }

        .social-link:hover {
            color: var(--accent);
            border-color: var(--accent);
        }

        /* ===========================
           Sections
        =========================== */
        section {
            padding: 3.5rem 0;
            border-bottom: 1px solid var(--border);
            animation: fadeUp 0.8s ease both;
        }

        section:nth-of-type(2) { animation-delay: 0.1s; }
        section:nth-of-type(3) { animation-delay: 0.2s; }
        section:nth-of-type(4) { animation-delay: 0.3s; }
        section:nth-of-type(5) { animation-delay: 0.4s; }

        .section-label {
            font-family: var(--mono);
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* ===========================
           Bio / Custom About
        =========================== */
        .bio-text {
            font-size: 1.05rem;
            color: var(--text);
            line-height: 1.85;
            max-width: 680px;
        }

        .custom-about-box {
            background: var(--surface);
            border-left: 3px solid var(--accent);
            padding: 1.5rem 2rem;
            border-radius: 0 4px 4px 0;
            font-size: 1rem;
            color: var(--text);
            line-height: 1.85;
            margin-top: 1rem;
            font-style: italic;
        }

        /* ===========================
           Interests Grid
        =========================== */
        .interests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.2rem;
        }

        .interest-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 1.4rem 1.6rem;
            transition: border-color 0.25s, transform 0.25s;
        }

        .interest-card:hover {
            border-color: var(--accent);
            transform: translateY(-3px);
        }

        .interest-icon {
            font-size: 1.7rem;
            margin-bottom: 0.7rem;
            display: block;
        }

        .interest-title {
            font-family: var(--serif);
            font-size: 1rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.4rem;
        }

        .interest-desc {
            font-size: 0.88rem;
            color: var(--muted);
            line-height: 1.65;
        }

        /* ===========================
           Skills
        =========================== */
        .skills-wrap {
            display: flex;
            flex-direction: column;
            gap: 1.4rem;
        }

        .skill-group-label {
            font-family: var(--mono);
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--accent2);
            margin-bottom: 0.6rem;
        }

        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .skill-tag {
            font-family: var(--mono);
            font-size: 0.78rem;
            color: var(--text);
            background: #1c1c1c;
            border: 1px solid var(--border);
            padding: 0.25rem 0.8rem;
            border-radius: 2px;
            letter-spacing: 0.04em;
            transition: background 0.2s, border-color 0.2s;
        }

        .skill-tag:hover {
            background: #252520;
            border-color: var(--accent);
        }

        /* ===========================
           Footer
        =========================== */
        footer {
            padding: 2.5rem 0;
            text-align: center;
        }

        .footer-text {
            font-family: var(--mono);
            font-size: 0.75rem;
            color: var(--muted);
            letter-spacing: 0.08em;
        }

        /* ===========================
           Animations
        =========================== */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ===========================
           Responsive
        =========================== */
        @media (max-width: 520px) {
            .header-inner { flex-direction: column; gap: 1.5rem; }
            .avatar { width: 80px; height: 80px; font-size: 2rem; }
        }
    </style>
</head>
<body>

<div class="container">

    {{-- ── HEADER / HERO ── --}}
    <header>
        <div class="header-inner">

            {{-- Avatar --}}
            <div class="avatar-wrap">
                @if($profile['avatar'])
                    <img class="avatar" src="{{ asset($profile['avatar']) }}" alt="{{ $profile['name'] }}">
                @else
                    <div class="avatar">
                        {{ strtoupper(substr($profile['name'], 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="header-text">
                <p class="label">Portfolio · About Me</p>
                <h1>{{ $profile['name'] }}</h1>
                <span class="degree-badge">{{ $profile['degree'] }}</span>
                <p class="bio-text" style="margin-top:.6rem; font-size:.97rem;">{{ $profile['bio'] }}</p>
                <p class="location">{{ $profile['location'] }}</p>

                <div class="socials">
                    @if($profile['email'])
                        <a class="social-link" href="mailto:{{ $profile['email'] }}">✉ Email</a>
                    @endif
                    @if($profile['github'])
                        <a class="social-link" href="{{ $profile['github'] }}" target="_blank" rel="noopener">⌥ GitHub</a>
                    @endif
                    @if($profile['linkedin'])
                        <a class="social-link" href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener">in LinkedIn</a>
                    @endif
                    @if($profile['portfolio'])
                        <a class="social-link" href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener">↗ Portfolio</a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- ── ABOUT ME (Custom, editable) ── --}}
    <section>
        <p class="section-label">About Me</p>
        <div class="custom-about-box">
            {{-- Ubah $custom_about di AboutController untuk mengisi bagian ini --}}
            {{ $custom_about }}
        </div>
    </section>

    {{-- ── INTERESTS ── --}}
    <section>
        <p class="section-label">Interests</p>
        <div class="interests-grid">
            @foreach($interests as $item)
            <div class="interest-card">
                <span class="interest-icon">{{ $item['icon'] }}</span>
                <p class="interest-title">{{ $item['title'] }}</p>
                <p class="interest-desc">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- ── SKILLS ── --}}
    <section>
        <p class="section-label">Skills & Tools</p>
        <div class="skills-wrap">
            @foreach($skills as $group => $items)
            <div>
                <p class="skill-group-label">{{ $group }}</p>
                <div class="skill-tags">
                    @foreach($items as $skill)
                    <span class="skill-tag">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- ── FOOTER ── --}}
    <footer>
        <p class="footer-text">
            &copy; {{ date('Y') }} {{ $profile['name'] }} &mdash; Built with Laravel &amp; ♥ from {{ $profile['location'] }}
        </p>
    </footer>

</div>
</body>
</html>