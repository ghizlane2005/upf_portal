@extends('layouts.premium')

@section('title', 'Demandes administratives - Admin')
@section('page-title', 'Demandes administratives')

@section('content')
<div class="space-y-6" x-data="{ items: [
    { ref: 'REQ-2026-001', name: 'Marie Dupont', mat: 'ETU-0143', type: 'Attestation de scolarité', date: '2026-05-30', status: 'approved' },
    { ref: 'REQ-2026-002', name: 'Thomas Leroux', mat: 'ETU-0144', type: 'Relevé de notes', date: '2026-05-28', status: 'pending' },
    { ref: 'REQ-2026-003', name: 'Marc Petit', mat: 'ETU-0146', type: 'Congé académique', date: '2026-05-25', status: 'pending' },
    { ref: 'REQ-2026-004', name: 'Léa Moreau', mat: 'ETU-0145', type: 'Certificat de présence', date: '2026-05-20', status: 'rejected' },
    { ref: 'REQ-2026-005', name: 'Emma Rousseau', mat: 'ETU-0147', type: 'Attestation de scolarité', date: '2026-05-18', status: 'approved' },
    { ref: 'REQ-2026-006', name: 'Lucas Bernard', mat: 'ETU-0148', type: 'Relevé de notes', date: '2026-05-15', status: 'pending' }
] }">

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow-sm">6</div>
            <div class="font-medium text-gray-600">Total</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-amber-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow-sm">3</div>
            <div class="font-medium text-gray-600">En attente</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-emerald-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow-sm">2</div>
            <div class="font-medium text-gray-600">Approuvées</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="bg-red-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow-sm">1</div>
            <div class="font-medium text-gray-600">Rejetées</div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <!-- Toolbar -->
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between bg-white">
            <div class="relative flex-1 max-w-md">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" placeholder="Chercher..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
            <select class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none min-w-[200px]">
                <option>Tous les statuts</option>
                <option>En attente</option>
                <option>Approuvée</option>
                <option>Rejetée</option>
            </select>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Référence</th>
                        <th class="px-6 py-4">Étudiant</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Statut</th>
                        <th class="px-6 py-4 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <template x-for="item in items" :key="item.ref">
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs font-bold text-gray-500" x-text="item.ref"></td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 text-sm" x-text="item.name"></div>
                                <div class="text-xs text-gray-500 font-medium mt-0.5" x-text="item.mat"></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium" x-text="item.type"></td>
                            <td class="px-6 py-4 text-sm font-mono text-gray-500" x-text="item.date"></td>
                            
                            <!-- Status Badges -->
                            <td class="px-6 py-4">
                                <!-- Approuvée -->
                                <span x-show="item.status === 'approved'" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs border border-emerald-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Approuvée
                                </span>
                                <!-- En attente -->
                                <span x-show="item.status === 'pending'" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold text-xs border border-amber-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    En attente
                                </span>
                                <!-- Rejetée -->
                                <span x-show="item.status === 'rejected'" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold text-xs border border-red-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    Rejetée
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Valider / Rejeter Buttons (Only for pending) -->
                                    <button x-show="item.status === 'pending'" @click="item.status = 'approved'" class="px-4 py-1.5 bg-[#10b981] text-white font-bold rounded-lg text-xs hover:bg-emerald-600 transition-colors flex items-center gap-1.5 shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Valider
                                    </button>
                                    <button x-show="item.status === 'pending'" @click="item.status = 'rejected'" class="px-4 py-1.5 bg-[#ef4444] text-white font-bold rounded-lg text-xs hover:bg-red-600 transition-colors flex items-center gap-1.5 shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Rejeter
                                    </button>

                                    <!-- PDF Button (Only for approved) -->
                                    <button x-show="item.status === 'approved'" class="px-4 py-1.5 bg-white border border-gray-200 text-gray-600 hover:text-[#254ab3] hover:border-blue-200 hover:bg-blue-50 font-bold rounded-lg text-xs transition-colors flex items-center gap-1.5 shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        PDF
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
