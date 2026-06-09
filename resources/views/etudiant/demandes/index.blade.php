@extends('layouts.etudiant')

@section('title', 'Documents administratifs - Étudiant')
@section('page-title', 'Documents administratifs')

@section('content')
<div class="space-y-8" x-data="{ activeTab: 'mes_documents' }">

    <!-- Tabs Navigation -->
    <div class="flex gap-4 border-b border-gray-200">
        <button @click="activeTab = 'mes_documents'" :class="activeTab === 'mes_documents' ? 'border-[#254ab3] text-[#254ab3]' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 text-sm font-bold border-b-2 transition-colors">
            Documents disponibles
        </button>
        <button @click="activeTab = 'nouvelle_demande'" :class="activeTab === 'nouvelle_demande' ? 'border-[#254ab3] text-[#254ab3]' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 text-sm font-bold border-b-2 transition-colors">
            Demander un document
        </button>
    </div>

    <!-- Documents List (Like screenshot) -->
    <div x-show="activeTab === 'mes_documents'" x-transition.opacity class="space-y-4">
        
        <!-- Document 1 -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-500 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Attestation de scolarité 2025-2026</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Attestation · 124 KB · 2026-05-31</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </button>
                <button onclick="alert('Téléchargement...')" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors flex items-center gap-2 shadow-sm text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    PDF
                </button>
            </div>
        </div>

        <!-- Document 2 -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-500 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Relevé de notes Semestre 3</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Relevé · 256 KB · 2026-01-15</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </button>
                <button onclick="alert('Téléchargement...')" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors flex items-center gap-2 shadow-sm text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    PDF
                </button>
            </div>
        </div>

        <!-- Document 3 -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-purple-100 text-purple-500 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Relevé de notes Semestre 2</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Relevé · 248 KB · 2025-06-30</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </button>
                <button onclick="alert('Téléchargement...')" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors flex items-center gap-2 shadow-sm text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    PDF
                </button>
            </div>
        </div>

        <!-- Document 4 -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-500 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Carte étudiante 2025-2026</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Carte · 89 KB · 2025-09-05</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </button>
                <button onclick="alert('Téléchargement...')" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors flex items-center gap-2 shadow-sm text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    PDF
                </button>
            </div>
        </div>

        <!-- Document 5 -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-500 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Certificat de présence S4</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Certificat · 112 KB · 2026-03-01</p>
                </div>
            </div>
            <div class="flex items-center">
                <span class="px-4 py-1.5 bg-amber-100 text-amber-600 font-bold rounded-full text-xs">
                    En attente
                </span>
            </div>
        </div>

        <!-- Document 6 -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-500 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-base">Diplôme L1 Informatique</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Diplôme · 420 KB · 2025-07-15</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-10 h-10 rounded-full border border-gray-200 text-gray-500 flex items-center justify-center hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </button>
                <button onclick="alert('Téléchargement...')" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors flex items-center gap-2 shadow-sm text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    PDF
                </button>
            </div>
        </div>

    </div>

    <!-- Tab Content: Nouvelle Demande -->
    <div x-show="activeTab === 'nouvelle_demande'" x-transition.opacity class="grid grid-cols-1 lg:grid-cols-3 gap-6" style="display: none;">
        
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Demander un document</h3>
                
                <form class="space-y-6" @submit.prevent="alert('Demande soumise avec succès !'); activeTab = 'mes_documents'">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Type de document</label>
                        <select class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all">
                            <option>Attestation de scolarité</option>
                            <option>Relevé de notes</option>
                            <option>Certificat de présence</option>
                            <option>Convention de stage</option>
                            <option>Duplicata carte étudiante</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Motif</label>
                        <textarea rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all" placeholder="Précisez l'usage du document..."></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#254ab3] text-white font-bold rounded-xl px-6 py-3.5 shadow-sm hover:bg-blue-800 transition-colors">
                            Soumettre la demande
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                <div class="flex items-center gap-3 text-blue-600 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="font-bold text-blue-900">Délai de traitement</h3>
                </div>
                <p class="text-sm text-blue-800 leading-relaxed font-medium">Les documents sont généralement disponibles sous <span class="font-bold">24-48h ouvrées</span>.</p>
            </div>
        </div>

    </div>

</div>
@endsection
