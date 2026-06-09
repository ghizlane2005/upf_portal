@extends('layouts.professeur')
@section('title', 'Emploi du temps')
@section('page-title', 'Mon emploi du temps')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="glass-card p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
         style="border-top:3px solid #254ab3">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Emploi du temps</h2>
            <p class="text-sm text-slate-500 mt-1">Vue calendrier de vos cours, TD et TP.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            <span class="px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background:#eef2ff; color:#254ab3">
                <span class="w-2 h-2 rounded-full" style="background:#254ab3"></span> Cours
            </span>
            <span class="px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background:#e6f9f3; color:#00a36c">
                <span class="w-2 h-2 rounded-full" style="background:#00a36c"></span> TD
            </span>
            <span class="px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background:#fff7ed; color:#f59e0b">
                <span class="w-2 h-2 rounded-full" style="background:#f59e0b"></span> TP
            </span>
        </div>
    </div>

    {{-- Calendar --}}
    <div class="glass-card p-4 sm:p-6">
        @include('partials.fullcalendar', ['eventsUrl' => route('professeur.emploi-du-temps.index')])
    </div>

</div>
@endsection
