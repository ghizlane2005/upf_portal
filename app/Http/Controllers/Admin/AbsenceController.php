<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsenceController extends Controller
{
    public function index(): View
    {
        $absences = Absence::query()->with(['user', 'module'])->latest()->paginate(15);

        return view('admin.absences.index', compact('absences'));
    }

    public function updateStatus(Request $request, Absence $absence): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:en_attente,justifiee,non_justifiee'],
        ]);

        $absence->update(['status' => $request->input('status')]);

        return back()->with('success', 'Statut d\'absence mis à jour.');
    }
}
