@extends('layouts.professeur')
@section('title', 'Réservations')
@section('page-title', 'Réservations de salles')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="glass-card p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
         style="border-top:3px solid #ef4444">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Réservations de salles</h2>
            <p class="text-sm text-slate-500 mt-1">Demandez une salle pour vos cours, TD ou réunions.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold" style="background:#fef2f2; color:#ef4444">
                {{ $reservations->where('status','pending')->count() }} en attente
            </span>
            <span class="px-3 py-1.5 rounded-full text-xs font-bold" style="background:#e6f9f3; color:#00a36c">
                {{ $reservations->where('status','approved')->count() }} approuvées
            </span>
        </div>
    </div>

    {{-- New reservation form --}}
    <div class="glass-card p-6" style="border-top:3px solid #00a36c">
        <h3 class="font-bold text-slate-900 mb-5 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="color:#00a36c">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle demande de réservation
        </h3>
        <form method="POST" action="{{ route('professeur.reservations.store') }}"
              class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Bâtiment</label>
                <select id="batiment-select" class="input-pro">
                    <option value="">— Tous les bâtiments —</option>
                    @foreach($batiments as $bat)
                        <option value="{{ $bat }}">{{ $bat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Salle <span class="text-red-500">*</span></label>
                <select name="salle_id" id="salle-select" class="input-pro" required>
                    <option value="">— Sélectionner —</option>
                    @foreach($salles as $s)
                        <option value="{{ $s->id }}" data-batiment="{{ $s->batiment ?? '' }}">
                            {{ $s->name }} (cap. {{ $s->capacity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Titre <span class="text-red-500">*</span></label>
                <input type="text" name="title" class="input-pro" placeholder="Ex: TD Informatique" required>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Début <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="start_at" class="input-pro" required>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Fin <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="end_at" class="input-pro" required>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Motif</label>
                <input type="text" name="purpose" class="input-pro" placeholder="Raison (optionnel)">
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <button type="submit" class="btn-pro-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Envoyer la demande
                </button>
            </div>
        </form>
    </div>

    {{-- Reservations list --}}
    <div class="glass-card overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="font-bold text-slate-900">Mes réservations</h3>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($reservations as $r)
                <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 text-white"
                             style="background:{{ $r->status === 'approved' ? '#00a36c' : ($r->status === 'rejected' ? '#ef4444' : '#f59e0b') }}">
                            @if($r->status === 'approved')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @elseif($r->status === 'rejected')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900">{{ $r->title }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">
                                {{ $r->salle->name ?? 'Salle inconnue' }} ·
                                {{ \Carbon\Carbon::parse($r->start_at)->format('d/m/Y H:i') }} →
                                {{ \Carbon\Carbon::parse($r->end_at)->format('H:i') }}
                            </p>
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-full text-xs font-bold flex-shrink-0"
                          style="{{ $r->status === 'approved' ? 'background:#e6f9f3;color:#00a36c' : ($r->status === 'rejected' ? 'background:#fef2f2;color:#ef4444' : 'background:#fff7ed;color:#f59e0b') }}">
                        {{ ucfirst($r->status) }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-12 text-center">
                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                    </svg>
                    <p class="text-slate-400 text-sm">Aucune réservation pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{ $reservations->links() }}

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const batimentSelect = document.getElementById('batiment-select');
    const salleSelect = document.getElementById('salle-select');
    if (!batimentSelect || !salleSelect) return;

    const allOptions = Array.from(salleSelect.options).filter(o => o.value !== '');

    batimentSelect.addEventListener('change', function() {
        const selected = this.value;
        allOptions.forEach(opt => {
            const match = selected === '' || opt.dataset.batiment === selected;
            opt.style.display = match ? '' : 'none';
            opt.disabled = !match;
        });
        salleSelect.value = '';
    });
});
</script>
@endpush
