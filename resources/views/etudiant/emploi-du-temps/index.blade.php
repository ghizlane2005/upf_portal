@extends('layouts.etudiant')

@section('title', 'Emploi du temps - Étudiant')
@section('page-title', 'Emploi du temps')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-[calc(100vh-140px)]">
    
    <!-- Toolbar -->
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-white z-10 relative" x-data="{ viewMode: 'semaine', showFilters: false }">
        <div class="flex items-center gap-4">
            <div class="bg-gray-100 p-1 rounded-xl flex">
                <button @click="viewMode = 'semaine'" :class="viewMode === 'semaine' ? 'px-4 py-1.5 bg-white shadow-sm rounded-lg text-sm font-bold text-gray-900 transition-all' : 'px-4 py-1.5 text-sm font-medium text-gray-500 hover:text-gray-700 transition-all'">Semaine</button>
                <button @click="viewMode = 'jour'" :class="viewMode === 'jour' ? 'px-4 py-1.5 bg-white shadow-sm rounded-lg text-sm font-bold text-gray-900 transition-all' : 'px-4 py-1.5 text-sm font-medium text-gray-500 hover:text-gray-700 transition-all'">Jour</button>
                <button @click="viewMode = 'mois'" :class="viewMode === 'mois' ? 'px-4 py-1.5 bg-white shadow-sm rounded-lg text-sm font-bold text-gray-900 transition-all' : 'px-4 py-1.5 text-sm font-medium text-gray-500 hover:text-gray-700 transition-all'">Mois</button>
            </div>
            
            <div class="flex items-center gap-3">
                <button class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <span class="font-bold text-gray-900 min-w-[200px] text-center">Semaine du 1 au 5 juin 2026</span>
                <button class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
        
        <div class="flex items-center gap-3 relative">
            <button @click="showFilters = !showFilters" class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Filtres
            </button>
            
            <div x-show="showFilters" @click.away="showFilters = false" class="absolute top-12 right-0 bg-white border border-gray-100 shadow-xl rounded-xl p-4 w-48 z-50 text-sm" style="display: none;">
                <label class="flex items-center gap-2 mb-2 cursor-pointer"><input type="checkbox" checked class="rounded border-gray-300"> Cours (CM)</label>
                <label class="flex items-center gap-2 mb-2 cursor-pointer"><input type="checkbox" checked class="rounded border-gray-300"> Travaux Dirigés (TD)</label>
                <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" checked class="rounded border-gray-300"> Travaux Pratiques (TP)</label>
            </div>
            <span class="px-2.5 py-1 bg-blue-100 text-blue-600 rounded text-xs font-bold">CM</span>
            <span class="px-2.5 py-1 bg-green-100 text-green-600 rounded text-xs font-bold">TD</span>
            <span class="px-2.5 py-1 bg-orange-100 text-orange-600 rounded text-xs font-bold">TP</span>
        </div>
    </div>
    
    <!-- Calendar Body -->
    <div class="flex-1 overflow-auto flex bg-white relative">
        
        <!-- Time Column -->
        <div class="w-16 flex-none bg-white border-r border-gray-100 z-10 sticky left-0 pt-16">
            @for ($i = 8; $i <= 15; $i++)
                <div class="h-24 relative border-b border-gray-100/0">
                    <span class="absolute -top-3 right-3 text-xs text-gray-400 font-medium font-mono">{{ sprintf('%02d', $i) }}:00</span>
                </div>
            @endfor
        </div>
        
        <!-- Days Grid -->
        <div class="flex-1 min-w-[800px] flex flex-col relative">
            
            <!-- Days Header -->
            <div class="h-16 flex border-b border-gray-100 sticky top-0 bg-white/90 backdrop-blur-sm z-20">
                <!-- Lundi -->
                <div class="flex-1 border-r border-gray-100 flex flex-col items-center justify-center border-b-2 border-b-blue-600 bg-blue-50/30">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Lun</span>
                    <span class="text-xl font-bold text-white bg-blue-600 w-8 h-8 rounded-full flex items-center justify-center mt-0.5">1</span>
                </div>
                <!-- Mardi -->
                <div class="flex-1 border-r border-gray-100 flex flex-col items-center justify-center">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Mar</span>
                    <span class="text-xl font-bold text-gray-900 mt-0.5">2</span>
                </div>
                <!-- Mercredi -->
                <div class="flex-1 border-r border-gray-100 flex flex-col items-center justify-center">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Mer</span>
                    <span class="text-xl font-bold text-gray-900 mt-0.5">3</span>
                </div>
                <!-- Jeudi -->
                <div class="flex-1 border-r border-gray-100 flex flex-col items-center justify-center">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Jeu</span>
                    <span class="text-xl font-bold text-gray-900 mt-0.5">4</span>
                </div>
                <!-- Vendredi -->
                <div class="flex-1 flex flex-col items-center justify-center">
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Ven</span>
                    <span class="text-xl font-bold text-gray-900 mt-0.5">5</span>
                </div>
            </div>
            
            <!-- Grid Lines Background -->
            <div class="absolute inset-0 top-16 pointer-events-none flex flex-col">
                @for ($i = 8; $i <= 15; $i++)
                    <div class="h-24 border-b border-gray-100 flex w-full">
                        <div class="flex-1 border-r border-gray-100"></div>
                        <div class="flex-1 border-r border-gray-100"></div>
                        <div class="flex-1 border-r border-gray-100"></div>
                        <div class="flex-1 border-r border-gray-100"></div>
                        <div class="flex-1"></div>
                    </div>
                @endfor
            </div>
            
            <!-- Events Area -->
            <div class="absolute inset-0 top-16 flex w-full pb-8">
                
                <!-- Lun -->
                <div class="flex-1 relative border-r border-transparent">
                    <!-- 08:00 - 09:30 (1.5 hours = 144px height) top: 0px -->
                    <div class="absolute top-0 left-2 right-2 h-[140px] bg-blue-50/80 border border-blue-200/50 rounded-xl border-l-4 border-l-blue-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-blue-700 text-sm mb-1 leading-tight">Mathématiques Avancées</h4>
                        <p class="text-xs text-blue-600/80 mb-2">A101 • Dr. Martin</p>
                        <span class="inline-block px-2 py-0.5 bg-blue-100 text-blue-600 rounded text-[10px] font-bold">CM</span>
                    </div>
                    
                    <!-- 14:00 - 15:30 (top: 6 hours * 96px = 576px) -->
                    <div class="absolute top-[576px] left-2 right-2 h-[140px] bg-purple-50/80 border border-purple-200/50 rounded-xl border-l-4 border-l-purple-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-purple-700 text-sm mb-1 leading-tight">Physique Quantique</h4>
                        <p class="text-xs text-purple-600/80 mb-2">Amphi 1 • M. Leblanc</p>
                        <span class="inline-block px-2 py-0.5 bg-purple-100 text-purple-600 rounded text-[10px] font-bold">CM</span>
                    </div>
                </div>
                
                <!-- Mar -->
                <div class="flex-1 relative border-r border-transparent">
                    <!-- 08:00 - 10:00 (2 hours = 192px height) top: 0px -->
                    <div class="absolute top-0 left-2 right-2 h-[188px] bg-green-50/80 border border-green-200/50 rounded-xl border-l-4 border-l-green-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-green-700 text-sm mb-1 leading-tight">Algorithmique</h4>
                        <p class="text-xs text-green-600/80 mb-2">Labo Info • Mme. Chen</p>
                        <span class="inline-block px-2 py-0.5 bg-orange-100 text-orange-600 rounded text-[10px] font-bold">TP</span>
                    </div>

                    <!-- 10:00 - 12:00 (top: 2 hours * 96px = 192px) -->
                    <div class="absolute top-[192px] left-2 right-2 h-[188px] bg-green-50/80 border border-green-200/50 rounded-xl border-l-4 border-l-green-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-green-700 text-sm mb-1 leading-tight">Algorithmique</h4>
                        <p class="text-xs text-green-600/80 mb-2">B203 • Mme. Chen</p>
                        <span class="inline-block px-2 py-0.5 bg-green-100 text-green-600 rounded text-[10px] font-bold">TD</span>
                    </div>
                    
                    <!-- 14:00 - 15:30 (top: 576px) -->
                    <div class="absolute top-[576px] left-2 right-2 h-[140px] bg-orange-50/80 border border-orange-200/50 rounded-xl border-l-4 border-l-orange-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-orange-700 text-sm mb-1 leading-tight">Anglais Technique</h4>
                        <p class="text-xs text-orange-600/80 mb-2">C105 • Ms. Wilson</p>
                        <span class="inline-block px-2 py-0.5 bg-green-100 text-green-600 rounded text-[10px] font-bold">TD</span>
                    </div>
                </div>
                
                <!-- Mer -->
                <div class="flex-1 relative border-r border-transparent">
                    <!-- 10:00 - 11:30 (top: 192px, h: 144px) -->
                    <div class="absolute top-[192px] left-2 right-2 h-[140px] bg-blue-50/80 border border-blue-200/50 rounded-xl border-l-4 border-l-blue-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-blue-700 text-sm mb-1 leading-tight">Mathématiques Avancées</h4>
                        <p class="text-xs text-blue-600/80 mb-2">A101 • Dr. Martin</p>
                        <span class="inline-block px-2 py-0.5 bg-green-100 text-green-600 rounded text-[10px] font-bold">TD</span>
                    </div>
                </div>
                
                <!-- Jeu -->
                <div class="flex-1 relative border-r border-transparent">
                    <!-- 09:00 - 11:00 (top: 96px, h: 192px) -->
                    <div class="absolute top-[96px] left-2 right-2 h-[188px] bg-red-50/80 border border-red-200/50 rounded-xl border-l-4 border-l-red-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-red-700 text-sm mb-1 leading-tight">Base de données</h4>
                        <p class="text-xs text-red-600/80 mb-2">Labo Info • M. Dupuis</p>
                        <span class="inline-block px-2 py-0.5 bg-orange-100 text-orange-600 rounded text-[10px] font-bold">TP</span>
                    </div>
                    
                    <!-- 14:00 - 15:30 (top: 576px, h: 144px) -->
                    <div class="absolute top-[576px] left-2 right-2 h-[140px] bg-purple-50/80 border border-purple-200/50 rounded-xl border-l-4 border-l-purple-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-purple-700 text-sm mb-1 leading-tight">Physique Quantique</h4>
                        <p class="text-xs text-purple-600/80 mb-2">Amphi 1 • M. Leblanc</p>
                        <span class="inline-block px-2 py-0.5 bg-green-100 text-green-600 rounded text-[10px] font-bold">TD</span>
                    </div>
                </div>
                
                <!-- Ven -->
                <div class="flex-1 relative">
                    <!-- 08:00 - 09:30 (top: 0px, h: 144px) -->
                    <div class="absolute top-0 left-2 right-2 h-[140px] bg-cyan-50/80 border border-cyan-200/50 rounded-xl border-l-4 border-l-cyan-500 p-3 shadow-sm hover:shadow-md transition-shadow group">
                        <h4 class="font-bold text-cyan-700 text-sm mb-1 leading-tight">Économie</h4>
                        <p class="text-xs text-cyan-600/80 mb-2">D201 • Mme. Torres</p>
                        <span class="inline-block px-2 py-0.5 bg-blue-100 text-blue-600 rounded text-[10px] font-bold">CM</span>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</div>
@endsection
