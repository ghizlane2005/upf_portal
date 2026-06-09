@extends('layouts.premium')
@section('title', 'Cahier de textes')
@section('page-title', 'Détail du cahier de textes')

@section('content')
<div class="glass-card p-6 space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">{{ $cahierTexte->module->name }}</h1>
            <p class="text-sm text-slate-500">Professeur : {{ $cahierTexte->professeur->name }}</p>
        </div>
        <span class="badge bg-indigo-100 text-indigo-700">{{ $cahierTexte->date->format('d/m/Y') }}</span>
    </div>

    <div class="space-y-4">
        <div>
            <h2 class="font-semibold">Contenu de la séance</h2>
            <p>{{ $cahierTexte->contenu }}</p>
        </div>
        @if($cahierTexte->devoirs)
            <div>
                <h2 class="font-semibold">Devoirs</h2>
                <p>{{ $cahierTexte->devoirs }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
