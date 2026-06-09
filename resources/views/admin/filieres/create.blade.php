@extends('layouts.premium')
@section('title', 'Nouvelle filière')
@section('page-title', 'Nouvelle filière')

@section('content')
<form method="POST" action="{{ route('admin.filieres.store') }}" x-data="noopCrud" class="glass-card max-w-lg space-y-4 p-6">
    @csrf
    @include('admin.filieres._form')
    <button type="submit" class="btn-primary">Créer</button>
</form>
@endsection
