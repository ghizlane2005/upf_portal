@extends('layouts.premium')

@section('title', 'Réservation de salles - Admin')
@section('page-title', 'Réservation de salles')

@section('content')
<div x-data="{ 
    mainTab: 'calendrier',
    selectedRoom: 'C105', 
    showModal: false,
    rooms: [
        { id: 'B203', name: 'Salle B203', places: 30, level: 'R+2', features: 'Tableau' },
        { id: 'Labo', name: 'Labo Informatique', places: 25, level: 'R+0', features: 'PC, Tableau' },
        { id: 'Amphi1', name: 'Amphi 1', places: 120, level: 'R+0', features: 'Projecteur, Micro' },
        { id: 'C105', name: 'Salle C105', places: 40, level: 'R+1', features: 'Tableau · TV' },
        { id: 'D201', name: 'Salle D201', places: 35, level: 'R+2', features: 'Tableau' }
    ]
}">

    <!-- Header Actions & Main Tabs -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <!-- Main Tabs Navigation -->
        <div class="inline-flex bg-gray-100/80 p-1.5 rounded-2xl">
            <button @click="mainTab = 'calendrier'" :class="mainTab === 'calendrier' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all outline-none">
                Calendrier
            </button>
            <button @click="mainTab = 'mes_reservations'" :class="mainTab === 'mes_reservations' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all outline-none">
                Mes réservations
            </button>
        </div>

        <!-- Réserver Button -->
        <button @click="showModal = true" class="px-6 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl hover:bg-blue-800 transition-colors shadow-sm text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Réserver une salle
        </button>
    </div>

    <!-- MAIN TAB: CALENDRIER -->
    <div x-show="mainTab === 'calendrier'" x-transition.opacity>
        <!-- Rooms List -->
        <div class="space-y-3 mb-8">
            <template x-for="room in rooms" :key="room.id">
                <div @click="selectedRoom = room.id" 
                     class="p-4 rounded-xl cursor-pointer transition-all border flex items-center gap-4"
                     :class="selectedRoom === room.id ? 'bg-[#f0f4ff] border-[#254ab3] shadow-sm' : 'bg-white border-gray-100 hover:border-blue-200 hover:shadow-sm'">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors"
                         :class="selectedRoom === room.id ? 'bg-[#254ab3] text-white' : 'bg-gray-100 text-gray-400'">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base" x-text="room.name"></h3>
                        <p class="text-xs text-gray-500 font-medium mt-0.5"><span x-text="room.places"></span> places · <span x-text="room.level"></span></p>
                    </div>
                </div>
            </template>
        </div>

        <!-- Calendar View for Salle C105 -->
        <div x-show="selectedRoom === 'C105'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Calendar Header -->
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Salle C105</h2>
                    <p class="text-sm text-gray-500 mt-1 font-medium">40 places · Tableau · TV</p>
                </div>
                <div class="flex items-center gap-4">
                    <button class="p-2 text-gray-400 hover:bg-gray-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <span class="font-bold text-gray-900">Juin 2026</span>
                    <button class="p-2 text-gray-400 hover:bg-gray-50 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Calendar Grid -->
            <div class="overflow-x-auto relative min-h-[400px]">
                <table class="w-full text-center border-collapse min-w-[700px] table-fixed">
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
                    <tbody class="text-sm text-gray-500">
                        <!-- We will define grid rows and absolute positioned blocks for clarity -->
                        <!-- Row 08:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">08:00</td>
                            <td class="border-r border-gray-100 p-2 relative">
                                <!-- Reservation Lun 08:00-10:00 (Pending) -->
                                <div class="absolute top-1 left-1 right-1 h-[120px] bg-amber-50 border-l-4 border-amber-400 rounded-lg p-2 text-left z-10 shadow-sm overflow-hidden opacity-90 cursor-pointer hover:opacity-100 transition-opacity">
                                    <div class="font-bold text-amber-800 text-xs truncate">Réunion Admin</div>
                                    <div class="text-[10px] text-amber-700 font-medium mt-1">08:00 - 10:00</div>
                                    <div class="text-[10px] bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded inline-block mt-2 font-bold">En attente</div>
                                </div>
                            </td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative">
                                <!-- Reservation Jeu 08:00-09:00 -->
                                <div class="absolute top-1 left-1 right-1 h-[56px] bg-blue-50 border-l-4 border-blue-500 rounded-lg p-2 text-left z-10 shadow-sm overflow-hidden cursor-pointer">
                                    <div class="font-bold text-blue-800 text-xs truncate">Soutenance</div>
                                </div>
                            </td>
                            <td class="p-2 relative">
                                <!-- Reservation Ven 08:00-10:00 -->
                                <div class="absolute top-1 left-1 right-1 h-[120px] bg-cyan-50 border-l-4 border-cyan-500 rounded-lg p-2 text-left z-10 shadow-sm overflow-hidden cursor-pointer">
                                    <div class="font-bold text-cyan-800 text-xs truncate">Économie CM</div>
                                    <div class="text-[10px] text-cyan-700 font-medium mt-1">Mme. Torres</div>
                                    <div class="text-[10px] text-cyan-600 mt-1">08:00 - 10:00</div>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 09:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">09:00</td>
                            <td class="border-r border-gray-100 p-2"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="p-2"></td>
                        </tr>
                        <!-- Row 10:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">10:00</td>
                            <td class="border-r border-gray-100 p-2"></td>
                            <td class="border-r border-gray-100 p-2 relative">
                                <!-- Reservation Mar 10:00-12:00 -->
                                <div class="absolute top-1 left-1 right-1 h-[120px] bg-emerald-50 border-l-4 border-emerald-500 rounded-lg p-2 text-left z-10 shadow-sm overflow-hidden cursor-pointer">
                                    <div class="font-bold text-emerald-800 text-xs truncate">TD Mathématiques</div>
                                    <div class="text-[10px] text-emerald-700 font-medium mt-1">M. Dubois</div>
                                    <div class="text-[10px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded inline-block mt-2 font-bold">Confirmé</div>
                                </div>
                            </td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="p-2 relative"></td>
                        </tr>
                        <!-- Row 11:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">11:00</td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="p-2 relative"></td>
                        </tr>
                        <!-- Row 12:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">12:00</td>
                            <td class="border-r border-gray-100 p-2 bg-gray-50/50"></td>
                            <td class="border-r border-gray-100 p-2 bg-gray-50/50"></td>
                            <td class="border-r border-gray-100 p-2 bg-gray-50/50"></td>
                            <td class="border-r border-gray-100 p-2 bg-gray-50/50"></td>
                            <td class="p-2 bg-gray-50/50"></td>
                        </tr>
                        <!-- Row 13:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">13:00</td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="p-2 relative">
                                <!-- Reservation Ven 13:00-15:00 -->
                                <div class="absolute top-1 left-1 right-1 h-[120px] bg-purple-50 border-l-4 border-purple-500 rounded-lg p-2 text-left z-10 shadow-sm overflow-hidden cursor-pointer">
                                    <div class="font-bold text-purple-800 text-xs truncate">Atelier UX</div>
                                    <div class="text-[10px] text-purple-700 font-medium mt-1">L3 Informatique</div>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 14:00 -->
                        <tr class="border-b border-gray-100 h-16">
                            <td class="border-r border-gray-100 p-4 text-xs font-medium bg-gray-50/20">14:00</td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="border-r border-gray-100 p-2 relative"></td>
                            <td class="p-2 relative"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Empty State for other rooms -->
        <div x-show="selectedRoom !== 'C105'" style="display:none;" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center mt-6">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <h3 class="text-gray-900 font-bold text-lg mb-1">Aucune réservation pour cette semaine</h3>
            <p class="text-sm text-gray-500">Sélectionnez une date ou utilisez le bouton "Réserver une salle" pour ajouter une réservation.</p>
        </div>
    </div>

    <!-- MAIN TAB: MES RÉSERVATIONS -->
    <div x-show="mainTab === 'mes_reservations'" x-transition.opacity style="display: none;">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Mes réservations</h2>
            </div>
            
            <div class="divide-y divide-gray-100">
                <!-- Reservation 1 -->
                <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 text-base">Algo TD supplémentaire</div>
                            <div class="text-sm text-gray-500 font-medium mt-1">Salle A101 · 2026-06-08 · 10:00 - 12:00</div>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-sm">
                        Approuvée
                    </span>
                </div>

                <!-- Reservation 2 -->
                <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 text-base">TP Structures de données</div>
                            <div class="text-sm text-gray-500 font-medium mt-1">Labo Informatique · 2026-06-15 · 14:00 - 16:00</div>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 font-bold text-sm">
                        En attente
                    </span>
                </div>
            </div>
        </div>
    </div>


    <!-- Reservation Modal -->
    <div x-show="showModal" style="display:none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="showModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showModal" x-transition class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-100">
                <form @submit.prevent="alert('Réservation soumise !'); showModal = false;">
                    <div class="bg-white px-6 pt-6 pb-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-6" id="modal-title">Réserver une salle</h3>
                        
                        <div class="space-y-4">
                            <!-- Salle -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Salle</label>
                                <select class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all">
                                    <option>Salle A101 (35 places)</option>
                                    <option>Salle C105 (40 places)</option>
                                    <option>Amphi 1 (120 places)</option>
                                </select>
                            </div>

                            <!-- Date -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Date</label>
                                <input type="date" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all" required>
                            </div>

                            <!-- Début / Fin -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Début</label>
                                    <input type="time" value="08:00" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Fin</label>
                                    <input type="time" value="10:00" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all" required>
                                </div>
                            </div>

                            <!-- Motif -->
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Motif / Cours</label>
                                <input type="text" placeholder="ex: TD Algorithmique L2" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#254ab3] outline-none transition-all" required>
                            </div>

                            <!-- Info text -->
                            <div class="mt-4 p-4 bg-blue-50 rounded-xl border border-blue-100 flex gap-3">
                                <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-sm text-blue-800 font-medium">La disponibilité sera vérifiée. Vous recevrez une confirmation par email.</p>
                            </div>

                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex items-center justify-end gap-3 border-t border-gray-100">
                        <button type="button" @click="showModal = false" class="px-5 py-2.5 text-gray-600 font-bold hover:bg-gray-200 rounded-xl transition-colors text-sm">
                            Annuler
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl shadow-sm hover:bg-blue-800 transition-colors text-sm">
                            Soumettre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
