<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('public.nav_filieres') }} - UPF</title>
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
    </style>
</head>
<body class="font-sans text-white antialiased gradient-bg min-h-screen">

    @include('partials.public-nav')

    <!-- Content -->
    <div class="pt-32 pb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">{{ __('public.filieres_title') }}</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    {{ __('public.filieres_subtitle') }}
                </p>
            </div>

            <!-- Faculties Grid -->
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <!-- Faculté des Sciences de l'Ingénieur -->
                <div class="glass-effect rounded-3xl p-8 hover:bg-white/20 transition-all duration-300">
                    <svg viewBox="0 0 340 90" xmlns="http://www.w3.org/2000/svg" class="h-14 w-auto mb-5">
                        <rect x="0" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/>
                        <text x="26" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">U</text>
                        <rect x="56" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/>
                        <text x="82" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">P</text>
                        <rect x="112" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/>
                        <text x="138" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">F</text>
                        <rect x="166" y="44" width="10" height="10" rx="1" fill="#1e3a8a"/>
                        <text x="2" y="82" font-family="Arial,sans-serif" font-size="16" fill="#94a3b8" letter-spacing="0.3">University</text>
                        <line x1="188" y1="4" x2="188" y2="70" stroke="#1e3a8a" stroke-width="2.5"/>
                        <text x="198" y="22" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#1e3a8a" letter-spacing="1.2">FACULTÉ</text>
                        <text x="198" y="40" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#1e3a8a" letter-spacing="1.2">DES SCIENCES</text>
                        <text x="198" y="58" font-family="Arial,sans-serif" font-size="13" font-weight="bold" fill="#1e3a8a" letter-spacing="1.2">DE L'INGÉNIEUR</text>
                    </svg>
                    <h2 class="text-2xl font-bold mb-4">{{ __('public.fsi_name') }}</h2>
                    <p class="text-gray-300 mb-6">{{ __('public.fsi_full_desc') }}</p>
                    <div class="space-y-2 mb-6">
                        @foreach(['fsi_s1','fsi_s2','fsi_s3','fsi_s4'] as $s)
                        <div class="flex items-center gap-2">
                            <span class="text-blue-400">✓</span>
                            <span class="text-gray-200">{{ __('public.'.$s) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admissions') }}" class="gradient-btn inline-block text-white font-bold px-6 py-3 rounded-xl transition-all duration-300">
                        {{ __('public.btn_apply') }}
                    </a>
                </div>

                <!-- Fès Business School -->
                <div class="glass-effect rounded-3xl p-8 hover:bg-white/20 transition-all duration-300">
                    <svg viewBox="0 0 300 75" xmlns="http://www.w3.org/2000/svg" class="h-14 w-auto mb-5">
                        <rect x="0" y="0" width="30" height="30" rx="1" fill="#c0392b"/>
                        <rect x="4" y="18" width="12" height="12" rx="1" fill="white"/>
                        <text x="36" y="38" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="#c0392b" letter-spacing="2">UPF</text>
                        <line x1="162" y1="4" x2="162" y2="55" stroke="#c0392b" stroke-width="2"/>
                        <text x="172" y="20" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="#c0392b" letter-spacing="0.5">FÈS</text>
                        <text x="172" y="38" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="#c0392b" letter-spacing="0.5">BUSINESS</text>
                        <text x="172" y="56" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="#c0392b" letter-spacing="0.5">SCHOOL</text>
                    </svg>
                    <h2 class="text-2xl font-bold mb-4">{{ __('public.fbs_name') }}</h2>
                    <p class="text-gray-300 mb-6">{{ __('public.fbs_full_desc') }}</p>
                    <div class="space-y-2 mb-6">
                        @foreach(['fbs_s1','fbs_s2','fbs_s3','fbs_s4'] as $s)
                        <div class="flex items-center gap-2">
                            <span class="text-green-400">✓</span>
                            <span class="text-gray-200">{{ __('public.'.$s) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admissions') }}" class="gradient-btn inline-block text-white font-bold px-6 py-3 rounded-xl transition-all duration-300">
                        {{ __('public.btn_apply') }}
                    </a>
                </div>

                <!-- École de l'Architecture et du Bâtiment -->
                <div class="glass-effect rounded-3xl p-8 hover:bg-white/20 transition-all duration-300">
                    <svg viewBox="0 0 300 80" xmlns="http://www.w3.org/2000/svg" class="h-14 w-auto mb-5">
                        <rect x="0" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/>
                        <text x="26" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">U</text>
                        <rect x="56" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/>
                        <text x="82" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">P</text>
                        <rect x="112" y="0" width="52" height="60" rx="2" fill="#1e3a8a"/>
                        <text x="138" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">F</text>
                        <rect x="166" y="44" width="10" height="10" rx="1" fill="#1e3a8a"/>
                        <text x="2" y="78" font-family="Arial,sans-serif" font-size="15" fill="#94a3b8" letter-spacing="0.3">University</text>
                        <line x1="188" y1="4" x2="188" y2="68" stroke="#1e3a8a" stroke-width="2.5"/>
                        <text x="196" y="18" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">ÉCOLE SUPÉRIEURE</text>
                        <text x="196" y="33" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">DES MÉTIERS DE</text>
                        <text x="196" y="48" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">L'ARCHITECTURE</text>
                        <text x="196" y="63" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#1e3a8a" letter-spacing="0.6">ET DU BÂTIMENT</text>
                    </svg>
                    <h2 class="text-2xl font-bold mb-4">{{ __('public.esmab_name') }}</h2>
                    <p class="text-gray-300 mb-6">{{ __('public.esmab_full_desc') }}</p>
                    <div class="space-y-2 mb-6">
                        @foreach(['esmab_s1','esmab_s2','esmab_s3','esmab_s4'] as $s)
                        <div class="flex items-center gap-2">
                            <span class="text-blue-400">✓</span>
                            <span class="text-gray-200">{{ __('public.'.$s) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admissions') }}" class="gradient-btn inline-block text-white font-bold px-6 py-3 rounded-xl transition-all duration-300">
                        {{ __('public.btn_apply') }}
                    </a>
                </div>

                <!-- Sciences Paramédicales et Santé -->
                <div class="glass-effect rounded-3xl p-8 hover:bg-white/20 transition-all duration-300">
                    <svg viewBox="0 0 300 80" xmlns="http://www.w3.org/2000/svg" class="h-14 w-auto mb-5">
                        <rect x="0" y="0" width="52" height="60" rx="2" fill="#0e7490"/>
                        <text x="26" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">U</text>
                        <rect x="56" y="0" width="52" height="60" rx="2" fill="#0e7490"/>
                        <text x="82" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">P</text>
                        <rect x="112" y="0" width="52" height="60" rx="2" fill="#0e7490"/>
                        <text x="138" y="46" font-family="Georgia,serif" font-size="42" font-weight="bold" fill="white" text-anchor="middle">F</text>
                        <rect x="166" y="44" width="10" height="10" rx="1" fill="#0e7490"/>
                        <text x="2" y="78" font-family="Arial,sans-serif" font-size="15" fill="#94a3b8" letter-spacing="0.3">University</text>
                        <line x1="188" y1="4" x2="188" y2="68" stroke="#0e7490" stroke-width="2.5"/>
                        <text x="196" y="18" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">FACULTÉ DES SCIENCES</text>
                        <text x="196" y="33" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">PARAMÉDICALES</text>
                        <text x="196" y="48" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">ET TECHNIQUES</text>
                        <text x="196" y="63" font-family="Arial,sans-serif" font-size="10.5" font-weight="bold" fill="#0e7490" letter-spacing="0.6">DE SANTÉ</text>
                    </svg>
                    <h2 class="text-2xl font-bold mb-4">{{ __('public.sante_name') }}</h2>
                    <p class="text-gray-300 mb-6">{{ __('public.sante_full_desc') }}</p>
                    <div class="space-y-2 mb-6">
                        @foreach(['sante_s1','sante_s2','sante_s3','sante_s4'] as $s)
                        <div class="flex items-center gap-2">
                            <span class="text-cyan-400">✓</span>
                            <span class="text-gray-200">{{ __('public.'.$s) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('admissions') }}" class="gradient-btn inline-block text-white font-bold px-6 py-3 rounded-xl transition-all duration-300">
                        {{ __('public.btn_apply') }}
                    </a>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="glass-effect rounded-3xl p-8 text-center">
                <h2 class="text-3xl font-bold mb-4">{{ __('public.filieres_cta_title') }}</h2>
                <p class="text-gray-300 mb-6">{{ __('public.filieres_cta_desc') }}</p>
                <a href="{{ route('admissions') }}" class="gradient-btn inline-block text-white font-bold px-8 py-4 rounded-2xl transition-all duration-300">
                    {{ __('public.filieres_cta_btn') }}
                </a>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>
</html>
