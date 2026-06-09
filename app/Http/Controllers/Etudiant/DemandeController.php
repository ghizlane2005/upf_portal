<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDemandeRequest;
use App\Models\Demande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DemandeController extends Controller
{
    public function index(): View
    {
        $demandes = Demande::query()->where('user_id', Auth::id())->latest()->paginate(12);

        return view('etudiant.demandes.index', compact('demandes'));
    }

    public function create(): View
    {
        return view('etudiant.demandes.create');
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

        return redirect()->route('etudiant.demandes.index')->with('success', 'Demande envoyée.');
    }

    public function show(Demande $demande): View
    {
        abort_unless($demande->user_id === Auth::id(), 403);

        return view('etudiant.demandes.show', compact('demande'));
    }

    public function downloadDocument(Demande $demande)
    {
        abort_unless($demande->user_id === Auth::id(), 403);

        // file_path = pièce jointe soumise par l'utilisateur
        // document_path = document généré par l'admin (attestation, etc.)
        $path = $demande->document_path ?? $demande->file_path;

        abort_unless($path && Storage::disk('public')->exists($path), 404);

        return response()->download(Storage::disk('public')->path($path));
    }

    public function destroy(Demande $demande): RedirectResponse
    {
        $this->authorize('delete', $demande);
        $demande->delete();

        return redirect()->route('etudiant.demandes.index')->with('success', 'Demande supprimée.');
    }
}
