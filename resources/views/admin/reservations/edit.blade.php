@extends('layouts.premium')
@section('title', 'Modifier la réservation')
@section('page-title', 'Modifier la réservation')

@section('content')
<form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="glass-card max-w-xl space-y-4 p-6">
    @csrf
    @method('PUT')
    <div>
        <label class="text-sm font-medium">Demandeur</label>
        <select name="user_id" class="input-premium">
            @foreach($users as $user)
                <option value="{{ $user->id }}" @if($reservation->user_id === $user->id) selected @endif>{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium">Salle</label>
        <select name="salle_id" class="input-premium" required>
            @foreach($salles as $salle)
                <option value="{{ $salle->id }}" @if($reservation->salle_id === $salle->id) selected @endif>{{ $salle->name }} - {{ $salle->batiment ?? 'Sans bâtiment' }}</option>
            @endforeach
        </select>
    </div>
    <div><label class="text-sm font-medium">Titre</label><input type="text" name="title" class="input-premium" value="{{ $reservation->title }}" required></div>
    <div><label class="text-sm font-medium">Début</label><input type="datetime-local" name="start_at" class="input-premium" value="{{ $reservation->start_at->format('Y-m-d\TH:i') }}" required></div>
    <div><label class="text-sm font-medium">Fin</label><input type="datetime-local" name="end_at" class="input-premium" value="{{ $reservation->end_at->format('Y-m-d\TH:i') }}" required></div>
    <div><label class="text-sm font-medium">Motif</label><textarea name="purpose" class="input-premium" rows="3">{{ $reservation->purpose }}</textarea></div>
    <button type="submit" class="btn-primary">Mettre à jour</button>
</form>
@endsection
