@extends('layouts.premium')
@section('title', 'Nouvel utilisateur')
@section('page-title', 'Créer un utilisateur')

@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="glass-card max-w-lg space-y-4 p-6">
    @csrf
    @include('admin.users._form')
    <button type="submit" class="btn-primary">Créer</button>
</form>
@endsection
