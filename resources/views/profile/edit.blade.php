@extends('layouts.etudiant')

@section('title', 'Profil - Étudiant')
@section('page-title', 'Mon profil')

@section('content')
<div class="space-y-6 max-w-4xl" x-data="{ activeTab: 'informations' }">

    <!-- Profile Header Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-6 relative">
        <div class="relative">
            <div class="w-24 h-24 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-3xl font-bold shadow-md overflow-hidden">
                MD
            </div>
            <label class="absolute -bottom-2 -right-2 bg-blue-700 text-white p-1.5 rounded-full shadow-lg border-2 border-white hover:bg-blue-800 transition-colors cursor-pointer group" title="Uploader une photo">
                <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <input type="file" class="hidden" accept="image/*" name="profile_photo">
            </label>
        </div>
        
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-1">Marie Dupont</h2>
            <p class="text-sm text-gray-500 mb-3">marie.dupont@etudiant.upf.pf</p>
            
            <div class="flex flex-wrap items-center gap-3">
                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold font-mono">ETU-2024-0143</span>
                <span class="px-3 py-1 bg-blue-600 text-white rounded-full text-xs font-bold shadow-sm">Étudiant</span>
                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">Informatique – L2</span>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex gap-2 border-b border-gray-200 pb-2 overflow-x-auto">
        <button @click="activeTab = 'informations'" :class="activeTab === 'informations' ? 'bg-white text-gray-900 shadow-sm border border-gray-100' : 'text-gray-500 hover:bg-white/60 border border-transparent'" class="px-5 py-2.5 font-bold rounded-xl text-sm transition-colors whitespace-nowrap outline-none">Informations</button>
        <button @click="activeTab = 'securite'" :class="activeTab === 'securite' ? 'bg-white text-gray-900 shadow-sm border border-gray-100' : 'text-gray-500 hover:bg-white/60 border border-transparent'" class="px-5 py-2.5 font-bold rounded-xl text-sm transition-colors whitespace-nowrap outline-none">Sécurité</button>
        <button @click="activeTab = 'notifications'" :class="activeTab === 'notifications' ? 'bg-white text-gray-900 shadow-sm border border-gray-100' : 'text-gray-500 hover:bg-white/60 border border-transparent'" class="px-5 py-2.5 font-bold rounded-xl text-sm transition-colors whitespace-nowrap outline-none">Notifications</button>
        <button @click="activeTab = 'preferences'" :class="activeTab === 'preferences' ? 'bg-white text-gray-900 shadow-sm border border-gray-100' : 'text-gray-500 hover:bg-white/60 border border-transparent'" class="px-5 py-2.5 font-bold rounded-xl text-sm transition-colors whitespace-nowrap outline-none">Préférences</button>
    </div>

    <!-- TAB: Informations -->
    <div x-show="activeTab === 'informations'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-900 mb-8">Informations personnelles</h3>
        
        <form class="space-y-6">
            <!-- Row 1 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nom complet</label>
                    <input type="text" value="Marie Dupont" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                    <input type="email" value="marie.dupont@etudiant.upf.pf" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
            </div>
            
            <!-- Row 2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" value="+689 87 12 34 56" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Date de naissance</label>
                    <div class="relative">
                        <input type="date" value="2003-04-15" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-gray-700">
                    </div>
                </div>
            </div>
            
            <!-- Row 3 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Adresse</label>
                    <input type="text" value="Papeete, Tahiti" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Département</label>
                    <input type="text" value="Informatique – L2" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-not-allowed" disabled>
                </div>
            </div>
            
            <!-- Buttons -->
            <div class="pt-6 flex gap-3">
                <button type="button" class="flex items-center gap-2 px-6 py-3 bg-[#254ab3] hover:bg-blue-800 text-white font-bold rounded-xl shadow-sm transition-colors text-sm">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    <!-- TAB: Sécurité -->
    <div x-show="activeTab === 'securite'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" style="display: none;">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Changer le mot de passe</h3>
        <p class="text-gray-500 text-sm mb-8">Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.</p>
        
        <form class="space-y-6 max-w-xl">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Mot de passe actuel</label>
                <input type="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="••••••••">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nouveau mot de passe</label>
                <input type="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="••••••••">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Confirmer le nouveau mot de passe</label>
                <input type="password" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all" placeholder="••••••••">
            </div>
            
            <div class="pt-4">
                <button type="button" class="flex items-center gap-2 px-6 py-3 bg-[#254ab3] hover:bg-blue-800 text-white font-bold rounded-xl shadow-sm transition-colors text-sm">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

    <!-- TAB: Notifications -->
    <div x-show="activeTab === 'notifications'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" style="display: none;">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Préférences de notifications</h3>
        <p class="text-gray-500 text-sm mb-8">Choisissez les alertes que vous souhaitez recevoir par email ou sur le tableau de bord.</p>
        
        <form class="space-y-4">
            <!-- Toggle Item -->
            <label class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors" x-data="{ checked: true }">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Nouvelles notes</h4>
                    <p class="text-xs text-gray-500 mt-1">Soyez alerté dès qu'un professeur publie une nouvelle note</p>
                </div>
                <div class="relative inline-block w-12 mr-2 align-middle select-none">
                    <input type="checkbox" x-model="checked" class="hidden"/>
                    <div class="block w-12 h-6 rounded-full transition-colors duration-300" :class="checked ? 'bg-blue-500' : 'bg-gray-300'"></div>
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300" :class="checked ? 'translate-x-6' : ''"></div>
                </div>
            </label>

            <!-- Toggle Item -->
            <label class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors" x-data="{ checked: true }">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Absences</h4>
                    <p class="text-xs text-gray-500 mt-1">Recevez une notification lorsqu'une absence est enregistrée</p>
                </div>
                <div class="relative inline-block w-12 mr-2 align-middle select-none">
                    <input type="checkbox" x-model="checked" class="hidden"/>
                    <div class="block w-12 h-6 rounded-full transition-colors duration-300" :class="checked ? 'bg-blue-500' : 'bg-gray-300'"></div>
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300" :class="checked ? 'translate-x-6' : ''"></div>
                </div>
            </label>

            <!-- Toggle Item -->
            <label class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors" x-data="{ checked: true }">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Demandes Administratives</h4>
                    <p class="text-xs text-gray-500 mt-1">Mises à jour sur l'état de vos demandes (certificats, relevés...)</p>
                </div>
                <div class="relative inline-block w-12 mr-2 align-middle select-none">
                    <input type="checkbox" x-model="checked" class="hidden"/>
                    <div class="block w-12 h-6 rounded-full transition-colors duration-300" :class="checked ? 'bg-blue-500' : 'bg-gray-300'"></div>
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300" :class="checked ? 'translate-x-6' : ''"></div>
                </div>
            </label>

            <!-- Toggle Item -->
            <label class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors" x-data="{ checked: false }">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Réservations de salle</h4>
                    <p class="text-xs text-gray-500 mt-1">Confirmation et rappels pour vos réservations</p>
                </div>
                <div class="relative inline-block w-12 mr-2 align-middle select-none">
                    <input type="checkbox" x-model="checked" class="hidden"/>
                    <div class="block w-12 h-6 rounded-full transition-colors duration-300" :class="checked ? 'bg-blue-500' : 'bg-gray-300'"></div>
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300" :class="checked ? 'translate-x-6' : ''"></div>
                </div>
            </label>

            <!-- Toggle Item -->
            <label class="flex items-center justify-between p-4 border border-gray-100 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors" x-data="{ checked: true }">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Annonces de cours & Examens</h4>
                    <p class="text-xs text-gray-500 mt-1">Savoir quand et où ont lieu vos évaluations et cours modifiés</p>
                </div>
                <div class="relative inline-block w-12 mr-2 align-middle select-none">
                    <input type="checkbox" x-model="checked" class="hidden"/>
                    <div class="block w-12 h-6 rounded-full transition-colors duration-300" :class="checked ? 'bg-blue-500' : 'bg-gray-300'"></div>
                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300" :class="checked ? 'translate-x-6' : ''"></div>
                </div>
            </label>
            
            <div class="pt-4">
                <button type="button" class="flex items-center gap-2 px-6 py-3 bg-[#254ab3] hover:bg-blue-800 text-white font-bold rounded-xl shadow-sm transition-colors text-sm">
                    Enregistrer les préférences
                </button>
            </div>
        </form>
    </div>

    <!-- TAB: Préférences -->
    <div x-show="activeTab === 'preferences'" x-transition.opacity class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" style="display: none;">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Paramètres régionaux & Affichage</h3>
        <p class="text-gray-500 text-sm mb-8">Personnalisez la langue et le format de date de l'application.</p>
        
        <form class="space-y-6 max-w-xl">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Langue de l'interface</label>
                <div class="relative">
                    <select class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all appearance-none font-medium text-gray-700 cursor-pointer">
                        <option value="fr">Français</option>
                        <option value="en">Anglais (English)</option>
                        <option value="ar">Arabe (العربية)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Format de la date</label>
                <div class="relative">
                    <select class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all appearance-none font-medium text-gray-700 cursor-pointer">
                        <option value="d/m/Y">JJ/MM/AAAA (ex: 15/04/2024)</option>
                        <option value="Y-m-d">AAAA-MM-JJ (ex: 2024-04-15)</option>
                        <option value="F j, Y">Mois Jour, Année (ex: Avril 15, 2024)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>
            
            <div class="pt-4">
                <button type="button" class="flex items-center gap-2 px-6 py-3 bg-[#254ab3] hover:bg-blue-800 text-white font-bold rounded-xl shadow-sm transition-colors text-sm">
                    Enregistrer les paramètres
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
