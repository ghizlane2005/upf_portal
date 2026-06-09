@extends('layouts.premium')

@section('title', 'Emploi du temps - Admin')
@section('page-title', 'Emploi du temps')

@section('content')
<div class="space-y-6" x-data="{ 
    filiere: 'Informatique',
    groupe: 'L1-A'
}">

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">34</div>
            <div class="font-medium text-gray-500">Cours cette semaine</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-emerald-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">14</div>
            <div class="font-medium text-gray-500">Groupes actifs</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">3</div>
            <div class="font-medium text-gray-500">Filières planifiées</div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Toolbar -->
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between items-center bg-white">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-gray-500">Filière :</span>
                    <select x-model="filiere" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none w-48">
                        <option>Informatique</option>
                        <option>Économie</option>
                        <option>Mathématiques</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-gray-500">Groupe :</span>
                    <select x-model="groupe" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-blue-500 outline-none w-32">
                        <option x-show="filiere === 'Informatique'">L1-A</option>
                        <option x-show="filiere === 'Informatique'">L2-A</option>
                        <option x-show="filiere === 'Informatique'">L3-A</option>
                        <option x-show="filiere === 'Économie'">L1-Eco</option>
                        <option x-show="filiere === 'Mathématiques'">L3-Maths A</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4">
                    <button class="p-2 text-gray-400 hover:bg-gray-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <span class="font-bold text-gray-900">1 Juin - 5 Juin 2026</span>
                    <button class="p-2 text-gray-400 hover:bg-gray-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
                <button class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl shadow-sm hover:bg-blue-800 transition-colors text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Ajouter un cours
                </button>
            </div>
        </div>

        <!-- Timetable Grid -->
        <div class="overflow-x-auto relative min-h-[500px]">
            <table class="w-full text-center border-collapse min-w-[900px] table-fixed">
                <thead>
                    <tr class="text-sm border-b border-gray-100">
                        <th class="w-20 border-r border-gray-100 p-4"></th>
                        <th class="w-[20%] p-4 border-r border-gray-100"><div class="text-gray-400 font-medium mb-1 text-xs">Lun</div><div class="font-bold text-gray-900 text-lg">1</div></th>
                        <th class="w-[20%] p-4 border-r border-gray-100"><div class="text-gray-400 font-medium mb-1 text-xs">Mar</div><div class="font-bold text-gray-900 text-lg">2</div></th>
                        <th class="w-[20%] p-4 border-r border-gray-100"><div class="text-gray-400 font-medium mb-1 text-xs">Mer</div><div class="font-bold text-gray-900 text-lg">3</div></th>
                        <th class="w-[20%] p-4 border-r border-gray-100"><div class="text-gray-400 font-medium mb-1 text-xs">Jeu</div><div class="font-bold text-gray-900 text-lg">4</div></th>
                        <th class="w-[20%] p-4"><div class="text-gray-400 font-medium mb-1 text-xs">Ven</div><div class="font-bold text-gray-900 text-lg">5</div></th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-500 relative">
                    <!-- Background Grid -->
                    <tr class="border-b border-gray-100 h-20">
                        <td class="border-r border-gray-100 p-2 text-xs font-bold text-gray-400 bg-gray-50/20">08:00</td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td></td>
                    </tr>
                    <tr class="border-b border-gray-100 h-20">
                        <td class="border-r border-gray-100 p-2 text-xs font-bold text-gray-400 bg-gray-50/20">10:00</td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td></td>
                    </tr>
                    <tr class="border-b border-gray-100 h-20">
                        <td class="border-r border-gray-100 p-2 text-xs font-bold text-gray-400 bg-gray-50/20">12:00</td><td class="border-r border-gray-100 bg-gray-50/50"></td><td class="border-r border-gray-100 bg-gray-50/50"></td><td class="border-r border-gray-100 bg-gray-50/50"></td><td class="border-r border-gray-100 bg-gray-50/50"></td><td class="bg-gray-50/50"></td>
                    </tr>
                    <tr class="border-b border-gray-100 h-20">
                        <td class="border-r border-gray-100 p-2 text-xs font-bold text-gray-400 bg-gray-50/20">14:00</td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td></td>
                    </tr>
                    <tr class="border-b border-gray-100 h-20">
                        <td class="border-r border-gray-100 p-2 text-xs font-bold text-gray-400 bg-gray-50/20">16:00</td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td></td>
                    </tr>
                    <tr class="h-20">
                        <td class="border-r border-gray-100 p-2 text-xs font-bold text-gray-400 bg-gray-50/20">18:00</td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td class="border-r border-gray-100"></td><td></td>
                    </tr>

                    <!-- Absolutely Positioned Blocks for Informatique L1-A -->
                    <!-- Lundi 08:00 - 10:00 -->
                    <div x-show="filiere === 'Informatique' && groupe === 'L1-A'" class="absolute top-1 left-[calc(80px+0%)] w-[20%] h-[76px] p-1">
                        <div class="w-full h-full bg-blue-50 border-l-4 border-blue-500 rounded-lg p-2 text-left shadow-sm flex flex-col justify-between cursor-pointer hover:shadow-md transition-shadow">
                            <div>
                                <div class="font-bold text-blue-900 text-xs">Algorithmique</div>
                                <div class="text-[10px] text-blue-700 mt-0.5">CM · Amphi 1</div>
                            </div>
                            <div class="text-[9px] font-bold text-blue-600">Dr. Martin</div>
                        </div>
                    </div>
                    
                    <!-- Lundi 10:00 - 12:00 -->
                    <div x-show="filiere === 'Informatique' && groupe === 'L1-A'" class="absolute top-[81px] left-[calc(80px+0%)] w-[20%] h-[76px] p-1">
                        <div class="w-full h-full bg-emerald-50 border-l-4 border-emerald-500 rounded-lg p-2 text-left shadow-sm flex flex-col justify-between cursor-pointer hover:shadow-md transition-shadow">
                            <div>
                                <div class="font-bold text-emerald-900 text-xs">Architecture</div>
                                <div class="text-[10px] text-emerald-700 mt-0.5">TD · Salle C105</div>
                            </div>
                            <div class="text-[9px] font-bold text-emerald-600">Mme. Chen Li</div>
                        </div>
                    </div>

                    <!-- Mercredi 14:00 - 16:00 -->
                    <div x-show="filiere === 'Informatique' && groupe === 'L1-A'" class="absolute top-[241px] left-[calc(80px+40%)] w-[20%] h-[76px] p-1">
                        <div class="w-full h-full bg-purple-50 border-l-4 border-purple-500 rounded-lg p-2 text-left shadow-sm flex flex-col justify-between cursor-pointer hover:shadow-md transition-shadow">
                            <div>
                                <div class="font-bold text-purple-900 text-xs">Maths discrètes</div>
                                <div class="text-[10px] text-purple-700 mt-0.5">TD · Salle B203</div>
                            </div>
                            <div class="text-[9px] font-bold text-purple-600">Prof. Dubois</div>
                        </div>
                    </div>

                    <!-- Jeudi 08:00 - 12:00 (Long block) -->
                    <div x-show="filiere === 'Informatique' && groupe === 'L1-A'" class="absolute top-1 left-[calc(80px+60%)] w-[20%] h-[156px] p-1">
                        <div class="w-full h-full bg-amber-50 border-l-4 border-amber-500 rounded-lg p-2 text-left shadow-sm flex flex-col justify-between cursor-pointer hover:shadow-md transition-shadow">
                            <div>
                                <div class="font-bold text-amber-900 text-xs">Atelier Prog</div>
                                <div class="text-[10px] text-amber-700 mt-0.5">TP · Labo Info</div>
                            </div>
                            <div class="text-[9px] font-bold text-amber-600">M. Richard</div>
                        </div>
                    </div>

                    <!-- Blocks for Économie L1-Eco to show switching logic -->
                    <div x-show="filiere === 'Économie'" style="display:none;" class="absolute top-1 left-[calc(80px+20%)] w-[20%] h-[156px] p-1">
                        <div class="w-full h-full bg-rose-50 border-l-4 border-rose-500 rounded-lg p-3 text-left shadow-sm flex flex-col justify-between cursor-pointer">
                            <div>
                                <div class="font-bold text-rose-900 text-sm">Microéconomie</div>
                                <div class="text-xs text-rose-700 mt-1">CM · Amphi 2</div>
                            </div>
                            <div class="text-xs font-bold text-rose-600">M. Leroux</div>
                        </div>
                    </div>

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
