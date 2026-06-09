@extends('layouts.etudiant')

@section('title', 'Tableau de bord - Étudiant')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner -->
    <div class="bg-[#254ab3] rounded-2xl p-8 text-white relative overflow-hidden shadow-sm">
        <div class="absolute right-0 top-0 w-1/2 h-full opacity-10 pointer-events-none bg-gradient-to-l from-white to-transparent"></div>
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10">
            <p class="text-blue-100 text-sm mb-1">Bonjour,</p>
            <h2 class="text-3xl font-bold mb-2">Marie Dupont <span class="text-2xl">👋</span></h2>
            <p class="text-blue-200 text-sm mb-6">Licence 2 Informatique • Semestre 4</p>
            
            <div class="flex gap-3">
                <a href="{{ route('etudiant.emploi-du-temps.index') }}" class="bg-white/20 hover:bg-white/30 transition-colors backdrop-blur-sm text-white px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Emploi du temps
                </a>
                <a href="{{ route('etudiant.notes.index') }}" class="bg-white/10 hover:bg-white/20 transition-colors backdrop-blur-sm text-white px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 border border-white/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Mes notes
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Average -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-start gap-4">
            <div class="bg-blue-500 rounded-xl p-3 text-white shadow-sm mt-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900">14.1/20</h3>
                <p class="text-sm text-gray-500 font-medium">Moyenne générale</p>
                <p class="text-xs text-gray-400 mt-0.5">Semestre 4</p>
            </div>
        </div>
        
        <!-- Modules -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-start gap-4">
            <div class="bg-emerald-500 rounded-xl p-3 text-white shadow-sm mt-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900">6</h3>
                <p class="text-sm text-gray-500 font-medium">Modules inscrits</p>
                <p class="text-xs text-gray-400 mt-0.5">4 cours aujourd'hui</p>
            </div>
        </div>
        
        <!-- Absences -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-start gap-4">
            <div class="bg-amber-500 rounded-xl p-3 text-white shadow-sm mt-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900">3</h3>
                <p class="text-sm text-gray-500 font-medium">Absences</p>
                <p class="text-xs text-gray-400 mt-0.5">2 justifiées</p>
            </div>
        </div>
        
        <!-- Next Class -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-start gap-4">
            <div class="bg-purple-500 rounded-xl p-3 text-white shadow-sm mt-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900">08:00</h3>
                <p class="text-sm text-gray-500 font-medium">Prochain cours</p>
                <p class="text-xs text-gray-400 mt-0.5">Maths Avancées</p>
            </div>
        </div>
    </div>

    <!-- Middle Section: Schedule & Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Today's Classes -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-lg text-gray-900">Aujourd'hui</h3>
                <a href="{{ route('etudiant.emploi-du-temps.index') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 font-medium">
                    Voir tout <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            
            <div class="space-y-4">
                <!-- Class Item -->
                <div class="flex gap-4 group">
                    <div class="text-sm font-medium text-gray-500 w-12 pt-1 font-mono">08:00</div>
                    <div class="flex-1 bg-blue-50/50 hover:bg-blue-50 transition-colors p-4 rounded-xl border border-blue-100/50 border-l-4 border-l-blue-400">
                        <h4 class="font-bold text-gray-900 mb-0.5 group-hover:text-blue-700 transition-colors">Mathématiques Avancées</h4>
                        <p class="text-xs text-gray-500">A101 • Dr. Martin</p>
                    </div>
                </div>
                
                <!-- Class Item -->
                <div class="flex gap-4 group">
                    <div class="text-sm font-medium text-gray-500 w-12 pt-1 font-mono">10:00</div>
                    <div class="flex-1 bg-blue-50/50 hover:bg-blue-50 transition-colors p-4 rounded-xl border border-blue-100/50 border-l-4 border-l-blue-400">
                        <h4 class="font-bold text-gray-900 mb-0.5 group-hover:text-blue-700 transition-colors">Informatique – Algo</h4>
                        <p class="text-xs text-gray-500">B203 • Mme. Chen</p>
                    </div>
                </div>
                
                <!-- Class Item -->
                <div class="flex gap-4 group">
                    <div class="text-sm font-medium text-gray-500 w-12 pt-1 font-mono">14:00</div>
                    <div class="flex-1 bg-blue-50/50 hover:bg-blue-50 transition-colors p-4 rounded-xl border border-blue-100/50 border-l-4 border-l-blue-400">
                        <h4 class="font-bold text-gray-900 mb-0.5 group-hover:text-blue-700 transition-colors">Physique Quantique</h4>
                        <p class="text-xs text-gray-500">Amphi 1 • M. Leblanc</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Grades Chart Mockup -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-lg text-gray-900">Notes par matière</h3>
                <a href="{{ route('etudiant.notes.index') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 font-medium">
                    Détail <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            
            <!-- CSS Chart -->
            <div class="h-48 flex items-end justify-between relative mt-8 pb-6 border-b border-gray-100 px-2">
                <!-- Y-Axis labels -->
                <div class="absolute left-0 top-0 h-full flex flex-col justify-between text-xs text-gray-400 pb-6 w-6">
                    <span>20</span>
                    <span>15</span>
                    <span>10</span>
                    <span>5</span>
                    <span>0</span>
                </div>
                <!-- Grid Lines -->
                <div class="absolute left-8 right-0 top-0 h-[calc(100%-24px)] flex flex-col justify-between pointer-events-none z-0">
                    <div class="border-b border-dashed border-gray-200 w-full"></div>
                    <div class="border-b border-dashed border-gray-200 w-full"></div>
                    <div class="border-b border-dashed border-gray-200 w-full"></div>
                    <div class="border-b border-dashed border-gray-200 w-full"></div>
                    <div class="border-b border-dashed border-gray-200 w-full hidden"></div>
                </div>

                <!-- Chart Bars (Spacing to make room for Y-axis) -->
                <div class="w-6"></div>
                
                <!-- Group 1 -->
                <div class="flex flex-col items-center gap-2 relative z-10 group">
                    <div class="flex items-end gap-1 h-[140px]">
                        <div class="w-2.5 bg-blue-500 rounded-t-sm h-[70%]" title="Devoir 1: 14/20"></div>
                        <div class="w-2.5 bg-emerald-500 rounded-t-sm h-[75%]" title="Devoir 2: 15/20"></div>
                        <div class="w-2.5 bg-purple-500 rounded-t-sm h-[80%]" title="Examen: 16/20"></div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Maths</span>
                </div>
                
                <!-- Group 2 -->
                <div class="flex flex-col items-center gap-2 relative z-10 group">
                    <div class="flex items-end gap-1 h-[140px]">
                        <div class="w-2.5 bg-blue-500 rounded-t-sm h-[85%]" title="Devoir 1: 17/20"></div>
                        <div class="w-2.5 bg-emerald-500 rounded-t-sm h-[80%]" title="Devoir 2: 16/20"></div>
                        <div class="w-2.5 bg-purple-500 rounded-t-sm h-[75%]" title="Examen: 15/20"></div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Info</span>
                </div>

                <!-- Group 3 -->
                <div class="flex flex-col items-center gap-2 relative z-10 group">
                    <div class="flex items-end gap-1 h-[140px]">
                        <div class="w-2.5 bg-blue-500 rounded-t-sm h-[55%]" title="Devoir 1: 11/20"></div>
                        <div class="w-2.5 bg-emerald-500 rounded-t-sm h-[60%]" title="Devoir 2: 12/20"></div>
                        <div class="w-2.5 bg-purple-500 rounded-t-sm h-[65%]" title="Examen: 13/20"></div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Physique</span>
                </div>

                <!-- Group 4 -->
                <div class="flex flex-col items-center gap-2 relative z-10 group">
                    <div class="flex items-end gap-1 h-[140px]">
                        <div class="w-2.5 bg-blue-500 rounded-t-sm h-[75%]" title="Devoir 1: 15/20"></div>
                        <div class="w-2.5 bg-emerald-500 rounded-t-sm h-[72%]" title="Devoir 2: 14.5/20"></div>
                        <div class="w-2.5 bg-purple-500 rounded-t-sm h-[70%]" title="Examen: 14/20"></div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Anglais</span>
                </div>

                <!-- Group 5 -->
                <div class="flex flex-col items-center gap-2 relative z-10 group">
                    <div class="flex items-end gap-1 h-[140px]">
                        <div class="w-2.5 bg-blue-500 rounded-t-sm h-[65%]" title="Devoir 1: 13/20"></div>
                        <div class="w-2.5 bg-emerald-500 rounded-t-sm h-[70%]" title="Devoir 2: 14/20"></div>
                        <div class="w-2.5 bg-purple-500 rounded-t-sm h-[60%]" title="Examen: 12/20"></div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Éco</span>
                </div>
                
                <div class="w-2"></div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Announcements & Actions -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-gray-900">Annonces récentes</h3>
            <a href="{{ route('etudiant.classroom.index') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1 font-medium">
                Tout voir <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        
        <div class="space-y-5">
            <!-- Announcement 1 -->
            <div class="flex gap-4 items-start">
                <div class="bg-red-50 text-red-500 rounded-full p-2 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-baseline mb-1">
                        <h4 class="font-bold text-gray-900">Examen final de Mathématiques</h4>
                        <span class="text-xs text-gray-400 font-medium">Il y a 2h</span>
                    </div>
                    <p class="text-sm text-gray-500">L'examen se déroulera le 20 juin en salle B201.</p>
                </div>
            </div>

            <!-- Announcement 2 -->
            <div class="flex gap-4 items-start">
                <div class="bg-blue-50 text-blue-500 rounded-full p-2 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-baseline mb-1">
                        <h4 class="font-bold text-gray-900">Dépôt de justificatif d'absence</h4>
                        <span class="text-xs text-gray-400 font-medium">Il y a 1j</span>
                    </div>
                    <p class="text-sm text-gray-500">Rappel : les justificatifs doivent être soumis sous 48h.</p>
                </div>
            </div>

            <!-- Announcement 3 -->
            <div class="flex gap-4 items-start">
                <div class="bg-blue-50 text-blue-500 rounded-full p-2 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-baseline mb-1">
                        <h4 class="font-bold text-gray-900">Fermeture bibliothèque</h4>
                        <span class="text-xs text-gray-400 font-medium">Il y a 2j</span>
                    </div>
                    <p class="text-sm text-gray-500">La bibliothèque sera fermée le vendredi 7 juin.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pb-8">
        <a href="{{ route('etudiant.absences.index') }}" class="bg-white hover:bg-gray-50 transition-colors border border-gray-100 shadow-sm rounded-2xl p-5 flex flex-col items-center justify-center text-center group">
            <svg class="w-6 h-6 text-amber-500 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="text-sm font-bold text-amber-600">Justifier absence</span>
        </a>
        
        <a href="{{ route('etudiant.notes.index') }}" class="bg-white hover:bg-gray-50 transition-colors border border-gray-100 shadow-sm rounded-2xl p-5 flex flex-col items-center justify-center text-center group">
            <svg class="w-6 h-6 text-blue-500 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            <span class="text-sm font-bold text-blue-600">Voir mes notes</span>
        </a>
        
        <a href="{{ route('etudiant.demandes.index') }}" class="bg-white hover:bg-gray-50 transition-colors border border-gray-100 shadow-sm rounded-2xl p-5 flex flex-col items-center justify-center text-center group">
            <svg class="w-6 h-6 text-emerald-500 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            <span class="text-sm font-bold text-emerald-600">Télécharger docs</span>
        </a>
        
        <a href="{{ route('etudiant.demandes.index') }}" class="bg-white hover:bg-gray-50 transition-colors border border-gray-100 shadow-sm rounded-2xl p-5 flex flex-col items-center justify-center text-center group">
            <svg class="w-6 h-6 text-purple-500 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span class="text-sm font-bold text-purple-600">Faire une demande</span>
        </a>
    </div>

</div>
@endsection
