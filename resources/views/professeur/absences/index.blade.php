@extends('layouts.professeur')
@section('title', 'Absences')
@section('page-title', 'Gestion des absences')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'appel' }">

    {{-- Header --}}
    <div class="glass-card p-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"
         style="border-top:3px solid #f59e0b">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Absences</h2>
            <p class="text-sm text-slate-500 mt-1">Faites l'appel, suivez les absences et traitez les justificatifs.</p>
        </div>
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <input type="search" name="search" value="{{ $search ?? '' }}"
                   placeholder="Chercher un étudiant..."
                   class="input-pro w-56">
            <select name="group" class="input-pro w-44">
                <option value="">Tous les groupes</option>
                @foreach($groups as $group)
                    <option value="{{ $group->id }}" @selected(isset($groupId) && $groupId == $group->id)>{{ $group->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-pro-primary">Filtrer</button>
        </form>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 p-1 rounded-2xl w-fit" style="background:#f0f4fb">
        @foreach([['key'=>'appel','label'=>'Faire l\'appel'],['key'=>'liste','label'=>'Liste des absences'],['key'=>'justificatifs','label'=>'Justificatifs']] as $tab)
            <button @click="activeTab = '{{ $tab['key'] }}'"
                    :class="activeTab === '{{ $tab['key'] }}' ? 'text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    :style="activeTab === '{{ $tab['key'] }}' ? 'background:#254ab3' : ''"
                    class="px-5 py-2.5 text-sm font-bold rounded-xl transition-all">
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>

    {{-- Tab: Appel --}}
    <div x-show="activeTab === 'appel'" x-transition class="glass-card p-6">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-900">Enregistrer une absence</h3>
            <p class="text-sm text-slate-500 mt-0.5">Saisissez rapidement une absence pour un étudiant.</p>
        </div>
        <form method="POST" action="{{ route('professeur.absences.store') }}"
              class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Module</label>
                <select name="module_id" class="input-pro" required>
                    @foreach($modules as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">ID Étudiant</label>
                <input type="number" name="user_id" class="input-pro" required placeholder="ex: 42">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Date</label>
                <input type="date" name="date" class="input-pro" required value="{{ date('Y-m-d') }}">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Motif</label>
                <input type="text" name="motif" class="input-pro" placeholder="Motif (optionnel)">
            </div>
            <div class="sm:col-span-2 lg:col-span-4">
                <button type="submit" class="btn-pro-primary w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer l'absence
                </button>
            </div>
        </form>
    </div>

    {{-- Tab: Liste --}}
    <div x-show="activeTab === 'liste'" x-transition class="glass-card overflow-hidden" style="display:none">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900">Liste des absences</h3>
                <p class="text-sm text-slate-400 mt-0.5">Résumé par étudiant</p>
            </div>
            <span class="px-3 py-1.5 rounded-full text-xs font-bold" style="background:#fff7ed; color:#f59e0b">
                {{ $summary->count() }} étudiants
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead style="background:#f8faff">
                    <tr>
                        @foreach(['Étudiant','Total abs.','Justifiées','Non just.','Statut'] as $h)
                            <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500">{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($summary as $item)
                        <tr class="hover:bg-amber-50/30 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                         style="background:linear-gradient(135deg,#1c2f5e,#254ab3)">
                                        {{ strtoupper(substr($item['user']->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $item['user']->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $item['user']->matricule ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-black text-lg text-slate-900">{{ $item['total_abs'] }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="background:#e6f9f3; color:#00a36c">
                                    {{ $item['justified'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold" style="background:#fef2f2; color:#ef4444">
                                    {{ $item['unjustified'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                @php $isUrgent = $item['unjustified'] > 3; @endphp
                                {!! status_badge($isUrgent ? 'rejected' : 'info', 'default', $item['status']) !!}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Aucune absence enregistrée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tab: Justificatifs --}}
    <div x-show="activeTab === 'justificatifs'" x-transition class="space-y-4" style="display:none">
        <div class="glass-card p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-bold text-slate-900">Demandes de justificatif</h3>
                    <p class="text-sm text-slate-400 mt-0.5">Traitez les demandes en attente</p>
                </div>
                <span class="px-3 py-1.5 rounded-full text-xs font-bold" style="background:#f0f4ff; color:#254ab3">
                    {{ $requests->count() }} demandes
                </span>
            </div>
            <div class="grid gap-4 lg:grid-cols-2">
                @forelse($requests as $absence)
                    <div class="rounded-2xl border p-5 transition-all hover:shadow-md" style="border-color:#e8edf5; background:#f8faff">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                     style="background:linear-gradient(135deg,#1c2f5e,#254ab3)">
                                    {{ strtoupper(substr($absence->user->name ?? 'E', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 text-sm">{{ $absence->user->name ?? 'Étudiant' }}</p>
                                    <p class="text-xs text-slate-400">{{ $absence->user->matricule ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold flex-shrink-0" style="background:#fff7ed; color:#f59e0b">
                                {{ $absence->date?->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="mb-4">
                            <p class="text-sm font-semibold text-slate-700">{{ $absence->module->name ?? 'Module inconnu' }}</p>
                            <p class="text-sm text-slate-500 mt-1">{{ $absence->motif ?: 'Aucun motif précisé' }}</p>
                        </div>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('professeur.absences.validate', $absence) }}" class="flex-1">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-success w-full justify-center text-sm py-2.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Valider
                                </button>
                            </form>
                            <form method="POST" action="{{ route('professeur.absences.reject', $absence) }}" class="flex-1">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-danger w-full justify-center text-sm py-2.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Rejeter
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="lg:col-span-2 py-12 text-center">
                        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-slate-400 text-sm">Aucune demande en attente.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
