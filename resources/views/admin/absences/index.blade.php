@extends('layouts.premium')

@section('title', 'Gestion des absences - Admin')
@section('page-title', 'Gestion des absences')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'faire_appel' }">

    <!-- Tabs Navigation -->
    <div class="inline-flex bg-gray-100/80 p-1.5 rounded-2xl">
        <button @click="activeTab = 'faire_appel'" :class="activeTab === 'faire_appel' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all outline-none">
            Faire l'appel
        </button>
        <button @click="activeTab = 'liste'" :class="activeTab === 'liste' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all outline-none">
            Liste des absences
        </button>
        <button @click="activeTab = 'justificatifs'" :class="activeTab === 'justificatifs' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all outline-none">
            Justificatifs
        </button>
    </div>

    <!-- Tab 1: Faire l'appel -->
    <div x-show="activeTab === 'faire_appel'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" x-data="{
        students: [
            { id: 'MD', name: 'Marie Dupont', mat: 'ETU-0143', status: 'present' },
            { id: 'TL', name: 'Thomas Leroux', mat: 'ETU-0144', status: 'absent' },
            { id: 'LM', name: 'Léa Moreau', mat: 'ETU-0145', status: 'present' },
            { id: 'MP', name: 'Marc Petit', mat: 'ETU-0146', status: 'absent' },
            { id: 'ER', name: 'Emma Rousseau', mat: 'ETU-0147', status: 'present' },
            { id: 'LB', name: 'Lucas Bernard', mat: 'ETU-0148', status: 'late' },
            { id: 'CD', name: 'Camille Dubois', mat: 'ETU-0149', status: 'present' }
        ]
    }">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Appel – Algorithmique L2 G1</h2>
                <p class="text-sm text-gray-500 mt-1 font-medium">Lundi 1 juin 2026 · 08:00 · Salle B203</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500 font-medium"><span x-text="students.filter(s => s.status === 'present').length"></span> présents / 7</span>
                <button onclick="alert('Appel validé !')" class="px-6 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-sm text-sm">
                    Valider l'appel
                </button>
            </div>
        </div>

        <!-- Student List -->
        <div class="divide-y divide-gray-100">
            <template x-for="student in students" :key="student.id">
                <div class="p-4 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 font-bold flex items-center justify-center text-sm" x-text="student.id"></div>
                        <div>
                            <div class="font-bold text-gray-900 text-sm" x-text="student.name"></div>
                            <div class="text-xs text-gray-500 font-medium" x-text="student.mat"></div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <!-- Present Button -->
                        <button @click="student.status = 'present'" 
                                :class="student.status === 'present' ? 'bg-[#10b981] text-white border-[#10b981]' : 'bg-white text-gray-400 border-gray-200 hover:border-[#10b981] hover:text-[#10b981]'" 
                                class="w-10 h-10 rounded-xl border flex items-center justify-center transition-colors shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                        
                        <!-- Absent Button -->
                        <button @click="student.status = 'absent'" 
                                :class="student.status === 'absent' ? 'bg-[#ef4444] text-white border-[#ef4444]' : 'bg-white text-gray-400 border-gray-200 hover:border-[#ef4444] hover:text-[#ef4444]'" 
                                class="w-10 h-10 rounded-xl border flex items-center justify-center transition-colors shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>

                        <!-- Late Button -->
                        <button @click="student.status = 'late'" 
                                :class="student.status === 'late' ? 'bg-[#f59e0b] text-white border-[#f59e0b]' : 'bg-white text-gray-400 border-gray-200 hover:border-[#f59e0b] hover:text-[#f59e0b]'" 
                                class="w-10 h-10 rounded-xl border flex items-center justify-center transition-colors shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Tab 2: Liste des absences -->
    <div x-show="activeTab === 'liste'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" style="display: none;">
        
        <!-- Toolbar -->
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between bg-gray-50/30">
            <div class="relative flex-1 max-w-md">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" placeholder="Chercher..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
            <select class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none min-w-[200px]">
                <option>Tous les groupes</option>
                <option>L2-G1</option>
                <option>L2-G2</option>
            </select>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Étudiant</th>
                        <th class="px-6 py-4 text-center">Total Abs.</th>
                        <th class="px-6 py-4 text-center">Justifiées</th>
                        <th class="px-6 py-4 text-center">Non Just.</th>
                        <th class="px-6 py-4 text-right">Statut actuel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Row 1 -->
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-sm">Marie Dupont</div>
                            <div class="text-xs text-gray-500 font-medium">ETU-0143 · L2-G1</div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-900">3</td>
                        <td class="px-6 py-4 text-center font-bold text-emerald-600">2</td>
                        <td class="px-6 py-4 text-center font-bold text-red-600">1</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[10px] uppercase tracking-wider">
                                Présent
                            </span>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-sm">Thomas Leroux</div>
                            <div class="text-xs text-gray-500 font-medium">ETU-0144 · L2-G1</div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-900">7</td>
                        <td class="px-6 py-4 text-center font-bold text-emerald-600">4</td>
                        <td class="px-6 py-4 text-center font-bold text-red-600">3</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-bold text-[10px] uppercase tracking-wider">
                                Absent
                            </span>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-sm">Léa Moreau</div>
                            <div class="text-xs text-gray-500 font-medium">ETU-0145 · L2-G1</div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-900">1</td>
                        <td class="px-6 py-4 text-center font-bold text-emerald-600">1</td>
                        <td class="px-6 py-4 text-center font-bold text-gray-400">0</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[10px] uppercase tracking-wider">
                                Présent
                            </span>
                        </td>
                    </tr>
                    <!-- Row 4 -->
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-sm">Marc Petit</div>
                            <div class="text-xs text-gray-500 font-medium">ETU-0146 · L2-G2</div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-900">12</td>
                        <td class="px-6 py-4 text-center font-bold text-emerald-600">3</td>
                        <td class="px-6 py-4 text-center font-bold text-red-600">9</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-bold text-[10px] uppercase tracking-wider">
                                Absent
                            </span>
                        </td>
                    </tr>
                    <!-- Row 5 -->
                    <tr class="hover:bg-gray-50/50 transition-colors border-b border-gray-100">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-900 text-sm">Emma Rousseau</div>
                            <div class="text-xs text-gray-500 font-medium">ETU-0147 · L2-G2</div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-900">2</td>
                        <td class="px-6 py-4 text-center font-bold text-emerald-600">2</td>
                        <td class="px-6 py-4 text-center font-bold text-gray-400">0</td>
                        <td class="px-6 py-4 text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-[10px] uppercase tracking-wider">
                                Présent
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tab 3: Justificatifs -->
    <div x-show="activeTab === 'justificatifs'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" style="display: none;" x-data="{ items: [{id:1, status:'pending'}, {id:2, status:'pending'}, {id:3, status:'validated'}] }">
        
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-900">Demandes de justificatif</h2>
        </div>

        <div class="divide-y divide-gray-100">
            <!-- Item 1 -->
            <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 font-bold flex items-center justify-center text-sm flex-shrink-0">TL</div>
                    <div>
                        <div class="font-bold text-gray-900 text-base">Thomas Leroux</div>
                        <div class="text-sm text-gray-500 font-medium my-0.5">2026-05-28 · Algorithmique</div>
                        <div class="text-sm text-gray-700">Certificat médical joint</div>
                    </div>
                </div>
                <div class="flex items-center gap-2" x-show="items[0].status === 'pending'">
                    <button @click="items[0].status = 'validated'" class="px-5 py-2.5 bg-[#10b981] hover:bg-emerald-600 text-white font-bold rounded-xl text-sm transition-colors flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Valider
                    </button>
                    <button @click="items[0].status = 'rejected'" class="px-5 py-2.5 bg-[#ef4444] hover:bg-red-600 text-white font-bold rounded-xl text-sm transition-colors flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Rejeter
                    </button>
                </div>
                <div x-show="items[0].status === 'validated'" style="display:none;" class="px-4 py-1.5 bg-emerald-50 text-emerald-700 font-bold rounded-lg text-sm">
                    Validé
                </div>
                <div x-show="items[0].status === 'rejected'" style="display:none;" class="px-4 py-1.5 bg-red-50 text-red-700 font-bold rounded-lg text-sm">
                    Rejeté
                </div>
            </div>

            <!-- Item 2 -->
            <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 font-bold flex items-center justify-center text-sm flex-shrink-0">MP</div>
                    <div>
                        <div class="font-bold text-gray-900 text-base">Marc Petit</div>
                        <div class="text-sm text-gray-500 font-medium my-0.5">2026-05-26 · Physique</div>
                        <div class="text-sm text-gray-700">Raison familiale</div>
                    </div>
                </div>
                <div class="flex items-center gap-2" x-show="items[1].status === 'pending'">
                    <button @click="items[1].status = 'validated'" class="px-5 py-2.5 bg-[#10b981] hover:bg-emerald-600 text-white font-bold rounded-xl text-sm transition-colors flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Valider
                    </button>
                    <button @click="items[1].status = 'rejected'" class="px-5 py-2.5 bg-[#ef4444] hover:bg-red-600 text-white font-bold rounded-xl text-sm transition-colors flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Rejeter
                    </button>
                </div>
                <div x-show="items[1].status === 'validated'" style="display:none;" class="px-4 py-1.5 bg-emerald-50 text-emerald-700 font-bold rounded-lg text-sm">
                    Validé
                </div>
                <div x-show="items[1].status === 'rejected'" style="display:none;" class="px-4 py-1.5 bg-red-50 text-red-700 font-bold rounded-lg text-sm">
                    Rejeté
                </div>
            </div>

            <!-- Item 3 -->
            <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 font-bold flex items-center justify-center text-sm flex-shrink-0">LB</div>
                    <div>
                        <div class="font-bold text-gray-900 text-base">Lucas Bernard</div>
                        <div class="text-sm text-gray-500 font-medium my-0.5">2026-05-20 · Base de données</div>
                        <div class="text-sm text-gray-700">Problème de transport</div>
                    </div>
                </div>
                <div class="px-4 py-1.5 bg-emerald-50 text-emerald-700 font-bold rounded-lg text-sm">
                    Validé
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
