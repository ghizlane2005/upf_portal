<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Services\GradeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoriqueController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(): View
    {
        $historique = Note::query()
            ->with('module.filiere')
            ->where('user_id', Auth::id())
            ->orderBy('annee_scolaire')
            ->orderBy('session')
            ->get()
            ->groupBy(['annee_scolaire', 'session']);

        return view('etudiant.historique.index', compact('historique'));
    }
}
