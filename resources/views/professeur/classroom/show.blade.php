@extends('layouts.professeur')
@section('title', $post->title)
@section('page-title', 'Publication')

@section('content')
<div class="space-y-6 max-w-5xl" x-data="{ activeTab: 'contenu' }">

    {{-- ── Breadcrumb ── --}}
    <div class="flex items-center gap-2 text-sm text-slate-400">
        <a href="{{ route('professeur.classroom.index') }}"
           class="hover:text-blue-600 transition-colors font-medium flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Classroom
        </a>
        <span>/</span>
        <span class="text-slate-600 font-semibold truncate">{{ $post->title }}</span>
    </div>

    {{-- ══════════════════════════════════
         STATS RAPIDES
    ══════════════════════════════════════ --}}
    @php
        $totalStudents   = $moduleStudents->count();
        $commented       = $studentsWhoCommented->count();
        $notCommented    = $totalStudents - $commented;
        $attachCount     = $post->attachments->count();
        $commentCount    = $post->comments->count();

        // Répartition des pièces jointes par type
        $pdfCount  = $post->attachments->filter(fn($a) => str_contains(strtolower($a->mime ?? ''), 'pdf'))->count();
        $zipCount  = $post->attachments->filter(fn($a) => str_contains(strtolower($a->mime ?? ''), 'zip'))->count();
        $otherCount = $attachCount - $pdfCount - $zipCount;
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#eef2ff">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color:#254ab3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $totalStudents }}</p>
                <p class="text-xs text-slate-400 font-medium">Étudiants inscrits</p>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#e6f9f3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color:#00a36c">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $commentCount }}</p>
                <p class="text-xs text-slate-400 font-medium">Commentaires</p>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background:#fff7ed">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color:#f59e0b">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $attachCount }}</p>
                <p class="text-xs text-slate-400 font-medium">Pièces jointes</p>
            </div>
        </div>

        <div class="glass-card p-5 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="{{ $commented > 0 ? 'background:#e6f9f3' : 'background:#fef2f2' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                     style="color:{{ $commented > 0 ? '#00a36c' : '#ef4444' }}">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900">{{ $commented }}<span class="text-base text-slate-400 font-medium">/{{ $totalStudents }}</span></p>
                <p class="text-xs text-slate-400 font-medium">Ont participé</p>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════
         TABS NAV
    ══════════════════════════════════════ --}}
    <div class="flex gap-1 p-1 rounded-2xl w-fit" style="background:#f0f4fb">
        @foreach([
            ['key'=>'contenu',    'label'=>'Publication',    'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['key'=>'discussion', 'label'=>'Discussion ('.$commentCount.')', 'icon'=>'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
            ['key'=>'suivi',      'label'=>'Suivi étudiants', 'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ] as $tab)
        <button @click="activeTab = '{{ $tab['key'] }}'"
                :class="activeTab === '{{ $tab['key'] }}' ? 'text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                :style="activeTab === '{{ $tab['key'] }}' ? 'background:#254ab3' : ''"
                class="flex items-center gap-2 px-4 py-2.5 text-sm font-bold rounded-xl transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}"/>
            </svg>
            {{ $tab['label'] }}
        </button>
        @endforeach
    </div>

    {{-- ══════════════════════════════════
         TAB 1 — CONTENU DE LA PUBLICATION
    ══════════════════════════════════════ --}}
    <div x-show="activeTab === 'contenu'" x-transition>

        <article class="glass-card overflow-hidden">
            <div class="h-1.5 w-full" style="background:linear-gradient(90deg,#254ab3,#00a36c)"></div>
            <div class="p-8">
                {{-- Meta --}}
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="text-xs font-bold px-3 py-1.5 rounded-full" style="background:#eef2ff;color:#254ab3">
                        {{ $post->module->name }}
                    </span>
                    @if($post->is_pinned)
                        <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-amber-100 text-amber-700">📌 Épinglé</span>
                    @endif
                    <span class="text-xs text-slate-400">{{ $post->created_at->format('d/m/Y à H:i') }}</span>
                </div>

                {{-- Title --}}
                <h1 class="text-2xl font-black text-slate-900 mb-5">{{ $post->title }}</h1>

                {{-- Author --}}
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
                         style="background:linear-gradient(135deg,#254ab3,#00a36c)">
                        {{ strtoupper(substr($post->user->name ?? 'P', 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $post->user->name ?? 'Professeur' }}</p>
                        <p class="text-xs text-slate-400">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                {{-- Content --}}
                <div class="prose prose-sm max-w-none text-slate-700 leading-relaxed">
                    {!! nl2br(e($post->content)) !!}
                </div>
            </div>

            {{-- ── Pièces jointes ── --}}
            @if($post->attachments->isNotEmpty())
            <div class="border-t border-slate-100 px-8 py-6" style="background:#f8faff">
                <h3 class="text-sm font-black text-slate-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                    Fichiers partagés ({{ $post->attachments->count() }})
                </h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach($post->attachments as $att)
                    @php
                        $mime   = strtolower($att->mime ?? '');
                        $isPdf  = str_contains($mime, 'pdf');
                        $isZip  = str_contains($mime, 'zip') || str_contains($mime, 'rar');
                        $isImg  = str_contains($mime, 'image');
                        $isPpt  = str_contains($mime, 'presentation') || str_contains($mime, 'powerpoint');
                        if ($isPdf)     { $bg='bg-red-50'; $border='border-red-200'; $iconBg='#ef4444'; $label='PDF'; }
                        elseif ($isZip) { $bg='bg-amber-50'; $border='border-amber-200'; $iconBg='#f59e0b'; $label='ZIP'; }
                        elseif ($isImg) { $bg='bg-green-50'; $border='border-green-200'; $iconBg='#10b981'; $label='IMG'; }
                        elseif ($isPpt) { $bg='bg-orange-50'; $border='border-orange-200'; $iconBg='#f97316'; $label='PPT'; }
                        else            { $bg='bg-blue-50'; $border='border-blue-200'; $iconBg='#3b82f6'; $label='DOC'; }
                        $sizeKb  = $att->size ? round($att->size / 1024, 1) : null;
                        $sizeStr = $sizeKb ? ($sizeKb >= 1024 ? round($sizeKb/1024,1).' MB' : $sizeKb.' KB') : '';
                    @endphp
                    <a href="{{ route('professeur.classroom.download', $att) }}"
                       class="group flex items-center gap-3 p-4 rounded-xl border {{ $bg }} {{ $border }} hover:shadow-md transition-all">
                        <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white font-black text-xs flex-shrink-0"
                             style="background:{{ $iconBg }}">{{ $label }}</div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-900 truncate group-hover:text-blue-700 transition-colors">{{ $att->name }}</p>
                            @if($sizeStr)<p class="text-xs text-slate-400 mt-0.5">{{ $sizeStr }}</p>@endif
                        </div>
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                             style="background:rgba(37,74,179,.1);color:#254ab3">
                            <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </article>

        {{-- ── Suggestions professeur ── --}}
        <div class="glass-card p-6 border-l-4" style="border-left-color:#00a36c">
            <h3 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
                <span class="text-lg">💡</span>
                Suggestions pour enrichir cette publication
            </h3>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach([
                    ['icon'=>'📎', 'text'=>'Ajouter un TD / corrigé en PDF'],
                    ['icon'=>'📅', 'text'=>'Fixer une date limite de rendu'],
                    ['icon'=>'📣', 'text'=>'Épingler si c\'est urgent'],
                    ['icon'=>'💬', 'text'=>'Poser une question aux étudiants'],
                    ['icon'=>'📊', 'text'=>'Partager les résultats du groupe'],
                    ['icon'=>'🔗', 'text'=>'Ajouter des ressources externes'],
                ] as $s)
                <div class="flex items-center gap-2.5 text-sm text-slate-600 bg-slate-50 rounded-xl px-4 py-3">
                    <span class="text-base">{{ $s['icon'] }}</span>
                    {{ $s['text'] }}
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════
         TAB 2 — DISCUSSION
    ══════════════════════════════════════ --}}
    <div x-show="activeTab === 'discussion'" x-transition style="display:none">
        <div class="glass-card overflow-hidden flex flex-col" style="min-height:400px">

            {{-- Header --}}
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color:#254ab3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    Discussion
                </h2>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full" style="background:#eef2ff;color:#254ab3">
                    {{ $commentCount }} message(s)
                </span>
            </div>

            {{-- Messages --}}
            <div class="flex-1 divide-y divide-slate-50">
                @forelse($post->comments as $comment)
                <div class="px-6 py-4 flex gap-3 items-start hover:bg-slate-50/50 transition-colors">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0 mt-0.5"
                         style="background:{{ $comment->user?->isProfesseur() ? 'linear-gradient(135deg,#00a36c,#254ab3)' : 'linear-gradient(135deg,#1c2f5e,#254ab3)' }}">
                        {{ strtoupper(substr($comment->user->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <p class="text-sm font-bold text-slate-900">{{ $comment->user->name ?? 'Utilisateur' }}</p>
                            @if($comment->user?->isProfesseur())
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" style="background:#e6f9f3;color:#00a36c">Prof</span>
                            @endif
                            <span class="text-xs text-slate-400">{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="text-sm text-slate-700 leading-relaxed rounded-2xl rounded-tl-sm px-4 py-3"
                             style="background:#f0f4f8">
                            {{ $comment->content }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="py-16 text-center">
                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <p class="text-slate-400 text-sm">Aucun message. Les étudiants n'ont pas encore participé.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════════
         TAB 3 — SUIVI ÉTUDIANTS
    ══════════════════════════════════════ --}}
    <div x-show="activeTab === 'suivi'" x-transition style="display:none">
        <div class="space-y-4">

            {{-- Barre de progression --}}
            @php $pct = $totalStudents > 0 ? round(($commented / $totalStudents) * 100) : 0; @endphp
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-bold text-slate-900">Taux de participation</h3>
                    <span class="text-2xl font-black" style="color:#254ab3">{{ $pct }}%</span>
                </div>
                <div class="h-3 rounded-full overflow-hidden" style="background:#e8edf5">
                    <div class="h-full rounded-full transition-all duration-700"
                         style="width:{{ $pct }}%; background:linear-gradient(90deg,#254ab3,#00a36c)"></div>
                </div>
                <p class="text-xs text-slate-400 mt-2">
                    {{ $commented }} étudiant(s) ont participé · {{ $notCommented }} n'ont pas encore répondu
                </p>
            </div>

            {{-- Deux colonnes : ont participé / n'ont pas participé --}}
            <div class="grid md:grid-cols-2 gap-4">

                {{-- ✅ Ont commenté --}}
                <div class="glass-card overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between"
                         style="background:#f0fdf8">
                        <h3 class="font-bold text-sm flex items-center gap-2" style="color:#00a36c">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Ont participé
                        </h3>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full" style="background:#e6f9f3;color:#00a36c">
                            {{ $commented }}
                        </span>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @forelse($studentsWhoCommented as $student)
                        <div class="px-5 py-3 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                 style="background:linear-gradient(135deg,#00a36c,#254ab3)">
                                {{ strtoupper(substr($student->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $student->name }}</p>
                                <p class="text-xs text-slate-400">{{ $student->matricule ?? 'N/A' }}</p>
                            </div>
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background:#e6f9f3">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" style="color:#00a36c">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        </div>
                        @empty
                        <div class="px-5 py-8 text-center text-xs text-slate-400">
                            Aucun étudiant n'a encore commenté.
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- ❌ N'ont pas commenté --}}
                <div class="glass-card overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between"
                         style="background:#fef9f0">
                        <h3 class="font-bold text-sm flex items-center gap-2 text-amber-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            En attente
                        </h3>
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">
                            {{ $notCommented }}
                        </span>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @php
                            $commentedIds = $studentsWhoCommented->pluck('id')->toArray();
                            $pending = $moduleStudents->whereNotIn('id', $commentedIds);
                        @endphp
                        @forelse($pending as $student)
                        <div class="px-5 py-3 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                 style="background:linear-gradient(135deg,#94a3b8,#64748b)">
                                {{ strtoupper(substr($student->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $student->name }}</p>
                                <p class="text-xs text-slate-400">{{ $student->matricule ?? 'N/A' }}</p>
                            </div>
                            <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 bg-amber-100">
                                <svg class="w-3 h-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                                </svg>
                            </span>
                        </div>
                        @empty
                        <div class="px-5 py-8 text-center text-xs text-slate-400">
                            🎉 Tous les étudiants ont participé !
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Détail des pièces jointes par type --}}
            @if($attachCount > 0)
            <div class="glass-card p-6">
                <h3 class="font-bold text-slate-900 mb-4">Types de fichiers partagés</h3>
                <div class="flex flex-wrap gap-3">
                    @if($pdfCount > 0)
                    <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background:#fef2f2; border:1px solid #fecaca">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-black" style="background:#ef4444">PDF</span>
                        <span class="text-sm font-bold text-slate-700">{{ $pdfCount }} fichier(s) PDF</span>
                    </div>
                    @endif
                    @if($zipCount > 0)
                    <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background:#fff7ed; border:1px solid #fed7aa">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-black" style="background:#f59e0b">ZIP</span>
                        <span class="text-sm font-bold text-slate-700">{{ $zipCount }} archive(s)</span>
                    </div>
                    @endif
                    @if($otherCount > 0)
                    <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background:#eff6ff; border:1px solid #bfdbfe">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-black" style="background:#3b82f6">DOC</span>
                        <span class="text-sm font-bold text-slate-700">{{ $otherCount }} autre(s)</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>

</div>
@endsection
