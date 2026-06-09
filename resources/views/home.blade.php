<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('public.nav_home') }} - UPF</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --upf-blue:   #0F2B5B;
            --upf-mid:    #163A7A;
            --upf-cyan:   #1A8FD8;
            --upf-green:  #20C997;
        }

        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--upf-blue); overflow-x: hidden; }

        /* ===== GLASS ===== */
        .glass {
            background: rgba(255,255,255,.10);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,.18);
        }
        .glass-dark {
            background: rgba(10,25,55,.55);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,.10);
        }

        /* ===== GRADIENT BG ===== */
        .site-bg {
            background: linear-gradient(145deg, #071528 0%, #0F2B5B 40%, #163A7A 70%, #0e4d6e 100%);
            min-height: 100vh;
        }

        /* ===== GRADIENT BUTTON ===== */
        .btn-grad {
            background: linear-gradient(135deg, #0D6EFD, #20C997);
            transition: all .3s ease;
        }
        .btn-grad:hover {
            background: linear-gradient(135deg, #0b5ed7, #1aa179);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(13,110,253,.35);
        }

        /* ===== HERO SLIDER ===== */
        .hero-slide { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease; }
        .hero-slide.active { opacity: 1; }

        /* ===== FLOATING ORBS ===== */
        .orb {
            position: fixed; border-radius: 50%;
            filter: blur(80px); pointer-events: none; z-index: 0;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }
        @keyframes orbFloat {
            0%   { transform: translate(0,0) scale(1); }
            100% { transform: translate(30px,20px) scale(1.1); }
        }

        /* ===== SCROLL ANIMATIONS ===== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity .7s ease, transform .7s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-left  { opacity:0; transform:translateX(-50px); transition: opacity .7s ease, transform .7s ease; }
        .reveal-right { opacity:0; transform:translateX(50px);  transition: opacity .7s ease, transform .7s ease; }
        .reveal-left.visible, .reveal-right.visible { opacity:1; transform:translateX(0); }

        /* Staggered delay helpers */
        .delay-100 { transition-delay: .1s; }
        .delay-200 { transition-delay: .2s; }
        .delay-300 { transition-delay: .3s; }
        .delay-400 { transition-delay: .4s; }
        .delay-500 { transition-delay: .5s; }

        /* ===== PHOTO GALLERY MASONRY ===== */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(2, 220px);
            gap: 12px;
        }
        .photo-grid .big   { grid-column: span 2; grid-row: span 2; }
        .photo-grid .tall  { grid-row: span 2; }
        .photo-item {
            overflow: hidden;
            border-radius: 16px;
            position: relative;
            cursor: pointer;
        }
        .photo-item img {
            width:100%; height:100%; object-fit: cover;
            transition: transform .5s ease;
        }
        .photo-item:hover img { transform: scale(1.07); }
        .photo-item::after {
            content:''; position:absolute; inset:0;
            background: linear-gradient(to top, rgba(0,0,0,.5) 0%, transparent 60%);
        }
        .photo-item .caption {
            position:absolute; bottom:12px; left:14px; right:14px;
            color:#fff; font-size:.75rem; font-weight:600;
            z-index:2; text-shadow: 0 1px 4px rgba(0,0,0,.6);
        }

        /* ===== NEWS CARDS ===== */
        .news-card {
            overflow: hidden; transition: transform .35s ease, box-shadow .35s ease;
        }
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 56px rgba(0,0,0,.35);
        }
        .news-card img { transition: transform .5s ease; }
        .news-card:hover img { transform: scale(1.05); }

        /* ===== STAT COUNTER ===== */
        .stat-counter { font-variant-numeric: tabular-nums; }

        /* ===== TICKER ===== */
        .ticker-wrap { overflow: hidden; }
        .ticker-inner {
            display: flex; gap: 48px; white-space: nowrap;
            animation: ticker 28s linear infinite;
        }
        @keyframes ticker {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ===== SECTION TITLE ===== */
        .section-tag {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: .7rem; font-weight: 700; letter-spacing: .15em;
            text-transform: uppercase; color: #60a5fa;
        }
        .section-tag::before {
            content:''; display:block; width:24px; height:2px;
            background: linear-gradient(90deg, #60a5fa, #34d399);
            border-radius:2px;
        }

        /* ===== GALLERY LIGHTBOX ===== */
        #lightbox {
            position:fixed; inset:0; background:rgba(0,0,0,.9);
            z-index:9999; display:none;
            align-items:center; justify-content:center;
        }
        #lightbox.open { display:flex; }
        #lightbox img { max-width:90vw; max-height:88vh; border-radius:12px; }

        /* ===== RESPONSIVE ===== */
        @media(max-width:768px){
            .photo-grid { grid-template-columns: repeat(2,1fr); grid-template-rows: repeat(3,160px); }
            .photo-grid .big { grid-column:span 2; grid-row:span 1; }
        }
    </style>
</head>
<body class="site-bg text-white antialiased">

    <!-- Floating orbs -->
    <div class="orb w-96 h-96 bg-blue-600/20 top-0 left-0"></div>
    <div class="orb w-80 h-80 bg-cyan-500/15 top-1/2 right-0" style="animation-delay:-6s"></div>
    <div class="orb w-64 h-64 bg-green-500/10 bottom-0 left-1/3" style="animation-delay:-3s"></div>

    @include('partials.public-nav')

    <!-- ============================================================
         HERO — Full-height slider with real UPF photos
    ============================================================ -->
    <section class="relative min-h-screen flex items-center overflow-hidden" id="hero">

        <!-- Slider background -->
        <div class="absolute inset-0 z-0">
            @php
            $slides = [
                ['img'=>'https://www.upf.ac.ma/photos/news/1_20265148259_ddf26.png',           'label'=>'Fès Design Days 2026'],
                ['img'=>'https://www.upf.ac.ma/photos/news/1_202651414118_codingmaxresdefault.jpg','label'=>'UPF Coding Challenge 2026'],
                ['img'=>'https://www.upf.ac.ma/photos/news/1_20264981751_UPFakalay.jpg',        'label'=>'Patrimoine & Architecture'],
                ['img'=>'https://www.upf.ac.ma/photos/news/1_202611914539_cer2026.png',         'label'=>'Cérémonie de Diplômes 2026'],
                ['img'=>'https://www.upf.ac.ma/photos/news/1_20261273630_aleja.png',            'label'=>'Conférence Inaugurale'],
            ];
            @endphp
            @foreach($slides as $i => $slide)
            <div class="hero-slide {{ $i===0 ? 'active' : '' }}" data-slide="{{ $i }}">
                <img src="{{ $slide['img'] }}" alt="{{ $slide['label'] }}"
                     class="w-full h-full object-cover"
                     onerror="this.parentElement.style.background='linear-gradient(135deg,#071528,#163A7A)'">
                <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(7,21,40,.85) 0%,rgba(15,43,91,.6) 50%,rgba(26,143,216,.2) 100%)"></div>
            </div>
            @endforeach
        </div>

        <!-- Slide dots -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            @foreach($slides as $i => $slide)
            <button onclick="goSlide({{ $i }})" data-dot="{{ $i }}"
                class="w-2.5 h-2.5 rounded-full border border-white/50 transition-all duration-300 {{ $i===0 ? 'bg-white scale-125' : 'bg-white/30' }}"></button>
            @endforeach
        </div>

        <!-- Slide label -->
        <div class="absolute bottom-16 right-8 z-20 hidden md:block">
            <span id="slide-label" class="glass text-xs font-semibold px-4 py-2 rounded-full text-blue-200">
                {{ $slides[0]['label'] }}
            </span>
        </div>

        <!-- Hero content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 w-full">
            <div class="max-w-3xl">
                <!-- Tag -->
                <div class="reveal mb-6">
                    <span class="glass text-blue-300 px-4 py-2 rounded-full text-sm font-bold tracking-wide inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        {{ __('public.home_badge') }}
                    </span>
                </div>

                <!-- Title -->
                <h1 class="reveal delay-100 text-5xl md:text-7xl font-black leading-tight mb-6 tracking-tight">
                    {!! str_replace("l'État", '<span class="text-transparent bg-clip-text" style="background:linear-gradient(90deg,#60a5fa,#34d399)">l\'État</span>', __('public.home_title')) !!}
                </h1>

                <!-- Subtitle -->
                <p class="reveal delay-200 text-lg md:text-xl text-blue-100/80 leading-relaxed mb-10 max-w-2xl">
                    {{ __('public.home_subtitle') }}
                </p>

                <!-- CTA Buttons -->
                <div class="reveal delay-300 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('login') }}"
                       class="btn-grad text-white font-bold px-8 py-4 rounded-2xl text-center text-base shadow-lg inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        {{ __('public.home_btn_portal') }}
                    </a>
                    <a href="{{ route('presentation') }}"
                       class="glass text-white font-semibold px-8 py-4 rounded-2xl hover:bg-white/20 transition-all duration-300 text-center text-base inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ __('public.home_btn_discover') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll hint -->
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center gap-1 animate-bounce">
            <svg class="w-5 h-5 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </section>

    <!-- ============================================================
         TICKER — News scrolling bar
    ============================================================ -->
    <div class="relative z-10 border-y border-white/10 py-3 overflow-hidden" style="background:rgba(13,110,253,.15)">
        <div class="ticker-wrap">
            <div class="ticker-inner">
                @php $items = [
                    '🎓 Journée Portes Ouvertes 2026 — 25 Avril · Fès',
                    '🏆 UPF Engineering Academy 2026 — 25 Avril',
                    '💻 9ème UPF Coding Challenge — Plus de 30 équipes',
                    '🌍 Partenariat UPF × Arizona State University',
                    '🏛️ Fès Design Days 2026 — Architecture durable & IA',
                    '🎓 Cérémonie de Remise des Diplômes 2026 — Promotion exceptionnelle',
                    '📅 Inscriptions 2026-2027 ouvertes — Rejoignez l\'UPF',
                ]; @endphp
                @foreach(array_merge($items, $items) as $item)
                    <span class="text-sm font-medium text-blue-200 whitespace-nowrap">{{ $item }}</span>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ============================================================
         STATS SECTION
    ============================================================ -->
    <section class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @php $stats = [
                    ['val'=>5000, 'suffix'=>'+', 'label'=> __('public.home_stats_students'),  'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color'=>'#60a5fa'],
                    ['val'=>4,    'suffix'=>'',  'label'=> __('public.home_stats_faculties'), 'icon'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color'=>'#34d399'],
                    ['val'=>100,  'suffix'=>'+', 'label'=> __('public.home_stats_teachers'),  'icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'color'=>'#f59e0b'],
                    ['val'=>95,   'suffix'=>'%', 'label'=>'Taux d\'insertion',                 'icon'=>'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'color'=>'#a78bfa'],
                ]; @endphp

                @foreach($stats as $idx => $stat)
                <div class="reveal delay-{{ ($idx+1)*100 }} glass rounded-3xl p-6 text-center relative overflow-hidden group hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl"
                         style="background:radial-gradient(circle at center, {{ $stat['color'] }}22 0%, transparent 70%)"></div>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center mx-auto mb-4"
                         style="background:{{ $stat['color'] }}22; color:{{ $stat['color'] }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="stat-counter text-4xl font-black mb-1" style="color:{{ $stat['color'] }}"
                         data-target="{{ $stat['val'] }}" data-suffix="{{ $stat['suffix'] }}">
                        0{{ $stat['suffix'] }}
                    </div>
                    <p class="text-blue-200/80 text-sm font-medium">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============================================================
         PHOTO GALLERY — Vraies photos UPF en mosaïque
    ============================================================ -->
    <section class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Section header -->
            <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <div class="section-tag mb-3">Galerie UPF</div>
                    <h2 class="text-4xl md:text-5xl font-black leading-tight">
                        La vie sur<br>
                        <span class="text-transparent bg-clip-text" style="background:linear-gradient(90deg,#60a5fa,#34d399)">
                            notre campus
                        </span>
                    </h2>
                </div>
                <a href="{{ route('evenements') }}"
                   class="glass hover:bg-white/20 transition-all text-sm font-bold px-6 py-3 rounded-2xl flex items-center gap-2 self-start md:self-auto">
                    Voir les événements
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Masonry photo grid -->
            <div class="photo-grid reveal">
                @php $gallery = [
                    ['img'=>'https://www.upf.ac.ma/photos/news/1_20265148259_ddf26.png',              'cap'=>'Fès Design Days 2026',              'big'=>true],
                    ['img'=>'https://www.upf.ac.ma/photos/news/1_202651414118_codingmaxresdefault.jpg','cap'=>'UPF Coding Challenge 2026',          'big'=>false],
                    ['img'=>'https://www.upf.ac.ma/photos/news/1_20264981751_UPFakalay.jpg',          'cap'=>'Architecture & Patrimoine',          'big'=>false],
                    ['img'=>'https://www.upf.ac.ma/photos/news/1_202611914539_cer2026.png',           'cap'=>'Cérémonie de Diplômes 2026',         'big'=>false],
                    ['img'=>'https://www.upf.ac.ma/photos/news/1_20261273630_aleja.png',              'cap'=>'Conférence Inaugurale — Aravena',    'big'=>false],
                ]; @endphp

                @foreach($gallery as $i => $photo)
                <div class="photo-item {{ $i===0 ? 'big' : '' }}"
                     onclick="openLightbox('{{ $photo['img'] }}','{{ $photo['cap'] }}')"
                     style="animation-delay:{{ $i*80 }}ms">
                    <img src="{{ $photo['img'] }}" alt="{{ $photo['cap'] }}"
                         loading="lazy"
                         onerror="this.parentElement.style.background='linear-gradient(135deg,#1e3a8a,#0e7490)';this.style.display='none'">
                    <div class="caption">{{ $photo['cap'] }}</div>
                    <!-- Hover overlay icon -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300 z-10"
                         style="background:rgba(0,0,0,.3)">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center"
                             style="background:rgba(255,255,255,.25);backdrop-filter:blur(8px)">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                            </svg>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============================================================
         FACULTIES — Cards with hover effects
    ============================================================ -->
    <section class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="reveal text-center mb-14">
                <div class="section-tag justify-center mb-3">Établissements</div>
                <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('public.home_faculties_title') }}</h2>
                <p class="text-blue-200/70 text-lg max-w-2xl mx-auto">{{ __('public.home_faculties_subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php $faculties = [
                    ['svg_color'=>'#1e3a8a', 'svg_type'=>'fsi', 'name'=>'fsi_name', 'desc'=>'fsi_desc', 'accent'=>'#60a5fa', 'route'=>'filieres'],
                    ['svg_color'=>'#c0392b', 'svg_type'=>'fbs', 'name'=>'fbs_name', 'desc'=>'fbs_desc', 'accent'=>'#f87171', 'route'=>'filieres'],
                    ['svg_color'=>'#1e3a8a', 'svg_type'=>'esmab','name'=>'esmab_name','desc'=>'esmab_desc','accent'=>'#a78bfa','route'=>'filieres'],
                    ['svg_color'=>'#0e7490', 'svg_type'=>'sante','name'=>'sante_name','desc'=>'sante_desc','accent'=>'#34d399','route'=>'filieres'],
                ]; @endphp

                @foreach($faculties as $idx => $fac)
                <a href="{{ route($fac['route']) }}"
                   class="reveal delay-{{ ($idx+1)*100 }} group glass rounded-3xl p-6 flex flex-col gap-4 hover:scale-105 hover:bg-white/15 transition-all duration-350 cursor-pointer">

                    <!-- Logo SVG -->
                    <div class="h-14 flex items-center">
                        @if($fac['svg_type'] === 'fsi')
                        <svg viewBox="0 0 340 90" xmlns="http://www.w3.org/2000/svg" class="h-12 w-auto">
                            <rect x="0" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/><text x="26" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">U</text>
                            <rect x="56" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/><text x="82" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">P</text>
                            <rect x="112" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/><text x="138" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">F</text>
                            <rect x="166" y="44" width="10" height="10" rx="1" fill="#1e3a8a"/>
                            <text x="2" y="82" font-family="Arial,sans-serif" font-size="16" fill="#94a3b8" letter-spacing="0.3">University</text>
                            <line x1="188" y1="4" x2="188" y2="70" stroke="#1e3a8a" stroke-width="2.5"/>
                            <text x="198" y="22" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#1e3a8a" letter-spacing="1.2">FACULTÉ</text>
                            <text x="198" y="40" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#1e3a8a" letter-spacing="1.2">DES SCIENCES</text>
                            <text x="198" y="58" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#1e3a8a" letter-spacing="1.2">DE L'INGÉNIEUR</text>
                        </svg>
                        @elseif($fac['svg_type'] === 'fbs')
                        <svg viewBox="0 0 300 75" xmlns="http://www.w3.org/2000/svg" class="h-12 w-auto">
                            <rect x="0" y="0" width="30" height="30" rx="1" fill="#c0392b"/><rect x="4" y="18" width="12" height="12" rx="1" fill="white"/>
                            <text x="36" y="38" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="#c0392b" letter-spacing="2">UPF</text>
                            <line x1="162" y1="4" x2="162" y2="55" stroke="#c0392b" stroke-width="2"/>
                            <text x="172" y="20" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="#c0392b" letter-spacing="0.5">FÈS</text>
                            <text x="172" y="38" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="#c0392b" letter-spacing="0.5">BUSINESS</text>
                            <text x="172" y="56" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="#c0392b" letter-spacing="0.5">SCHOOL</text>
                        </svg>
                        @elseif($fac['svg_type'] === 'esmab')
                        <svg viewBox="0 0 300 80" xmlns="http://www.w3.org/2000/svg" class="h-12 w-auto">
                            <rect x="0" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/><text x="26" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">U</text>
                            <rect x="56" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/><text x="82" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">P</text>
                            <rect x="112" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/><text x="138" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">F</text>
                            <rect x="166" y="44" width="10" height="10" rx="1" fill="#1e3a8a"/>
                            <text x="2" y="78" font-family="Arial,sans-serif" font-size="15" fill="#94a3b8" letter-spacing="0.3">University</text>
                            <line x1="188" y1="4" x2="188" y2="68" stroke="#1e3a8a" stroke-width="2.5"/>
                            <text x="196" y="18" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">ÉCOLE SUPÉRIEURE</text>
                            <text x="196" y="33" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">DES MÉTIERS DE</text>
                            <text x="196" y="48" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">L'ARCHITECTURE</text>
                            <text x="196" y="63" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">ET DU BÂTIMENT</text>
                        </svg>
                        @else
                        <svg viewBox="0 0 300 80" xmlns="http://www.w3.org/2000/svg" class="h-12 w-auto">
                            <rect x="0" y="0" width="52" height="60" rx="2" fill="#0e7490"/><text x="26" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">U</text>
                            <rect x="56" y="0" width="52" height="60" rx="2" fill="#0e7490"/><text x="82" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">P</text>
                            <rect x="112" y="0" width="52" height="60" rx="2" fill="#0e7490"/><text x="138" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">F</text>
                            <rect x="166" y="44" width="10" height="10" rx="1" fill="#0e7490"/>
                            <text x="2" y="78" font-family="Arial,sans-serif" font-size="15" fill="#94a3b8" letter-spacing="0.3">University</text>
                            <line x1="188" y1="4" x2="188" y2="68" stroke="#0e7490" stroke-width="2.5"/>
                            <text x="196" y="18" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">FACULTÉ DES SCIENCES</text>
                            <text x="196" y="33" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">PARAMÉDICALES</text>
                            <text x="196" y="48" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">ET TECHNIQUES</text>
                            <text x="196" y="63" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">DE SANTÉ</text>
                        </svg>
                        @endif
                    </div>

                    <div class="flex-1">
                        <h3 class="font-black text-lg mb-1 group-hover:text-white transition-colors"
                            style="color:{{ $fac['accent'] }}">{{ __('public.'.$fac['name']) }}</h3>
                        <p class="text-blue-200/70 text-sm">{{ __('public.'.$fac['desc']) }}</p>
                    </div>

                    <div class="flex items-center gap-1 text-xs font-bold" style="color:{{ $fac['accent'] }}">
                        <span>Découvrir</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============================================================
         NEWS — Latest UPF news with real photos
    ============================================================ -->
    <section class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <div class="section-tag mb-3">Actualités</div>
                    <h2 class="text-4xl md:text-5xl font-black">
                        Dernières<br>
                        <span class="text-transparent bg-clip-text" style="background:linear-gradient(90deg,#f59e0b,#ef4444)">
                            nouvelles
                        </span>
                    </h2>
                </div>
                <a href="{{ route('actualites') }}"
                   class="glass hover:bg-white/20 transition-all text-sm font-bold px-6 py-3 rounded-2xl flex items-center gap-2 self-start md:self-auto">
                    Toutes les actualités
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            @php $news = [
                ['img'=>'https://www.upf.ac.ma/photos/news/1_20265148259_ddf26.png',
                 'date'=>'11 Mai 2026', 'tag'=>'Architecture',
                 'title'=>'Fès Design Days 2026 : matériaux vivants à l\'IA',
                 'desc'=>'Exploration de nouvelles approches de l\'architecture durable avec des spécialistes internationaux.'],
                ['img'=>'https://www.upf.ac.ma/photos/news/1_202651414118_codingmaxresdefault.jpg',
                 'date'=>'26 Avr 2026', 'tag'=>'Technologie',
                 'title'=>'9ème UPF Coding Challenge — L\'innovation à l\'honneur',
                 'desc'=>'Plus de 30 équipes nationales et internationales s\'affrontent dans la compétition de programmation.'],
                ['img'=>'https://www.upf.ac.ma/photos/news/1_20264981751_UPFakalay.jpg',
                 'date'=>'1 Avr 2026', 'tag'=>'Patrimoine',
                 'title'=>'L\'UPF contribue à préserver le patrimoine de Tétouan',
                 'desc'=>'Publication d\'un ouvrage inédit sur l\'architecture urbaine du nord du Maroc.'],
            ]; @endphp

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($news as $idx => $n)
                <article class="reveal delay-{{ ($idx+1)*100 }} news-card glass rounded-3xl overflow-hidden flex flex-col group">
                    <div class="relative overflow-hidden" style="height:220px">
                        <img src="{{ $n['img'] }}" alt="{{ $n['title'] }}"
                             class="w-full h-full object-cover"
                             onerror="this.parentElement.style.background='linear-gradient(135deg,#1e3a8a,#0e7490)';this.style.display='none'">
                        <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(7,21,40,.7) 0%,transparent 60%)"></div>
                        <span class="absolute top-4 left-4 text-xs font-bold px-3 py-1.5 rounded-full"
                              style="background:rgba(96,165,250,.25);color:#93c5fd;backdrop-filter:blur(8px);border:1px solid rgba(96,165,250,.3)">
                            {{ $n['tag'] }}
                        </span>
                    </div>
                    <div class="p-6 flex flex-col flex-1 gap-3">
                        <p class="text-xs text-blue-300/70 font-semibold">{{ $n['date'] }}</p>
                        <h3 class="font-black text-lg leading-snug group-hover:text-blue-300 transition-colors">{{ $n['title'] }}</h3>
                        <p class="text-blue-100/60 text-sm leading-relaxed flex-1">{{ $n['desc'] }}</p>
                        <a href="{{ route('actualites') }}"
                           class="mt-2 flex items-center gap-1.5 text-sm font-bold text-blue-400 hover:text-blue-300 transition-colors">
                            Lire la suite
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============================================================
         CTA BAND
    ============================================================ -->
    <section class="relative z-10 py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto">
            <div class="reveal relative overflow-hidden rounded-[2.5rem] p-12 text-center"
                 style="background:linear-gradient(135deg,#0d3fa6 0%,#0c6b5e 100%)">
                <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full"
                     style="background:rgba(255,255,255,.06);filter:blur(40px)"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 w-48 h-48 rounded-full"
                     style="background:rgba(52,211,153,.1);filter:blur(40px)"></div>
                <span class="glass text-green-300 px-4 py-2 rounded-full text-xs font-bold tracking-widest uppercase inline-block mb-6">
                    Inscriptions 2026-2027 ouvertes
                </span>
                <h2 class="text-4xl md:text-5xl font-black mb-4">Rejoignez l'UPF aujourd'hui</h2>
                <p class="text-blue-100/80 text-lg mb-10 max-w-xl mx-auto">
                    Commencez votre parcours dans l'une des meilleures universités privées du Maroc.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('admissions') }}"
                       class="btn-grad text-white font-black px-10 py-4 rounded-2xl shadow-xl text-base inline-flex items-center gap-2 justify-center">
                        Déposer ma candidature
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ route('contact') }}"
                       class="glass hover:bg-white/20 transition-all text-white font-bold px-10 py-4 rounded-2xl text-base inline-flex items-center gap-2 justify-center">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.public-footer')

    <!-- ============================================================
         LIGHTBOX
    ============================================================ -->
    <div id="lightbox" onclick="closeLightbox()">
        <div class="relative" onclick="event.stopPropagation()">
            <img id="lightbox-img" src="" alt="">
            <p id="lightbox-cap" class="text-center text-sm text-white/70 mt-3"></p>
            <button onclick="closeLightbox()"
                    class="absolute -top-4 -right-4 w-9 h-9 rounded-full flex items-center justify-center text-white"
                    style="background:rgba(255,255,255,.2)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <script>
    // ===== HERO SLIDER =====
    let currentSlide = 0;
    const slideLabels = @json(array_column($slides, 'label'));
    const totalSlides = {{ count($slides) }};
    let sliderTimer;

    function goSlide(n) {
        document.querySelectorAll('.hero-slide').forEach((s,i) => {
            s.classList.toggle('active', i === n);
        });
        document.querySelectorAll('[data-dot]').forEach((d,i) => {
            d.classList.toggle('bg-white', i === n);
            d.classList.toggle('scale-125', i === n);
            d.classList.toggle('bg-white/30', i !== n);
        });
        const label = document.getElementById('slide-label');
        if(label) label.textContent = slideLabels[n];
        currentSlide = n;
    }

    function nextSlide() {
        goSlide((currentSlide + 1) % totalSlides);
    }

    sliderTimer = setInterval(nextSlide, 5000);

    // ===== SCROLL REVEAL =====
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if(e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el => observer.observe(el));

    // ===== STAT COUNTERS =====
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if(!e.isIntersecting) return;
            const el = e.target;
            const target = parseInt(el.dataset.target);
            const suffix = el.dataset.suffix || '';
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 60));
            const timer = setInterval(() => {
                current = Math.min(current + step, target);
                el.textContent = current.toLocaleString('fr-FR') + suffix;
                if(current >= target) clearInterval(timer);
            }, 25);
            counterObserver.unobserve(el);
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.stat-counter').forEach(el => counterObserver.observe(el));

    // ===== LIGHTBOX =====
    function openLightbox(src, cap) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-cap').textContent = cap;
        document.getElementById('lightbox').classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightbox').classList.remove('open');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => { if(e.key === 'Escape') closeLightbox(); });
    </script>
</body>
</html>
