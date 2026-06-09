@extends('layouts.professeur')
@section('title', 'Cahier de texte')
@section('page-title', 'Cahier de texte')

@section('content')
<div
    x-data="crudManager({
        modalName: 'cahier-form',
        storeUrl: @js(route('professeur.cahier-textes.store')),
        updateUrlTemplate: @js(route('professeur.cahier-textes.update', ['cahier_texte' => '__ID__'])),
        createTitle: 'Nouvelle entrée',
        editTitle: 'Modifier une entrée',
    })"
    class="space-y-6"
>

    {{-- Header --}}
    <div class="glass-card p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
         style="border-top:3px solid #00a36c">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Cahier de texte</h2>
            <p class="text-sm text-slate-500 mt-1">Enregistrez le contenu de vos séances et les devoirs à faire.</p>
        </div>
        <button type="button" @click="openCreate()" class="btn-pro-green self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle entrée
        </button>
    </div>

    {{-- Entries list --}}
    <div class="space-y-3">
        @forelse($entries as $entry)
            <div class="glass-card p-5 group hover:shadow-md transition-all">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl flex flex-col items-center justify-center flex-shrink-0 text-white text-xs font-black"
                             style="background:linear-gradient(135deg,#00a36c,#254ab3)">
                            <span class="text-base font-black">{{ $entry->date->format('d') }}</span>
                            <span class="text-[9px] uppercase">{{ $entry->date->locale('fr')->translatedFormat('M') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold px-2.5 py-1 rounded-full" style="background:#e6f9f3; color:#00a36c">
                                    {{ $entry->module->name ?? 'Module' }}
                                </span>
                            </div>
                            <p class="text-sm text-slate-700 line-clamp-2">{{ $entry->contenu }}</p>
                            @if($entry->devoirs)
                                <div class="mt-2 flex items-center gap-1.5 text-xs font-semibold" style="color:#f59e0b">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                                    </svg>
                                    Devoir : {{ Str::limit($entry->devoirs, 80) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <button
                        type="button"
                        class="flex-shrink-0 btn-pro-secondary text-xs px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity"
                        @click="openEdit(@js([
                            'id' => $entry->id,
                            'module_id' => $entry->module_id,
                            'date' => $entry->date->format('Y-m-d'),
                            'contenu' => $entry->contenu,
                            'devoirs' => $entry->devoirs,
                        ]))"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Modifier
                    </button>
                </div>
            </div>
        @empty
            <div class="glass-card p-16 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <p class="text-slate-400 font-medium">Aucune entrée pour le moment.</p>
                <button type="button" @click="openCreate()" class="btn-pro-green mt-4">Créer la première entrée</button>
            </div>
        @endforelse
    </div>

    {{ $entries->links() }}

    {{-- Modal --}}
    <x-crud-modal name="cahier-form" maxWidth="xl">
        <div class="p-6">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-lg font-black text-slate-900" x-text="title"></h2>
                <button type="button" @click="closeModal()"
                        class="w-8 h-8 rounded-xl flex items-center justify-center hover:bg-slate-100 transition-colors text-slate-400 hover:text-slate-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form x-ref="form" @submit.prevent="submit" class="space-y-4">
                @csrf
                @include('professeur.cahier-textes._form', ['modules' => $modules])
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="closeModal()" class="btn-pro-secondary">Annuler</button>
                    <button type="submit" class="btn-pro-green" :disabled="submitting">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </x-crud-modal>

</div>
@endsection
