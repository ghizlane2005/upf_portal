@extends('layouts.premium')
@section('title', 'Modifier module')
@section('page-title', 'Modifier module')

@section('content')
<form method="POST" action="{{ route('admin.modules.update', $module) }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf @method('PUT')
    <div><label class="text-sm font-medium">Filière</label><select name="filiere_id" class="input-premium" required>@foreach($filieres as $f)<option value="{{ $f->id }}" @selected($module->filiere_id==$f->id)>{{ $f->name }}</option>@endforeach</select></div>
    <div><label class="text-sm font-medium">Nom</label><input name="name" value="{{ $module->name }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Code</label><input name="code" value="{{ $module->code }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Crédits</label><input type="number" name="credits" value="{{ $module->credits }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Semestre</label><input type="number" name="semester" value="{{ $module->semester }}" class="input-premium" required></div>
    <div><label class="text-sm font-medium">Professeurs</label><select name="professeurs[]" multiple class="input-premium">@foreach($professeurs as $p)<option value="{{ $p->id }}" @selected($module->professeurs->contains($p))>{{ $p->name }}</option>@endforeach</select></div>
    <button type="submit" class="btn-primary">Enregistrer</button>
</form>
@endsection
