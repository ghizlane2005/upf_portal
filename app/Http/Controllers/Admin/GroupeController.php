<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesCrudResponse;
use App\Http\Controllers\Controller;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupeController extends Controller
{
    use HandlesCrudResponse;

    public function index(): View
    {
        $groupes = Groupe::query()
            ->with(['module.filiere', 'users'])
            ->latest()
            ->paginate(20);

        $modules  = Module::query()->with('filiere')->orderBy('name')->get();
        $etudiants = User::query()->where('role', 'etudiant')->orderBy('name')->get();

        return view('admin.groupes.index', compact('groupes', 'modules', 'etudiants'));
    }

    public function create(): View
    {
        $modules = Module::query()->with('filiere')->orderBy('name')->get();
        $etudiants = User::query()->where('role', 'etudiant')->orderBy('name')->get();

        return view('admin.groupes.create', compact('modules', 'etudiants'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'etudiants' => ['nullable', 'array'],
            'etudiants.*' => ['exists:users,id'],
        ]);

        $groupe = Groupe::query()->create(collect($validated)->except('etudiants')->all());
        $groupe->users()->sync($request->input('etudiants', []));

        return $this->crudSuccess($request, 'Groupe créé.', 'admin.groupes.index');
    }

    public function edit(Groupe $groupe): View
    {
        $modules = Module::query()->with('filiere')->orderBy('name')->get();
        $etudiants = User::query()->where('role', 'etudiant')->orderBy('name')->get();

        return view('admin.groupes.edit', compact('groupe', 'modules', 'etudiants'));
    }

    public function update(Request $request, Groupe $groupe): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'etudiants' => ['nullable', 'array'],
            'etudiants.*' => ['exists:users,id'],
        ]);

        $groupe->update(collect($validated)->except('etudiants')->all());
        $groupe->users()->sync($request->input('etudiants', []));

        return $this->crudSuccess($request, 'Groupe mis à jour.', 'admin.groupes.index');
    }

    public function syncEtudiants(Request $request, Groupe $groupe): RedirectResponse
    {
        $request->validate([
            'etudiants'   => ['nullable', 'array'],
            'etudiants.*' => ['exists:users,id'],
        ]);

        $groupe->users()->sync($request->input('etudiants', []));

        return back()->with('success', "Étudiants du groupe « {$groupe->name} » mis à jour.");
    }

    public function destroy(Groupe $groupe): RedirectResponse
    {
        $groupe->delete();

        return redirect()->route('admin.groupes.index')->with('success', 'Groupe supprimé.');
    }
}
