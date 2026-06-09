@extends('layouts.premium')
@section('title', 'Nouvelle réservation')
@section('page-title', 'Nouvelle réservation')

@section('content')
<form method="POST" action="{{ route('admin.reservations.store') }}" class="glass-card max-w-xl space-y-4 p-6">
    @csrf
    <div>
        <label class="text-sm font-medium">Demandeur</label>
        <select name="user_id" class="input-premium">
            <option value="">Moi-même</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium">Salle</label>
        <select name="salle_id" class="input-premium" required>
            @foreach($salles as $salle)
                <option value="{{ $salle->id }}">{{ $salle->name }} - {{ $salle->batiment ?? 'Sans bâtiment' }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="text-sm font-medium">Titre</label><input type="text" name="title" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Début</label><input type="datetime-local" name="start_at" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Fin</label><input type="datetime-local" name="end_at" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Motif</label><textarea name="purpose" class="input-premium" rows="3"></textarea></div>
    <button type="submit" class="btn-primary">Créer la réservation</button>
</form>
@endsection
