@extends('layouts.premium')
@section('title', 'Modifier utilisateur')
@section('page-title', 'Modifier utilisateur')

@section('content')
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf @method('PUT')
    @include('admin.users._form', ['user' => $user])
    <button type="submit" class="btn-primary">Enregistrer</button>
</form>
@endsection
