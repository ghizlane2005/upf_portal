@extends('layouts.premium')
@section('title', 'Gestion des groupes — Admin')
@section('page-title', 'Gestion des groupes')

@section('content')

@php
    $palette     = ['#254ab3','#10b981','#8b5cf6','#f59e0b','#ef4444','#0e7490','#ec4899','#f97316'];
    $totalGroups = $groupes->total();
    $totalAssigned = $groupes->getCollection()->sum(fn($g) => $g->users->count());
@endphp

{{-- Flash --}}
@if(session('success'))
<div x-data="{show:true}" x-show="show" x-transition
     class="mb-4 flex items-center gap-3 px-5 py-3.5 rounded-xl text-sm font-semibold text-white shadow"
     style="background:#00a36c">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
    </svg>
    {{ session('success') }}
    <button @click="show=false" class="ml-auto opacity-70 hover:opacity-100">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>
@endif

<div class="space-y-6"
     x-data="{
         search: '',
         showCreate: {{ $errors->any() ? 'true' : 'false' }},

         /* modal gérer étudiants */
         showStudents: false,
         activeGroupe: null,
         activeGroupeId: null,
         selectedIds: [],

         openStudents(groupe) {
             this.activeGroupe    = groupe;
             this.activeGroupeId  = groupe.id;
             this.selectedIds     = groupe.student_ids.slice();
             this.showStudents    = true;
         },
         toggleStudent(id) {
             const idx = this.selectedIds.indexOf(id);
             idx === -1 ? this.selectedIds.push(id) : this.selectedIds.splice(idx, 1);
         },
         isSelected(id) { return this.selectedIds.includes(id); },

         get filtered() {
             const q = this.search.toLowerCase();
             return @js($groupes->getCollection()->map(fn($g) => [
                 'id'         => $g->id,
                 'name'       => $g->name,
                 'capacity'   => $g->capacity,
                 'module'     => $g->module?->name ?? '—',
                 'filiere'    => $g->module?->filiere?->name ?? '—',
                 'count'      => $g->users->count(),
                 'student_ids'=> $g->users->pluck('id')->values()->all(),
                 'students'   => $g->users->map(fn($u) => ['id'=>$u->id,'name'=>$u->name,'matricule'=>$u->matricule ?? ''])->values()->all(),
             ])->values()).filter(g => !q || g.name.toLowerCase().includes(q) || g.module.toLowerCase().includes(q) || g.filiere.toLowerCase().includes(q));
         }
     }">

    {{-- ══ KPI CARDS ══ --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="glass-card p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white flex-shrink-0" style="background:#254ab3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $totalGroups }}</p>
                <p class="text-xs text-slate-400 font-medium">Groupes au total</p>
            </div>
        </div>
        <div class="glass-card p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white flex-shrink-0" style="background:#00a36c">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $totalAssigned }}</p>
                <p class="text-xs text-slate-400 font-medium">Étudiants assignés</p>
            </div>
        </div>
        <div class="glass-card p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white flex-shrink-0" style="background:#8b5cf6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $modules->count() }}</p>
                <p class="text-xs text-slate-400 font-medium">Modules disponibles</p>
            </div>
        </div>
    </div>

    {{-- ══ TABLE ══ --}}
    <div class="glass-card overflow-hidden">

        {{-- Toolbar --}}
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3 justify-between items-start sm:items-center">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" x-model="search" placeholder="Chercher un groupe, module..."
                       class="pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 w-64 transition-all"
                       style="--tw-ring-color:#254ab3">
            </div>
            <button @click="showCreate = true"
                    class="flex items-center gap-2 px-5 py-2.5 text-white font-bold text-sm rounded-xl shadow-sm transition-colors flex-shrink-0"
                    style="background:#254ab3"
                    onmouseover="this.style.background='#1a3585'"
                    onmouseout="this.style.background='#254ab3'">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau groupe
            </button>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[750px]">
                <thead>
                    <tr style="background:#f8faff; border-bottom:2px solid #e8edf5">
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500">Groupe</th>
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500">Module</th>
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500">Filière</th>
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500 text-center">Capacité</th>
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500 text-center">Étudiants</th>
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(g, idx) in filtered" :key="g.id">
                        <tr class="border-b border-slate-100 hover:bg-blue-50/20 transition-colors group">

                            {{-- Nom --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-xs flex-shrink-0"
                                         :style="`background:${['#254ab3','#10b981','#8b5cf6','#f59e0b','#ef4444','#0e7490','#ec4899','#f97316'][idx % 8]}`">
                                        <span x-text="g.name.substring(0,2).toUpperCase()"></span>
                                    </div>
                                    <span class="font-bold text-slate-900" x-text="g.name"></span>
                                </div>
                            </td>

                            {{-- Module --}}
                            <td class="px-5 py-4 text-slate-600 font-medium" x-text="g.module"></td>

                            {{-- Filière --}}
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full"
                                      style="background:#eef2ff; color:#254ab3"
                                      x-text="g.filiere"></span>
                            </td>

                            {{-- Capacité --}}
                            <td class="px-5 py-4 text-center">
                                <span class="font-bold text-slate-900" x-text="g.capacity"></span>
                                <span class="text-xs text-slate-400 ml-0.5">pl.</span>
                            </td>

                            {{-- Étudiants count + avatars --}}
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Mini avatar stack --}}
                                    <div class="flex -space-x-2" x-show="g.students.length > 0">
                                        <template x-for="(s, si) in g.students.slice(0,4)" :key="s.id">
                                            <div class="w-7 h-7 rounded-full border-2 border-white flex items-center justify-center text-white font-bold text-[9px] flex-shrink-0"
                                                 :style="`background:${['#254ab3','#10b981','#8b5cf6','#f59e0b'][si % 4]}`"
                                                 :title="s.name"
                                                 x-text="s.name.substring(0,2).toUpperCase()"></div>
                                        </template>
                                        <div x-show="g.students.length > 4"
                                             class="w-7 h-7 rounded-full border-2 border-white bg-slate-300 flex items-center justify-center text-slate-600 font-bold text-[9px]"
                                             x-text="'+' + (g.students.length - 4)"></div>
                                    </div>
                                    <span class="font-bold text-slate-700 text-sm" x-text="g.students.length"></span>
                                    <span class="text-xs text-slate-400">/ <span x-text="g.capacity"></span></span>
                                </div>
                                {{-- Empty state --}}
                                <span x-show="g.students.length === 0" class="text-xs text-slate-300 italic">Aucun étudiant</span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    {{-- Gérer étudiants --}}
                                    <button @click="openStudents(g)"
                                            class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-lg transition-colors"
                                            style="color:#254ab3; background:#eef2ff"
                                            onmouseover="this.style.background='#dde6ff'"
                                            onmouseout="this.style.background='#eef2ff'"
                                            title="Gérer les étudiants">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        Étudiants
                                    </button>
                                    {{-- Delete --}}
                                    <form :action="`/admin/groupes/${g.id}`" method="POST"
                                          @submit.prevent="if(confirm('Supprimer « '+g.name+' » ?')) $el.submit()">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>

                    {{-- Empty --}}
                    <tr x-show="filtered.length === 0">
                        <td colspan="6" class="px-6 py-14 text-center">
                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="text-slate-400 text-sm">Aucun groupe trouvé.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($groupes->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">{{ $groupes->links() }}</div>
        @endif
    </div>

    {{-- ════════════════════════════════════════
         MODAL — CRÉER UN GROUPE
    ════════════════════════════════════════════ --}}
    <div x-show="showCreate"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display:none"
         @keydown.escape.window="showCreate=false">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showCreate=false"></div>
        <div class="relative w-full max-w-md glass-card shadow-2xl overflow-hidden z-10"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h3 class="text-base font-black text-slate-900">Nouveau groupe</h3>
                <button @click="showCreate=false" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.groupes.store') }}" class="p-6 space-y-4">
                @csrf
                @if($errors->any())
                <div class="rounded-xl p-3 bg-red-50 border border-red-200">
                    @foreach($errors->all() as $e)<p class="text-xs text-red-600">• {{ $e }}</p>@endforeach
                </div>
                @endif

                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Nom du groupe <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input-premium" placeholder="ex: G1-INF" required>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Module <span class="text-red-500">*</span></label>
                    <select name="module_id" class="input-premium" required>
                        <option value="">— Sélectionner —</option>
                        @foreach($modules as $m)
                        <option value="{{ $m->id }}" {{ old('module_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->name }} ({{ $m->filiere?->name }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Capacité <span class="text-red-500">*</span></label>
                    <input type="number" name="capacity" value="{{ old('capacity', 30) }}" min="1" max="200" class="input-premium" required>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Étudiants (optionnel)</label>
                    <select name="etudiants[]" multiple class="input-premium" style="height:120px">
                        @foreach($etudiants as $e)
                        <option value="{{ $e->id }}">{{ $e->name }} — {{ $e->matricule ?? 'N/A' }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-slate-400">Ctrl+clic pour sélectionner plusieurs</p>
                </div>
                <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                    <button type="button" @click="showCreate=false" class="btn-secondary">Annuler</button>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Créer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         MODAL — GÉRER LES ÉTUDIANTS DU GROUPE
    ════════════════════════════════════════════ --}}
    <div x-show="showStudents"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display:none"
         @keydown.escape.window="showStudents=false">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showStudents=false"></div>

        <div class="relative w-full max-w-2xl glass-card shadow-2xl overflow-hidden z-10 flex flex-col max-h-[90vh]"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 flex-shrink-0">
                <div>
                    <h3 class="text-base font-black text-slate-900">
                        Étudiants du groupe — <span x-text="activeGroupe?.name" class="text-blue-600"></span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        <span x-text="selectedIds.length"></span> sélectionné(s) ·
                        capacité : <span x-text="activeGroupe?.capacity"></span>
                    </p>
                </div>
                <button @click="showStudents=false" class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Search inside modal --}}
            <div class="px-6 py-3 border-b border-slate-100 flex-shrink-0" x-data="{ studentSearch: '' }">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="studentSearch" placeholder="Chercher un étudiant..."
                           class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 transition-all"
                           style="--tw-ring-color:#254ab3">
                </div>

                {{-- Progress bar --}}
                <div class="mt-3">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span x-text="`${selectedIds.length} / ${activeGroupe?.capacity ?? 0} places`"></span>
                        <span x-text="`${Math.round((selectedIds.length / (activeGroupe?.capacity || 1)) * 100)}%`"
                              :style="`color: ${selectedIds.length > (activeGroupe?.capacity ?? 0) ? '#ef4444' : '#254ab3'}`"></span>
                    </div>
                    <div class="h-2 rounded-full overflow-hidden" style="background:#e8edf5">
                        <div class="h-full rounded-full transition-all duration-300"
                             :style="`width: ${Math.min(100, Math.round((selectedIds.length / (activeGroupe?.capacity || 1)) * 100))}%; background: ${selectedIds.length > (activeGroupe?.capacity ?? 0) ? '#ef4444' : 'linear-gradient(90deg,#254ab3,#00a36c)'}`"></div>
                    </div>
                </div>
            </div>

            {{-- Quick actions --}}
            <div class="px-6 py-2.5 border-b border-slate-50 flex gap-3 flex-shrink-0" style="background:#f8faff">
                <button type="button"
                        @click="selectedIds = @js($etudiants->pluck('id')->values()->all())"
                        class="text-xs font-bold text-blue-600 hover:underline">
                    Tout sélectionner
                </button>
                <span class="text-slate-300">|</span>
                <button type="button"
                        @click="selectedIds = []"
                        class="text-xs font-bold text-slate-500 hover:text-red-600 hover:underline">
                    Tout désélectionner
                </button>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-400" x-text="`${@js($etudiants->count())} étudiants disponibles`"></span>
            </div>

            {{-- Student list (scrollable) --}}
            <div class="flex-1 overflow-y-auto px-4 py-3">
                @php $allStudents = $etudiants->map(fn($u) => ['id'=>$u->id,'name'=>$u->name,'matricule'=>$u->matricule ?? '','initials'=>strtoupper(substr($u->name,0,2))])->values(); @endphp
                <div class="grid gap-2 sm:grid-cols-2"
                     x-data="{ studentSearch: '' }">

                    {{-- We need local studentSearch — bind to parent input --}}
                    <template x-for="s in @js($allStudents).filter(s => {
                        const pSearch = document.querySelector('[placeholder=\'Chercher un étudiant...\']')?.value ?? '';
                        return !pSearch || s.name.toLowerCase().includes(pSearch.toLowerCase()) || s.matricule.toLowerCase().includes(pSearch.toLowerCase());
                    })" :key="s.id">
                        <div @click="toggleStudent(s.id)"
                             class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer select-none transition-all"
                             :class="isSelected(s.id)
                                 ? 'border-blue-400 shadow-sm'
                                 : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'"
                             :style="isSelected(s.id) ? 'background:#f0f4ff' : ''">
                            {{-- Avatar --}}
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0 transition-all"
                                 :style="`background: ${isSelected(s.id) ? '#254ab3' : '#94a3b8'}`"
                                 x-text="s.initials"></div>
                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate" x-text="s.name"></p>
                                <p class="text-xs text-slate-400 font-mono" x-text="s.matricule || 'N/A'"></p>
                            </div>
                            {{-- Checkbox visual --}}
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition-all"
                                 :style="isSelected(s.id) ? 'background:#254ab3; border-color:#254ab3' : 'border-color:#cbd5e1'">
                                <svg x-show="isSelected(s.id)" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                    </template>

                    {{-- Empty if no match --}}
                    <div class="sm:col-span-2 py-8 text-center text-sm text-slate-400 hidden"
                         x-show="@js($etudiants->count()) === 0">
                        Aucun étudiant disponible.
                    </div>
                </div>
            </div>

            {{-- Footer with form --}}
            <div class="px-6 py-4 border-t border-slate-100 flex-shrink-0" style="background:#f8faff">
                <form method="POST" :action="`/admin/groupes/${activeGroupeId}/etudiants`"
                      @submit.prevent="
                          const f = $el;
                          // remove previous hidden inputs
                          f.querySelectorAll('input[name=\'etudiants[]\']').forEach(i=>i.remove());
                          // add selected
                          selectedIds.forEach(id => {
                              const inp = document.createElement('input');
                              inp.type = 'hidden'; inp.name = 'etudiants[]'; inp.value = id;
                              f.appendChild(inp);
                          });
                          f.submit();
                      ">
                    @csrf
                    <input type="hidden" name="_method" value="PATCH">

                    <div class="flex items-center justify-between gap-3">
                        <div class="text-sm text-slate-600">
                            <span class="font-bold" x-text="selectedIds.length"></span> étudiant(s) sélectionné(s)
                            <span x-show="selectedIds.length > (activeGroupe?.capacity ?? 0)" class="text-red-500 font-bold ml-2">
                                ⚠ Dépasse la capacité !
                            </span>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" @click="showStudents=false" class="btn-secondary text-sm">Annuler</button>
                            <button type="submit"
                                    class="flex items-center gap-2 px-5 py-2.5 text-white font-bold text-sm rounded-xl shadow-sm transition-colors"
                                    style="background:#00a36c"
                                    onmouseover="this.style.background='#007d53'"
                                    onmouseout="this.style.background='#00a36c'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Enregistrer
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection
