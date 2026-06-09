@extends('layouts.premium')
@section('title', $demande->subject)
@section('page-title', 'Détail demande')

@section('content')
<div class="glass-card p-6">
    <p class="text-sm text-slate-500">{{ $demande->type }} · {{ $demande->status }}</p>
    <h2 class="mt-2 text-xl font-bold">{{ $demande->subject }}</h2>
    <p class="mt-4">{{ $demande->description }}</p>
    @if($demande->admin_notes)
        <p class="mt-4 rounded-xl bg-slate-100 p-3 text-sm dark:bg-slate-800">{{ $demande->admin_notes }}</p>
    @endif
    @if($demande->document_path)
        <a href="{{ route('etudiant.demandes.download', $demande) }}" class="btn-primary mt-4 inline-block">Télécharger le document PDF</a>
    @endif
    @if($demande->file_path)
        <p class="mt-4 text-sm">Pièce jointe : <a href="{{ asset('storage/'.$demande->file_path) }}" class="text-indigo-600">Télécharger</a></p>
    @endif
</div>
@endsection
