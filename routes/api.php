<?php

use App\Http\Controllers\Api\V1\AbsenceController;
use App\Http\Controllers\Api\V1\DemandeController;
use App\Http\Controllers\Api\V1\EmploiDuTempsController;
use App\Http\Controllers\Api\V1\ModuleController;
use App\Http\Controllers\Api\V1\NoteController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\ApiDocsController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::apiResource('notes', NoteController::class)->only(['index', 'show']);
    Route::apiResource('absences', AbsenceController::class)->only(['index', 'store']);
    Route::get('emploi-du-temps', [EmploiDuTempsController::class, 'index'])->name('api.emploi-du-temps.index');
    Route::apiResource('modules', ModuleController::class)->only(['index', 'show']);
    Route::apiResource('reservations', ReservationController::class)->only(['index', 'store']);
    Route::apiResource('demandes', DemandeController::class)->only(['index', 'store', 'show']);
});

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::apiResource('notes', NoteController::class)->only(['index', 'show']);
    Route::apiResource('absences', AbsenceController::class)->only(['index', 'store']);
    Route::get('edt', [EmploiDuTempsController::class, 'index'])->name('api.edt.index');
    Route::apiResource('modules', ModuleController::class)->only(['index', 'show']);
    Route::apiResource('reservations', ReservationController::class)->only(['index', 'store']);
    Route::apiResource('demandes', DemandeController::class)->only(['index', 'store', 'show']);
});

// ── Authentification API (génération de token Sanctum) ──
Route::post('auth/login', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'email'       => 'required|email',
        'password'    => 'required|string',
        'device_name' => 'nullable|string|max:100',
    ]);

    $user = \App\Models\User::where('email', $request->email)->first();

    if (! $user || ! \Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Identifiants incorrects.'], 401);
    }

    if (! $user->is_active) {
        return response()->json(['message' => 'Compte inactif.'], 403);
    }

    // Révoquer les anciens tokens du même device si nécessaire
    $deviceName = $request->input('device_name', 'postman');
    $user->tokens()->where('name', $deviceName)->delete();

    $token = $user->createToken($deviceName)->plainTextToken;

    return response()->json([
        'token'      => $token,
        'token_type' => 'Bearer',
        'user' => [
            'id'        => $user->id,
            'name'      => $user->name,
            'email'     => $user->email,
            'role'      => $user->role->value,
            'matricule' => $user->matricule,
        ],
    ]);
})->name('api.auth.login');

Route::middleware('auth:sanctum')->post('auth/logout', function (\Illuminate\Http\Request $request) {
    $request->user()->currentAccessToken()->delete();
    return response()->json(['message' => 'Déconnecté.']);
})->name('api.auth.logout');

// Swagger/OpenAPI + Postman (bonus premium)
Route::get('docs/openapi.json', [ApiDocsController::class, 'openapi']);
Route::get('docs/postman_collection.json', [ApiDocsController::class, 'postmanCollection']);
