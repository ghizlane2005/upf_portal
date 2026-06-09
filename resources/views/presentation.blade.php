<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('public.nav_presentation') }} - UPF</title>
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
                <h1 class="text-5xl md:text-6xl font-bold mb-6">{{ __('public.presentation_title') }}</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    {{ __('public.presentation_subtitle') }}
                </p>
            </div>

            <!-- About Section -->
            <div class="glass-effect rounded-3xl p-8 mb-12">
                <h2 class="text-3xl font-bold mb-6">{{ __('public.presentation_about_title') }}</h2>
                <p class="text-gray-200 leading-relaxed mb-4">
                    {{ __('public.presentation_about_p1') }}
                </p>
                <p class="text-gray-200 leading-relaxed">
                    {{ __('public.presentation_about_p2') }}
                </p>
            </div>

            <!-- Mission & Vision -->
            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <div class="glass-effect rounded-3xl p-8">
                    <h2 class="text-3xl font-bold mb-6">{{ __('public.presentation_mission_title') }}</h2>
                    <p class="text-gray-200 leading-relaxed">
                        {{ __('public.presentation_mission_text') }}
                    </p>
                </div>

                <div class="glass-effect rounded-3xl p-8">
                    <h2 class="text-3xl font-bold mb-6">{{ __('public.presentation_vision_title') }}</h2>
                    <p class="text-gray-200 leading-relaxed">
                        {{ __('public.presentation_vision_text') }}
                    </p>
                </div>
            </div>

            <!-- Values -->
            <div class="glass-effect rounded-3xl p-8 mb-12">
                <h2 class="text-3xl font-bold mb-6">{{ __('public.presentation_values_title') }}</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-4xl mb-4">🎯</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.value_excellence') }}</h3>
                        <p class="text-gray-300">{{ __('public.value_excellence_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-4">💡</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.value_innovation') }}</h3>
                        <p class="text-gray-300">{{ __('public.value_innovation_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl mb-4">🤝</div>
                        <h3 class="text-xl font-bold mb-2">{{ __('public.value_engagement') }}</h3>
                        <p class="text-gray-300">{{ __('public.value_engagement_desc') }}</p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="glass-effect rounded-3xl p-8">
                <h2 class="text-3xl font-bold mb-6 text-center">{{ __('public.presentation_stats_title') }}</h2>
                <div class="grid md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-5xl font-bold text-blue-400 mb-2">5000+</div>
                        <div class="text-gray-300">{{ __('public.stats_students') }}</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold text-green-400 mb-2">4</div>
                        <div class="text-gray-300">{{ __('public.stats_faculties') }}</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold text-purple-400 mb-2">100+</div>
                        <div class="text-gray-300">{{ __('public.stats_teachers') }}</div>
                    </div>
                    <div>
                        <div class="text-5xl font-bold text-orange-400 mb-2">95%</div>
                        <div class="text-gray-300">{{ __('public.stats_insertion') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>
</html>
