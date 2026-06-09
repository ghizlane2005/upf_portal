@php
$links = [
    ['route' => 'professeur.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Tableau de bord'],
    ['route' => 'professeur.notes.index', 'icon' => 'clipboard-list', 'label' => 'Notes'],
    ['route' => 'professeur.absences.index', 'icon' => 'user-x', 'label' => 'Absences'],
    ['route' => 'professeur.cahier-textes.index', 'icon' => 'notebook', 'label' => 'Cahier de texte'],
    ['route' => 'professeur.classroom.index', 'icon' => 'message-square', 'label' => 'Classroom'],
    ['route' => 'professeur.reservations.index', 'icon' => 'door-open', 'label' => 'Réservations'],
    ['route' => 'professeur.emploi-du-temps.index', 'icon' => 'calendar', 'label' => 'Emploi du temps'],
];
@endphp
@foreach($links as $link)
    <a href="{{ route($link['route']) }}" class="nav-link {{ request()->routeIs($link['route'].'*') ? 'nav-link-active' : '' }}">
        <i data-lucide="{{ $link['icon'] }}" class="h-4 w-4"></i>
        {{ $link['label'] }}
    </a>
@endforeach
