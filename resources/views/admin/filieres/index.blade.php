@extends('layouts.premium')

@section('title', 'Filières - Admin')
@section('page-title', 'Gestion des filières')

@section('content')
<div class="space-y-6" x-data="crudManager({
        modalName: 'filiere-form',
        storeUrl: @js(route('admin.filieres.store')),
        updateUrlTemplate: @js(route('admin.filieres.update', ['filiere' => '__ID__'])),
        createTitle: 'Nouvelle filière',
        editTitle: 'Modifier filière',
    })">

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">{{ $filieres->total() }}</div>
            <div class="font-medium text-gray-500">Total des filières</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-emerald-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">{{ collect($filieres->items())->sum('modules_count') }}</div>
            <div class="font-medium text-gray-500">Modules (sur cette page)</div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Toolbar -->
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between bg-white">
            <div class="relative flex-1 max-w-md">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" placeholder="Chercher une filière..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
            <div class="flex items-center gap-3">
                <button @click="openCreate()" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl shadow-sm hover:bg-blue-800 transition-colors text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Ajouter
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Filière</th>
                        <th class="px-6 py-4">Code</th>
                        <th class="px-6 py-4 text-center">Niveau</th>
                        <th class="px-6 py-4 text-center">Modules</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($filieres as $filiere)
                        <tbody x-data="{ expanded: false, activeTab: 'modules' }" class="border-b border-gray-100 last:border-0">
                            <tr class="hover:bg-gray-50/50 transition-colors cursor-pointer" @click="expanded = !expanded">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 font-bold flex items-center justify-center text-sm shadow-sm uppercase">
                                            {{ substr($filiere->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900 text-sm">{{ $filiere->name }}</div>
                                            @if($filiere->description)
                                                <div class="text-xs text-gray-500 font-medium mt-0.5 truncate max-w-xs">{{ $filiere->description }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs font-bold text-gray-500">{{ $filiere->code }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs">
                                        {{ $filiere->niveau }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm">
                                    <span class="font-bold text-gray-700">{{ $filiere->modules_count }}</span>
                                    <span class="text-gray-400 font-medium text-xs ml-1">module(s)</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click.stop="openEdit(@js([
                                            'id' => $filiere->id,
                                            'name' => $filiere->name,
                                            'code' => $filiere->code,
                                            'niveau' => $filiere->niveau,
                                            'description' => $filiere->description,
                                        ]))" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Modifier">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <button class="p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                                            <svg x-show="!expanded" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            <svg x-show="expanded" style="display:none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Expanded Content -->
                            <tr x-show="expanded" x-transition.opacity style="display:none;">
                                <td colspan="5" class="px-6 py-6 bg-slate-50/50">
                                    <div class="pl-14">
                                        
                                        <!-- Sub-tabs navigation -->
                                        <div class="flex items-center gap-6 border-b border-gray-200 mb-6">
                                            <button @click.stop="activeTab = 'modules'" 
                                                    :class="activeTab === 'modules' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-800'" 
                                                    class="pb-3 text-sm border-b-2 transition-all outline-none">
                                                Programme (Modules)
                                            </button>
                                            <button @click.stop="activeTab = 'groupes'" 
                                                    :class="activeTab === 'groupes' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-800'" 
                                                    class="pb-3 text-sm border-b-2 transition-all outline-none">
                                                Groupes & Étudiants
                                            </button>
                                        </div>

                                        <!-- MODULES TAB -->
                                        <div x-show="activeTab === 'modules'" x-transition.opacity>
                                            @php
                                                $modulesBySemester = $filiere->modules->groupBy('semester');
                                            @endphp
                                            
                                            @if($modulesBySemester->isEmpty())
                                                <div class="flex items-center gap-3 text-gray-500 bg-white p-4 rounded-xl border border-gray-100 max-w-sm">
                                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                    <span class="text-sm font-medium">Aucun module n'a encore été ajouté à cette filière.</span>
                                                </div>
                                            @else
                                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                                    @foreach($modulesBySemester->sortKeys() as $semester => $modules)
                                                        <div>
                                                            <div class="flex items-center gap-2 mb-3">
                                                                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                                                <h4 class="font-black text-gray-800 text-xs tracking-wider uppercase">Semestre {{ $semester }}</h4>
                                                            </div>
                                                            <div class="space-y-2">
                                                                @foreach($modules as $module)
                                                                    <div class="p-3 bg-white rounded-xl border border-gray-100 shadow-sm flex items-center gap-3 hover:border-indigo-200 transition-colors">
                                                                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs flex-shrink-0">
                                                                            {{ substr($module->name, 0, 2) }}
                                                                        </div>
                                                                        <div class="overflow-hidden">
                                                                            <div class="text-sm font-bold text-gray-900 truncate" title="{{ $module->name }}">{{ $module->name }}</div>
                                                                            <div class="text-[10px] text-gray-500 font-mono mt-0.5">{{ $module->code }}</div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>

                                        <!-- GROUPES TAB -->
                                        <div x-show="activeTab === 'groupes'" style="display:none;" x-transition.opacity>
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                                
                                                <!-- L1 -->
                                                <div>
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                                        <h4 class="font-black text-gray-800 text-xs tracking-wider uppercase">1ère année (L1)</h4>
                                                    </div>
                                                    <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                                        <h5 class="font-bold text-gray-900 text-sm mb-3">1 seul groupe : Groupe A</h5>
                                                        <div class="flex flex-wrap gap-2">
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Marie Dupont</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Thomas Leroux</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Lucas Bernard</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Emma Petit</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- L2 -->
                                                <div>
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                        <h4 class="font-black text-gray-800 text-xs tracking-wider uppercase">2ème année (L2)</h4>
                                                    </div>
                                                    <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                                        <h5 class="font-bold text-gray-900 text-sm mb-3">1 seul groupe : Groupe A</h5>
                                                        <div class="flex flex-wrap gap-2">
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Léa Moreau</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Hugo Martin</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Chloé Dubois</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- L3 -->
                                                <div class="space-y-3">
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                                                        <h4 class="font-black text-gray-800 text-xs tracking-wider uppercase">3ème année (L3) - 2 Groupes</h4>
                                                    </div>
                                                    <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                                        <h5 class="font-bold text-purple-700 text-sm mb-3">Groupe A</h5>
                                                        <div class="flex flex-wrap gap-2">
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Marc Petit</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Sophie Leroy</span>
                                                        </div>
                                                    </div>
                                                    <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                                        <h5 class="font-bold text-purple-700 text-sm mb-3">Groupe B</h5>
                                                        <div class="flex flex-wrap gap-2">
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Alice Roux</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Paul Blanc</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- M1 -->
                                                <div class="space-y-3">
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                        <h4 class="font-black text-gray-800 text-xs tracking-wider uppercase">4ème année (M1) - 2 Groupes</h4>
                                                    </div>
                                                    <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                                        <h5 class="font-bold text-amber-700 text-sm mb-3">Groupe A</h5>
                                                        <div class="flex flex-wrap gap-2">
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Nicolas Morel</span>
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Camille Girard</span>
                                                        </div>
                                                    </div>
                                                    <div class="p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                                        <h5 class="font-bold text-amber-700 text-sm mb-3">Groupe B</h5>
                                                        <div class="flex flex-wrap gap-2">
                                                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-bold rounded-lg border border-gray-100">Julie Mercier</span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="text-gray-500 font-medium">Aucune filière trouvée</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($filieres->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $filieres->links() }}
        </div>
        @endif
    </div>

    <!-- The original Modal -->
    <x-crud-modal name="filiere-form">
        <div class="bg-white rounded-2xl overflow-hidden shadow-2xl border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h2 class="text-lg font-bold text-gray-900" x-text="title"></h2>
                <button type="button" @click="closeModal()" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form x-ref="form" @submit.prevent="submit" class="p-6 space-y-4">
                @csrf
                @include('admin.filieres._form')
                
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                    <button type="button" @click="closeModal()" class="px-5 py-2.5 text-gray-600 font-bold hover:bg-gray-100 rounded-xl transition-colors text-sm">Annuler</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl shadow-sm hover:bg-blue-800 transition-colors text-sm" :disabled="submitting">Enregistrer</button>
                </div>
            </form>
        </div>
    </x-crud-modal>
</div>
@endsection
