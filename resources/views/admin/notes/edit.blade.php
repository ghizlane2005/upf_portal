@extends('layouts.premium')

@section('title', 'Modifier la note - Admin')
@section('page-title', 'Modification de la note de ' . $note->student->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-900">Module: {{ $note->module->name }}</h2>
            <p class="text-sm text-gray-500 mt-1">Saisie ou modification des notes de contrôle continu et examen.</p>
        </div>

        <form action="{{ route('admin.notes.update', $note) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Note CC1</label>
                    <input type="number" step="0.01" min="0" max="20" name="cc1" value="{{ old('cc1', $note->cc1) }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Note CC2</label>
                    <input type="number" step="0.01" min="0" max="20" name="cc2" value="{{ old('cc2', $note->cc2) }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Note Examen</label>
                    <input type="number" step="0.01" min="0" max="20" name="examen" value="{{ old('examen', $note->examen) }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Session</label>
                    <select name="session" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="normale" {{ old('session', $note->session) === 'normale' ? 'selected' : '' }}>Normale</option>
                        <option value="rattrapage" {{ old('session', $note->session) === 'rattrapage' ? 'selected' : '' }}>Rattrapage</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Année Scolaire</label>
                    <input type="text" name="annee_scolaire" value="{{ old('annee_scolaire', $note->annee_scolaire ?? date('Y').'-'.(date('Y')+1)) }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="2023-2024">
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                <a href="{{ route('admin.notes.index') }}" class="px-5 py-2.5 text-gray-600 bg-gray-100 hover:bg-gray-200 font-medium rounded-xl transition-colors">Annuler</a>
                <button type="submit" class="px-5 py-2.5 bg-[#254ab3] hover:bg-blue-800 text-white font-bold rounded-xl shadow-sm transition-colors">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
