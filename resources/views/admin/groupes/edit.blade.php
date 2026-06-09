@extends('layouts.premium')
@section('title', 'Modifier groupe')
@section('page-title', 'Modifier groupe')

@section('content')
<form method="POST" action="{{ route('admin.groupes.update', $groupe) }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf @method('PUT')
    <div><label class="text-sm font-medium">Module</label><select name="module_id" class="input-premium" required>@foreach($modules as $m)<option value="{{ $m->id }}" @selected($groupe->module_id==$m->id)>{{ $m->name }}</option>@endforeach</select></div>
    <div><label class="text-sm font-medium">Nom</label><input name="name" value="{{ $groupe->name }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Capacité</label><input type="number" name="capacity" value="{{ $groupe->capacity }}" class="input-premium" required></div>
    <button type="submit" class="btn-primary">Enregistrer</button>
</form>
@endsection
