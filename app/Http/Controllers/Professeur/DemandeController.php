<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDemandeRequest;
use App\Models\Demande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DemandeController extends Controller
{
    public function index(): View
    {
        $demandes = Demande::query()->where('user_id', Auth::id())->latest()->paginate(12);

        return view('professeur.demandes.index', compact('demandes'));
    }

    public function create(): View
    {
        return view('professeur.demandes.create');
    }

    public function store(StoreDemandeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['file']);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('demandes', 'public');
        }

        Demande::query()->create([
            ...$data,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('professeur.demandes.index')->with('success', 'Demande envoyée.');
    }

    public function show(Demande $demande): View
    {
        abort_unless($demande->user_id === Auth::id(), 403);

        return view('professeur.demandes.show', compact('demande'));
    }

    public function downloadDocument(Demande $demande)
    {
        abort_unless($demande->user_id === Auth::id(), 403);

        $path = $demande->document_path ?? $demande->file_path;

        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return response()->download(Storage::disk('public')->path($path));
    }

    public function destroy(Demande $demande): RedirectResponse
    {
        abort_unless($demande->user_id === Auth::id() && $demande->status === 'pending', 403);

        $demande->delete();

        return redirect()->route('professeur.demandes.index')->with('success', 'Demande supprimée.');
    }
}
