<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Support\EmploiDuTempsCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmploiDuTempsController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = EmploiDuTemps::query()->with(['module', 'groupe', 'salle', 'professeur']);

        if ($request->user()->isProfesseur()) {
            $query->where('professeur_id', $request->user()->id);
        } elseif ($request->user()->isEtudiant()) {
            $groupeIds = $request->user()->groupes()->pluck('groupes.id');
            $moduleIds = $request->user()->groupes()->pluck('module_id');
            $query->where(function ($q) use ($groupeIds, $moduleIds) {
                $q->whereIn('groupe_id', $groupeIds)
                    ->orWhereIn('module_id', $moduleIds);
            });
        }

        $entries = $query->get();

        return $this->success(EmploiDuTempsCalendar::toFullCalendar($entries));
    }
}
