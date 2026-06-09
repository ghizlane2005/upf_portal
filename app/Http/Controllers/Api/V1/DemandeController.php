<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDemandeRequest;
use App\Models\Demande;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Demande::query();

        if ($request->user()->isEtudiant()) {
            $query->where('user_id', $request->user()->id);
        }

        return $this->success($query->latest()->paginate(20));
    }

    public function store(StoreDemandeRequest $request): JsonResponse
    {
        $data = $request->validated();
        unset($data['file']);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('demandes', 'public');
        }

        $demande = Demande::query()->create([
            ...$data,
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return $this->success($demande, 'Demande créée.', 201);
    }

    public function show(Demande $demande): JsonResponse
    {
        $this->authorize('view', $demande);

        return $this->success($demande);
    }
}
