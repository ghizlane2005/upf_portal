<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('public.nav_contact') }} - UPF</title>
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
                <h1 class="text-5xl md:text-6xl font-bold mb-6">{{ __('public.contact_title') }}</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    {{ __('public.contact_subtitle') }}
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="glass-effect rounded-3xl p-8">
                    <h2 class="text-2xl font-bold mb-6">{{ __('public.contact_form_title') }}</h2>
                    <form class="space-y-6">
                        <div>
                            <label class="block text-white font-medium mb-2">{{ __('public.contact_name') }}</label>
                            <input type="text" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="{{ __('public.contact_name_ph') }}">
                        </div>
                        <div>
                            <label class="block text-white font-medium mb-2">{{ __('public.contact_email') }}</label>
                            <input type="email" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="{{ __('public.contact_email_ph') }}">
                        </div>
                        <div>
                            <label class="block text-white font-medium mb-2">{{ __('public.contact_subject') }}</label>
                            <select class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">{{ __('public.contact_subject_ph') }}</option>
                                <option value="admission">{{ __('public.contact_subject_admission') }}</option>
                                <option value="programme">{{ __('public.contact_subject_programme') }}</option>
                                <option value="evenement">{{ __('public.contact_subject_event') }}</option>
                                <option value="autre">{{ __('public.contact_subject_other') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-white font-medium mb-2">{{ __('public.contact_message') }}</label>
                            <textarea rows="5" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="{{ __('public.contact_message_ph') }}"></textarea>
                        </div>
                        <button type="submit" class="gradient-btn w-full text-white font-bold px-6 py-4 rounded-xl transition-all duration-300">
                            {{ __('public.contact_send') }}
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-8">
                    <!-- Address -->
                    <div class="glass-effect rounded-3xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="text-3xl">📍</div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ __('public.contact_address_title') }}</h3>
                                <p class="text-gray-300">{!! __('public.contact_address') !!}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="glass-effect rounded-3xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="text-3xl">📞</div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ __('public.contact_phone_title') }}</h3>
                                <p class="text-gray-300">
                                    +212 5 35 00 00 00<br>
                                    +212 5 35 00 00 01
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="glass-effect rounded-3xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="text-3xl">✉️</div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ __('public.contact_email_title') }}</h3>
                                <p class="text-gray-300">
                                    contact@upf.ac.ma<br>
                                    admission@upf.ac.ma
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="glass-effect rounded-3xl p-6">
                        <div class="flex items-start gap-4">
                            <div class="text-3xl">🕐</div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">{{ __('public.contact_hours_title') }}</h3>
                                <p class="text-gray-300">{!! __('public.contact_hours') !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>
</html>
