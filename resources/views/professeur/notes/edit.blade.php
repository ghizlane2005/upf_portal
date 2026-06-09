@extends('layouts.professeur')
@section('title', 'Notes — '.$module->name)
@section('page-title', $module->name)

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="glass-card p-6" style="border-top:3px solid #254ab3">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white flex-shrink-0"
                     style="background:linear-gradient(135deg,#254ab3,#3b6ef5)">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-900">{{ $module->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $module->code }} · {{ $module->credits }} crédits · Formule : (CC1+CC2)/2 × 40% + Examen × 60%</p>
                </div>
            </div>

            <div class="flex flex-wrap items-end gap-3">
                <form method="GET" class="flex flex-wrap gap-3 items-end">
                    <input type="search" name="search" value="{{ $search ?? '' }}"
                           placeholder="Chercher un étudiant..."
                           class="input-pro w-52">
                    <select name="group" class="input-pro w-44">
                        <option value="">Tous les groupes</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" @selected(isset($groupId) && $groupId == $group->id)>{{ $group->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-pro-primary">Filtrer</button>
                </form>
                <a href="{{ route('professeur.notes.index') }}" class="btn-pro-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Retour
                </a>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr style="background:#f4f7ff; border-bottom:2px solid #e8edf5">
                        <th class="px-5 py-4 text-xs font-black uppercase tracking-wider text-slate-600">Étudiant</th>
                        <th class="px-4 py-4 text-xs font-black uppercase tracking-wider text-slate-600">CC 1 <span class="text-slate-400 normal-case font-normal">/20</span></th>
                        <th class="px-4 py-4 text-xs font-black uppercase tracking-wider text-slate-600">CC 2 <span class="text-slate-400 normal-case font-normal">/20</span></th>
                        <th class="px-4 py-4 text-xs font-black uppercase tracking-wider text-slate-600">Examen <span class="text-slate-400 normal-case font-normal">/20</span></th>
                        <th class="px-4 py-4 text-xs font-black uppercase tracking-wider text-slate-600">Finale</th>
                        <th class="px-4 py-4 text-xs font-black uppercase tracking-wider text-slate-600">Crédits</th>
                        <th class="px-4 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($students as $student)
                        @php $note = $notes->get($student->id); @endphp
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <form method="POST"
                                  action="{{ $note ? route('professeur.notes.update', $note) : route('professeur.notes.store') }}">
                                @csrf
                                @if($note) @method('PUT') @endif
                                <input type="hidden" name="user_id"      value="{{ $student->id }}">
                                <input type="hidden" name="module_id"    value="{{ $module->id }}">
                                <input type="hidden" name="session"      value="{{ $note->session ?? 'S1' }}">
                                <input type="hidden" name="annee_scolaire" value="{{ $note->annee_scolaire ?? date('Y').'-'.(date('Y')+1) }}">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                             style="background:linear-gradient(135deg,#1c2f5e,#254ab3)">
                                            {{ strtoupper(substr($student->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $student->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $student->matricule ?? 'N/A' }} · {{ $student->groupes->pluck('name')->join(', ') }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4">
                                    <input type="number" step="0.25" min="0" max="20" name="cc1"
                                           value="{{ $note->cc1 ?? '' }}"
                                           class="input-pro w-20 text-center" placeholder="—">
                                </td>
                                <td class="px-4 py-4">
                                    <input type="number" step="0.25" min="0" max="20" name="cc2"
                                           value="{{ $note->cc2 ?? '' }}"
                                           class="input-pro w-20 text-center" placeholder="—">
                                </td>
                                <td class="px-4 py-4">
                                    <input type="number" step="0.25" min="0" max="20" name="examen"
                                           value="{{ $note->examen ?? '' }}"
                                           class="input-pro w-20 text-center" placeholder="—">
                                </td>

                                <td class="px-4 py-4">
                                    @php
                                        $final = $note ? calculate_final_grade($note->cc1, $note->cc2, $note->examen) : null;
                                    @endphp
                                    @if($final !== null && is_numeric($final))
                                        @php $color = $final >= 10 ? '#00a36c' : '#ef4444'; @endphp
                                        <span class="inline-flex items-center justify-center w-14 h-8 rounded-full text-sm font-black text-white"
                                              style="background:{{ $color }}">
                                            {{ $final }}
                                        </span>
                                    @else
                                        <span class="text-slate-300 font-bold">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 text-slate-500 font-medium">
                                    {{ $module->credits ?? 3 }} cr.
                                </td>

                                <td class="px-4 py-4">
                                    <button type="submit" class="btn-pro-primary text-xs px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Sauver
                                    </button>
                                </td>
                            </form>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                                </svg>
                                <p class="text-slate-400 text-sm">Aucun étudiant trouvé pour ce filtre.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
