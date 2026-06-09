@extends('layouts.premium')

@section('title', 'Gestion des utilisateurs - Admin')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
<div class="space-y-6"
     x-data="{
         showAddModal: {{ $errors->any() || request('action') === 'create' ? 'true' : 'false' }}
     }">

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="?role=etudiant"
           class="bg-white rounded-2xl p-5 shadow-sm border flex items-center gap-4 cursor-pointer transition-all {{ request('role') === 'etudiant' ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-gray-100 hover:border-blue-200' }}">
            <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">{{ $stats['etudiant'] }}</div>
            <div class="font-medium text-gray-500">Étudiants</div>
        </a>
        <a href="?role=professeur"
           class="bg-white rounded-2xl p-5 shadow-sm border flex items-center gap-4 cursor-pointer transition-all {{ request('role') === 'professeur' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-gray-100 hover:border-emerald-200' }}">
            <div class="bg-emerald-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">{{ $stats['professeur'] }}</div>
            <div class="font-medium text-gray-500">Professeurs</div>
        </a>
        <a href="?role=admin"
           class="bg-white rounded-2xl p-5 shadow-sm border flex items-center gap-4 cursor-pointer transition-all {{ request('role') === 'admin' ? 'border-purple-500 ring-2 ring-purple-500/20' : 'border-gray-100 hover:border-purple-200' }}">
            <div class="bg-purple-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold shadow-sm text-lg">{{ $stats['admin'] }}</div>
            <div class="font-medium text-gray-500">Administrateurs</div>
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <!-- Toolbar -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="p-4 border-b border-gray-100 flex flex-col md:flex-row gap-4 justify-between bg-white">
            <div class="relative flex-1 max-w-md">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Chercher par nom, email, matricule..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all" onchange="this.form.submit()">
            </div>
            <div class="flex items-center gap-3">
                <select name="role" class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none" onchange="this.form.submit()">
                    <option value="">Tous les rôles</option>
                    <option value="etudiant" {{ request('role') === 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                    <option value="professeur" {{ request('role') === 'professeur' ? 'selected' : '' }}>Professeur</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrateur</option>
                </select>
                <button type="button" @click="showAddModal = true"
                        class="px-5 py-2.5 bg-[#254ab3] text-white font-bold rounded-xl shadow-sm hover:bg-blue-800 transition-colors text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Ajouter
                </button>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Utilisateur</th>
                        <th class="px-6 py-4">Matricule</th>
                        <th class="px-6 py-4 text-center">Rôle</th>
                        <th class="px-6 py-4 text-center">Département/Filière</th>
                        <th class="px-6 py-4 text-center">Statut</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $u)
                    @php
                        $roleLabel = match($u->role->value) { 'etudiant'=>'Étudiant','professeur'=>'Professeur','admin'=>'Admin',default=>ucfirst($u->role->value) };
                        $roleCls   = match($u->role->value) { 'etudiant'=>'bg-blue-50 text-blue-700','professeur'=>'bg-emerald-50 text-emerald-700','admin'=>'bg-purple-50 text-purple-700',default=>'bg-gray-50 text-gray-700' };
                        $avatarCls = match($u->role->value) { 'etudiant'=>'bg-blue-600','professeur'=>'bg-emerald-500','admin'=>'bg-purple-500',default=>'bg-gray-600' };
                        $words = explode(' ', trim($u->name));
                        $initials = count($words)>=2 ? strtoupper(substr($words[0],0,1).substr($words[1],0,1)) : strtoupper(substr($u->name,0,2));
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full text-white font-bold flex items-center justify-center text-sm shadow-sm {{ $avatarCls }}">{{ $initials }}</div>
                                <div>
                                    <div class="font-bold text-gray-900 text-sm">{{ $u->name }}</div>
                                    <div class="text-xs text-gray-500 font-medium mt-0.5">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs font-bold text-gray-500">{{ $u->matricule ?? '—' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg font-bold text-xs {{ $roleCls }}">{{ $roleLabel }}</span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500 font-medium">{{ $u->filiere?->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg font-bold text-xs {{ $u->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $u->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $u) }}"
                                   class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Modifier">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST"
                                      onsubmit="return confirm('Supprimer {{ addslashes($u->name) }} ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Supprimer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Aucun utilisateur trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    {{-- ══════════════════════════════════
         MODAL AJOUTER UN UTILISATEUR
    ══════════════════════════════════════ --}}
    <div x-show="showAddModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
         style="display:none"
         @keydown.escape.window="showAddModal = false">

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showAddModal = false"></div>

        {{-- Panel --}}
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden z-10 my-8"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4">

            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-gray-900">Ajouter un utilisateur</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Créez un nouveau compte UPF</p>
                    </div>
                </div>
                <button type="button" @click="showAddModal = false"
                        class="w-8 h-8 rounded-xl flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('admin.users.store') }}" class="px-6 py-5 space-y-4">
                @csrf

                {{-- Errors summary --}}
                @if($errors->any())
                <div class="rounded-xl p-4 bg-red-50 border border-red-200">
                    <p class="text-sm font-bold text-red-700 mb-1 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Corrigez les erreurs suivantes :
                    </p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                        <li class="text-xs text-red-600">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Nom --}}
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                        Nom complet <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 border rounded-xl text-sm outline-none transition-all
                                  {{ $errors->has('name') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:border-blue-400' }}"
                           placeholder="ex: Jean Dupont">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 border rounded-xl text-sm outline-none transition-all
                                  {{ $errors->has('email') ? 'border-red-400 bg-red-50 focus:ring-red-300' : 'border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:border-blue-400' }}"
                           placeholder="ex: jean.dupont@univ.ma">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Password --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                            Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2.5 border rounded-xl text-sm outline-none transition-all
                                      {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:border-blue-400' }}"
                               placeholder="Min. 8 caractères">
                        @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                            Confirmation <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-2.5 border border-gray-200 bg-gray-50 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all"
                               placeholder="Répéter le mot de passe">
                    </div>
                </div>

                {{-- Rôle + Matricule --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                            Rôle <span class="text-red-500">*</span>
                        </label>
                        <select name="role" required
                                class="w-full px-4 py-2.5 border rounded-xl text-sm outline-none transition-all
                                       {{ $errors->has('role') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:border-blue-400' }}">
                            <option value="">— Choisir —</option>
                            @foreach(\App\Enums\UserRole::cases() as $r)
                            <option value="{{ $r->value }}" {{ old('role') === $r->value ? 'selected' : '' }}>
                                {{ ucfirst($r->value) }}
                            </option>
                            @endforeach
                        </select>
                        @error('role')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                            Matricule
                        </label>
                        <input type="text" name="matricule" value="{{ old('matricule') }}"
                               class="w-full px-4 py-2.5 border rounded-xl text-sm outline-none transition-all font-mono
                                      {{ $errors->has('matricule') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:border-blue-400' }}"
                               placeholder="ex: ETU-2026-001">
                        @error('matricule')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Téléphone + Actif --}}
                <div class="grid grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">
                            Téléphone
                        </label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-2.5 border border-gray-200 bg-gray-50 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all"
                               placeholder="ex: 0600000000">
                    </div>
                    <div class="flex items-center gap-3 pb-2.5">
                        <input type="checkbox" name="is_active" value="1"
                               id="is_active_create"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded accent-blue-600">
                        <label for="is_active_create" class="text-sm font-semibold text-gray-700 cursor-pointer">
                            Compte actif
                        </label>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showAddModal = false"
                            class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-bold text-white shadow-sm transition-colors flex items-center gap-2"
                            style="background:#254ab3"
                            onmouseover="this.style.background='#1a3585'"
                            onmouseout="this.style.background='#254ab3'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Créer l'utilisateur
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
