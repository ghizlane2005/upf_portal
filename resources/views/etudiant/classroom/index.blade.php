@extends('layouts.etudiant')
@section('title', 'Espace Cours')
@section('page-title', 'Espace Cours')

@push('styles')
<style>
    /* ── Page background ── */
    .classroom-bg { background: #f0f4f8; }

    /* ── Cards ── */
    .cl-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e8edf5;
        box-shadow: 0 1px 3px rgba(37,74,179,.06);
    }

    /* ── Course item in sidebar ── */
    .course-item {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5fb;
        cursor: pointer;
        transition: background .15s;
        border-left: 3px solid transparent;
    }
    .course-item:last-child { border-bottom: none; }
    .course-item:hover { background: #f8faff; }
    .course-item.active {
        background: #f0f4ff;
        border-left-color: #254ab3;
    }
    .course-avatar {
        width: 42px; height: 42px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: .75rem; color: #fff;
        flex-shrink: 0;
    }

    /* ── Module header ── */
    .module-icon {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        background: linear-gradient(135deg, #254ab3, #4f78e8);
    }

    /* ── Tabs ── */
    .tab-bar {
        display: flex; gap: 4px;
        background: #f0f4f8;
        padding: 5px;
        border-radius: 12px;
        width: fit-content;
    }
    .tab-btn {
        display: flex; align-items: center; gap: 6px;
        padding: 8px 18px;
        border-radius: 9px;
        font-size: .82rem; font-weight: 600;
        color: #64748b;
        cursor: pointer; border: none; background: transparent;
        transition: all .2s;
        white-space: nowrap;
    }
    .tab-btn:hover { color: #1e293b; background: rgba(255,255,255,.6); }
    .tab-btn.active {
        background: #fff;
        color: #1e293b;
        box-shadow: 0 1px 4px rgba(0,0,0,.1);
    }

    /* ── Announcement card ── */
    .ann-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 10px;
    }
    .ann-card.pinned {
        border-left: 3px solid #254ab3;
        background: #fafbff;
    }
    .ann-card.danger {
        border-left: 3px solid #ef4444;
        background: #fff8f8;
    }

    /* ── Resource row ── */
    .res-row {
        display: flex; align-items: center; gap: 14px;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5fb;
        transition: background .15s;
    }
    .res-row:last-child { border-bottom: none; }
    .res-row:hover { background: #f8faff; }
    .res-badge {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .65rem; font-weight: 800; color: #fff;
        flex-shrink: 0;
    }

    /* ── Devoir row ── */
    .dev-row {
        display: flex; align-items: center; gap: 14px;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5fb;
    }
    .dev-row:last-child { border-bottom: none; }
    .dev-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    /* ── Discussion ── */
    .disc-msg {
        display: flex; gap: 12px;
        padding: 14px 20px;
    }
    .disc-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .75rem; color: #fff;
        flex-shrink: 0; margin-top: 2px;
    }
    .disc-bubble {
        background: #f0f4f8;
        border-radius: 0 12px 12px 12px;
        padding: 10px 14px;
        font-size: .875rem;
        color: #374151;
        line-height: 1.5;
        flex: 1;
    }
    .disc-input-bar {
        padding: 14px 20px;
        border-top: 1px solid #f1f5fb;
        background: #fff;
        border-radius: 0 0 16px 16px;
    }
</style>
@endpush

@section('content')

@php
/* ── palette for module avatars ── */
$palette = ['#254ab3','#10b981','#8b5cf6','#f59e0b','#ef4444','#0e7490','#ec4899'];

/* ── selected module ── */
$selMod = $modules->firstWhere('id', $selectedModuleId) ?? $modules->first();
$selPosts = $selMod ? ($postsByModule[$selMod->id] ?? collect()) : collect();

/* ── helper: professor name for a module ── */
$profName = fn($module) => $module->professeurs?->first()?->name ?? 'Professeur';

/* ── group abbreviation ── */
$groupAbbr = fn($module) => optional(auth()->user()->groupes->firstWhere('module_id', $module->id))->name ?? '';
@endphp

<div x-data="classroomApp()" class="classroom-bg -m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 min-h-screen">
<div class="max-w-5xl mx-auto space-y-4">

    {{-- ══════════════════════════════════════
         SECTION 1 — Mes cours (liste)
    ══════════════════════════════════════════ --}}
    <div class="cl-card overflow-hidden">
        <div class="px-5 pt-5 pb-2">
            <h2 class="text-base font-black text-gray-900">Mes cours</h2>
        </div>

        @forelse($modules as $idx => $module)
        @php $color = $palette[$idx % count($palette)]; @endphp
        <div class="course-item {{ $module->id == $selMod?->id ? 'active' : '' }}"
             onclick="selectModule({{ $module->id }})">
            <div class="course-avatar" style="background:{{ $color }}">
                {{ strtoupper(substr($module->code ?? $module->name, 0, 3)) }}
            </div>
            <div class="min-w-0">
                <p class="font-bold text-sm text-gray-900 leading-tight truncate">{{ $module->name }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $module->code }} · {{ $profName($module) }}</p>
            </div>
        </div>
        @empty
        <div class="px-5 py-10 text-center">
            <p class="text-sm text-gray-400">Aucun cours disponible.</p>
        </div>
        @endforelse
    </div>

    {{-- ══════════════════════════════════════
         SECTION 2 — Contenu du module sélectionné
    ══════════════════════════════════════════ --}}
    @foreach($modules as $idx => $module)
    @php
        $color   = $palette[$idx % count($palette)];
        $mPosts  = $postsByModule[$module->id] ?? collect();
        $pinned  = $mPosts->where('is_pinned', true);
        $regular = $mPosts->where('is_pinned', false);
        $prof    = $profName($module);
        $grp     = $groupAbbr($module);

        /* Build resource list from all attachments of this module's posts */
        $resources = $mPosts->flatMap(fn($p) => $p->attachments)->values();

        /* Comments (discussion) from all posts of this module */
        $allComments = $mPosts->flatMap(fn($p) => $p->comments->map(fn($c) => [
            'user'    => $c->user,
            'content' => $c->content,
            'date'    => $c->created_at,
            'post_id' => $p->id,
        ]))->sortBy('date')->values();
    @endphp

    <div id="module-{{ $module->id }}"
         class="{{ $module->id == $selMod?->id ? '' : 'hidden' }}"
         x-show="activeModule === {{ $module->id }}"
         x-cloak>

        {{-- Module header --}}
        <div class="cl-card p-5 flex items-center gap-4">
            <div class="module-icon" style="background:linear-gradient(135deg,{{ $color }},{{ $color }}cc)">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-black text-gray-900 leading-tight">{{ $module->name }}</h3>
                <p class="text-sm text-gray-400 mt-0.5">
                    {{ $module->code }}
                    @if($prof) · {{ $prof }} @endif
                    @if($grp) · {{ $grp }} @endif
                </p>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="cl-card p-3">
            <div class="tab-bar" x-data>
                <button class="tab-btn"
                        :class="$store.tab_{{ $module->id }} === 'annonces' ? 'active' : ''"
                        @click="$store.tab_{{ $module->id }} = 'annonces'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    Annonces
                </button>
                <button class="tab-btn"
                        :class="$store.tab_{{ $module->id }} === 'ressources' ? 'active' : ''"
                        @click="$store.tab_{{ $module->id }} = 'ressources'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Ressources
                </button>
                <button class="tab-btn"
                        :class="$store.tab_{{ $module->id }} === 'devoirs' ? 'active' : ''"
                        @click="$store.tab_{{ $module->id }} = 'devoirs'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/>
                    </svg>
                    Devoirs
                </button>
                <button class="tab-btn"
                        :class="$store.tab_{{ $module->id }} === 'discussion' ? 'active' : ''"
                        @click="$store.tab_{{ $module->id }} = 'discussion'">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    Discussion
                </button>
            </div>
        </div>

        {{-- ── TAB: ANNONCES ── --}}
        <div x-show="$store.tab_{{ $module->id }} === 'annonces'" x-cloak>

            {{-- Pinned --}}
            @foreach($pinned as $post)
            <div class="ann-card pinned">
                <p class="text-xs font-bold mb-2 flex items-center gap-1" style="color:#254ab3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    Épinglé
                </p>
                <h4 class="font-black text-gray-900 text-base mb-1.5">{{ $post->title }}</h4>
                <p class="text-sm text-gray-600 leading-relaxed mb-3">{{ $post->content }}</p>
                @if($post->attachments->isNotEmpty())
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach($post->attachments as $att)
                    @php
                        $m = strtolower($att->mime ?? '');
                        $isPdf = str_contains($m,'pdf');
                        $isZip = str_contains($m,'zip');
                        $ibg   = $isPdf ? '#ef4444' : ($isZip ? '#f59e0b' : '#8b5cf6');
                        $ilbl  = $isPdf ? 'PDF' : ($isZip ? 'ZIP' : 'DOC');
                    @endphp
                    <a href="{{ route('etudiant.classroom.download', $att) }}"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors"
                       style="background:{{ $ibg }}18; color:{{ $ibg }}; border:1px solid {{ $ibg }}33">
                        <span class="w-5 h-5 rounded flex items-center justify-center text-white text-[9px] font-black" style="background:{{ $ibg }}">{{ $ilbl }}</span>
                        {{ $att->name }}
                    </a>
                    @endforeach
                </div>
                @endif
                <p class="text-xs text-gray-400">{{ $post->user->name ?? $prof }} · {{ $post->created_at->format('Y-m-d') }}</p>
            </div>
            @endforeach

            {{-- Regular annonces --}}
            @forelse($regular as $post)
            @php $isDanger = str_contains(strtolower($post->title),'annul') || str_contains(strtolower($post->title),'urgent') || str_contains(strtolower($post->title),'important'); @endphp
            <div class="ann-card {{ $isDanger ? 'danger' : '' }}">
                @if($isDanger)
                <p class="text-xs font-bold mb-2 flex items-center gap-1 text-red-500">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Important
                </p>
                @endif
                <h4 class="font-black text-gray-900 text-base mb-1.5">{{ $post->title }}</h4>
                <p class="text-sm text-gray-600 leading-relaxed mb-3">{{ $post->content }}</p>
                @if($post->attachments->isNotEmpty())
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach($post->attachments as $att)
                    @php
                        $m   = strtolower($att->mime ?? '');
                        $ibg = str_contains($m,'pdf') ? '#ef4444' : (str_contains($m,'zip') ? '#f59e0b' : '#8b5cf6');
                        $il  = str_contains($m,'pdf') ? 'PDF' : (str_contains($m,'zip') ? 'ZIP' : 'DOC');
                    @endphp
                    <a href="{{ route('etudiant.classroom.download', $att) }}"
                       class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold"
                       style="background:{{ $ibg }}18; color:{{ $ibg }}; border:1px solid {{ $ibg }}33">
                        <span class="w-5 h-5 rounded flex items-center justify-center text-white text-[9px] font-black" style="background:{{ $ibg }}">{{ $il }}</span>
                        {{ $att->name }}
                    </a>
                    @endforeach
                </div>
                @endif
                <p class="text-xs text-gray-400">{{ $post->user->name ?? $prof }} · {{ $post->created_at->format('Y-m-d') }}</p>
            </div>
            @empty
            @if($pinned->isEmpty())
            <div class="cl-card p-10 text-center text-gray-400 text-sm">
                Aucune annonce pour ce cours.
            </div>
            @endif
            @endforelse
        </div>

        {{-- ── TAB: RESSOURCES ── --}}
        <div x-show="$store.tab_{{ $module->id }} === 'ressources'" x-cloak>
            <div class="cl-card overflow-hidden">
                @forelse($resources as $att)
                @php
                    $m    = strtolower($att->mime ?? '');
                    $isPdf = str_contains($m,'pdf');
                    $isZip = str_contains($m,'zip') || str_contains($m,'rar');
                    $isImg = str_contains($m,'image');
                    $isPpt = str_contains($m,'presentation') || str_contains($m,'powerpoint');
                    $isDoc = str_contains($m,'word') || str_contains($m,'document');
                    if ($isPdf)      { $ibg='#ef4444'; $il='PDF'; }
                    elseif ($isZip)  { $ibg='#f59e0b'; $il='ZIP'; }
                    elseif ($isImg)  { $ibg='#10b981'; $il='IMG'; }
                    elseif ($isPpt)  { $ibg='#f97316'; $il='PPT'; }
                    elseif ($isDoc)  { $ibg='#3b82f6'; $il='DOC'; }
                    else             { $ibg='#8b5cf6'; $il='FILE';}
                    $sizeKb  = $att->size ? round($att->size / 1024, 1) : null;
                    $sizeStr = $sizeKb ? ($sizeKb >= 1024 ? round($sizeKb/1024,1).' MB' : $sizeKb.' KB') : '';
                @endphp
                <a href="{{ route('etudiant.classroom.download', $att) }}"
                   class="res-row group">
                    <div class="res-badge" style="background:{{ $ibg }}1a; color:{{ $ibg }}; border:1.5px solid {{ $ibg }}44; font-size:.6rem">
                        {{ $il }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-900 group-hover:text-blue-700 truncate transition-colors">
                            {{ $att->name }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $sizeStr }}@if($sizeStr && $att->created_at) · @endif
                            {{ $att->created_at?->format('Y-m-d') }}
                        </p>
                    </div>
                    {{-- Download button --}}
                    <div class="w-8 h-8 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity flex-shrink-0"
                         style="background:#254ab322; color:#254ab3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </div>
                </a>
                @empty
                <div class="p-10 text-center text-sm text-gray-400">
                    Aucune ressource disponible pour ce cours.
                </div>
                @endforelse
            </div>
        </div>

        {{-- ── TAB: DEVOIRS ── --}}
        <div x-show="$store.tab_{{ $module->id }} === 'devoirs'" x-cloak>
            <div class="cl-card overflow-hidden">
                @forelse($mPosts->filter(fn($p) => !empty($p->devoirs ?? '')) as $post)
                <div class="dev-row">
                    <div class="dev-icon" style="background:#f59e0b1a">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color:#f59e0b">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-900">{{ $post->title }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $post->content }}</p>
                    </div>
                    <a href="{{ route('etudiant.classroom.show', $post) }}"
                       class="text-xs font-bold px-4 py-2 rounded-xl text-white flex-shrink-0 transition-colors"
                       style="background:#254ab3">
                        Voir
                    </a>
                </div>
                @empty
                {{-- Show posts as devoirs if none have devoirs field --}}
                @forelse($mPosts as $post)
                <div class="dev-row">
                    <div class="dev-icon" style="background:{{ $post->is_pinned ? '#254ab31a' : '#10b9811a' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                             style="color:{{ $post->is_pinned ? '#254ab3' : '#10b981' }}">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-900">{{ $post->title }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">Publié le : {{ $post->created_at->format('Y-m-d') }}</p>
                    </div>
                    <a href="{{ route('etudiant.classroom.show', $post) }}"
                       class="text-xs font-bold px-4 py-2 rounded-xl text-white flex-shrink-0"
                       style="background:#254ab3">
                        Voir
                    </a>
                </div>
                @empty
                <div class="p-10 text-center text-sm text-gray-400">
                    Aucun devoir pour ce cours.
                </div>
                @endforelse
                @endforelse
            </div>
        </div>

        {{-- ── TAB: DISCUSSION ── --}}
        <div x-show="$store.tab_{{ $module->id }} === 'discussion'" x-cloak>
            <div class="cl-card overflow-hidden flex flex-col" style="max-height:540px">
                {{-- Messages --}}
                <div class="flex-1 overflow-y-auto" id="disc-{{ $module->id }}">
                    @php $avatarColors = ['#254ab3','#10b981','#8b5cf6','#f59e0b','#ef4444','#0e7490']; $ucIdx = 0; @endphp
                    @forelse($allComments as $ci => $c)
                    @php
                        $uname  = optional($c['user'])->name ?? 'Étudiant';
                        $initials = strtoupper(substr($uname,0,1).(strlen($uname)>1 ? $uname[strrpos($uname,' ')+1] : ''));
                        $isProf = $c['user'] ? $c['user']->isProfesseur() : false;
                        $acBg   = $isProf ? '#10b981' : $avatarColors[$ci % count($avatarColors)];
                    @endphp
                    <div class="disc-msg">
                        <div class="disc-avatar" style="background:{{ $acBg }}">{{ $initials }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-sm font-bold text-gray-900">{{ $uname }}</span>
                                @if($isProf)
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" style="background:#10b9811a; color:#10b981">Prof</span>
                                @endif
                                <span class="text-xs text-gray-400">{{ $c['date']->format('Y-m-d H:i') }}</span>
                            </div>
                            <div class="disc-bubble">{{ $c['content'] }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="p-10 text-center text-sm text-gray-400">
                        Aucun message. Soyez le premier à participer !
                    </div>
                    @endforelse

                    {{-- Alpine dynamic messages --}}
                    <template x-for="msg in (disc_{{ $module->id }} ?? [])" :key="msg.id">
                        <div class="disc-msg flex-row-reverse">
                            <div class="disc-avatar" style="background:#254ab3">
                                {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col items-end">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="text-xs text-gray-400" x-text="msg.time"></span>
                                    <span class="text-sm font-bold text-gray-900">Moi</span>
                                </div>
                                <div class="disc-bubble text-right" style="background:#eef2ff; border-radius:12px 0 12px 12px" x-text="msg.text"></div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Input --}}
                @php $firstPost = $mPosts->first(); @endphp
                @if($firstPost)
                <form method="POST"
                      action="{{ route('etudiant.classroom.comment', $firstPost) }}"
                      class="disc-input-bar flex items-center gap-3"
                      @submit.prevent="submitDisc($event, {{ $module->id }})">
                    @csrf
                    <div class="disc-avatar flex-shrink-0" style="background:#254ab3; width:34px; height:34px; font-size:.7rem">
                        {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                    </div>
                    <input type="text" name="content" x-model="discInput_{{ $module->id }}"
                           placeholder="Écrire un message..."
                           class="flex-1 bg-gray-50 border border-gray-200 rounded-full px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all"
                           required>
                    <button type="submit"
                            class="w-9 h-9 rounded-full flex items-center justify-center text-white flex-shrink-0 transition-colors"
                            style="background:#254ab3">
                        <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        </div>

    </div>
    @endforeach

</div>
</div>
@endsection

@push('scripts')
<script>
/* ── Alpine global stores for tab state (one per module) ── */
document.addEventListener('alpine:init', () => {
    @foreach($modules as $module)
    Alpine.store('tab_{{ $module->id }}', 'annonces');
    @endforeach
});

/* ── Alpine component ── */
function classroomApp() {
    return {
        activeModule: {{ $selMod?->id ?? 'null' }},
        @foreach($modules as $module)
        disc_{{ $module->id }}: [],
        discInput_{{ $module->id }}: '',
        @endforeach

        submitDisc(event, moduleId) {
            const form = event.target;
            const input = form.querySelector('input[name="content"]');
            const val   = input.value.trim();
            if (!val) return;

            // Optimistic UI
            const key  = 'disc_' + moduleId;
            const ikey = 'discInput_' + moduleId;
            this[key].push({ id: Date.now(), text: val, time: new Date().toLocaleTimeString().substring(0,5) });
            this[ikey] = '';

            // Actual POST
            const fd = new FormData(form);
            fd.set('content', val);
            fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                body: fd
            });

            // Scroll
            setTimeout(() => {
                const disc = document.getElementById('disc-' + moduleId);
                if (disc) disc.scrollTop = disc.scrollHeight;
            }, 50);
        }
    }
}

/* ── Module switcher (updates URL & Alpine) ── */
function selectModule(id) {
    // Update URL without reload
    const url = new URL(window.location);
    url.searchParams.set('module', id);
    window.history.pushState({}, '', url);

    // Show/hide sections
    document.querySelectorAll('[id^="module-"]').forEach(el => {
        el.classList.toggle('hidden', el.id !== 'module-' + id);
    });

    // Highlight sidebar
    document.querySelectorAll('.course-item').forEach(el => {
        el.classList.toggle('active', el.getAttribute('onclick') === 'selectModule(' + id + ')');
    });

    // Update Alpine activeModule
    const app = Alpine.$data(document.querySelector('[x-data="classroomApp()"]'));
    if (app) app.activeModule = id;
}
</script>
@endpush
