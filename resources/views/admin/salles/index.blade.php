@extends('layouts.premium')

@section('title', 'Gestion des salles - Admin')
@section('page-title', 'Gestion des salles')

@section('content')
<div class="space-y-6" x-data="{ 
    activeTab: 'list',
    typeFilter: 'Tous les types',
    salles: [
        { id: 1, name: 'Salle B203', type: 'Salle TD', places: 30, level: 'R+2', features: ['Tableau blanc', 'Climatisation'], status: 'Disponible', color: 'bg-emerald-50 text-emerald-600', statusColor: 'bg-emerald-50 text-emerald-700' },
        { id: 2, name: 'Labo Informatique', type: 'Salle TP', places: 25, level: 'R+0', features: ['25 PC', 'Tableau', 'Projecteur'], status: 'Occupée', color: 'bg-blue-50 text-blue-600', statusColor: 'bg-red-50 text-red-700' },
        { id: 3, name: 'Amphi 1', type: 'Amphithéâtre', places: 120, level: 'R+0', features: ['Projecteur', 'Micro', 'Sonorisation'], status: 'Disponible', color: 'bg-purple-50 text-purple-600', statusColor: 'bg-emerald-50 text-emerald-700' },
        { id: 4, name: 'Salle C105', type: 'Salle TD', places: 40, level: 'R+1', features: ['Tableau', 'TV Interactive'], status: 'Occupée', color: 'bg-amber-50 text-amber-600', statusColor: 'bg-red-50 text-red-700' },
        { id: 5, name: 'Salle D201', type: 'Salle TD', places: 35, level: 'R+2', features: ['Tableau blanc'], status: 'En maintenance', color: 'bg-rose-50 text-rose-600', statusColor: 'bg-amber-50 text-amber-700' }
    ],
    // Smart booking state
    isSearching: false,
    hasResults: false,
    // Chatbot state
    chatbotOpen: false,
    chatMessages: [
        { sender: 'bot', text: 'Bonjour ! Je suis l\'assistant IA Smart Booking. De quel type de salle avez-vous besoin aujourd\'hui ?' }
    ],
    newMessage: ''
}">

    <!-- Tabs -->
    <div class="flex space-x-1 bg-gray-100 p-1 rounded-xl w-max mb-6">
        <button @click="activeTab = 'list'" :class="{'bg-white shadow-sm text-gray-900 font-bold': activeTab === 'list', 'text-gray-500 hover:text-gray-700': activeTab !== 'list'}" class="px-5 py-2 rounded-lg text-sm transition-all">
            Liste des salles
        </button>
        <button @click="activeTab = 'smart'" :class="{'bg-[#254ab3] shadow-sm text-white font-bold': activeTab === 'smart', 'text-gray-500 hover:text-gray-700': activeTab !== 'smart'}" class="px-5 py-2 rounded-lg text-sm transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            Smart Booking
        </button>
    </div>

    <div x-show="activeTab === 'list'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">5</div>
                <div class="font-medium text-gray-500">Salles au total</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="bg-emerald-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">250</div>
                <div class="font-medium text-gray-500">Capacité totale (places)</div>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="bg-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">2</div>
                <div class="font-medium text-gray-500">Salles actuellement libres</div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Toolbar -->
            <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between bg-white">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Chercher une salle..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="flex items-center gap-3">
                    <select x-model="typeFilter" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none">
                        <option>Tous les types</option>
                        <option>Salle TD</option>
                        <option>Salle TP</option>
                        <option>Amphithéâtre</option>
                    </select>
                    <button class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl shadow-sm hover:bg-blue-800 transition-colors text-sm flex items-center gap-2">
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
                            <th class="px-6 py-4">Nom de la salle</th>
                            <th class="px-6 py-4 text-center">Capacité / Étage</th>
                            <th class="px-6 py-4">Équipements</th>
                            <th class="px-6 py-4 text-center">Type</th>
                            <th class="px-6 py-4 text-center">Statut Actuel</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="salle in salles" :key="salle.id">
                            <tr x-show="typeFilter === 'Tous les types' || salle.type === typeFilter" x-transition.opacity class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm shadow-sm" :class="salle.color">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <div class="font-bold text-gray-900 text-sm" x-text="salle.name"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <span class="font-bold text-gray-700" x-text="salle.places + ' places'"></span>
                                        <span class="text-[10px] text-gray-500 font-mono mt-0.5" x-text="'Étage ' + salle.level"></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        <template x-for="feature in salle.features" :key="feature">
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-[10px] font-bold rounded" x-text="feature"></span>
                                        </template>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-medium text-gray-600" x-text="salle.type"></span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg font-bold text-xs" :class="salle.statusColor" x-text="salle.status"></span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <button class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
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

    <!-- Smart Booking Tab -->
    <div x-show="activeTab === 'smart'" style="display: none;" class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        
        <!-- Search Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden lg:col-span-1">
            <div class="bg-[#1a56db] text-white p-4 font-bold flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                Que cherchez-vous ?
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date souhaitée</label>
                    <div class="relative">
                        <input type="date" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56db] outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">De</label>
                        <input type="time" value="08:00" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56db] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">À</label>
                        <input type="time" value="10:00" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56db] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacité minimale (personnes)</label>
                    <input type="number" placeholder="ex: 30" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56db] outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Équipement requis (optionnel)</label>
                    <input type="text" placeholder="ex: Projecteur, Ordinateurs..." class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#1a56db] outline-none">
                </div>

                <button @click="isSearching = true; setTimeout(() => { isSearching = false; hasResults = true; }, 1500)" class="w-full py-3 bg-[#1a56db] hover:bg-blue-700 text-white font-bold rounded-xl shadow-sm transition-colors flex justify-center items-center gap-2 mt-4">
                    <svg x-show="!isSearching" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <svg x-show="isSearching" style="display: none;" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-text="isSearching ? 'Recherche en cours...' : 'Trouver la salle idéale'"></span>
                </button>
            </div>
        </div>

        <!-- AI Results Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 lg:col-span-2 flex flex-col">
            <div class="p-4 border-b border-gray-100 font-bold text-gray-700 flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                Salles Suggérées par l'IA
            </div>
            
            <div class="flex-1 flex flex-col items-center justify-center p-8 text-center" x-show="!hasResults && !isSearching">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-12 h-12 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a2 2 0 0 1 2 2c0 .74-.4 1.39-1 1.73V7h1a7 7 0 0 1 7 7h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-1H1a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h1a7 7 0 0 1 7-7h1V5.73c-.6-.34-1-.99-1-1.73a2 2 0 0 1 2-2zM8.5 13a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm7 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"></path></svg>
                </div>
                <h3 class="text-gray-500 font-medium">Remplissez vos critères à gauche.</h3>
                <p class="text-gray-400 text-sm mt-1">Le système vérifiera les conflits et trouvera les meilleures salles disponibles.</p>
            </div>

            <!-- Fake Results -->
            <div x-show="hasResults" style="display: none;" class="p-6 space-y-4">
                <div class="p-4 rounded-xl border border-[#1a56db] bg-blue-50/50 flex gap-4 items-start relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-[#1a56db] text-white text-[10px] font-bold px-2 py-1 rounded-bl-lg">Match parfait</div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900">Salle B203 <span class="text-sm font-normal text-gray-500">(R+2)</span></h4>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-md">30 places</span>
                            <span class="px-2 py-0.5 bg-white border border-gray-200 text-gray-600 text-xs rounded-md">Tableau blanc</span>
                            <span class="px-2 py-0.5 bg-white border border-gray-200 text-gray-600 text-xs rounded-md">Climatisation</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">Cette salle est parfaitement adaptée à votre demande et est libre durant cette plage horaire.</p>
                    </div>
                    <button class="px-4 py-2 bg-[#1a56db] hover:bg-blue-700 text-white font-bold rounded-lg text-sm shadow-sm transition-colors">Réserver</button>
                </div>
                
                <div class="p-4 rounded-xl border border-gray-200 bg-white flex gap-4 items-start">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900">Amphi 1 <span class="text-sm font-normal text-gray-500">(R+0)</span></h4>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-md">120 places</span>
                            <span class="px-2 py-0.5 bg-white border border-gray-200 text-gray-600 text-xs rounded-md">Projecteur</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">Alternative plus grande si vous avez besoin d'équipement audiovisuel.</p>
                    </div>
                    <button class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-lg text-sm shadow-sm transition-colors">Réserver</button>
                </div>
            </div>

        </div>
    </div>

    <!-- Floating AI Chatbot -->
    <div class="fixed bottom-6 right-6 z-50">
        <!-- Chat Toggle Button -->
        <button @click="chatbotOpen = !chatbotOpen" class="w-14 h-14 bg-[#254ab3] text-white rounded-full shadow-lg hover:shadow-xl hover:bg-blue-800 transition-all flex items-center justify-center">
            <svg x-show="!chatbotOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            <svg x-show="chatbotOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Chat Window -->
        <div x-show="chatbotOpen" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="absolute bottom-20 right-0 w-80 md:w-96 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden flex flex-col h-[450px]">
            <!-- Header -->
            <div class="p-4 bg-[#254ab3] text-white flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-sm">Assistant Smart Booking</h3>
                    <p class="text-xs text-blue-200">En ligne</p>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="flex-1 p-4 overflow-y-auto bg-gray-50/50 space-y-4">
                <template x-for="(msg, index) in chatMessages" :key="index">
                    <div class="flex" :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm"
                             :class="msg.sender === 'user' ? 'bg-[#254ab3] text-white rounded-br-sm' : 'bg-white border border-gray-200 text-gray-700 rounded-bl-sm'">
                            <p x-text="msg.text"></p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Input Area -->
            <div class="p-3 bg-white border-t border-gray-100 flex gap-2">
                <input type="text" x-model="newMessage" @keydown.enter="if(newMessage.trim()){ chatMessages.push({sender: 'user', text: newMessage}); newMessage=''; setTimeout(() => chatMessages.push({sender: 'bot', text: 'Je recherche les salles correspondantes...'}), 800); activeTab = 'smart'; hasResults = true; }" placeholder="Ex: Salle pour 40 avec projecteur..." class="flex-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#254ab3] outline-none text-sm">
                <button @click="if(newMessage.trim()){ chatMessages.push({sender: 'user', text: newMessage}); newMessage=''; setTimeout(() => chatMessages.push({sender: 'bot', text: 'Je recherche les salles correspondantes...'}), 800); activeTab = 'smart'; hasResults = true; }" class="w-10 h-10 bg-[#254ab3] hover:bg-blue-800 text-white rounded-xl flex items-center justify-center shadow-sm transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
