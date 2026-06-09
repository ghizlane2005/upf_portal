<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbsenceRequest;
use App\Models\Absence;
use App\Models\AbsenceJustificatif;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Absence::query()->with(['module', 'justificatifs']);

        if ($request->user()->isEtudiant()) {
            $query->where('user_id', $request->user()->id);
        } elseif ($request->user()->isProfesseur()) {
            $moduleIds = $request->user()->modulesEnseignes()->pluck('modules.id');
            $query->whereIn('module_id', $moduleIds);
        }

        return $this->success($query->latest()->paginate(20));
    }

    public function store(StoreAbsenceRequest $request): JsonResponse
    {
        $absence = Absence::query()->create([
            'user_id' => $request->user()->isEtudiant() ? $request->user()->id : $request->input('user_id'),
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

        return $this->success($absence->load(['module', 'justificatifs']), 'Absence enregistrée.', 201);
    }
}
