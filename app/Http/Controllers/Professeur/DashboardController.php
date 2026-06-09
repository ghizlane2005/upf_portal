<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\EmploiDuTemps;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $moduleIds = $user->modulesEnseignes()->pluck('id');

        $stats = [
            'modules_count' => $moduleIds->count(),
            'students_count' => User::query()
                ->where('role', 'etudiant')
                ->whereHas('groupes', fn ($q) => $q->whereIn('module_id', $moduleIds))
                ->distinct()
                ->count('users.id'),
            'absences_today' => Absence::whereIn('module_id', $moduleIds)
                ->whereDate('date', Carbon::today())
                ->count(),
            'reservations_pending' => Reservation::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
        ];

        $upcoming = EmploiDuTemps::query()
            ->with(['module', 'salle', 'groupe'])
            ->where('professeur_id', $user->id)
            ->where('day_of_week', Carbon::now()->dayOfWeekIso)
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('professeur.dashboard', compact('stats', 'upcoming'));
    }
}
