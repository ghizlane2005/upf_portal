@extends('layouts.premium')
@section('title', 'Modifier filière')
@section('page-title', 'Modifier filière')

@section('content')
<form method="POST" action="{{ route('admin.filieres.update', $filiere) }}" x-data="noopCrud" class="glass-card max-w-lg space-y-4 p-6">
    @csrf @method('PUT')
    @include('admin.filieres._form', ['filiere' => $filiere])
    <button type="submit" class="btn-primary">Enregistrer</button>
</form>
@endsection
