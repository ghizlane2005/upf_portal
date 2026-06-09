<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Services\GradeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(): View
    {
        $notes = Note::query()
            ->with('module.filiere')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('etudiant.notes.index', compact('notes'));
    }
}
