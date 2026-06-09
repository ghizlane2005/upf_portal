<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\EmploiDuTemps;
use App\Models\Note;
use App\Services\GradeService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private GradeService $gradeService) {}

    public function index(): View
    {
        $user = Auth::user();
        $notes = Note::query()->where('user_id', $user->id)->with('module')->get();

        $moyennes = $notes->map(function (Note $n) {
            $baseFinal = $this->gradeService->calculateFinal($n->cc1, $n->cc2, $n->examen);
            if ($baseFinal === null) return null;
            $penaltyData = $this->gradeService->calculateAbsencePenalty($n->user_id, $n->module_id);
            return max(0, $baseFinal - $penaltyData['penalty']);
        })->filter();

        $moyenneGenerale = $moyennes->isNotEmpty() ? round($moyennes->avg(), 2) : null;

        $absencesCount = Absence::query()->where('user_id', $user->id)->count();

        $groupeIds = $user->groupes()->pluck('groupes.id');
        $moduleIds = $user->groupes()->pluck('module_id');

        $prochainCours = EmploiDuTemps::query()
            ->with(['module', 'salle'])
            ->where(function ($q) use ($user, $groupeIds, $moduleIds) {
                $q->whereIn('groupe_id', $groupeIds)
                    ->orWhereIn('module_id', $moduleIds);
            })
            ->where('day_of_week', Carbon::now()->dayOfWeekIso)
            ->where('start_time', '>=', now()->format('H:i:s'))
            ->orderBy('start_time')
            ->first();

        $chartLabels = $notes->pluck('module.name')->take(6)->values()->all();
        $chartData = $notes->take(6)->map(function (Note $n) {
            $baseFinal = $this->gradeService->calculateFinal($n->cc1, $n->cc2, $n->examen) ?? 0;
            $penaltyData = $this->gradeService->calculateAbsencePenalty($n->user_id, $n->module_id);
            return max(0, $baseFinal - $penaltyData['penalty']);
        })->values()->all();

        return view('etudiant.dashboard', compact(
            'moyenneGenerale',
            'absencesCount',
            'prochainCours',
            'chartLabels',
            'chartData'
        ));
    }
}
