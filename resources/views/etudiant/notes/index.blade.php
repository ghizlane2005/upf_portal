@extends('layouts.etudiant')

@section('title', 'Notes - Étudiant')
@section('page-title', 'Notes')

@section('content')
<div class="space-y-6">

    <!-- Grades Table Container -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold">Module</th>
                    <th class="px-6 py-4 font-bold text-center">CC1</th>
                    <th class="px-6 py-4 font-bold text-center">CC2</th>
                    <th class="px-6 py-4 font-bold text-center">Examen</th>
                    <th class="px-6 py-4 font-bold text-center">Finale</th>
                    <th class="px-6 py-4 font-bold text-center">Coeff.</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <!-- Row 1 -->
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">Mathématiques Avancées</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">INF-201</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">14.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">15.5</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">16.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">15.5</span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500 font-medium">3</td>
                </tr>
                
                <!-- Row 2 -->
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">Algorithmique & Structures</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">INF-202</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">17.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">16.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">15.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">15.6</span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500 font-medium">4</td>
                </tr>
                
                <!-- Row 3 -->
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">Physique Quantique</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">PHY-201</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-amber-50 text-amber-600 font-bold text-sm">11.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">12.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">13.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">12.4</span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500 font-medium">2</td>
                </tr>
                
                <!-- Row 4 -->
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">Anglais Technique</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">LNG-201</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">15.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">14.5</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">14.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">14.3</span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500 font-medium">2</td>
                </tr>
                
                <!-- Row 5 -->
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">Économie & Gestion</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">ECO-201</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">13.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">14.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">12.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">12.6</span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500 font-medium">2</td>
                </tr>
                
                <!-- Row 6 -->
                <tr class="hover:bg-gray-50/50 transition-colors border-b border-gray-100">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">Base de données</div>
                        <div class="text-xs text-gray-400 font-mono mt-0.5">INF-203</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">18.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">17.5</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">16.0</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-green-50 text-green-600 font-bold text-sm">16.7</span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500 font-medium">3</td>
                </tr>

                <!-- Average Row -->
                <tr class="bg-gray-50/80">
                    <td colspan="4" class="px-6 py-4 font-bold text-gray-900 text-right">
                        Moyenne générale pondérée
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-100 text-blue-700 font-bold text-sm">14.9</span>
                    </td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        
        <!-- Formula -->
        <div class="px-6 py-4 bg-white border-t border-gray-100 text-xs text-gray-500">
            Formule : Finale = ((CC1 + CC2) / 2) × 0,4 + Examen × 0,6
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Radar Chart -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <h3 class="text-xl font-bold text-gray-900 mb-1">Profil de compétences</h3>
            <p class="text-sm text-gray-500 mb-8">Marie Dupont</p>
            
            <div class="flex-1 flex items-center justify-center relative min-h-[250px]">
                <!-- SVG Radar Chart Mockup -->
                <svg width="240" height="240" viewBox="0 0 240 240" class="overflow-visible">
                    <!-- Base Grid -->
                    <g stroke="#e5e7eb" stroke-width="1" fill="none">
                        <polygon points="120,20 206.6,70 206.6,170 120,220 33.4,170 33.4,70" />
                        <polygon points="120,45 185,82.5 185,157.5 120,195 55,157.5 55,82.5" />
                        <polygon points="120,70 163.3,95 163.3,145 120,170 76.7,145 76.7,95" />
                        <polygon points="120,95 141.6,107.5 141.6,132.5 120,145 98.4,132.5 98.4,107.5" />
                        
                        <!-- Axes -->
                        <line x1="120" y1="120" x2="120" y2="20" />
                        <line x1="120" y1="120" x2="206.6" y2="70" />
                        <line x1="120" y1="120" x2="206.6" y2="170" />
                        <line x1="120" y1="120" x2="120" y2="220" />
                        <line x1="120" y1="120" x2="33.4" y2="170" />
                        <line x1="120" y1="120" x2="33.4" y2="70" />
                    </g>
                    
                    <!-- Data Polygon -->
                    <polygon points="120,40 185,60 170,160 120,200 60,150 50,60" fill="rgba(59, 130, 246, 0.2)" stroke="#3b82f6" stroke-width="2" />
                    
                    <!-- Labels -->
                    <text x="120" y="10" font-family="Inter" font-size="10" fill="#6b7280" text-anchor="middle">Mathématiques</text>
                    <text x="215" y="70" font-family="Inter" font-size="10" fill="#6b7280" text-anchor="start" alignment-baseline="middle">Algorithmique</text>
                    <text x="215" y="170" font-family="Inter" font-size="10" fill="#6b7280" text-anchor="start" alignment-baseline="middle">Physique</text>
                    <text x="120" y="235" font-family="Inter" font-size="10" fill="#6b7280" text-anchor="middle">Anglais</text>
                    <text x="25" y="170" font-family="Inter" font-size="10" fill="#6b7280" text-anchor="end" alignment-baseline="middle">Économie</text>
                    <text x="25" y="70" font-family="Inter" font-size="10" fill="#6b7280" text-anchor="end" alignment-baseline="middle">Base</text>
                </svg>
            </div>
        </div>

        <!-- Average Stats -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <div class="flex items-center gap-4 mb-8">
                <div class="bg-blue-50 text-blue-600 rounded-full w-12 h-12 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 leading-tight">14.9<span class="text-xl text-gray-400 font-medium">/20</span></h2>
                    <p class="text-sm text-gray-500 font-medium mt-0.5">Moyenne générale</p>
                </div>
            </div>
            
            <div class="space-y-4 mb-8 flex-1">
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">Mention</span>
                    <span class="text-sm font-bold text-gray-900">Bien</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">Rang estimé</span>
                    <span class="text-sm font-bold text-gray-900">4e <span class="text-gray-400 font-normal">/ 28</span></span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-sm text-gray-500">Crédits ECTS</span>
                    <span class="text-sm font-bold text-gray-900">60 <span class="text-gray-400 font-normal">/ 60</span></span>
                </div>
            </div>
            
            <button onclick="alert('Préparation du téléchargement du relevé de notes au format PDF...')" class="w-full flex justify-center py-3 px-4 border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-all items-center">
                <svg class="mr-2 h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Télécharger relevé PDF
            </button>
        </div>
    </div>

</div>
@endsection
