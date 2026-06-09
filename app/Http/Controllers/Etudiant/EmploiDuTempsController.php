<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\EmploiDuTemps;
use App\Support\EmploiDuTempsCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $groupeIds = Auth::user()->groupes()->pluck('groupes.id');
        $moduleIds = Auth::user()->groupes()->pluck('module_id');

        $entries = EmploiDuTemps::query()
            ->with(['module', 'groupe', 'salle', 'professeur'])
            ->where(function ($q) use ($groupeIds, $moduleIds) {
                $q->whereIn('groupe_id', $groupeIds)
                    ->orWhereIn('module_id', $moduleIds);
            })
            ->get();

        if ($request->wantsJson()) {
            return response()->json(EmploiDuTempsCalendar::toFullCalendar($entries));
        }

        return view('etudiant.emploi-du-temps.index');
    }
}
