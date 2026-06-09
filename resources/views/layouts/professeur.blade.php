<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="upfApp()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace Professeur — UPF')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ---- UPF Brand Colors ----
           Primary Blue  : #254ab3
           Accent Green  : #00a36c  (UPF secondary)
           Dark bg       : #0f1623
        */
        :root {
            --upf-blue:   #254ab3;
            --upf-blue-d: #1a3585;
            --upf-green:  #00a36c;
            --upf-green-d:#007d53;
            --sidebar-bg: #1c2f5e;
        }

        body { font-family: 'Inter', sans-serif; }

        /* Sidebar */
        .prof-sidebar        { background: linear-gradient(180deg, #1c2f5e 0%, #162248 100%); }
        .prof-sidebar-active { background: rgba(255,255,255,.14); }
        .prof-sidebar-hover:hover { background: rgba(255,255,255,.08); }

        /* Glass card — light */
        .glass-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 1.25rem;
            box-shadow: 0 1px 4px rgba(37,74,179,.06);
        }

        /* Glass card — dark */
        .dark .glass-card {
            background: #1e2a45;
            border-color: #2d3f6b;
            box-shadow: 0 1px 6px rgba(0,0,0,.4);
        }

        /* Input — light */
        .input-pro {
            width: 100%;
            padding: .55rem .9rem;
            border-radius: .75rem;
            border: 1.5px solid #d1d9ef;
            background: #f4f7ff;
            font-size: .875rem;
            color: #1e293b;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-pro:focus { border-color: #254ab3; box-shadow: 0 0 0 3px rgba(37,74,179,.12); }

        /* Input — dark */
        .dark .input-pro {
            background: #1a2844;
            border-color: #2d3f6b;
            color: #e2e8f0;
        }
        .dark .input-pro:focus { border-color: #5b8af0; box-shadow: 0 0 0 3px rgba(91,138,240,.15); }

        /* Buttons */
        .btn-pro-primary {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.25rem; border-radius: .75rem;
            background: #254ab3; color: #fff;
            font-weight: 600; font-size: .875rem;
            transition: background .2s, transform .1s;
            cursor: pointer; border: none;
        }
        .btn-pro-primary:hover { background: #1a3585; }
        .btn-pro-primary:active { transform: scale(.97); }

        .btn-pro-secondary {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.25rem; border-radius: .75rem;
            background: #f1f5ff; color: #254ab3;
            font-weight: 600; font-size: .875rem;
            border: 1.5px solid #d1d9ef;
            transition: background .2s; cursor: pointer;
        }
        .btn-pro-secondary:hover { background: #e0e9ff; }
        .dark .btn-pro-secondary { background: #1e2a45; color: #7ca3f8; border-color: #2d3f6b; }
        .dark .btn-pro-secondary:hover { background: #253657; }

        .btn-pro-green {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .55rem 1.25rem; border-radius: .75rem;
            background: #00a36c; color: #fff;
            font-weight: 600; font-size: .875rem;
            transition: background .2s; cursor: pointer; border: none;
        }
        .btn-pro-green:hover { background: #007d53; }

        /* Badge */
        .badge-pro { display: inline-flex; align-items: center; padding: .2rem .75rem; border-radius: 999px; font-size: .75rem; font-weight: 700; }

        /* Topbar */
        .pro-topbar { background: #fff; border-bottom: 1px solid #e8edf5; }
        .dark .pro-topbar { background: #141d2e; border-color: #1e2a45; }

        /* Page bg */
        .pro-page-bg { background: #f0f4fb; }
        .dark .pro-page-bg { background: #0f1623; }

        /* Stat card */
        .stat-pro {
            background: #fff; border: 1px solid #e8edf5;
            border-radius: 1.25rem;
            box-shadow: 0 1px 4px rgba(37,74,179,.06);
        }
        .dark .stat-pro { background: #1e2a45; border-color: #2d3f6b; }

        /* Dark text helpers */
        .dark .text-slate-900 { color: #f1f5f9 !important; }
        .dark .text-slate-700 { color: #cbd5e1 !important; }
        .dark .text-slate-600 { color: #94a3b8 !important; }
        .dark .text-slate-500 { color: #64748b !important; }
        .dark .text-gray-900  { color: #f1f5f9 !important; }
        .dark .text-gray-700  { color: #cbd5e1 !important; }
        .dark .text-gray-600  { color: #94a3b8 !important; }
        .dark .text-gray-500  { color: #64748b !important; }

        .dark .bg-white { background: #1e2a45 !important; }
        .dark .bg-gray-50 { background: #1a2540 !important; }
        .dark .bg-slate-50 { background: #182038 !important; }
        .dark .bg-slate-100 { background: #1a2440 !important; }
        .dark .border-gray-100 { border-color: #2d3f6b !important; }
        .dark .border-slate-200 { border-color: #2d3f6b !important; }
        .dark .border-gray-200 { border-color: #243458 !important; }

        /* Table dark */
        .dark table thead th { background: #182038; color: #94a3b8; }
        .dark table tbody tr:hover { background: #1a2540; }
        .dark table tbody tr { border-color: #2d3f6b; }

        /* Scrollbar thin */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c3ceea; border-radius: 999px; }
        .dark ::-webkit-scrollbar-thumb { background: #2d3f6b; }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex pro-page-bg text-slate-800 dark:text-slate-200"
      x-init="init()">

    <!-- Sidebar Overlay (mobile) -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden"
         @click="sidebarOpen = false"
         style="display:none;">
    </div>

    <!-- ======================== SIDEBAR ======================== -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="prof-sidebar fixed inset-y-0 left-0 w-64 text-white shadow-2xl z-50 transition-transform duration-300 flex flex-col lg:static lg:translate-x-0 lg:shrink-0">

        <!-- Logo -->
        <div class="px-6 py-5 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-3">
                <!-- UPF Logo SVG inline (couleurs officielles : bleu + vert) -->
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 16l5-2.73v3.72z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-black text-lg tracking-widest leading-none" style="color:#fff">UPF</h2>
                    <p class="text-[9px] text-white/60 uppercase tracking-[.12em] mt-0.5">Polynésie Française</p>
                </div>
            </div>
            <button class="text-white/50 hover:text-white transition-colors lg:hidden" @click="sidebarOpen = false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Role badge -->
        <div class="px-6 pt-4 pb-2">
            <div class="flex items-center gap-2 px-3 py-2 rounded-xl" style="background:rgba(0,163,108,.18); border:1px solid rgba(0,163,108,.3)">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs font-bold text-emerald-300 uppercase tracking-wider">Professeur</span>
            </div>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto">

            <a href="{{ route('professeur.dashboard') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.dashboard') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Tableau de bord
            </a>

            <a href="{{ route('professeur.emploi-du-temps.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.emploi-du-temps.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Emploi du temps
            </a>

            <a href="{{ route('professeur.notes.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.notes.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                Notes
            </a>

            <a href="{{ route('professeur.absences.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.absences.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
                Absences
            </a>

            <a href="{{ route('professeur.classroom.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.classroom.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Classroom
            </a>

            <a href="{{ route('professeur.cahier-textes.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.cahier-textes.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Cahier de texte
            </a>

            <a href="{{ route('professeur.reservations.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.reservations.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Réservations
            </a>

            <a href="{{ route('professeur.demandes.index') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('professeur.demandes.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                Demandes
            </a>

            <a href="{{ route('profile.edit') }}"
               class="prof-sidebar-hover flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium {{ request()->routeIs('profile.*') ? 'prof-sidebar-active font-bold text-white' : 'text-white/75 hover:text-white' }}">
                <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profil
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="px-3 pb-4 pt-2 border-t border-white/10 space-y-1">
            <!-- Dark mode toggle -->
            <button @click="darkMode = !darkMode; saveDark()"
                    class="prof-sidebar-hover w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium text-white/75 hover:text-white">
                <svg x-show="!darkMode" class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg x-show="darkMode" class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="display:none">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span x-text="darkMode ? 'Mode clair' : 'Mode sombre'"></span>
            </button>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="prof-sidebar-hover w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-medium text-red-300/90 hover:text-red-200">
                    <svg class="w-4.5 h-4.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>
    <!-- =================== END SIDEBAR ======================== -->

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- ======================== TOPBAR ======================== -->
        <header class="pro-topbar px-4 sm:px-6 py-3 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3">
                <!-- Hamburger -->
                <button @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl text-white transition-colors"
                        style="background:#254ab3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Brand (desktop) -->
                <div class="hidden lg:flex items-center gap-2 pr-5 border-r border-slate-200 dark:border-slate-700">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 16l5-2.73v3.72z"/>
                        </svg>
                    </div>
                    <span class="font-black text-lg tracking-widest" style="color:#254ab3">UPF</span>
                </div>

                <h1 class="text-base sm:text-lg font-bold text-slate-800 dark:text-slate-100 truncate">
                    @yield('page-title', 'Tableau de bord')
                </h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <!-- Search (desktop) -->
                <div class="relative hidden md:block">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           placeholder="Rechercher..."
                           class="pl-9 pr-4 py-2 bg-slate-100 dark:bg-slate-800 rounded-xl text-sm border-none outline-none focus:ring-2 text-slate-700 dark:text-slate-300 w-56 transition-all"
                           style="--tw-ring-color: #254ab3">
                </div>

                <!-- Notifications -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            @click.away="open = false"
                            class="relative p-2 rounded-xl text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white dark:border-slate-900"></span>
                    </button>

                    <div x-show="open" x-transition.opacity
                         class="absolute right-0 mt-2 w-80 rounded-2xl shadow-xl z-50 overflow-hidden"
                         style="background:#fff; border:1px solid #e8edf5; display:none">
                        <div class="dark:bg-slate-800 dark:border-slate-700" style="background:inherit">
                            <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                                <h3 class="font-bold text-sm text-slate-900 dark:text-white">Notifications</h3>
                                <span class="text-xs font-semibold cursor-pointer" style="color:#254ab3">Tout lire</span>
                            </div>
                            <div class="divide-y divide-slate-50 dark:divide-slate-700 max-h-72 overflow-y-auto">
                                <div class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border-l-[3px]" style="border-left-color:#254ab3">
                                    <p class="text-xs font-bold mb-0.5" style="color:#254ab3">Justificatif soumis</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-tight">Un étudiant a soumis un justificatif d'absence.</p>
                                    <p class="text-[11px] text-slate-400 mt-1">Il y a 30 min</p>
                                </div>
                                <div class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors border-l-[3px]" style="border-left-color:#00a36c">
                                    <p class="text-xs font-bold mb-0.5" style="color:#00a36c">Réservation approuvée</p>
                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-tight">Votre réservation salle B201 a été approuvée.</p>
                                    <p class="text-[11px] text-slate-400 mt-1">Il y a 2 heures</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User avatar -->
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2.5 px-2 py-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-sm uppercase flex-shrink-0"
                         style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                        {{ auth()->user() ? substr(auth()->user()->name, 0, 2) : 'PR' }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ auth()->user()?->name ?? 'Professeur' }}</p>
                        <p class="text-xs text-slate-400">{{ auth()->user()?->email ?? '' }}</p>
                    </div>
                    <svg class="w-3.5 h-3.5 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </a>
            </div>
        </header>
        <!-- =================== END TOPBAR ======================== -->

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 w-full max-w-7xl mx-auto">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-4 flex items-center gap-3 px-5 py-3.5 rounded-xl text-sm font-semibold text-white shadow"
                     style="background:#00a36c">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                    <button @click="show = false" class="ml-auto opacity-70 hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-4 flex items-center gap-3 px-5 py-3.5 rounded-xl text-sm font-semibold text-white shadow bg-red-500">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                    <button @click="show = false" class="ml-auto opacity-70 hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function upfApp() {
            return {
                sidebarOpen: false,
                darkMode: false,
                init() {
                    this.darkMode = localStorage.getItem('upf_dark') === 'true';
                },
                saveDark() {
                    localStorage.setItem('upf_dark', this.darkMode);
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>document.addEventListener('DOMContentLoaded', () => lucide?.createIcons?.());</script>
    @stack('scripts')

    @include('professeur.assistant')
</body>
</html>
