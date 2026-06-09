<?php

namespace App\Support;

use App\Models\EmploiDuTemps;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EmploiDuTempsCalendar
{
    /**
     * Convertit les entrées EDT en événements FullCalendar récurrents.
     * Utilise `daysOfWeek` pour que chaque cours s'affiche toutes les semaines.
     *
     * @param  Collection<int, EmploiDuTemps>  $entries
     * @return list<array<string, mixed>>
     */
    public static function toFullCalendar(Collection $entries, ?Carbon $weekStart = null): array
    {
        // Mapping ISO day (1=lundi) → FullCalendar day (0=dimanche, 1=lundi…)
        // FullCalendar: 0=Sun, 1=Mon, 2=Tue, 3=Wed, 4=Thu, 5=Fri, 6=Sat
        // Notre DB:      1=Lun, 2=Mar, 3=Mer, 4=Jeu, 5=Ven, 6=Sam, 7=Dim

        $dayMap = [1=>1, 2=>2, 3=>3, 4=>4, 5=>5, 6=>6, 7=>0];

        $typeColors = [
            'cours' => ['bg' => '#254ab3', 'border' => '#1a3585', 'text' => '#fff'],
            'td'    => ['bg' => '#059669', 'border' => '#047857', 'text' => '#fff'],
            'tp'    => ['bg' => '#d97706', 'border' => '#b45309', 'text' => '#fff'],
        ];

        return $entries->map(function (EmploiDuTemps $edt) use ($dayMap, $typeColors) {

            $fcDay  = $dayMap[$edt->day_of_week] ?? 1;
            $start  = Carbon::parse($edt->start_time)->format('H:i:s');
            $end    = Carbon::parse($edt->end_time)->format('H:i:s');

            $colors = $typeColors[$edt->type] ?? ['bg'=>'#64748b','border'=>'#475569','text'=>'#fff'];

            $moduleLabel = $edt->module?->name ?? 'Cours';
            $salleLabel  = $edt->salle?->name   ?? '';
            $groupeLabel = $edt->groupe?->name  ?? '';
            $typeLabel   = strtoupper($edt->type ?? 'COURS');

            return [
                'id'            => $edt->id,
                'title'         => "{$typeLabel} — {$moduleLabel}",
                'daysOfWeek'    => [$fcDay],          // récurrent chaque semaine
                'startTime'     => $start,
                'endTime'       => $end,
                'startRecur'    => '2025-09-01',       // début de l'année scolaire
                'endRecur'      => '2026-07-31',       // fin de l'année scolaire
                'backgroundColor'  => $colors['bg'],
                'borderColor'      => $colors['border'],
                'textColor'        => $colors['text'],
                'extendedProps' => [
                    'module'     => $moduleLabel,
                    'groupe'     => $groupeLabel,
                    'salle'      => $salleLabel,
                    'professeur' => $edt->professeur?->name ?? '',
                    'type'       => $edt->type ?? 'cours',
                    'credits'    => $edt->module?->credits ?? '',
                ],
            ];
        })->values()->all();
    }
}
