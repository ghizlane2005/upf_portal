<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AuditLog;
use App\Models\Demande;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'admins' => User::query()->where('role', UserRole::Admin)->count(),
            'professeurs' => User::query()->where('role', UserRole::Professeur)->count(),
            'etudiants' => User::query()->where('role', UserRole::Etudiant)->count(),
            'modules' => Module::query()->count(),
            'reservations_pending' => Reservation::query()->where('status', 'pending')->count(),
            'demandes_pending' => Demande::query()->where('status', 'pending')->count(),
            'absences_today' => Absence::query()->whereDate('date', today())->count(),
        ];

        $chartLabels = ['Admins', 'Professeurs', 'Étudiants'];
        $chartData = [$stats['admins'], $stats['professeurs'], $stats['etudiants']];

        $registrationLabels = [];
        $registrationData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $registrationLabels[] = $month->locale(app()->getLocale())->translatedFormat('M');
            $registrationData[] = User::query()
                ->where('role', UserRole::Etudiant)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        $departments = Filiere::withCount('etudiants')->orderByDesc('etudiants_count')->limit(6)->get();
        $maxDepartmentCount = max(1, $departments->max('etudiants_count'));

        $recentActivities = AuditLog::with('user')->latest()->limit(5)->get()->map(function (AuditLog $log) {
            $action = Str::lower($log->action);
            $color = 'blue';

            if (Str::contains($action, ['delete', 'suppression', 'supprimé'])) {
                $color = 'red';
            } elseif (Str::contains($action, ['update', 'modifier', 'modifié'])) {
                $color = 'amber';
            } elseif (Str::contains($action, ['create', 'ajout', 'créé', 'inscrit'])) {
                $color = 'emerald';
            }

            return [
                'title' => ucfirst($log->action),
                'subtitle' => $log->user ? $log->user->name : 'Système',
                'time' => $log->created_at->diffForHumans(),
                'color' => $color,
            ];
        });

        if ($recentActivities->isEmpty()) {
            $recentActivities = collect([
                ['title' => 'Nouveau professeur inscrit : Dr. Alice Fontaine', 'subtitle' => 'Administration', 'time' => 'Il y a 5 min', 'color' => 'blue'],
                ['title' => 'Notes S4 validées pour 230 étudiants', 'subtitle' => 'Système', 'time' => 'Il y a 1 h', 'color' => 'emerald'],
                ['title' => 'Salle A201 réservée pour le 10 juin', 'subtitle' => 'Réservations', 'time' => 'Il y a 2 h', 'color' => 'amber'],
                ['title' => '12 demandes administratives en attente', 'subtitle' => 'Demandes', 'time' => 'Il y a 3 h', 'color' => 'red'],
                ['title' => '280 nouveaux étudiants inscrits', 'subtitle' => 'Admissions', 'time' => 'Hier', 'color' => 'violet'],
            ]);
        }

        return view('admin.dashboard', compact(
            'stats',
            'chartLabels',
            'chartData',
            'registrationLabels',
            'registrationData',
            'departments',
            'maxDepartmentCount',
            'recentActivities'
        ));
    }
}
