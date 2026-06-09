@extends('layouts.premium')
@section('title', 'Nouvelle demande')
@section('page-title', 'Nouvelle demande')

@section('content')
<form method="POST" action="{{ route('etudiant.demandes.store') }}" enctype="multipart/form-data" class="glass-card max-w-xl space-y-4 p-6">
    @csrf
    <div>
        <label class="text-sm font-medium">Type</label>
        <select name="type" class="input-premium" required>
            <option value="attestation">Attestation</option>
            <option value="releve">Relevé</option>
            <option value="reclamation">Réclamation</option>
            <option value="autre">Autre</option>
        </select>
    </div>
    <div><label class="text-sm font-medium">Objet</label><input type="text" name="subject" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Description</label><textarea name="description" class="input-premium" rows="4" required></textarea></div>
    <div><label class="text-sm font-medium">Pièce jointe</label><input type="file" name="file" class="input-premium"></div>
    <button type="submit" class="btn-primary">Envoyer</button>
</form>
@endsection
