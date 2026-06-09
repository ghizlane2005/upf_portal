<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesCrudResponse;
use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FiliereController extends Controller
{
    use HandlesCrudResponse;

    public function index(): View
    {
        $filieres = Filiere::query()
            ->with(['modules' => function ($query) {
                $query->orderBy('name');
            }])
            ->withCount('modules')
            ->latest()
            ->paginate(12);

        return view('admin.filieres.index', compact('filieres'));
    }

    public function create(): View
    {
        return view('admin.filieres.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:filieres,code'],
            'description' => ['nullable', 'string'],
            'niveau' => ['required', 'string', 'max:50'],
        ]);

        Filiere::query()->create($validated);

        return $this->crudSuccess($request, 'Filière créée.', 'admin.filieres.index');
    }

    public function edit(Filiere $filiere): View
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:filieres,code,'.$filiere->id],
            'description' => ['nullable', 'string'],
            'niveau' => ['required', 'string', 'max:50'],
        ]);

        $filiere->update($validated);

        return $this->crudSuccess($request, 'Filière mise à jour.', 'admin.filieres.index');
    }

    public function destroy(Filiere $filiere): RedirectResponse
    {
        $filiere->delete();

        return redirect()->route('admin.filieres.index')->with('success', 'Filière supprimée.');
    }
}
