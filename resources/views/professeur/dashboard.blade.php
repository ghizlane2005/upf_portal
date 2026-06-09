@extends('layouts.professeur')

@section('title', 'Tableau de bord — Professeur')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="space-y-6">

    {{-- ====== HERO BANNER ====== --}}
    <div class="relative overflow-hidden rounded-2xl p-8 text-white shadow-lg"
         style="background: linear-gradient(135deg, #1c2f5e 0%, #254ab3 55%, #00a36c 100%)">
        <div class="pointer-events-none absolute -right-16 -top-16 w-64 h-64 rounded-full opacity-10"
             style="background:#fff; filter:blur(60px)"></div>
        <div class="pointer-events-none absolute -bottom-10 right-10 w-48 h-48 rounded-full opacity-10"
             style="background:#00a36c; filter:blur(50px)"></div>

        <div class="relative grid gap-6 lg:grid-cols-[1.3fr_0.9fr] items-center">
            <div class="space-y-3">
                <p class="text-white/60 text-xs uppercase tracking-widest font-semibold">Espace Professeur</p>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight">
                    Bonjour, {{ auth()->user()->name }} 👋
                </h2>
                <p class="text-white/70 text-sm">
                    {{ now()->locale(app()->getLocale())->translatedFormat('l j F Y') }}
                    @if(isset($stats['modules_count']))
                        · <span class="text-emerald-300 font-semibold">{{ $stats['modules_count'] }} modules</span> assignés
                    @endif
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('professeur.notes.index') }}"
                       class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white transition-all"
                       style="background:rgba(255,255,255,.18); backdrop-filter:blur(8px)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Saisir des notes
                    </a>
                    <a href="{{ route('professeur.absences.index') }}"
                       class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white/80 hover:text-white transition-all border border-white/20"
                       style="background:rgba(255,255,255,.08)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                        Faire l'appel
                    </a>
                </div>
            </div>

            {{-- Mini stats in hero --}}
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl p-4" style="background:rgba(255,255,255,.1); backdrop-filter:blur(8px)">
                    <p class="text-white/60 text-xs font-medium mb-2">Modules</p>
                    <p class="text-3xl font-black">{{ $stats['modules_count'] ?? 0 }}</p>
                    <p class="text-white/50 text-xs mt-1">assignés</p>
                </div>
                <div class="rounded-2xl p-4" style="background:rgba(255,255,255,.1); backdrop-filter:blur(8px)">
                    <p class="text-white/60 text-xs font-medium mb-2">Étudiants</p>
                    <p class="text-3xl font-black">{{ $stats['students_count'] ?? 0 }}</p>
                    <p class="text-white/50 text-xs mt-1">au total</p>
                </div>
                <div class="col-span-2 rounded-2xl p-4" style="background:rgba(0,163,108,.2); backdrop-filter:blur(8px); border:1px solid rgba(0,163,108,.3)">
                    <p class="text-emerald-300 text-xs font-semibold mb-1">Prochains cours</p>
                    @if(isset($upcoming) && $upcoming->isNotEmpty())
                        <p class="text-white font-bold text-sm">{{ $upcoming->first()->module->name ?? '—' }}</p>
                        <p class="text-white/60 text-xs">{{ isset($upcoming->first()->start_time) ? \Carbon\Carbon::parse($upcoming->first()->start_time)->format('H:i') : '' }} · {{ $upcoming->first()->salle->name ?? '' }}</p>
                    @else
                        <p class="text-white/70 text-sm">Aucun cours aujourd'hui</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ====== STAT CARDS ====== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Modules --}}
        <div class="stat-pro p-5 flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                 style="background:linear-gradient(135deg,#254ab3,#3b6ef5)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $stats['modules_count'] ?? 0 }}</p>
                <p class="text-sm text-slate-500 font-medium">Modules</p>
                <p class="text-xs text-slate-400 mt-0.5">assignés</p>
            </div>
        </div>

        {{-- Étudiants --}}
        <div class="stat-pro p-5 flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                 style="background:linear-gradient(135deg,#00a36c,#00c484)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $stats['students_count'] ?? 0 }}</p>
                <p class="text-sm text-slate-500 font-medium">Étudiants</p>
                <p class="text-xs text-slate-400 mt-0.5">au total</p>
            </div>
        </div>

        {{-- Absences today --}}
        <div class="stat-pro p-5 flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 text-white bg-amber-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $stats['absences_today'] ?? 0 }}</p>
                <p class="text-sm text-slate-500 font-medium">Absences</p>
                <p class="text-xs text-slate-400 mt-0.5">aujourd'hui</p>
            </div>
        </div>

        {{-- Pending reservations --}}
        <div class="stat-pro p-5 flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 text-white bg-purple-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $stats['reservations_pending'] ?? 0 }}</p>
                <p class="text-sm text-slate-500 font-medium">Réservations</p>
                <p class="text-xs text-slate-400 mt-0.5">en attente</p>
            </div>
        </div>
    </div>

    {{-- ====== MIDDLE SECTION ====== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Upcoming courses --}}
        <div class="glass-card p-6">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h3 class="font-bold text-lg text-slate-900">Cours d'aujourd'hui</h3>
                    <p class="text-sm text-slate-400 mt-0.5">{{ now()->locale('fr')->translatedFormat('l j F') }}</p>
                </div>
                <a href="{{ route('professeur.emploi-du-temps.index') }}"
                   class="text-xs font-bold flex items-center gap-1 px-3 py-1.5 rounded-full transition-colors"
                   style="color:#254ab3; background:#eef2ff">
                    Voir tout
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="space-y-3">
                @forelse($upcoming ?? [] as $cours)
                    <div class="flex gap-4 group items-stretch">
                        <div class="flex flex-col items-center w-14 shrink-0">
                            <span class="text-xs font-mono font-bold text-slate-500">{{ \Carbon\Carbon::parse($cours->start_time)->format('H:i') }}</span>
                            <div class="flex-1 w-px my-1" style="background:#254ab3; opacity:.2"></div>
                            <span class="text-xs font-mono text-slate-400">{{ \Carbon\Carbon::parse($cours->end_time)->format('H:i') }}</span>
                        </div>
                        <div class="flex-1 rounded-xl p-4 border-l-4 transition-colors hover:shadow-sm"
                             style="background:#f4f7ff; border-left-color:#254ab3">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="font-bold text-slate-900 text-sm group-hover:text-blue-700 transition-colors">
                                    {{ $cours->module->name ?? 'Module' }}
                                </h4>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full"
                                      style="background:#254ab3; color:#fff">
                                    {{ strtoupper($cours->type ?? 'cours') }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">{{ $cours->salle->name ?? 'Salle' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-slate-400">Aucun cours prévu aujourd'hui.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Chart / Activité --}}
        <div class="glass-card p-6">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h3 class="font-bold text-lg text-slate-900">Vue d'ensemble</h3>
                    <p class="text-sm text-slate-400 mt-0.5">Répartition de vos effectifs</p>
                </div>
                <span class="text-xs font-bold px-3 py-1.5 rounded-full"
                      style="color:#00a36c; background:#e6f9f3">Ce semestre</span>
            </div>
            <div class="h-48">
                <canvas id="profChart"></canvas>
            </div>
        </div>
    </div>

    {{-- ====== ACTIONS RAPIDES ====== --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
        $actions = [
            ['href' => route('professeur.notes.index'),          'color' => '#254ab3', 'bg' => '#eef2ff', 'label' => 'Notes',       'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
            ['href' => route('professeur.absences.index'),        'color' => '#f59e0b', 'bg' => '#fffbeb', 'label' => 'Absences',    'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['href' => route('professeur.classroom.index'),       'color' => '#8b5cf6', 'bg' => '#f5f3ff', 'label' => 'Classroom',   'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            ['href' => route('professeur.cahier-textes.index'),   'color' => '#00a36c', 'bg' => '#e6f9f3', 'label' => 'Cahier',      'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
            ['href' => route('professeur.reservations.index'),    'color' => '#ef4444', 'bg' => '#fef2f2', 'label' => 'Réservation', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5'],
            ['href' => route('professeur.demandes.index'),        'color' => '#0ea5e9', 'bg' => '#f0f9ff', 'label' => 'Demandes',    'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
        ];
        @endphp

        @foreach($actions as $action)
            <a href="{{ $action['href'] }}"
               class="flex flex-col items-center justify-center gap-2 p-4 rounded-2xl border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all group text-center hover:shadow-sm"
               style="background:{{ $action['bg'] }}">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-transform group-hover:scale-110"
                     style="background:{{ $action['color'] }}; color:#fff">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}"/>
                    </svg>
                </div>
                <span class="text-xs font-bold" style="color:{{ $action['color'] }}">{{ $action['label'] }}</span>
            </a>
        @endforeach
    </div>

</div>
@endsection

@push('scripts')
<script type="module">
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('profChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Modules', 'Étudiants', 'Absences', 'Réservations'],
            datasets: [{
                label: 'Effectifs',
                data: [
                    {{ $stats['modules_count'] ?? 0 }},
                    {{ $stats['students_count'] ?? 0 }},
                    {{ $stats['absences_today'] ?? 0 }},
                    {{ $stats['reservations_pending'] ?? 0 }}
                ],
                backgroundColor: ['#254ab3','#00a36c','#f59e0b','#8b5cf6'],
                borderRadius: 10,
                borderSkipped: false,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                y: { grid: { color: '#f1f5f9' }, ticks: { color: '#94a3b8', beginAtZero: true, font: { size: 11 } } },
            },
        },
    });
});
</script>
@endpush
