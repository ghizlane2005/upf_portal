@extends('layouts.professeur')
@section('title', 'Nouvelle demande')
@section('page-title', 'Nouvelle demande')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Back --}}
    <a href="{{ route('professeur.demandes.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold transition-colors"
       style="color:#254ab3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux demandes
    </a>

    <div class="glass-card p-8" style="border-top:3px solid #0ea5e9">
        <div class="mb-6">
            <h2 class="text-2xl font-black text-slate-900">Nouvelle demande</h2>
            <p class="text-sm text-slate-500 mt-1">Remplissez le formulaire pour soumettre votre demande à l'administration.</p>
        </div>

        <form method="POST" action="{{ route('professeur.demandes.store') }}" enctype="multipart/form-data"
              class="space-y-5">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Type de demande <span class="text-red-500">*</span></label>
                    <select name="type" class="input-pro" required>
                        <option value="">— Sélectionner —</option>
                        <option value="attestation">Attestation de travail</option>
                        <option value="mission">Ordre de mission</option>
                        <option value="conge">Congé</option>
                        <option value="materiel">Demande de matériel</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Objet <span class="text-red-500">*</span></label>
                    <input type="text" name="subject" class="input-pro"
                           placeholder="Résumé de la demande" required
                           value="{{ old('subject') }}">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Description <span class="text-red-500">*</span></label>
                <textarea name="description" class="input-pro resize-none" rows="5"
                          placeholder="Décrivez votre demande en détail..." required>{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Pièce jointe (optionnel)</label>
                <input type="file" name="file" class="input-pro cursor-pointer"
                       accept=".pdf,.doc,.docx,.jpg,.png">
                <p class="text-xs text-slate-400 mt-0.5">Formats acceptés : PDF, Word, JPG, PNG</p>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('professeur.demandes.index') }}" class="btn-pro-secondary">Annuler</a>
                <button type="submit" class="btn-pro-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Envoyer la demande
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
