@extends('layouts.premium')
@section('title', 'Cahiers de textes')
@section('page-title', 'Cahiers de textes des professeurs')

@section('content')
<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b dark:border-slate-700"><tr><th class="p-3 text-left">Professeur</th><th class="p-3 text-left">Module</th><th class="p-3 text-left">Date</th><th class="p-3">Actions</th></tr></thead>
        <tbody>
            @foreach($cahierTextes as $entry)
                <tr class="border-b dark:border-slate-800">
                    <td class="p-3">{{ $entry->professeur->name }}</td>
                    <td class="p-3">{{ $entry->module->name }}</td>
                    <td class="p-3">{{ $entry->date->format('d/m/Y') }}</td>
                    <td class="p-3"><a href="{{ route('admin.cahier-textes.show', $entry) }}" class="text-indigo-600 text-xs">Voir</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $cahierTextes->links() }}</div>
</div>
@endsection
