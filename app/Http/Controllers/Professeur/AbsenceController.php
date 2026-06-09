<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsenceRequest;
use App\Models\Absence;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AbsenceController extends Controller
{
    public function index(Request $request): View
    {
        $user = User::findOrFail(Auth::id());

        $moduleIds = $user->modulesEnseignes()->pluck('id');
        $search = $request->query('search');
        $groupId = $request->query('group');

        $absencesQuery = Absence::query()
            ->with(['user.groupes', 'module.filiere', 'justificatifs'])
            ->whereIn('module_id', $moduleIds);

        if ($search) {
            $absencesQuery->whereHas('user', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        if ($groupId) {
            $absencesQuery->whereHas('user.groupes', function ($query) use ($groupId) {
                $query->where('groupes.id', $groupId);
            });
        }

        $absences = (clone $absencesQuery)->latest()->paginate(15)->withQueryString();

        $groups = Groupe::query()
            ->whereIn('module_id', $moduleIds)
            ->orderBy('name')
            ->get();

        $summary = (clone $absencesQuery)->get()->groupBy('user_id')->map(function ($items) {
            $user = $items->first()->user;
            $justified = $items->whereIn('status', ['justifiée', 'validé', 'validée'])->count();
            $unjustified = $items->whereNotIn('status', ['justifiée', 'validé', 'validée'])->count();
            $status = $items->last()->status;

            return [
                'user' => $user,
                'total_abs' => $items->count(),
                'justified' => $justified,
                'unjustified' => $unjustified,
                'status' => ucfirst(str_replace('_', ' ', $status)),
            ];
        });

        $requests = (clone $absencesQuery)
            ->where('status', 'en_attente')
            ->latest()
            ->take(6)
            ->get();

        $filieres = Filiere::query()
            ->whereHas('modules', fn ($query) => $query->whereIn('id', $moduleIds))
            ->with(['modules.groupes', 'etudiants'])
            ->get();

        $modules = $user->modulesEnseignes()->orderBy('name')->get();

        return view('professeur.absences.index', compact('absences', 'modules', 'groups', 'filieres', 'summary', 'requests', 'search', 'groupId'));
    }

    public function store(StoreAbsenceRequest $request): RedirectResponse
    {
        $module = Module::findOrFail($request->input('module_id'));
        /** @var User $user */
        $user = Auth::user();
        abort_unless(
            $user && $user->modulesEnseignes()->where('modules.id', $module->id)->exists(),
            403
        );

        Absence::query()->create([
            'user_id' => $request->input('user_id'),
            'module_id' => $module->id,
            'date' => $request->input('date'),
            'motif' => $request->input('motif'),
            'status' => 'en_attente',
        ]);

        return back()->with('success', 'Absence enregistrée.');
    }

    public function validate(Absence $absence): RedirectResponse
    {
        // Vérifier que ce module appartient bien au professeur connecté
        abort_unless(
            Auth::user()->modulesEnseignes()->where('modules.id', $absence->module_id)->exists(),
            403
        );

        $absence->update(['status' => 'justifiée']);

        return back()->with('success', 'Absence validée avec succès.');
    }

    public function reject(Absence $absence): RedirectResponse
    {
        abort_unless(
            Auth::user()->modulesEnseignes()->where('modules.id', $absence->module_id)->exists(),
            403
        );

        $absence->update(['status' => 'non justifié']);

        return back()->with('success', 'Absence rejetée.');
    }
}
