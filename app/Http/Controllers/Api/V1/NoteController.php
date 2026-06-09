<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Services\GradeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    use ApiResponse;

    public function __construct(private GradeService $gradeService) {}

    public function index(Request $request): JsonResponse
    {
        $query = Note::query()->with('module');

        if ($request->user()->isEtudiant()) {
            $query->where('user_id', $request->user()->id);
        } elseif ($request->user()->isProfesseur()) {
            $moduleIds = $request->user()->modulesEnseignes()->pluck('modules.id');
            $query->whereIn('module_id', $moduleIds);
        }

        $notes = $query->latest()->paginate(20);

        // Expose toujours la moyenne finale dans l’API (moyenne automatique).
        $notes->getCollection()->transform(function (Note $note) {
            $note->moyenne_finale = $this->gradeService->calculateFinal($note->cc1, $note->cc2, $note->examen);
            return $note;
        });

        return $this->success($notes, 'Notes récupérées.');
    }

    public function show(Note $note): JsonResponse
    {
        $this->authorize('view', $note);
        $note->load('module');
        $note->moyenne_finale = $this->gradeService->calculateFinal($note->cc1, $note->cc2, $note->examen);

        return $this->success($note);
    }
}
