@php
$links = [
    ['route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Tableau de bord'],
    ['route' => 'admin.users.index', 'icon' => 'users', 'label' => 'Utilisateurs'],
    ['route' => 'admin.filieres.index', 'icon' => 'layers', 'label' => 'Filières'],
    ['route' => 'admin.modules.index', 'icon' => 'book-open', 'label' => 'Modules'],
    ['route' => 'admin.groupes.index', 'icon' => 'users-round', 'label' => 'Groupes'],
    ['route' => 'admin.salles.index', 'icon' => 'building-2', 'label' => 'Salles'],
    ['route' => 'admin.emploi-du-temps.index', 'icon' => 'calendar', 'label' => 'Emploi du temps'],
    ['route' => 'admin.demandes.index', 'icon' => 'file-text', 'label' => 'Demandes'],
    ['route' => 'admin.reservations.index', 'icon' => 'door-open', 'label' => 'Réservations'],
    ['route' => 'admin.absences.index', 'icon' => 'user-x', 'label' => 'Absences'],
    ['route' => 'admin.notes.index', 'icon' => 'graduation-cap', 'label' => 'Suivi des notes'],
    ['route' => 'admin.audit-logs.index', 'icon' => 'shield', 'label' => 'Audit'],
];
@endphp
@foreach($links as $link)
    <a href="{{ route($link['route']) }}" class="nav-link {{ request()->routeIs(str_replace('.index', '.*', $link['route'])) || request()->routeIs($link['route']) ? 'nav-link-active' : '' }}">
        <i data-lucide="{{ $link['icon'] }}" class="h-4 w-4"></i>
        {{ $link['label'] }}
    </a>
@endforeach
