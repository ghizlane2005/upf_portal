<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('public.nav_admissions') }} - UPF</title>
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
                <h1 class="text-5xl md:text-6xl font-bold mb-6">{{ __('public.admissions_title') }}</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    {{ __('public.admissions_subtitle') }}
                </p>
            </div>

            <!-- Admission Process -->
            <div class="glass-effect rounded-3xl p-8 mb-12">
                <h2 class="text-3xl font-bold mb-6">{{ __('public.admissions_process_title') }}</h2>
                <div class="grid md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-full bg-blue-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.step1_title') }}</h3>
                        <p class="text-gray-300 text-sm">{{ __('public.step1_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-full bg-green-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.step2_title') }}</h3>
                        <p class="text-gray-300 text-sm">{{ __('public.step2_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-full bg-purple-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.step3_title') }}</h3>
                        <p class="text-gray-300 text-sm">{{ __('public.step3_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 rounded-full bg-orange-500 flex items-center justify-center mx-auto mb-4 text-2xl font-bold">4</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.step4_title') }}</h3>
                        <p class="text-gray-300 text-sm">{{ __('public.step4_desc') }}</p>
                    </div>
                </div>
            </div>

            <!-- Requirements -->
            <div class="glass-effect rounded-3xl p-8 mb-12">
                <h2 class="text-3xl font-bold mb-6">{{ __('public.admissions_req_title') }}</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-blue-400">{{ __('public.req_first_year') }}</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="text-blue-400 mt-1">✓</span>
                                <span class="text-gray-200">{{ __('public.req_r1') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-blue-400 mt-1">✓</span>
                                <span class="text-gray-200">{{ __('public.req_r2') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-blue-400 mt-1">✓</span>
                                <span class="text-gray-200">{{ __('public.req_r3') }}</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold mb-4 text-green-400">{{ __('public.req_parallel') }}</h3>
                        <ul class="space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="text-green-400 mt-1">✓</span>
                                <span class="text-gray-200">{{ __('public.req_p1') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-400 mt-1">✓</span>
                                <span class="text-gray-200">{{ __('public.req_p2') }}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-green-400 mt-1">✓</span>
                                <span class="text-gray-200">{{ __('public.req_p3') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Documents Required -->
            <div class="glass-effect rounded-3xl p-8 mb-12">
                <h2 class="text-3xl font-bold mb-6">{{ __('public.admissions_docs_title') }}</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📄</span>
                        <span class="text-gray-200">{{ __('public.doc1') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📊</span>
                        <span class="text-gray-200">{{ __('public.doc2') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🪪</span>
                        <span class="text-gray-200">{{ __('public.doc3') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📷</span>
                        <span class="text-gray-200">{{ __('public.doc4') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">💰</span>
                        <span class="text-gray-200">{{ __('public.doc5') }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">✍️</span>
                        <span class="text-gray-200">{{ __('public.doc6') }}</span>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="glass-effect rounded-3xl p-8 text-center">
                <h2 class="text-3xl font-bold mb-4">{{ __('public.admissions_cta_title') }}</h2>
                <p class="text-gray-300 mb-6">{{ __('public.admissions_cta_desc') }}</p>
                <a href="{{ route('login') }}" class="gradient-btn inline-block text-white font-bold px-8 py-4 rounded-2xl transition-all duration-300">
                    {{ __('public.admissions_cta_btn') }}
                </a>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>
</html>
