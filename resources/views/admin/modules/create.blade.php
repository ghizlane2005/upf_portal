@extends('layouts.premium')
@section('title', 'Nouveau module')
@section('page-title', 'Nouveau module')

@section('content')
<form method="POST" action="{{ route('admin.modules.store') }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf
    <div><label class="text-sm font-medium">Filière</label><select name="filiere_id" class="input-premium" required>@foreach($filieres as $f)<option value="{{ $f->id }}">{{ $f->name }}</option>@endforeach</select></div>
    <div><label class="text-sm font-medium">Nom</label><input name="name" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Code</label><input name="code" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Crédits</label><input type="number" name="credits" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Semestre</label><input type="number" name="semester" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Professeurs</label><select name="professeurs[]" multiple class="input-premium">@foreach($professeurs as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
    <button type="submit" class="btn-primary">Créer</button>
</form>
@endsection
