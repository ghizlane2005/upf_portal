@extends('layouts.professeur')
@section('title', 'Notes — Gestion')
@section('page-title', 'Gestion des notes')

@section('content')
<div class="space-y-6">

    {{-- Header banner --}}
    <div class="glass-card p-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"
         style="border-top: 3px solid #254ab3">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Notes</h2>
            <p class="text-sm text-slate-500 mt-1">Sélectionnez un module pour saisir ou modifier les notes.</p>
        </div>
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div class="flex flex-col gap-1">
                <label class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Étudiant</label>
                <input type="search" name="search" value="{{ $search ?? '' }}"
                       placeholder="Rechercher..."
                       class="input-pro w-56">
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Groupe</label>
                <select name="group" class="input-pro w-48">
                    <option value="">Tous les groupes</option>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" @selected(isset($groupId) && $groupId == $group->id)>{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-pro-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Filtrer
            </button>
        </form>
    </div>

    {{-- Modules by niveau --}}
    @php $groupedFilieres = $filieres->groupBy('niveau'); @endphp

    @forelse($groupedFilieres as $niveau => $filieresNiveau)
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="h-px flex-1" style="background:linear-gradient(90deg,#254ab3,transparent)"></div>
                <span class="text-xs font-black uppercase tracking-widest px-4 py-1.5 rounded-full text-white"
                      style="background:linear-gradient(90deg,#1c2f5e,#254ab3)">
                    Niveau — {{ $niveau }}
                </span>
                <div class="h-px flex-1" style="background:linear-gradient(270deg,#254ab3,transparent)"></div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($filieresNiveau as $filiere)
                    <div class="glass-card p-5 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">{{ $filiere->code ?? '' }}</p>
                                <h4 class="font-bold text-slate-900 mt-0.5">{{ $filiere->name }}</h4>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold"
                                  style="background:#eef2ff; color:#254ab3">
                                {{ $filiere->modules->count() }} modules
                            </span>
                        </div>

                        <div class="space-y-2">
                            @foreach($filiere->modules as $module)
                                <a href="{{ route('professeur.notes.edit', $module) }}"
                                   class="group flex items-center justify-between rounded-xl px-4 py-3 transition-all border hover:border-blue-300 hover:shadow-sm"
                                   style="background:#f8faff; border-color:#e8edf5">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition-colors">
                                            {{ $module->name }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $module->code }} · {{ $module->credits }} crédits</p>
                                    </div>
                                    <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-500 transition-colors"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="glass-card p-16 text-center">
            <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
            </svg>
            <p class="text-slate-500 font-medium">Aucun module assigné pour le moment.</p>
        </div>
    @endforelse

</div>
@endsection
