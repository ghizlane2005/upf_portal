@extends('layouts.premium')
@section('title', 'Nouvelle salle')
@section('page-title', 'Nouvelle salle')

@section('content')
<form method="POST" action="{{ route('admin.salles.store') }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf
    <div><label class="text-sm font-medium">Nom</label><input name="name" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Code</label><input name="code" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Capacité</label><input type="number" name="capacity" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Type</label><input name="type" class="input-premium" required placeholder="amphi, td, tp"></div>
    <div><label class="text-sm font-medium">Équipement</label><textarea name="equipment" class="input-premium" rows="2"></textarea></div>
    <button type="submit" class="btn-primary">Créer</button>
</form>
@endsection
