<?php

namespace App\Http\Controllers\Professeur;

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
        $entries = EmploiDuTemps::query()
            ->with(['module', 'groupe', 'salle', 'professeur'])
            ->where('professeur_id', Auth::id())
            ->get();

        if ($request->wantsJson()) {
            return response()->json(EmploiDuTempsCalendar::toFullCalendar($entries));
        }

        return view('professeur.emploi-du-temps.index');
    }
}
