@extends('layouts.premium')
@section('title', 'Modules — Admin')
@section('page-title', 'Gestion des modules')

@section('content')

@php
    /* ── flatten all modules from filieres ── */
    $allModules = $filieres->flatMap(fn($f) => $f->modules->map(fn($m) => [
        'id'         => $m->id,
        'name'       => $m->name,
        'code'       => $m->code,
        'filiere'    => $f->name,
        'filiere_id' => $f->id,
        'semester'   => $m->semester,
        'credits'    => $m->credits,
        'profs'      => $m->professeurs->pluck('name')->join(', ') ?: '—',
        'prof_ids'   => $m->professeurs->pluck('id')->toArray(),
    ]))->values();

    $totalModules  = $allModules->count();
    $totalCredits  = $allModules->sum('credits');
    $s1Count       = $allModules->where('semester', 1)->count();
    $s2Count       = $allModules->where('semester', 2)->count();
@endphp

<div class="space-y-6"
     x-data="{
         search: '',
         semFilter: '',
         filiereFilter: '',
         showModal: {{ $errors->any() ? 'true' : 'false' }},
         isEdit: {{ $errors->any() ? 'false' : 'false' }},
         form: { id:'', name:'', code:'', filiere_id:'', semester:'', credits:'', profs:[] },

         openCreate() {
             this.isEdit = false;
             this.form = { id:'', name:'', code:'', filiere_id:'{{ $filieres->first()?->id }}', semester:'1', credits:'3', profs:[] };
             this.showModal = true;
         },
         openEdit(m) {
             this.isEdit = true;
             this.form = { id:m.id, name:m.name, code:m.code, filiere_id:m.filiere_id, semester:m.semester, credits:m.credits, profs:m.prof_ids };
             this.showModal = true;
         },
         closeModal() { this.showModal = false; },

         get filtered() {
             return @js($allModules).filter(m => {
                 const q = this.search.toLowerCase();
                 const matchSearch = !q || m.name.toLowerCase().includes(q) || m.code.toLowerCase().includes(q) || m.profs.toLowerCase().includes(q);
                 const matchSem    = !this.semFilter || m.semester == this.semFilter;
                 const matchFil    = !this.filiereFilter || m.filiere_id == this.filiereFilter;
                 return matchSearch && matchSem && matchFil;
             });
         }
     }">

    {{-- ══ KPI CARDS ══ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php $kpis = [
            ['label'=>'Total modules',     'val'=>$totalModules,  'color'=>'#254ab3', 'bg'=>'#eef2ff', 'icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            ['label'=>'Semestre 1',         'val'=>$s1Count,       'color'=>'#00a36c', 'bg'=>'#e6f9f3', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['label'=>'Semestre 2',         'val'=>$s2Count,       'color'=>'#f59e0b', 'bg'=>'#fff7ed', 'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2'],
            ['label'=>'Crédits ECTS total', 'val'=>$totalCredits,  'color'=>'#8b5cf6', 'bg'=>'#f5f3ff', 'icon'=>'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
        ]; @endphp

        @foreach($kpis as $k)
        <div class="glass-card p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:{{ $k['bg'] }}; color:{{ $k['color'] }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $k['icon'] }}"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $k['val'] }}</p>
                <p class="text-xs text-slate-400 font-medium">{{ $k['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ══ MAIN TABLE ══ --}}
    <div class="glass-card overflow-hidden">

        {{-- Toolbar --}}
        <div class="p-4 border-b border-slate-100 flex flex-col md:flex-row gap-3 justify-between items-start md:items-center">
            <div class="flex flex-wrap gap-3 flex-1">
                {{-- Search --}}
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" x-model="search"
                           placeholder="Nom, code, professeur..."
                           class="pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:border-blue-400 w-64 transition-all"
                           style="--tw-ring-color:#254ab3">
                </div>

                {{-- Semester filter --}}
                <select x-model="semFilter"
                        class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium outline-none focus:ring-2 transition-all">
                    <option value="">Tous semestres</option>
                    @for($s = 1; $s <= 6; $s++)
                    <option value="{{ $s }}">Semestre {{ $s }}</option>
                    @endfor
                </select>

                {{-- Filière filter --}}
                <select x-model="filiereFilter"
                        class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium outline-none focus:ring-2 transition-all">
                    <option value="">Toutes filières</option>
                    @foreach($filieres as $f)
                    <option value="{{ $f->id }}">{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Add button --}}
            <button @click="openCreate()"
                    class="flex items-center gap-2 px-5 py-2.5 text-white font-bold text-sm rounded-xl shadow-sm transition-colors flex-shrink-0"
                    style="background:#254ab3"
                    onmouseover="this.style.background='#1a3585'"
                    onmouseout="this.style.background='#254ab3'">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter un module
            </button>
        </div>

        {{-- Count --}}
        <div class="px-5 py-2.5 border-b border-slate-50 bg-slate-50/50">
            <span class="text-xs text-slate-400 font-medium">
                <span x-text="filtered.length"></span> module(s) affiché(s)
            </span>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm min-w-[900px]">
                <thead>
                    <tr style="background:#f8faff; border-bottom:2px solid #e8edf5">
                        @foreach(['Module','Code','Filière','Sem.','Crédits','Professeur(s)','Actions'] as $h)
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-500
                                   {{ in_array($h,['Sem.','Crédits','Actions']) ? 'text-center' : '' }}">
                            {{ $h }}
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <template x-for="m in filtered" :key="m.id">
                        <tr class="border-b border-slate-100 hover:bg-blue-50/20 transition-colors group">

                            {{-- Name --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-xs flex-shrink-0"
                                         style="background:linear-gradient(135deg,#254ab3,#4f78e8)">
                                        <span x-text="m.name.substring(0,2).toUpperCase()"></span>
                                    </div>
                                    <span class="font-semibold text-slate-900 max-w-[200px] truncate" x-text="m.name" :title="m.name"></span>
                                </div>
                            </td>

                            {{-- Code --}}
                            <td class="px-5 py-4">
                                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg" style="background:#f0f4ff; color:#254ab3" x-text="m.code"></span>
                            </td>

                            {{-- Filière --}}
                            <td class="px-5 py-4 text-slate-600 font-medium text-sm" x-text="m.filiere"></td>

                            {{-- Semester --}}
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg font-black text-xs"
                                      style="background:#f0f4ff; color:#254ab3">
                                    S<span x-text="m.semester"></span>
                                </span>
                            </td>

                            {{-- Credits --}}
                            <td class="px-5 py-4 text-center">
                                <span class="font-black text-slate-900" x-text="m.credits"></span>
                                <span class="text-xs text-slate-400 ml-0.5">cr.</span>
                            </td>

                            {{-- Profs --}}
                            <td class="px-5 py-4">
                                <span class="text-sm text-slate-600" x-text="m.profs || '—'"></span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    {{-- Edit --}}
                                    <button @click="openEdit(m)"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    {{-- Delete --}}
                                    <form :action="`/admin/modules/${m.id}`" method="POST"
                                          @submit.prevent="if(confirm('Supprimer « '+m.name+' » ?')) $el.submit()">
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

                    {{-- Empty state --}}
                    <tr x-show="filtered.length === 0">
                        <td colspan="7" class="px-6 py-16 text-center">
                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/>
                            </svg>
                            <p class="text-slate-400 font-medium">Aucun module trouvé</p>
                            <button @click="search=''; semFilter=''; filiereFilter=''"
                                    class="mt-3 text-sm font-bold hover:underline" style="color:#254ab3">
                                Réinitialiser les filtres
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════
         MODAL AJOUTER / MODIFIER
    ══════════════════════════════════════ --}}
    <div x-show="showModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display:none">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="closeModal()"></div>

        {{-- Panel --}}
        <div class="relative w-full max-w-2xl glass-card shadow-2xl overflow-hidden z-10"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95">

            {{-- Modal header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <div>
                    <h2 class="text-lg font-black text-slate-900"
                        x-text="isEdit ? 'Modifier le module' : 'Ajouter un module'"></h2>
                    <p class="text-xs text-slate-400 mt-0.5">Remplissez les informations du module</p>
                </div>
                <button @click="closeModal()"
                        class="w-8 h-8 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- ── CREATE FORM ── --}}
            <div x-show="!isEdit">
                <form method="POST" action="{{ route('admin.modules.store') }}" class="p-6 space-y-5">
                    @csrf

                    {{-- Erreurs de validation --}}
                    @if($errors->any())
                    <div class="rounded-xl p-4 bg-red-50 border border-red-200">
                        <p class="text-sm font-bold text-red-700 mb-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Corrigez les erreurs :
                        </p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                            <li class="text-xs text-red-600">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2 flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Nom du module <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name"
                                   class="input-premium" placeholder="ex: Algorithmique avancée" required>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Code <span class="text-red-500">*</span></label>
                            <input type="text" name="code" x-model="form.code"
                                   value="{{ old('code') }}"
                                   class="input-premium font-mono {{ $errors->has('code') ? 'border-red-400 bg-red-50' : '' }}"
                                   placeholder="ex: INF-301" required>
                            @error('code')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Filière <span class="text-red-500">*</span></label>
                            <select name="filiere_id" x-model="form.filiere_id" class="input-premium" required>
                                <option value="">— Choisir —</option>
                                @foreach($filieres as $f)
                                <option value="{{ $f->id }}">{{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Semestre <span class="text-red-500">*</span></label>
                            <select name="semester" x-model="form.semester" class="input-premium" required>
                                @for($s = 1; $s <= 6; $s++)
                                <option value="{{ $s }}">Semestre {{ $s }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Crédits ECTS <span class="text-red-500">*</span></label>
                            <input type="number" name="credits" x-model="form.credits"
                                   min="1" max="30" class="input-premium" placeholder="ex: 3" required>
                        </div>
                        <div class="sm:col-span-2 flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Professeur(s) assigné(s)</label>
                            <select name="professeurs[]" multiple class="input-premium" style="height:100px">
                                @foreach($professeurs as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-slate-400">Ctrl+clic pour sélectionner plusieurs professeurs</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                        <button type="button" @click="closeModal()" class="btn-secondary">Annuler</button>
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Créer le module
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── EDIT FORM (dynamic action) ── --}}
            <div x-show="isEdit">
                <form method="POST" :action="`/admin/modules/${form.id}`" class="p-6 space-y-5">
                    @csrf @method('PUT')
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2 flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Nom du module <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name"
                                   class="input-premium" required>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Code <span class="text-red-500">*</span></label>
                            <input type="text" name="code" x-model="form.code"
                                   class="input-premium font-mono" required>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Filière <span class="text-red-500">*</span></label>
                            <select name="filiere_id" x-model="form.filiere_id" class="input-premium" required>
                                @foreach($filieres as $f)
                                <option value="{{ $f->id }}">{{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Semestre <span class="text-red-500">*</span></label>
                            <select name="semester" x-model="form.semester" class="input-premium" required>
                                @for($s = 1; $s <= 6; $s++)
                                <option value="{{ $s }}">Semestre {{ $s }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Crédits ECTS <span class="text-red-500">*</span></label>
                            <input type="number" name="credits" x-model="form.credits"
                                   min="1" max="30" class="input-premium" required>
                        </div>
                        <div class="sm:col-span-2 flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Professeur(s) assigné(s)</label>
                            <select name="professeurs[]" multiple class="input-premium" style="height:100px"
                                    x-ref="profSelect"
                                    x-effect="
                                        Array.from($refs.profSelect?.options || []).forEach(o => {
                                            o.selected = form.profs.includes(parseInt(o.value));
                                        })
                                    ">
                                @foreach($professeurs as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-slate-400">Ctrl+clic pour sélectionner plusieurs professeurs</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                        <button type="button" @click="closeModal()" class="btn-secondary">Annuler</button>
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- Keyboard close --}}
    <div x-on:keydown.escape.window="closeModal()"></div>

</div>
@endsection
