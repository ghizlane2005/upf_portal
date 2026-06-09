@extends('layouts.professeur')
@section('title', 'Demande — '.$demande->subject)
@section('page-title', 'Détail de la demande')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Back --}}
    <a href="{{ route('professeur.demandes.index') }}"
       class="inline-flex items-center gap-2 text-sm font-semibold transition-colors"
       style="color:#254ab3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour aux demandes
    </a>

    <div class="glass-card p-8" style="border-top:3px solid #0ea5e9">

        {{-- Status bar --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white flex-shrink-0"
                     style="background:{{ $demande->status === 'approved' ? '#00a36c' : ($demande->status === 'rejected' ? '#ef4444' : '#f59e0b') }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        @if($demande->status === 'approved')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        @elseif($demande->status === 'rejected')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        @endif
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">{{ ucfirst($demande->type) }}</p>
                    <h1 class="text-xl font-black text-slate-900 mt-0.5">{{ $demande->subject }}</h1>
                </div>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-bold"
                  style="{{ $demande->status === 'approved' ? 'background:#e6f9f3;color:#00a36c' : ($demande->status === 'rejected' ? 'background:#fef2f2;color:#ef4444' : 'background:#fff7ed;color:#f59e0b') }}">
                {{ ucfirst($demande->status) }}
            </span>
        </div>

        {{-- Meta --}}
        <div class="grid grid-cols-2 gap-3 mb-6 p-4 rounded-2xl" style="background:#f8faff">
            <div>
                <p class="text-xs text-slate-400 font-medium">Soumis le</p>
                <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $demande->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-medium">Dernière mise à jour</p>
                <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $demande->updated_at->format('d/m/Y à H:i') }}</p>
            </div>
        </div>

        {{-- Description --}}
        <div class="mb-6">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-2">Description</h3>
            <p class="text-slate-700 text-sm leading-relaxed">{{ $demande->description }}</p>
        </div>

        {{-- Admin notes --}}
        @if($demande->admin_notes)
            <div class="mb-6 p-4 rounded-2xl" style="background:#f0f9ff; border:1px solid #bae6fd">
                <h3 class="text-xs font-black uppercase tracking-wider mb-2" style="color:#0ea5e9">Notes de l'administration</h3>
                <p class="text-sm text-slate-700">{{ $demande->admin_notes }}</p>
            </div>
        @endif

        {{-- Actions --}}
        <div class="flex flex-wrap gap-3 pt-4 border-t border-slate-100">
            @if($demande->document_path)
                <a href="{{ route('professeur.demandes.download', $demande) }}" class="btn-pro-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Télécharger le document PDF
                </a>
            @endif
            @if($demande->file_path)
                <a href="{{ asset('storage/'.$demande->file_path) }}" target="_blank" class="btn-pro-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                    Pièce jointe
                </a>
            @endif
        </div>

    </div>

</div>
@endsection
