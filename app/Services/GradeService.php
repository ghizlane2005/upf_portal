<?php

namespace App\Services;

use App\Models\Absence;

class GradeService
{
    /**
     * Note finale = ((CC1 + CC2) / 2 × 0.4) + Examen × 0.6
     */
    public function calculateFinal(?float $cc1, ?float $cc2, ?float $examen): ?float
    {
        if ($cc1 === null || $cc2 === null || $examen === null) {
            return null;
        }

        $ccAverage = ($cc1 + $cc2) / 2;

        return round(($ccAverage * 0.4) + ($examen * 0.6), 2);
    }

    public function letterGrade(?float $moyenne): string
    {
        if ($moyenne === null) {
            return '—';
        }

        return match (true) {
            $moyenne >= 16 => 'A',
            $moyenne >= 14 => 'B',
            $moyenne >= 12 => 'C',
            $moyenne >= 10 => 'D',
            default => 'F',
        };
    }

    /**
     * Calcule la pénalité liée aux absences non justifiées.
     * Déduit 0.25 pour chaque tranche de 2 absences.
     */
    public function calculateAbsencePenalty(int $userId, int $moduleId): array
    {
        $unjustifiedCount = Absence::where('user_id', $userId)
            ->where('module_id', $moduleId)
            ->where('status', 'non justifié')
            ->count();

        $penaltyMultiplier = floor($unjustifiedCount / 2);
        $penalty = $penaltyMultiplier * 0.25;

        return [
            'count' => $unjustifiedCount,
            'penalty' => $penalty
        ];
    }
}
