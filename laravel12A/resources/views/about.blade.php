<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile['name'] }} — Company Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=IBM+Plex+Mono:wght@300;400&family=Lora:ital,wght@0,400;1,400&family=Pixelify+Sans&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold:    '#0092fa',
                        sage:    '#7a9e7e',
                        surface: '#141414',
                        muted:   '#ff3c3c',
                        cream:   '#ffffff',
                    },
                    fontFamily: {
                        serif:   ['"Playfair Display"', 'Georgia', 'serif'],
                        mono:    ['"IBM Plex Mono"', 'monospace'],
                        body:    ['"Lora"', 'Georgia', 'serif'],
                        pixel:   ['"Pixelify Sans"', 'sans-serif'],
                        poppins: ['"Poppins"', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Pixelify Sans', sans-serif; }
        .section-line::after {
            content: ''; display: inline-block; flex: 1;
            height: 1px; background: #2a2a2a; margin-left: 0.8rem; vertical-align: middle;
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-down { animation: fadeDown 0.8s ease both; }
        .anim-up   { animation: fadeUp  0.8s ease both; }
    </style>
</head>

<body class="bg-[#0d0d0d] text-cream min-h-screen overflow-x-hidden">

<div class="max-w-3xl mx-auto px-6">

    {{-- HEADER --}}
    <header class="pt-20 pb-10 border-b border-[#2a2a2a] anim-down">
        <div class="flex flex-wrap items-start gap-8">

            {{-- Avatar --}}
            <div class="shrink-0">
                @if($profile['avatar'])
                    <img src="{{ asset($profile['avatar']) }}"
                         alt="{{ $profile['name'] }}"
                         class="w-28 h-28 rounded-full border-2 border-gold object-cover">
                @else
                    <div class="w-28 h-28 rounded-full border-2 border-gold bg-surface
                                flex items-center justify-center font-pixel text-5xl text-gold">
                        {{ strtoupper(substr($profile['name'], 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-[200px]">
                <p class="font-pixel text-[0.7rem] tracking-[0.18em] uppercase text-gold mb-1">
                    Company Profile - AmbatronZ
                </p>
                <h1 class="font-pixel font-bold text-4xl text-cream leading-tight mb-2">
                    {{ $profile['name'] }}
                </h1>
                <span class="inline-block font-poppins text-xs text-sage border border-sage px-3 py-0.5 rounded-sm tracking-wide mb-3">
                    {{ $profile['degree'] }}
                </span>
                <p class="font-poppins text-cream/80 text-[0.97rem] leading-relaxed max-w-xl">
                    {{ $profile['bio'] }}
                </p>
                <p class="font-poppins text-xs text-muted mt-2">📍 {{ $profile['location'] }}</p>

                <p class="font-pixel text-[0.7rem] tracking-[0.15em] uppercase text-white mt-5 mb-2">
                    Contact Us
                </p>
                <div class="flex flex-wrap gap-4">
                    @if($profile['email'])
                        <a href="mailto:{{ $profile['email'] }}"
                           class="font-pixel text-xs text-muted border-b border-[#2a2a2a] hover:text-gold hover:border-gold transition-colors">
                            ✉ Email
                        </a>
                    @endif
                    @if($profile['github'])
                        <a href="{{ $profile['github'] }}" target="_blank" rel="noopener"
                           class="font-pixel text-xs text-muted border-b border-[#2a2a2a] hover:text-gold hover:border-gold transition-colors">
                            ⌥ GitHub
                        </a>
                    @endif
                    @if($profile['linkedin'])
                        <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener"
                           class="font-pixel text-xs text-muted border-b border-[#2a2a2a] hover:text-gold hover:border-gold transition-colors">
                            in LinkedIn
                        </a>
                    @endif
                    @if($profile['portfolio'])
                        <a href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener"
                           class="font-pixel text-xs text-muted border-b border-[#2a2a2a] hover:text-gold hover:border-gold transition-colors">
                            ↗ Portfolio
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- ABOUT --}}
    <section class="py-12 border-b border-[#2a2a2a] anim-up" style="animation-delay:.1s">
        <p class="font-pixel text-[0.7rem] tracking-[0.2em] uppercase text-gold mb-5 flex items-center section-line">
            About Us
        </p>
        <div class="bg-surface border-l-4 border-gold px-7 py-5 rounded-r text-cream/90 leading-relaxed">
            <p class="font-poppins italic">{{ $custom_about }}</p>
        </div>
    </section>

    {{-- INTERESTS --}}
    <section class="py-12 border-b border-[#2a2a2a] anim-up" style="animation-delay:.2s">
        <p class="font-pixel text-[0.7rem] tracking-[0.2em] uppercase text-gold mb-5 flex items-center section-line">
            The areas we explore.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($interests as $item)
            <div class="bg-surface border border-[#2a2a2a] rounded p-5 hover:border-gold hover:-translate-y-1 transition-all duration-200">
                <span class="text-3xl block mb-2">{{ $item['icon'] }}</span>
                <p class="font-pixel font-bold text-cream mb-1">{{ $item['title'] }}</p>
                <p class="font-poppins text-sm text-muted leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- SKILLS --}}
    <section class="py-12 border-b border-[#2a2a2a] anim-up" style="animation-delay:.3s">
        <p class="font-pixel text-[0.7rem] tracking-[0.2em] uppercase text-gold mb-5 flex items-center section-line">
            Our Skills & Tools
        </p>
        <div class="flex flex-col gap-5">
            @foreach($skills as $group => $items)
            <div>
                <p class="font-pixel text-[0.7rem] tracking-widest uppercase text-sage mb-2">{{ $group }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($items as $skill)
                    <span class="font-poppins text-xs text-cream bg-[#1c1c1c] border border-[#2a2a2a] px-3 py-1 rounded-sm hover:border-gold transition-colors">
                        {{ $skill }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="py-8 text-center">
        <p class="font-pixel text-xs text-muted tracking-wide">
            &copy; {{ date('Y') }} {{ $profile['name'] }} &mdash; Built with Laravel &amp; ♥ from {{ $profile['location'] }}
        </p>
    </footer>

</div>
</body>
</html>