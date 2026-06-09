@extends('layouts.etudiant')
@section('title', $post->title)
@section('page-title', $post->module->name ?? 'Cours')

@section('content')
<div class="space-y-6 max-w-4xl">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400">
        <a href="{{ route('etudiant.classroom.index') }}" class="hover:text-blue-600 transition-colors font-medium">
            Espace Cours
        </a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-blue-600 font-semibold truncate">{{ $post->module->name }}</span>
    </div>

    {{-- ===== POST CARD ===== --}}
    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Accent bar --}}
        <div class="h-1.5 w-full" style="background:linear-gradient(90deg,#254ab3,#10b981)"></div>

        <div class="p-6 sm:p-8">
            {{-- Meta --}}
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="text-xs font-bold px-3 py-1.5 rounded-full" style="background:#eef2ff;color:#254ab3">
                    {{ $post->module->name }}
                </span>
                @if($post->is_pinned)
                    <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-amber-100 text-amber-700 flex items-center gap-1">
                        📌 Épinglé
                    </span>
                @endif
                <span class="text-xs text-gray-400">{{ $post->created_at->format('d/m/Y à H:i') }}</span>
            </div>

            {{-- Title --}}
            <h1 class="text-2xl font-black text-gray-900 mb-5">{{ $post->title }}</h1>

            {{-- Author --}}
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-sm"
                     style="background:linear-gradient(135deg,#254ab3,#8b5cf6)">
                    {{ strtoupper(substr($post->user->name ?? 'P', 0, 2)) }}
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-900">{{ $post->user->name ?? 'Professeur' }}</p>
                    <p class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
                </div>
            </div>

            {{-- Content --}}
            <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>

        {{-- ===== ATTACHMENTS ===== --}}
        @if($post->attachments->isNotEmpty())
        <div class="border-t border-gray-100 px-6 sm:px-8 py-6" style="background:#f8faff">
            <h3 class="text-sm font-black text-gray-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
                Ressources & Fichiers ({{ $post->attachments->count() }})
            </h3>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach($post->attachments as $att)
                    @php
                        $mime = strtolower($att->mime ?? '');
                        $isPdf = str_contains($mime, 'pdf');
                        $isZip = str_contains($mime, 'zip') || str_contains($mime, 'rar') || str_contains($mime, 'compressed');
                        $isImg = str_contains($mime, 'image');
                        $isDoc = str_contains($mime, 'word') || str_contains($mime, 'document');
                        $isPpt = str_contains($mime, 'presentation') || str_contains($mime, 'powerpoint');

                        if ($isPdf)      { $bg = 'bg-red-50'; $border = 'border-red-200'; $iconBg = '#ef4444'; $label = 'PDF'; }
                        elseif ($isZip)  { $bg = 'bg-amber-50'; $border = 'border-amber-200'; $iconBg = '#f59e0b'; $label = 'ZIP'; }
                        elseif ($isImg)  { $bg = 'bg-green-50'; $border = 'border-green-200'; $iconBg = '#10b981'; $label = 'IMG'; }
                        elseif ($isDoc)  { $bg = 'bg-blue-50'; $border = 'border-blue-200'; $iconBg = '#3b82f6'; $label = 'DOC'; }
                        elseif ($isPpt)  { $bg = 'bg-orange-50'; $border = 'border-orange-200'; $iconBg = '#f97316'; $label = 'PPT'; }
                        else             { $bg = 'bg-purple-50'; $border = 'border-purple-200'; $iconBg = '#8b5cf6'; $label = 'FILE'; }

                        $sizeKb = $att->size ? round($att->size / 1024, 1) : null;
                        $sizeMb = $sizeKb && $sizeKb >= 1024 ? round($sizeKb / 1024, 1) . ' MB' : ($sizeKb ? $sizeKb . ' KB' : null);
                    @endphp

                    <a href="{{ route('etudiant.classroom.download', $att) }}"
                       class="group flex items-center gap-4 p-4 rounded-xl border {{ $bg }} {{ $border }} hover:shadow-md transition-all">
                        {{-- Icon --}}
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-black text-xs flex-shrink-0"
                             style="background:{{ $iconBg }}">
                            {{ $label }}
                        </div>
                        {{-- Info --}}
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-gray-900 truncate group-hover:text-blue-700 transition-colors">
                                {{ $att->name }}
                            </p>
                            @if($sizeMb)
                                <p class="text-xs text-gray-400 mt-0.5">{{ $sizeMb }}</p>
                            @endif
                        </div>
                        {{-- Download arrow --}}
                        <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center transition-colors"
                             style="background:rgba(37,74,179,.1); color:#254ab3">
                            <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </article>

    {{-- ===== COMMENTS ===== --}}
    <section class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Discussion
            </h2>
            <span class="text-xs font-bold px-2.5 py-1 rounded-full" style="background:#eef2ff;color:#254ab3">
                {{ $post->comments->count() }} message(s)
            </span>
        </div>

        {{-- Comments list --}}
        <div class="divide-y divide-gray-50">
            @forelse($post->comments as $comment)
                <div class="p-5 flex gap-3 {{ $comment->user_id === auth()->id() ? 'flex-row-reverse' : '' }}">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                         style="background:{{ $comment->user_id === auth()->id() ? '#254ab3' : 'linear-gradient(135deg,#64748b,#475569)' }}">
                        {{ strtoupper(substr($comment->user->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="max-w-[80%] {{ $comment->user_id === auth()->id() ? 'items-end' : 'items-start' }} flex flex-col gap-1">
                        <div class="flex items-baseline gap-2 {{ $comment->user_id === auth()->id() ? 'flex-row-reverse' : '' }}">
                            <p class="text-xs font-bold text-gray-700">{{ $comment->user->name ?? 'Utilisateur' }}</p>
                            <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="px-4 py-3 rounded-2xl text-sm leading-relaxed
                                    {{ $comment->user_id === auth()->id()
                                        ? 'bg-blue-600 text-white rounded-tr-sm'
                                        : 'bg-gray-100 text-gray-800 rounded-tl-sm' }}">
                            {{ $comment->content }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center">
                    <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <p class="text-sm text-gray-400">Aucun message. Soyez le premier !</p>
                </div>
            @endforelse
        </div>

        {{-- New comment form --}}
        <div class="p-5 border-t border-gray-100 bg-gray-50/50">
            <form method="POST" action="{{ route('etudiant.classroom.comment', $post) }}" class="flex items-end gap-3">
                @csrf
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                     style="background:#254ab3">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 flex items-end gap-2 bg-white border border-gray-200 rounded-xl p-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500 transition-all">
                    <textarea name="content" rows="1"
                              placeholder="Écrire un commentaire..."
                              class="flex-1 resize-none border-none outline-none text-sm text-gray-700 bg-transparent placeholder-gray-400 py-1 px-2"
                              required
                              x-data
                              @input="$el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'"></textarea>
                    <button type="submit"
                            class="w-9 h-9 rounded-xl flex items-center justify-center text-white flex-shrink-0 transition-colors"
                            style="background:#254ab3"
                            onmouseover="this.style.background='#1a3585'"
                            onmouseout="this.style.background='#254ab3'">
                        <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </section>

</div>
@endsection
