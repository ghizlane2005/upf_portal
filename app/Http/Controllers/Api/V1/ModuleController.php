<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Module::query()->with('filiere');

        if ($request->user()->isProfesseur()) {
            $ids = $request->user()->modulesEnseignes()->pluck('modules.id');
            $query->whereIn('id', $ids);
        } elseif ($request->user()->isEtudiant()) {
            $ids = $request->user()->groupes()->pluck('module_id');
            $query->whereIn('id', $ids);
        }

        return $this->success($query->orderBy('name')->paginate(20));
    }

    public function show(Module $module): JsonResponse
    {
        $module->load(['filiere', 'professeurs']);

        return $this->success($module);
    }
}
