@extends('layouts.professeur')
@section('title', 'Modifier une entrée — Cahier de texte')
@section('page-title', 'Cahier de texte')

@section('content')
<div class="max-w-2xl space-y-6">

    <a href="{{ route('professeur.cahier-textes.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold transition-colors"
       style="color:#254ab3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour au cahier de texte
    </a>

    <div class="glass-card p-8" style="border-top:3px solid #00a36c">
        <h2 class="text-xl font-black text-slate-900 mb-6">Modifier une entrée</h2>
        <form method="POST" action="{{ route('professeur.cahier-textes.update', $cahierTexte) }}" class="space-y-5">
            @csrf
            @method('PUT')
            @php $entry = $cahierTexte; @endphp
            @include('professeur.cahier-textes._form', ['modules' => $modules])
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('professeur.cahier-textes.index') }}" class="btn-pro-secondary">Annuler</a>
                <button type="submit" class="btn-pro-green">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
