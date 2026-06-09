<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Concerns\HandlesCrudResponse;
use App\Http\Controllers\Controller;
use App\Models\CahierTexte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CahierTexteController extends Controller
{
    use HandlesCrudResponse;

    public function index(): View
    {
        $entries = CahierTexte::query()
            ->with('module')
            ->where('professeur_id', Auth::id())
            ->latest('date')
            ->paginate(12);

        $modules = Auth::user()->modulesEnseignes()->orderBy('name')->get();

        return view('professeur.cahier-textes.index', compact('entries', 'modules'));
    }

    public function create(): View
    {
        $modules = Auth::user()->modulesEnseignes()->orderBy('name')->get();

        return view('professeur.cahier-textes.create', compact('modules'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'date' => ['required', 'date'],
            'contenu' => ['required', 'string'],
            'devoirs' => ['nullable', 'string'],
        ]);

        abort_unless(
            Auth::user()->modulesEnseignes()->where('modules.id', $validated['module_id'])->exists(),
            403
        );

        CahierTexte::query()->create([
            ...$validated,
            'professeur_id' => Auth::id(),
        ]);

        return $this->crudSuccess($request, 'Entrée ajoutée au cahier de texte.', 'professeur.cahier-textes.index');
    }

    public function edit(CahierTexte $cahierTexte): View
    {
        $this->authorizeEntry($cahierTexte);
        $modules = Auth::user()->modulesEnseignes()->orderBy('name')->get();

        return view('professeur.cahier-textes.edit', compact('cahierTexte', 'modules'));
    }

    public function update(Request $request, CahierTexte $cahierTexte): RedirectResponse|JsonResponse
    {
        $this->authorizeEntry($cahierTexte);

        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'date' => ['required', 'date'],
            'contenu' => ['required', 'string'],
            'devoirs' => ['nullable', 'string'],
        ]);

        $cahierTexte->update($validated);

        return $this->crudSuccess($request, 'Entrée mise à jour.', 'professeur.cahier-textes.index');
    }

    public function destroy(CahierTexte $cahierTexte): RedirectResponse
    {
        $this->authorizeEntry($cahierTexte);
        $cahierTexte->delete();

        return redirect()->route('professeur.cahier-textes.index')->with('success', 'Entrée supprimée.');
    }

    private function authorizeEntry(CahierTexte $cahierTexte): void
    {
        abort_unless($cahierTexte->professeur_id === Auth::id(), 403);
    }
}
