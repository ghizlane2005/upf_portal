@extends('layouts.etudiant')

@section('title', 'Historique - Étudiant')
@section('page-title', 'Historique académique')

@section('content')
<div class="space-y-8">

    @forelse($historique as $annee => $sessions)
        <div class="space-y-6">
            <!-- Year Header -->
            <div class="flex items-center gap-3">
                <div class="h-8 w-1 bg-blue-600 rounded-full"></div>
                <h2 class="text-2xl font-bold text-gray-900">Année universitaire {{ $annee }}</h2>
            </div>
            
            @foreach($sessions as $session => $notes)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">{{ $session }}</h3>
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">
                            {{ count($notes) }} Module(s)
                        </span>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-max">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-bold text-gray-400 uppercase tracking-wider bg-gray-50/50">
                                    <th class="px-6 py-4 font-bold">Module</th>
                                    <th class="px-6 py-4 font-bold text-center">CC1</th>
                                    <th class="px-6 py-4 font-bold text-center">CC2</th>
                                    <th class="px-6 py-4 font-bold text-center">Examen</th>
                                    <th class="px-6 py-4 font-bold text-center">Finale</th>
                                    <th class="px-6 py-4 font-bold text-center">Coeff.</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($notes as $note)
                                    @php
                                        $finalGrade = calculate_final_grade($note->cc1, $note->cc2, $note->examen);
                                        $gradeColor = 'gray';
                                        if ($finalGrade !== null) {
                                            if ($finalGrade >= 16) $gradeColor = 'green';
                                            elseif ($finalGrade >= 12) $gradeColor = 'blue';
                                            elseif ($finalGrade >= 10) $gradeColor = 'amber';
                                            else $gradeColor = 'red';
                                        }
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-900">{{ $note->module->name }}</div>
                                            <div class="text-xs text-gray-400 font-mono mt-0.5">
                                                {{ $note->module->code ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($note->cc1 !== null)
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">{{ number_format($note->cc1, 2) }}</span>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($note->cc2 !== null)
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">{{ number_format($note->cc2, 2) }}</span>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($note->examen !== null)
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 text-blue-600 font-bold text-sm">{{ number_format($note->examen, 2) }}</span>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($finalGrade !== null)
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-{{ $gradeColor }}-50 text-{{ $gradeColor }}-600 font-bold text-sm">
                                                    {{ number_format($finalGrade, 2) }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-gray-50 text-gray-500 font-bold text-sm">
                                                    —
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center text-gray-500 font-medium">
                                            {{ $note->module->coefficient ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Aucun historique</h3>
            <p class="text-gray-500">Votre historique académique apparaîtra ici lorsqu'il sera disponible.</p>
        </div>
    @endforelse

</div>
@endsection
