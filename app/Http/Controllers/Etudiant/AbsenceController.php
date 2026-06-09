<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsenceRequest;
use App\Models\Absence;
use App\Models\AbsenceJustificatif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AbsenceController extends Controller
{
    public function index(): View
    {
        $absences = Absence::query()
            ->with(['module', 'justificatifs'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        $modules = Auth::user()->groupes()->with('module')->get()->pluck('module')->unique('id');

        $absenceCounts = Absence::query()
            ->where('user_id', Auth::id())
            ->selectRaw('module_id, count(*) as total')
            ->groupBy('module_id')
            ->pluck('total', 'module_id');

        return view('etudiant.absences.index', compact('absences', 'modules', 'absenceCounts'));
    }

    public function store(StoreAbsenceRequest $request): RedirectResponse
    {
        $absence = Absence::query()->create([
            'user_id' => Auth::id(),
            'module_id' => $request->input('module_id'),
            'date' => $request->input('date'),
            'motif' => $request->input('motif'),
            'status' => 'en_attente',
        ]);

        if ($request->hasFile('justificatif')) {
            $file = $request->file('justificatif');
            $path = $file->store('justificatifs', 'public');

            AbsenceJustificatif::query()->create([
                'absence_id' => $absence->id,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Absence déclarée.');
    }
}
