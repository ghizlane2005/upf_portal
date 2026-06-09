@extends('layouts.professeur')
@section('title', 'Classroom')
@section('page-title', 'Classroom')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="glass-card p-6" style="border-top:3px solid #8b5cf6">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-black text-slate-900">Espace Classroom</h2>
                <p class="text-sm text-slate-500 mt-1">Publiez des annonces et des ressources pour vos étudiants.</p>
            </div>
            <button x-data x-on:click="document.getElementById('new-post-form').scrollIntoView({behavior:'smooth'})"
                    class="btn-pro-primary self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle publication
            </button>
        </div>
    </div>

    {{-- New post form --}}
    <div class="glass-card p-6" id="new-post-form" style="border-top:3px solid #00a36c">
        <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-black" style="background:#00a36c">+</span>
            Nouvelle publication
        </h3>
        <form method="POST" action="{{ route('professeur.classroom.store') }}" enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Module</label>
                    <select name="module_id" class="input-pro" required>
                        @foreach($modules as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Titre</label>
                    <input type="text" name="title" class="input-pro" placeholder="Titre de la publication" required>
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Contenu</label>
                <textarea name="content" class="input-pro resize-none" rows="4"
                          placeholder="Écrivez votre message ici..." required></textarea>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Pièces jointes (optionnel)</label>
                <input type="file" name="attachments[]" multiple
                       class="input-pro file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:text-white cursor-pointer"
                       style="--file-bg:#254ab3">
            </div>
            <button type="submit" class="btn-pro-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Publier
            </button>
        </form>
    </div>

    {{-- Posts list --}}
    <div class="space-y-4">
        @forelse($posts as $post)
            <a href="{{ route('professeur.classroom.show', $post) }}"
               class="glass-card block p-5 hover:shadow-md transition-all group">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold flex-shrink-0 mt-0.5"
                             style="background:linear-gradient(135deg,#254ab3,#8b5cf6)">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 group-hover:text-blue-700 transition-colors">{{ $post->title }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#eef2ff; color:#254ab3">
                                    {{ $post->module->name }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $post->created_at->diffForHumans() }}</span>
                                @if($post->attachments->isNotEmpty())
                                    <span class="text-xs text-slate-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        {{ $post->attachments->count() }} fichier(s)
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-300 group-hover:text-blue-500 transition-colors flex-shrink-0 mt-2"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
        @empty
            <div class="glass-card p-16 text-center">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
                <p class="text-slate-400 font-medium">Aucune publication pour le moment.</p>
                <p class="text-slate-300 text-sm mt-1">Commencez par créer une publication ci-dessus.</p>
            </div>
        @endforelse
    </div>

    {{ $posts->links() }}

</div>
@endsection
