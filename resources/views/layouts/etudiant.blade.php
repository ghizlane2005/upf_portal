<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('upf_dark') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('upf_dark', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace Étudiant')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #f0f4f8; font-family: 'Inter', sans-serif; }
        .dark body, html.dark { background-color: #0f1623 !important; }
        .bg-upf-sidebar { background: linear-gradient(180deg, #1c2f5e 0%, #162248 100%); }
        .bg-upf-sidebar-hover { background-color: rgba(255, 255, 255, 0.1); }
        .bg-upf-sidebar-active { background-color: rgba(255, 255, 255, 0.15); }

        /* Dark mode overrides */
        .dark .text-gray-900  { color:#f1f5f9 !important; }
        .dark .text-gray-800  { color:#e2e8f0 !important; }
        .dark .text-gray-700  { color:#cbd5e1 !important; }
        .dark .text-gray-600  { color:#94a3b8 !important; }
        .dark .text-gray-500  { color:#64748b !important; }
        .dark .text-gray-400  { color:#475569 !important; }
        .dark .bg-white       { background:#1e2a45 !important; }
        .dark .bg-gray-50     { background:#1a2540 !important; }
        .dark .bg-gray-100    { background:#1a2440 !important; }
        .dark .border-gray-100 { border-color:#2d3f6b !important; }
        .dark .border-gray-200 { border-color:#243458 !important; }
        .dark header.bg-white  { background:#141d2e !important; border-color:#1e2a45 !important; }
        .dark .rounded-2xl.bg-white, .dark .rounded-2xl.bg-white { background:#1e2a45 !important; }
    </style>
    @stack('styles')
</head>
<body class="text-gray-800 antialiased min-h-screen flex dark:bg-[#0f1623] dark:text-gray-200">

    <!-- Sidebar Overlay -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-black/50 z-40" @click="sidebarOpen = false" style="display: none;"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 w-64 bg-upf-sidebar text-white shadow-xl z-50 transition-transform duration-300 flex flex-col">
        
        <!-- Sidebar Header -->
        <div class="p-6 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/upf-logo.png') }}" alt="UPF Logo" class="w-10 h-10" />
                <div>
                    <h2 class="font-bold leading-tight text-xl tracking-wider">UPF</h2>
                    <p class="text-[10px] text-white/70 uppercase tracking-wider">Université de Polynésie</p>
                </div>
            </div>
            <button class="text-white/70 hover:text-white" @click="sidebarOpen = false">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="px-6 py-4">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-500 text-white text-xs font-bold shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                Étudiant
            </span>
        </div>

        <!-- Sidebar Links -->
        <nav class="flex-1 px-4 py-2 space-y-1 overflow-y-auto">
            <a href="{{ route('etudiant.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('etudiant.dashboard') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Tableau de bord
            </a>
            <a href="{{ route('etudiant.emploi-du-temps.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('etudiant.emploi-du-temps.*') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Emploi du temps
            </a>
            <a href="{{ route('etudiant.notes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('etudiant.notes.*') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                Notes
            </a>
            <a href="{{ route('etudiant.absences.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('etudiant.absences.*') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Absences
            </a>
            <a href="{{ route('etudiant.classroom.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('etudiant.classroom.*') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Espace Cours
            </a>
            <a href="{{ route('etudiant.demandes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('etudiant.demandes.*') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                Documents
            </a>
            <!-- Will fix notifications route later -->
            <a href="{{ Route::has('etudiant.notifications.index') ? route('etudiant.notifications.index') : '#' }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors hover:bg-upf-sidebar-hover font-medium">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                Notifications
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors {{ request()->routeIs('profile.edit') ? 'bg-upf-sidebar-active font-bold' : 'hover:bg-upf-sidebar-hover font-medium' }}">
                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Profil
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-white/10 space-y-1">
            <button @click="darkMode = !darkMode" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-colors hover:bg-upf-sidebar-hover font-medium">
                <svg x-show="!darkMode" class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                <svg x-show="darkMode" class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span x-text="darkMode ? 'Mode clair' : 'Mode sombre'">Mode sombre</span>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-colors hover:bg-upf-sidebar-hover font-medium text-red-300">
                    <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Déconnexion
                </button>
            </form>
            </form>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="p-2 bg-[#254ab3] text-white rounded-xl hover:bg-blue-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="hidden sm:flex items-center gap-2 pl-2 pr-4 border-r border-gray-200">
                    <svg class="w-8 h-8 text-[#254ab3]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 16l5-2.73v3.72z"/></svg>
                    <span class="font-black text-[#254ab3] text-xl tracking-wider">UPF</span>
                </div>
                <h1 class="text-xl font-bold text-gray-900 hidden md:block">@yield('page-title', 'Tableau de bord')</h1>
            </div>

            <div class="flex items-center gap-4 sm:gap-6">
                <!-- Formulaire de recherche -->
                <form @submit.prevent="alert('Recherche de : ' + $refs.searchInput.value)" class="relative hidden md:block">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" x-ref="searchInput" placeholder="Rechercher objectif..." class="pl-10 pr-4 py-2 border-none bg-gray-100 rounded-xl text-sm focus:ring-2 focus:ring-[#254ab3] w-64 outline-none transition-all">
                </form>

                <!-- Notifications -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false" class="relative text-gray-500 hover:text-gray-700 outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white translate-x-1/2 -translate-y-1/4">2</span>
                    </button>
                    
                    <div x-show="open" x-transition.opacity class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 p-0 z-50 text-left overflow-hidden" style="display: none;">
                        <div class="px-4 py-3 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-900">Notifications</h3>
                            <span class="text-xs text-blue-600 cursor-pointer font-medium hover:underline">Tout marquer comme lu</span>
                        </div>
                        <div class="divide-y divide-gray-50 max-h-80 overflow-y-auto">
                            <div class="px-4 py-3 hover:bg-gray-50 transition-colors cursor-pointer border-l-2 border-blue-500 bg-blue-50/20">
                                <p class="text-xs text-blue-600 font-bold mb-0.5">Nouvelle note</p>
                                <p class="text-sm text-gray-800 font-medium leading-tight">Une note a été ajoutée en Mathématiques Avancées.</p>
                                <p class="text-[10px] text-gray-400 mt-1">Il y a 2 heures</p>
                            </div>
                            <div class="px-4 py-3 hover:bg-gray-50 transition-colors cursor-pointer border-l-2 border-red-500 bg-red-50/10">
                                <p class="text-xs text-red-600 font-bold mb-0.5">Absence</p>
                                <p class="text-sm text-gray-800 font-medium leading-tight">Vous avez été marqué absent en Physique.</p>
                                <p class="text-[10px] text-gray-400 mt-1">Il y a 1 jour</p>
                            </div>
                            <div class="px-4 py-3 hover:bg-gray-50 transition-colors cursor-pointer border-l-2 border-transparent">
                                <p class="text-xs text-gray-500 font-bold mb-0.5">Demande traitée</p>
                                <p class="text-sm text-gray-600 leading-tight">Votre certificat de scolarité est prêt.</p>
                                <p class="text-[10px] text-gray-400 mt-1">Il y a 3 jours</p>
                            </div>
                        </div>
                        <div class="px-4 py-2 border-t border-gray-50 text-center bg-gray-50/50">
                            <a href="{{ route('etudiant.notifications.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 hover:bg-gray-50 rounded-xl p-1 transition-colors pr-3">
                    <div class="bg-blue-600 text-white font-bold rounded-full w-10 h-10 flex items-center justify-center uppercase">
                        {{ auth()->user() ? substr(auth()->user()->name, 0, 2) : 'MD' }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-bold text-gray-900 leading-tight">{{ auth()->user() ? auth()->user()->name : 'User' }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user() ? auth()->user()->matricule : 'ETU-XXX' }}</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full">
            @yield('content')
        </main>
    </div>

    @include('etudiant.chatbot')

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
    @stack('scripts')
</body>
</html>
