@extends('layouts.etudiant')

@section('title', 'Notifications - Étudiant')
@section('page-title', 'Notifications')

@section('content')
<div class="space-y-6" x-data="{ filter: 'tout', notifications: [
    { id: 1, type: 'exam', title: 'Examen de Mathématiques', desc: 'L\'examen de Mathématiques avancées est prévu le 12 Juin à 08h00 en Amphi 1.', time: 'Il y a 2h', read: false },
    { id: 2, type: 'absence', title: 'Absence enregistrée', desc: 'Une absence a été signalée lors du cours de Physique Quantique du 4 Juin.', time: 'Il y a 1 jour', read: false },
    { id: 3, type: 'note', title: 'Nouvelle note disponible', desc: 'Votre note pour le TP d\'Algorithmique a été publiée.', time: 'Il y a 2 jours', read: true },
    { id: 4, type: 'info', title: 'Fermeture de la bibliothèque', desc: 'La bibliothèque universitaire fermera à 16h ce vendredi.', time: 'Il y a 3 jours', read: true }
]}">

    <!-- Header & Tabs -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Toutes vos notifications</h2>
            <button @click="notifications.forEach(n => n.read = true)" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">Tout marquer comme lu</button>
        </div>
        
        <div class="flex gap-4 border-b border-gray-100">
            <button @click="filter = 'tout'" :class="filter === 'tout' ? 'border-[#254ab3] text-[#254ab3]' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 text-sm font-bold border-b-2 transition-colors">
                Tout
            </button>
            <button @click="filter = 'non_lues'" :class="filter === 'non_lues' ? 'border-[#254ab3] text-[#254ab3]' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 text-sm font-bold border-b-2 transition-colors flex items-center gap-1.5">
                Non lues <span x-show="notifications.filter(n => !n.read).length > 0" class="bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full" x-text="notifications.filter(n => !n.read).length"></span>
            </button>
            <button @click="filter = 'lues'" :class="filter === 'lues' ? 'border-[#254ab3] text-[#254ab3]' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 text-sm font-bold border-b-2 transition-colors">
                Lues
            </button>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="space-y-4">
        <template x-for="notif in notifications.filter(n => filter === 'tout' ? true : (filter === 'non_lues' ? !n.read : n.read))" :key="notif.id">
            <div class="bg-white rounded-2xl shadow-sm border p-5 flex items-start gap-4 transition-all group hover:shadow-md" :class="notif.read ? 'border-gray-100 opacity-80' : 'border-blue-200 shadow-blue-100/50'">
                
                <!-- Icon based on type -->
                <div class="rounded-xl p-3 flex-shrink-0" 
                    :class="{
                        'bg-red-50 text-red-600': notif.type === 'exam' || notif.type === 'absence',
                        'bg-blue-50 text-blue-600': notif.type === 'note',
                        'bg-gray-100 text-gray-600': notif.type === 'info'
                    }">
                    <svg x-show="notif.type === 'exam'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <svg x-show="notif.type === 'absence'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <svg x-show="notif.type === 'note'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <svg x-show="notif.type === 'info'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-1">
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-gray-900" x-text="notif.title"></h4>
                            <span x-show="!notif.read" class="w-2 h-2 rounded-full bg-blue-500"></span>
                        </div>
                        <span class="text-xs font-medium text-gray-400" x-text="notif.time"></span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed mb-3" x-text="notif.desc"></p>
                    
                    <div class="flex items-center gap-4">
                        <button x-show="!notif.read" @click="notif.read = true" class="text-xs font-bold text-[#254ab3] hover:text-blue-800 transition-colors flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Marquer comme lu
                        </button>
                        <button @click="notifications = notifications.filter(n => n.id !== notif.id)" class="text-xs font-bold text-red-500 hover:text-red-700 transition-colors flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </template>
        
        <div x-show="notifications.filter(n => filter === 'tout' ? true : (filter === 'non_lues' ? !n.read : n.read)).length === 0" class="bg-gray-50 rounded-2xl p-8 text-center border border-gray-100" style="display: none;">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            </div>
            <h3 class="text-gray-900 font-bold text-lg mb-1">Aucune notification</h3>
            <p class="text-sm text-gray-500">Vous n'avez aucune notification dans cette catégorie.</p>
        </div>
    </div>
</div>
@endsection
