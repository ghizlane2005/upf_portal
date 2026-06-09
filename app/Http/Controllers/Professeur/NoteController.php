<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Note;
use App\Models\User;
use App\Services\GradeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(Request $request): View
    {
        $search = $request->query('search');
        $groupId = $request->query('group');

        $moduleIds = \App\Models\Module::query()
            ->whereHas('professeurs', function ($query) {
                $query->where('users.id', Auth::id());
            })
            ->pluck('id');

        $groups = Groupe::query()->whereIn('module_id', $moduleIds)->orderBy('name')->get();

        $filieres = \App\Models\Filiere::query()
            ->whereHas('modules.professeurs', function ($query) {
                $query->where('users.id', Auth::id());
            })
            ->with(['modules' => function ($query) {
                $query->whereHas('professeurs', function ($q) {
                    $q->where('users.id', Auth::id());
                });
            }])
            ->get();

        return view('professeur.notes.index', compact('filieres', 'groups', 'search', 'groupId'));
    }

    public function edit(Module $module, Request $request): View
    {
        $this->authorizeModule($module);

        $search = $request->query('search');
        $groupId = $request->query('group');

        $studentIds = User::query()
            ->where('role', 'etudiant')
            ->whereHas('groupes', fn ($q) => $q->where('module_id', $module->id))
            ->pluck('id');

        $students = User::query()->whereIn('id', $studentIds)->orderBy('name');

        if ($search) {
            $students->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        if ($groupId) {
            $students->whereHas('groupes', fn ($q) => $q->where('groupes.id', $groupId));
        }

        $students = $students->get();

        $groups = Groupe::query()->where('module_id', $module->id)->orderBy('name')->get();

        $notes = Note::query()
            ->where('module_id', $module->id)
            ->whereIn('user_id', $studentIds)
            ->get()
            ->keyBy('user_id');

        return view('professeur.notes.edit', compact('module', 'students', 'notes', 'groups', 'search', 'groupId'));
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $this->authorizeModule(Module::findOrFail($request->input('module_id')));

        Note::query()->updateOrCreate(
            [
                'user_id' => $request->input('user_id'),
                'module_id' => $request->input('module_id'),
                'session' => $request->input('session'),
            ],
            [
                'cc1' => $request->input('cc1'),
                'cc2' => $request->input('cc2'),
                'examen' => $request->input('examen'),
                'annee_scolaire' => $request->input('annee_scolaire'),
            ]
        );

        return back()->with('success', 'Note enregistrée.');
    }

    public function update(UpdateNoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);

        $note->update($request->validated());

        return back()->with('success', 'Note mise à jour.');
    }

    private function authorizeModule(Module $module): void
    {
        abort_unless(
            Auth::user()->modulesEnseignes()->where('modules.id', $module->id)->exists(),
            403
        );
    }
}
