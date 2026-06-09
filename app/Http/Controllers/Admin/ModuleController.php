<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesCrudResponse;
use App\Http\Controllers\Controller;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuleController extends Controller
{
    use HandlesCrudResponse;

    public function index(): View
    {
        $filieres = Filiere::query()
            ->with(['modules' => function ($query) {
                $query->orderBy('semester')->orderBy('name')->with('professeurs');
            }])
            ->orderBy('name')
            ->get();

        $professeurs = User::query()->where('role', 'professeur')->orderBy('name')->get();

        return view('admin.modules.index', compact('filieres', 'professeurs'));
    }

    public function create(): View
    {
        $filieres = Filiere::query()->orderBy('name')->get();
        $professeurs = User::query()->where('role', 'professeur')->orderBy('name')->get();

        return view('admin.modules.create', compact('filieres', 'professeurs'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'name'       => ['required', 'string', 'max:255'],
            'code'       => [
                'required', 'string', 'max:50',
                \Illuminate\Validation\Rule::unique('modules')->where('filiere_id', $request->input('filiere_id')),
            ],
            'credits'    => ['required', 'integer', 'min:1', 'max:30'],
            'semester'   => ['required', 'integer', 'min:1', 'max:10'],
            'professeurs'   => ['nullable', 'array'],
            'professeurs.*' => ['exists:users,id'],
        ], [
            'code.unique' => 'Ce code existe déjà pour cette filière. Choisissez un code différent.',
        ]);

        $module = Module::query()->create(collect($validated)->except('professeurs')->all());
        $module->professeurs()->sync($request->input('professeurs', []));

        return $this->crudSuccess($request, 'Module créé.', 'admin.modules.index');
    }

    public function edit(Module $module): View
    {
        $module->load('professeurs');
        $filieres = Filiere::query()->orderBy('name')->get();
        $professeurs = User::query()->where('role', 'professeur')->orderBy('name')->get();

        return view('admin.modules.edit', compact('module', 'filieres', 'professeurs'));
    }

    public function update(Request $request, Module $module): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'filiere_id' => ['required', 'exists:filieres,id'],
            'name'       => ['required', 'string', 'max:255'],
            'code'       => [
                'required', 'string', 'max:50',
                \Illuminate\Validation\Rule::unique('modules')
                    ->where('filiere_id', $request->input('filiere_id'))
                    ->ignore($module->id),
            ],
            'credits'    => ['required', 'integer', 'min:1', 'max:30'],
            'semester'   => ['required', 'integer', 'min:1', 'max:10'],
            'professeurs'   => ['nullable', 'array'],
            'professeurs.*' => ['exists:users,id'],
        ], [
            'code.unique' => 'Ce code existe déjà pour cette filière. Choisissez un code différent.',
        ]);

        $module->update(collect($validated)->except('professeurs')->all());
        $module->professeurs()->sync($request->input('professeurs', []));

        return $this->crudSuccess($request, 'Module mis à jour.', 'admin.modules.index');
    }

    public function destroy(Module $module): RedirectResponse
    {
        $module->delete();

        return redirect()->route('admin.modules.index')->with('success', 'Module supprimé.');
    }
}
