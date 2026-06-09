@php
$links = [
    ['route' => 'etudiant.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Tableau de bord'],
    ['route' => 'etudiant.notes.index', 'icon' => 'clipboard-list', 'label' => 'Mes notes'],
    ['route' => 'etudiant.absences.index', 'icon' => 'user-x', 'label' => 'Absences'],
    ['route' => 'etudiant.classroom.index', 'icon' => 'message-square', 'label' => 'Classroom'],
    ['route' => 'etudiant.emploi-du-temps.index', 'icon' => 'calendar', 'label' => 'Emploi du temps'],
    ['route' => 'etudiant.demandes.index', 'icon' => 'file-text', 'label' => 'Demandes'],
    ['route' => 'etudiant.historique.index', 'icon' => 'history', 'label' => 'Historique'],
];
@endphp
@foreach($links as $link)
    <a href="{{ route($link['route']) }}" class="nav-link {{ request()->routeIs($link['route'].'*') ? 'nav-link-active' : '' }}">
        <i data-lucide="{{ $link['icon'] }}" class="h-4 w-4"></i>
        {{ $link['label'] }}
    </a>
@endforeach
