@extends('layouts.premium')
@section('title', 'Modifier salle')
@section('page-title', 'Modifier salle')

@section('content')
<form method="POST" action="{{ route('admin.salles.update', $salle) }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf @method('PUT')
    <div><label class="text-sm font-medium">Nom</label><input name="name" value="{{ $salle->name }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Code</label><input name="code" value="{{ $salle->code }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Capacité</label><input type="number" name="capacity" value="{{ $salle->capacity }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Type</label><input name="type" value="{{ $salle->type }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Équipement</label><textarea name="equipment" class="input-premium" rows="2">{{ $salle->equipment }}</textarea></div>
    <button type="submit" class="btn-primary">Enregistrer</button>
</form>
@endsection
