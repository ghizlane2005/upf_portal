<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Événements - UPF Université Privée de Fès</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bleu-marine: #0F2B5B;
            --bleu-profond: #163A7A;
            --bleu-cyan: #1A8FD8;
            --bleu-vert-start: #0D6EFD;
            --bleu-vert-end: #20C997;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .gradient-bg {
            background: linear-gradient(135deg, var(--bleu-marine) 0%, var(--bleu-profond) 50%, var(--bleu-cyan) 100%);
        }
        .gradient-btn {
            background: linear-gradient(135deg, var(--bleu-vert-start) 0%, var(--bleu-vert-end) 100%);
        }
        .gradient-btn:hover {
            background: linear-gradient(135deg, #0b5ed7 0%, #1aa179 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
        }
        .event-card {
            overflow: hidden;
            transition: all 0.35s ease;
        }
        .event-card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.18) !important;
            box-shadow: 0 24px 48px rgba(0,0,0,0.3);
        }
        .event-card img {
            transition: transform 0.4s ease;
        }
        .event-card:hover img {
            transform: scale(1.06);
        }
        .date-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(15,43,91,0.88);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            padding: 8px 14px;
            text-align: center;
            line-height: 1;
        }
    </style>
</head>
<body class="font-sans text-white antialiased gradient-bg min-h-screen">
    @include('partials.public-nav')

    <!-- Content -->
    <div class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="text-center mb-16">
                <span class="inline-block glass-effect text-blue-300 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    Calendrier UPF
                </span>
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Événements UPF</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Une panoplie d'événements à découvrir — conférences, compétitions, cérémonies et journées sportives
                </p>
            </div>

            <!-- Featured Event (large) -->
            <div class="glass-effect event-card rounded-3xl mb-10 overflow-hidden">
                <div class="grid lg:grid-cols-2">
                    <div class="relative overflow-hidden" style="min-height:320px">
                        <img src="https://www.upf.ac.ma/photos/event/small/202642095934_web(269x268).jpg"
                             alt="Journée Portes Ouvertes 2026"
                             class="w-full h-full object-cover"
                             style="min-height:320px"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;min-height:320px;background:linear-gradient(135deg,#1e3a8a,#0e7490)" class="w-full h-full items-center justify-center">
                            <svg class="w-16 h-16 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <!-- Date overlay -->
                        <div class="date-badge">
                            <div class="text-2xl font-black text-white">25</div>
                            <div class="text-xs font-bold text-blue-300 uppercase tracking-wider">Avr</div>
                        </div>
                        <!-- Tag -->
                        <div class="absolute top-3 right-3 bg-blue-600/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Journée Portes Ouvertes
                        </div>
                    </div>
                    <div class="p-8 flex flex-col justify-center">
                        <div class="flex items-center gap-2 text-blue-300 text-sm font-semibold mb-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            25 Avril 2026 · 14h00 · Fès
                        </div>
                        <h2 class="text-3xl font-black mb-4">Journée Portes Ouvertes 2026</h2>
                        <p class="text-gray-300 text-base leading-relaxed mb-6">
                            Venez découvrir nos campus, rencontrer nos enseignants et en savoir plus sur nos programmes de formation. Une occasion unique de visiter l'université et d'échanger avec nos équipes pédagogiques.
                        </p>
                        <a href="{{ route('contact') }}" class="gradient-btn inline-flex items-center gap-2 text-white font-bold px-6 py-3 rounded-2xl transition-all duration-300 w-fit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            S'inscrire
                        </a>
                    </div>
                </div>
            </div>

            <!-- Events Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                <!-- Event: UPF Engineering Academy -->
                <div class="glass-effect event-card rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden" style="height:200px">
                        <img src="https://www.upf.ac.ma/photos/event/small/202642310145_web(269x268).jpg"
                             alt="UPF Engineering Academy 2026"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;height:200px;background:linear-gradient(135deg,#166534,#14532d)" class="w-full items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="date-badge">
                            <div class="text-xl font-black text-white">25</div>
                            <div class="text-xs font-bold text-green-300 uppercase">Avr</div>
                        </div>
                        <div class="absolute top-3 right-3 bg-green-600/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Compétition
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-black mb-2">UPF Engineering Academy 2026</h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                            Participez à notre compétition d'ingénierie et montrez vos talents en innovation et technologie.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                09h00 · Fès
                            </div>
                            <a href="{{ route('contact') }}" class="gradient-btn text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                                S'inscrire
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Event: Journée Sportive -->
                <div class="glass-effect event-card rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden" style="height:200px">
                        <img src="https://www.upf.ac.ma/photos/event/small/2026410114458_web(269x268).jpg"
                             alt="Journée Sportive 2026"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;height:200px;background:linear-gradient(135deg,#4c1d95,#5b21b6)" class="w-full items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </div>
                        <div class="date-badge">
                            <div class="text-xl font-black text-white">18</div>
                            <div class="text-xs font-bold text-purple-300 uppercase">Avr</div>
                        </div>
                        <div class="absolute top-3 right-3 bg-purple-600/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Sport
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-black mb-2">Journée Sportive 2026</h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                            Rejoignez-nous pour une journée de sport et de convivialité entre étudiants et personnel.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                18h30 · Fès
                            </div>
                            <a href="{{ route('contact') }}" class="gradient-btn text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                                S'inscrire
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Event: Conférence Inaugurale -->
                <div class="glass-effect event-card rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden" style="height:200px">
                        <img src="https://www.upf.ac.ma/photos/event/small/202512914211_web(269X268).jpg"
                             alt="Conférence Inaugurale"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;height:200px;background:linear-gradient(135deg,#1e3a8a,#1d4ed8)" class="w-full items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        </div>
                        <div class="date-badge">
                            <div class="text-xl font-black text-white">25</div>
                            <div class="text-xs font-bold text-blue-300 uppercase">Déc</div>
                        </div>
                        <div class="absolute top-3 right-3 bg-blue-800/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Conférence
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-black mb-2">Conférence Inaugurale</h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                            Conférence inaugurale avec un invité international de renom. Une soirée académique exceptionnelle.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                16h30 · Fès
                            </div>
                            <a href="{{ route('contact') }}" class="gradient-btn text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                                S'inscrire
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Event: Forum RH -->
                <div class="glass-effect event-card rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden" style="height:200px">
                        <img src="https://www.upf.ac.ma/photos/event/small/20251127104347_web(269x268).jpg"
                             alt="Forum RH 2025"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;height:200px;background:linear-gradient(135deg,#92400e,#b45309)" class="w-full items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="date-badge">
                            <div class="text-xl font-black text-white">04</div>
                            <div class="text-xs font-bold text-orange-300 uppercase">Déc</div>
                        </div>
                        <div class="absolute top-3 right-3 bg-orange-600/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Forum
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-black mb-2">Forum RH 2025</h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                            Rencontrez les professionnels des ressources humaines et découvrez les tendances du marché du travail.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                Fès
                            </div>
                            <a href="{{ route('contact') }}" class="gradient-btn text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                                S'inscrire
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Event: Fès Design Days -->
                <div class="glass-effect event-card rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden" style="height:200px">
                        <img src="https://www.upf.ac.ma/photos/news/1_20265148259_ddf26.png"
                             alt="Fès Design Days 2026"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;height:200px;background:linear-gradient(135deg,#0e7490,#0891b2)" class="w-full items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="date-badge">
                            <div class="text-xl font-black text-white">11</div>
                            <div class="text-xs font-bold text-cyan-300 uppercase">Mai</div>
                        </div>
                        <div class="absolute top-3 right-3 bg-cyan-700/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Design
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-black mb-2">Fès Design Days 2026</h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                            Des matériaux vivants à l'IA : réinventer l'architecture durable avec des experts internationaux.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                Fès
                            </div>
                            <a href="{{ route('contact') }}" class="gradient-btn text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                                S'inscrire
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Event: Coding Challenge -->
                <div class="glass-effect event-card rounded-3xl overflow-hidden">
                    <div class="relative overflow-hidden" style="height:200px">
                        <img src="https://www.upf.ac.ma/photos/news/1_202651414118_codingmaxresdefault.jpg"
                             alt="UPF Coding Challenge"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div style="display:none;height:200px;background:linear-gradient(135deg,#713f12,#92400e)" class="w-full items-center justify-center">
                            <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <div class="date-badge">
                            <div class="text-xl font-black text-white">26</div>
                            <div class="text-xs font-bold text-yellow-300 uppercase">Avr</div>
                        </div>
                        <div class="absolute top-3 right-3 bg-yellow-600/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full">
                            Compétition
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-black mb-2">UPF Coding Challenge — 9ème édition</h3>
                        <p class="text-gray-300 text-sm mb-4 line-clamp-2">
                            30+ équipes nationales et internationales s'affrontent sur des problèmes algorithmiques complexes.
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                Fès
                            </div>
                            <a href="{{ route('contact') }}" class="gradient-btn text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                                S'inscrire
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Past events row (smaller) -->
            <div class="mb-10">
                <h2 class="text-2xl font-black mb-6 flex items-center gap-3">
                    <span class="w-8 h-1 rounded-full bg-blue-400 inline-block"></span>
                    Événements passés
                </h2>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <!-- Cérémonie Diplômes -->
                    <div class="glass-effect event-card rounded-2xl overflow-hidden">
                        <div class="relative overflow-hidden" style="height:140px">
                            <img src="https://www.upf.ac.ma/photos/news/1_202611914539_cer2026.png"
                                 alt="Remise des Diplômes 2026"
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div style="display:none;height:140px;background:linear-gradient(135deg,#831843,#9d174d)" class="w-full items-center justify-center">
                                <svg class="w-8 h-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-2 left-3 text-xs font-bold text-white">Jan 2026</div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm font-bold line-clamp-2">Cérémonie de Remise des Diplômes 2026</p>
                        </div>
                    </div>

                    <!-- Conférence Alejandro Aravena -->
                    <div class="glass-effect event-card rounded-2xl overflow-hidden">
                        <div class="relative overflow-hidden" style="height:140px">
                            <img src="https://www.upf.ac.ma/photos/news/1_20261273630_aleja.png"
                                 alt="Conférence Alejandro Aravena"
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div style="display:none;height:140px;background:linear-gradient(135deg,#1e3a8a,#1d4ed8)" class="w-full items-center justify-center">
                                <svg class="w-8 h-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-2 left-3 text-xs font-bold text-white">Déc 2025</div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm font-bold line-clamp-2">Conférence Inaugurale — Alejandro Aravena</p>
                        </div>
                    </div>

                    <!-- AII Launch -->
                    <div class="glass-effect event-card rounded-2xl overflow-hidden">
                        <div class="relative overflow-hidden" style="height:140px">
                            <img src="https://www.upf.ac.ma/photos/news/1_20259261757_Aziz-Lahlou-508x300.jpg"
                                 alt="American International Institute"
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div style="display:none;height:140px;background:linear-gradient(135deg,#1e3a8a,#0e7490)" class="w-full items-center justify-center">
                                <svg class="w-8 h-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-2 left-3 text-xs font-bold text-white">Sep 2025</div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm font-bold line-clamp-2">Lancement — American International Institute</p>
                        </div>
                    </div>

                    <!-- UPF ASU -->
                    <div class="glass-effect event-card rounded-2xl overflow-hidden">
                        <div class="relative overflow-hidden" style="height:140px">
                            <img src="https://www.upf.ac.ma/photos/news/1_2025714174338_asuupfaii.png"
                                 alt="UPF ASU Partnership"
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div style="display:none;height:140px;background:linear-gradient(135deg,#312e81,#4338ca)" class="w-full items-center justify-center">
                                <svg class="w-8 h-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute bottom-2 left-3 text-xs font-bold text-white">Jul 2025</div>
                        </div>
                        <div class="p-4">
                            <p class="text-sm font-bold line-clamp-2">Partenariat UPF — Arizona State University</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- CTA Section -->
            <div class="glass-effect rounded-3xl p-8 text-center">
                <h2 class="text-3xl font-bold mb-4">Vous souhaitez organiser un événement ?</h2>
                <p class="text-gray-300 mb-6">
                    Contactez-nous pour proposer ou participer à nos événements.
                </p>
                <a href="{{ route('contact') }}" class="gradient-btn inline-block text-white font-bold px-8 py-4 rounded-2xl transition-all duration-300">
                    Nous Contacter
                </a>
            </div>

        </div>
    </div>

    @include('partials.public-footer')
</body>
</html>
