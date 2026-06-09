<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesCrudResponse;
use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalleController extends Controller
{
    use HandlesCrudResponse;

    public function index(): View
    {
        $salles = Salle::query()->latest()->paginate(12);

        return view('admin.salles.index', compact('salles'));
    }

    public function create(): View
    {
        return view('admin.salles.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:salles,code'],
            'capacity' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', 'max:50'],
            'equipment' => ['nullable', 'string'],
        ]);

        Salle::query()->create($validated);

        return $this->crudSuccess($request, 'Salle créée.', 'admin.salles.index');
    }

    public function edit(Salle $salle): View
    {
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:salles,code,'.$salle->id],
            'capacity' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', 'max:50'],
            'equipment' => ['nullable', 'string'],
        ]);

        $salle->update($validated);

        return $this->crudSuccess($request, 'Salle mise à jour.', 'admin.salles.index');
    }

    public function destroy(Salle $salle): RedirectResponse
    {
        $salle->delete();

        return redirect()->route('admin.salles.index')->with('success', 'Salle supprimée.');
    }
}
