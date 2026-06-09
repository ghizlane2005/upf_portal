@extends('layouts.premium')

@section('title', 'Suivi des notes - Admin')
@section('page-title', 'Relevé de notes global')

@section('content')
<div class="space-y-6" x-data="notesDashboard()">
    
    <!-- Toolbar -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6">
        <form action="{{ route('admin.notes.index') }}" method="GET" class="flex flex-col gap-4">
            <div class="flex flex-col md:flex-row gap-4 justify-between">
                <div class="relative flex-1 max-w-md flex">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Chercher un étudiant..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <select name="filiere_id" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Toutes les filières</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ $filiere_id == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                        @endforeach
                    </select>

                    <select name="niveau" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Tous les niveaux</option>
                        @foreach($niveaux as $n)
                            <option value="{{ $n }}" {{ $niveau == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>

                    <select name="semester" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Tous les semestres</option>
                        @foreach($semesters as $s)
                            <option value="{{ $s }}" {{ $semester == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>

                    <select name="module_id" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Tous les modules</option>
                        @foreach($modules as $m)
                            <option value="{{ $m->id }}" {{ $module_id == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                        @endforeach
                    </select>

                    <select name="groupe_id" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Tous les groupes</option>
                        @foreach($groupes as $g)
                            <option value="{{ $g->id }}" {{ $groupe_id == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                        @endforeach
                    </select>
                    
                    <button type="submit" class="px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 transition-colors">
                        Filtrer
                    </button>
                    @if($search || $filiere_id || $niveau || $semester || $module_id || $groupe_id)
                        <a href="{{ route('admin.notes.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-bold hover:bg-gray-200 transition-colors">
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Student List (Accordion) Grouped by Filiere -->
    <div class="space-y-8">
        @forelse($groupedStudents as $filiereName => $groupStudents)
            <div>
                <div class="mb-4 flex items-center gap-3">
                    <div class="h-8 w-1 bg-blue-500 rounded-full"></div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $filiereName }}</h2>
                    <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2.5 py-1 rounded-full">{{ count($groupStudents) }} étudiant(s)</span>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    @foreach($groupStudents as $index => $student)
                        <div class="border-b border-gray-100 last:border-b-0" x-data="{ expanded: false }">
                            <!-- Accordion Header -->
                            <div @click="expanded = !expanded; if(expanded) initChart('chart-{{ $student['id'] }}', {{ $student['radarLabels'] }}, {{ $student['radarData'] }})" 
                                 class="px-6 py-4 flex items-center justify-between cursor-pointer hover:bg-gray-50 transition-colors"
                                 :class="expanded ? 'bg-blue-50/30' : ''">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shadow-sm uppercase bg-blue-50 text-blue-600">
                                        {{ substr($student['name'], 0, 2) }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-sm">{{ $student['name'] }}</h3>
                                        <p class="text-xs text-gray-500">{{ $student['matricule'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-xl font-bold text-sm {{ $student['moyenne'] >= 10 ? 'bg-blue-50 text-blue-600' : 'bg-red-50 text-red-600' }}">
                                        {{ number_format($student['moyenne'], 1) }}
                                    </span>
                                    <svg class="w-5 h-5 text-gray-400 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>

                            <!-- Accordion Body -->
                            <div x-show="expanded" x-collapse>
                                <!-- Modules Table -->
                                <div class="overflow-x-auto border-t border-gray-100">
                                    <table class="w-full text-left border-collapse min-w-[800px]">
                                        <thead>
                                            <tr class="bg-gray-50/80 border-b border-gray-100 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                                                <th class="px-6 py-3">Module</th>
                                                <th class="px-6 py-3 text-center">CC1</th>
                                                <th class="px-6 py-3 text-center">CC2</th>
                                                <th class="px-6 py-3 text-center">Examen</th>
                                                <th class="px-6 py-3 text-center">Finale</th>
                                                <th class="px-6 py-3 text-center">Coeff.</th>
                                                <th class="px-4 py-3 text-right"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($student['modulesBySemester'] as $semesterName => $modules)
                                                <tr class="bg-gray-50/50">
                                                    <td colspan="7" class="px-6 py-2 text-xs font-bold text-gray-500 uppercase tracking-wider border-y border-gray-100">
                                                        {{ ucfirst($semesterName) }}
                                                    </td>
                                                </tr>
                                                @foreach($modules as $module)
                                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                                        <td class="px-6 py-4">
                                                            <div class="font-bold text-gray-800 text-sm">{{ $module['moduleName'] }}</div>
                                                            <div class="flex items-center gap-2 mt-0.5">
                                                                <span class="text-[10px] text-gray-400 font-mono">{{ $module['moduleCode'] }}</span>
                                                                @if($module['groupName'] !== '-')
                                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-600">
                                                                        Gr: {{ $module['groupName'] }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex justify-center px-2 py-1 rounded font-bold text-xs {{ $module['cc1'] >= 10 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">{{ $module['cc1'] !== null ? number_format($module['cc1'], 1) : '-' }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex justify-center px-2 py-1 rounded font-bold text-xs {{ $module['cc2'] >= 10 ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600' }}">{{ $module['cc2'] !== null ? number_format($module['cc2'], 1) : '-' }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex justify-center px-2 py-1 rounded font-bold text-xs {{ $module['examen'] >= 10 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">{{ $module['examen'] !== null ? number_format($module['examen'], 1) : '-' }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <div class="flex flex-col items-center justify-center gap-1">
                                                            <div class="flex items-center gap-2">
                                                                <span class="inline-flex justify-center px-3 py-1 rounded-lg font-bold text-sm {{ $module['finalGrade'] >= 10 ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700' }}">
                                                                    {{ number_format($module['finalGrade'], 1) }}
                                                                </span>
                                                                @if($module['penalty'] > 0)
                                                                    <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded" title="{{ $module['absencesCount'] }} absence(s) non justifiée(s)">
                                                                        -{{ $module['penalty'] }} ({{ $module['absencesCount'] }} abs)
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            @if($module['penalty'] > 0)
                                                                <div class="text-[10px] text-gray-400">Note initiale: {{ number_format($module['initialGrade'], 1) }}</div>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 text-center text-sm font-medium text-gray-500">
                                                        {{ $module['coeff'] }}
                                                    </td>
                                                    <td class="px-4 py-4 text-right">
                                                        <a href="{{ $module['editUrl'] }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors inline-block" title="Modifier">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Profil & Summary Section -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-gray-50/50 border-t border-gray-100">
                                    <!-- Radar Chart -->
                                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                                        <h4 class="font-bold text-gray-900 mb-1">Profil de compétences</h4>
                                        <p class="text-xs text-gray-500 mb-4">{{ $student['name'] }}</p>
                                        <div class="h-64 w-full flex justify-center items-center">
                                            <canvas id="chart-{{ $student['id'] }}"></canvas>
                                        </div>
                                    </div>

                                    <!-- Summary Card -->
                                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center gap-4 mb-6">
                                                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                                </div>
                                                <div>
                                                    <div class="text-3xl font-black text-gray-900">{{ number_format($student['moyenne'], 1) }}/20</div>
                                                    <div class="text-sm text-gray-500 font-medium">Moyenne générale</div>
                                                </div>
                                            </div>
                                            <div class="space-y-4">
                                                <div class="flex justify-between py-2 border-b border-gray-50">
                                                    <span class="text-sm text-gray-500">Mention</span>
                                                    <span class="text-sm font-bold text-gray-900">{{ $student['mention'] }}</span>
                                                </div>
                                                <div class="flex justify-between py-2 border-b border-gray-50">
                                                    <span class="text-sm text-gray-500">Crédits ECTS</span>
                                                    <span class="text-sm font-bold text-gray-900">60 / 60</span>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="w-full mt-6 py-2.5 flex items-center justify-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold rounded-xl transition-colors text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                            Télécharger relevé PDF
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center text-gray-500">
                Aucun étudiant trouvé.
            </div>
        @endforelse
    </div>

    @if($students->hasPages())
    <div class="mt-4">
        {{ $students->links() }}
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('notesDashboard', () => ({
            charts: {},
            initChart(canvasId, labels, data) {
                if (this.charts[canvasId]) return; // Already initialized

                setTimeout(() => {
                    const ctx = document.getElementById(canvasId);
                    if (!ctx) return;

                    this.charts[canvasId] = new Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Moyenne',
                                data: data,
                                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                                borderColor: 'rgba(59, 130, 246, 1)',
                                pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                                pointBorderColor: '#fff',
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: 'rgba(59, 130, 246, 1)'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    angleLines: { color: 'rgba(0, 0, 0, 0.05)' },
                                    grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                    pointLabels: {
                                        font: { family: "'Inter', sans-serif", size: 10 },
                                        color: '#6b7280'
                                    },
                                    ticks: {
                                        min: 0,
                                        max: 20,
                                        stepSize: 5,
                                        display: false
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }, 100);
            }
        }));
    });
</script>
@endpush
