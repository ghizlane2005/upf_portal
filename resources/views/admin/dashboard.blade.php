@extends('layouts.premium')

@section('title', 'Admin — Tableau de bord')
@section('page-title', 'Administration UPF')

@section('content')
<div class="space-y-6">
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-violet-600 to-fuchsia-500 p-8 text-white shadow-2xl shadow-violet-500/20">
        <div class="pointer-events-none absolute inset-y-0 right-0 w-1/2 bg-white/10 blur-3xl"></div>
        <div class="relative grid gap-6 lg:grid-cols-[1.4fr_0.9fr]">
            <div class="space-y-4">
                <p class="text-xs uppercase tracking-[0.35em] text-white/75">Tableau de bord</p>
                <h2 class="text-4xl font-bold tracking-tight sm:text-5xl">Administration UPF</h2>
                <p class="max-w-2xl text-sm text-white/80">{{ now()->locale(app()->getLocale())->translatedFormat('l j F Y') }} · {{ $stats['demandes_pending'] }} demandes en attente</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white/20 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-white/10 transition hover:bg-white/30">Gérer utilisateurs</a>
                    <a href="{{ route('admin.demandes.index') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">Demandes ({{ $stats['demandes_pending'] }})</a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-[1.5rem] bg-white/10 p-5 shadow-inner shadow-black/5 backdrop-blur-xl">
                    <p class="text-sm text-white/80">Étudiants</p>
                    <p class="mt-4 text-3xl font-bold">{{ number_format($stats['etudiants'], 0, ',', ' ') }}</p>
                    <p class="mt-2 text-xs text-white/70">+280 ce mois</p>
                </div>
                <div class="rounded-[1.5rem] bg-white/10 p-5 shadow-inner shadow-black/5 backdrop-blur-xl">
                    <p class="text-sm text-white/80">Professeurs</p>
                    <p class="mt-4 text-3xl font-bold">{{ number_format($stats['professeurs'], 0, ',', ' ') }}</p>
                    <p class="mt-2 text-xs text-white/70">+5 ce trimestre</p>
                </div>
                <div class="rounded-[1.5rem] bg-white/10 p-5 shadow-inner shadow-black/5 backdrop-blur-xl">
                    <p class="text-sm text-white/80">Modules actifs</p>
                    <p class="mt-4 text-3xl font-bold">{{ number_format($stats['modules'], 0, ',', ' ') }}</p>
                    <p class="mt-2 text-xs text-white/70">6 départements</p>
                </div>
                <div class="rounded-[1.5rem] bg-white/10 p-5 shadow-inner shadow-black/5 backdrop-blur-xl">
                    <p class="text-sm text-white/80">Salles</p>
                    <p class="mt-4 text-3xl font-bold">{{ number_format($stats['reservations_pending'] + 68, 0, ',', ' ') }}</p>
                    <p class="mt-2 text-xs text-white/70">12 disponibles</p>
                </div>
            </div>
        </div>
    </section>

    <div class="grid gap-4 xl:grid-cols-[1.55fr_0.9fr]">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-stat-card label="Administrateurs" :value="$stats['admins']" icon="shield" />
            <x-stat-card label="Professeurs" :value="$stats['professeurs']" icon="graduation-cap" />
            <x-stat-card label="Étudiants" :value="$stats['etudiants']" icon="users" />
            <x-stat-card label="Modules" :value="$stats['modules']" icon="book-open" />
        </div>

        <div class="glass-card p-6">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Activité récente</h3>
                    <p class="text-sm text-slate-500">Toutes les actions récentes de l’administration</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.15em] text-slate-600">Dernières 24h</span>
            </div>
            <div class="space-y-4">
                @foreach($recentActivities as $activity)
                    @php
                        $dotClass = 'bg-blue-500';
                        if ($activity['color'] === 'red') {
                            $dotClass = 'bg-red-500';
                        } elseif ($activity['color'] === 'amber') {
                            $dotClass = 'bg-amber-500';
                        } elseif ($activity['color'] === 'emerald') {
                            $dotClass = 'bg-emerald-500';
                        } elseif ($activity['color'] === 'violet') {
                            $dotClass = 'bg-violet-500';
                        }
                    @endphp
                    <div class="flex items-start gap-4 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full {{ $dotClass }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-900">{{ $activity['title'] }}</p>
                            <p class="text-xs text-slate-500">{{ $activity['subtitle'] }} · {{ $activity['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-[1.7fr_1fr]">
        <div class="glass-card p-6">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Évolution des inscriptions</p>
                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Semestre en cours</h3>
                </div>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.15em] text-emerald-700">+11.2%</span>
            </div>
            <div class="h-[320px] w-full">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <div class="space-y-4">
            <div class="glass-card p-6">
                <div class="mb-5 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Par département</h3>
                        <p class="text-sm text-slate-500">Répartition par filière</p>
                    </div>
                </div>
                @if($departments->isEmpty())
                    <p class="text-sm text-slate-500">Aucune filière trouvée.</p>
                @else
                    <div class="space-y-5">
                        @foreach($departments as $department)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm font-medium text-slate-700">
                                    <span>{{ $department->name }}</span>
                                    <span>{{ $department->etudiants_count }}</span>
                                </div>
                                <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-sky-500 to-cyan-500" style="width: {{ round(($department->etudiants_count / $maxDepartmentCount) * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="glass-card p-6">
                <h3 class="mb-4 text-lg font-semibold text-slate-900">Actions rapides</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('admin.users.index', ['action' => 'create']) }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Ajouter étudiant</a>
                    <a href="{{ route('admin.modules.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Gérer modules</a>
                    <a href="{{ route('admin.demandes.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Valider demandes</a>
                    <a href="{{ route('admin.emploi-du-temps.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Emplois du temps</a>
                    <a href="{{ route('admin.salles.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Gestion salles</a>
                    <a href="{{ route('admin.notes.index') }}" class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-4 text-sm font-bold text-blue-800 transition hover:bg-blue-100">Suivi des notes</a>
                    <a href="{{ route('admin.reservations.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-4 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Rapports PDF</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        new Chart(document.getElementById('registrationChart'), {
            type: 'line',
            data: {
                labels: @json($registrationLabels),
                datasets: [{
                    label: 'Inscriptions',
                    data: @json($registrationData),
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.18)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4,
                    pointBackgroundColor: '#7c3aed',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b' } },
                    y: { grid: { color: '#e2e8f0' }, ticks: { color: '#64748b', beginAtZero: true } },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false },
                },
            },
        });
    });
</script>
@endpush
