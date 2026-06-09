<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Actualités - UPF Université Privée de Fès</title>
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
                <h1 class="text-5xl md:text-6xl font-bold mb-6">Actualités UPF</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Restez informé des dernières nouvelles de l'Université Privée de Fès
                </p>
            </div>

            <!-- News Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- News 1 -->
                <div class="glass-effect rounded-3xl p-6 hover:bg-white/20 transition-all duration-300">
                    <span class="inline-block bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm mb-4">Innovation</span>
                    <h3 class="text-xl font-bold mb-2">UPF Coding Challenge 2026</h3>
                    <p class="text-gray-300 mb-4">
                        L'UPF célèbre l'innovation avec la 9ème édition du «UPF Coding Challenge», une compétition de programmation qui rassemble les meilleurs talents.
                    </p>
                    <div class="flex items-center gap-2 text-gray-400 text-sm">
                        <span>📅</span>
                        <span>5 Septembre 2026</span>
                    </div>
                </div>

                <!-- News 2 -->
                <div class="glass-effect rounded-3xl p-6 hover:bg-white/20 transition-all duration-300">
                    <span class="inline-block bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm mb-4">Architecture</span>
                    <h3 class="text-xl font-bold mb-2">Fès Design Days 2026</h3>
                    <p class="text-gray-300 mb-4">
                        Des matériaux vivants à l'IA: les Fès Design Days 2026 réinventent l'architecture durable avec des experts internationaux.
                    </p>
                    <div class="flex items-center gap-2 text-gray-400 text-sm">
                        <span>📅</span>
                        <span>20 Octobre 2026</span>
                    </div>
                </div>

                <!-- News 3 -->
                <div class="glass-effect rounded-3xl p-6 hover:bg-white/20 transition-all duration-300">
                    <span class="inline-block bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm mb-4">Patrimoine</span>
                    <h3 class="text-xl font-bold mb-2">Contribution au Patrimoine</h3>
                    <p class="text-gray-300 mb-4">
                        L'UPF contribue à la réparation d'un oubli historique à Tétouan à travers un projet de recherche et de préservation du patrimoine.
                    </p>
                    <div class="flex items-center gap-2 text-gray-400 text-sm">
                        <span>📅</span>
                        <span>15 Novembre 2026</span>
                    </div>
                </div>

                <!-- News 4 -->
                <div class="glass-effect rounded-3xl p-6 hover:bg-white/20 transition-all duration-300">
                    <span class="inline-block bg-orange-500/20 text-orange-300 px-3 py-1 rounded-full text-sm mb-4">Partenariats</span>
                    <h3 class="text-xl font-bold mb-2">Nouveaux Partenariats Internationaux</h3>
                    <p class="text-gray-300 mb-4">
                        L'UPF signe des conventions de partenariat avec plusieurs universités européennes pour favoriser les échanges étudiants.
                    </p>
                    <div class="flex items-center gap-2 text-gray-400 text-sm">
                        <span>📅</span>
                        <span>1 Décembre 2026</span>
                    </div>
                </div>

                <!-- News 5 -->
                <div class="glass-effect rounded-3xl p-6 hover:bg-white/20 transition-all duration-300">
                    <span class="inline-block bg-cyan-500/20 text-cyan-300 px-3 py-1 rounded-full text-sm mb-4">Recherche</span>
                    <h3 class="text-xl font-bold mb-2">Laboratoire de Recherche IA</h3>
                    <p class="text-gray-300 mb-4">
                        Ouverture d'un nouveau laboratoire de recherche en intelligence artificielle au sein de la Faculté des Sciences de l'Ingénieur.
                    </p>
                    <div class="flex items-center gap-2 text-gray-400 text-sm">
                        <span>📅</span>
                        <span>10 Janvier 2027</span>
                    </div>
                </div>

                <!-- News 6 -->
                <div class="glass-effect rounded-3xl p-6 hover:bg-white/20 transition-all duration-300">
                    <span class="inline-block bg-pink-500/20 text-pink-300 px-3 py-1 rounded-full text-sm mb-4">Distinction</span>
                    <h3 class="text-xl font-bold mb-2">Prix d'Excellence</h3>
                    <p class="text-gray-300 mb-4">
                        L'UPF reçoit le prix d'excellence pour la qualité de ses formations et son taux d'insertion professionnelle exceptionnel.
                    </p>
                    <div class="flex items-center gap-2 text-gray-400 text-sm">
                        <span>📅</span>
                        <span>20 Février 2027</span>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="glass-effect rounded-3xl p-8 text-center">
                <h2 class="text-3xl font-bold mb-4">Restez informé</h2>
                <p class="text-gray-300 mb-6">
                    Abonnez-vous à notre newsletter pour recevoir les dernières actualités de l'UPF.
                </p>
                <a href="{{ route('contact') }}" class="gradient-btn inline-block text-white font-bold px-8 py-4 rounded-2xl transition-all duration-300">
                    S'abonner
                </a>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>
</html>
