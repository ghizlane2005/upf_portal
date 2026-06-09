@extends('layouts.professeur')
@section('title', 'Mes demandes')
@section('page-title', 'Mes demandes')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="glass-card p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
         style="border-top:3px solid #0ea5e9">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Mes demandes</h2>
            <p class="text-sm text-slate-500 mt-1">Suivez l'état de vos demandes administratives.</p>
        </div>
        <a href="{{ route('professeur.demandes.create') }}" class="btn-pro-primary self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle demande
        </a>
    </div>

    {{-- List --}}
    <div class="space-y-3">
        @forelse($demandes as $demande)
            <a href="{{ route('professeur.demandes.show', $demande) }}"
               class="glass-card flex items-center justify-between gap-4 p-5 hover:shadow-md transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                         style="background:{{ $demande->status === 'approved' ? '#00a36c' : ($demande->status === 'rejected' ? '#ef4444' : ($demande->status === 'pending' ? '#f59e0b' : '#0ea5e9')) }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors">{{ $demande->subject }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ ucfirst($demande->type) }} · {{ $demande->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    {!! status_badge($demande->status) !!}
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-500 transition-colors"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        @empty
            <div class="glass-card p-16 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
                <p class="text-slate-400 font-medium">Aucune demande pour le moment.</p>
                <a href="{{ route('professeur.demandes.create') }}" class="btn-pro-primary mt-4 inline-flex">
                    Créer ma première demande
                </a>
            </div>
        @endforelse
    </div>

    {{ $demandes->links() }}

</div>
@endsection
