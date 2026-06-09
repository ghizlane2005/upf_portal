@extends('layouts.premium')
@section('title', 'Audit')
@section('page-title', 'Journal d\'audit')

@section('content')
<x-page-header title="Journal d'audit" />

<div class="glass-card overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="border-b dark:border-slate-700"><tr><th class="p-3 text-left">Date</th><th class="p-3 text-left">Utilisateur</th><th class="p-3 text-left">Action</th><th class="p-3 text-left">IP</th></tr></thead>
        <tbody>
            @foreach($logs as $log)
                <tr class="border-b dark:border-slate-800">
                    <td class="p-3">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ $log->user?->name ?? '—' }}</td>
                    <td class="p-3">{{ $log->action }}</td>
                    <td class="p-3">{{ $log->ip }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4">{{ $logs->links() }}</div>
</div>
@endsection
