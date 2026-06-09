<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmploiDuTempsRequest;
use App\Http\Requests\UpdateEmploiDuTempsRequest;
use App\Models\EmploiDuTemps;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Salle;
use App\Models\User;
use App\Support\EmploiDuTempsCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $entries = EmploiDuTemps::query()
            ->with(['module', 'groupe', 'salle', 'professeur'])
            ->get();

        if ($request->wantsJson()) {
            return response()->json(EmploiDuTempsCalendar::toFullCalendar($entries));
        }

        $modules = Module::query()->orderBy('name')->get();
        $groupes = Groupe::query()->with('module')->get();
        $salles = Salle::query()->orderBy('name')->get();
        $professeurs = User::query()->where('role', 'professeur')->orderBy('name')->get();

        return view('admin.emploi-du-temps.index', compact('modules', 'groupes', 'salles', 'professeurs'));
    }

    public function store(StoreEmploiDuTempsRequest $request): JsonResponse
    {
        $edt = EmploiDuTemps::query()->create($request->validated());
        $edt->load(['module', 'groupe', 'salle', 'professeur']);

        return response()->json([
            'message' => 'Créneau ajouté.',
            'event' => EmploiDuTempsCalendar::toFullCalendar(collect([$edt]))[0],
        ], 201);
    }

    public function update(UpdateEmploiDuTempsRequest $request, EmploiDuTemps $emploiDuTemps): JsonResponse
    {
        $emploiDuTemps->update($request->validated());
        $emploiDuTemps->load(['module', 'groupe', 'salle', 'professeur']);

        return response()->json([
            'message' => 'Créneau mis à jour.',
            'event' => EmploiDuTempsCalendar::toFullCalendar(collect([$emploiDuTemps]))[0],
        ]);
    }

    public function destroy(EmploiDuTemps $emploiDuTemps): JsonResponse
    {
        $emploiDuTemps->delete();

        return response()->json(['message' => 'Créneau supprimé.']);
    }
}
