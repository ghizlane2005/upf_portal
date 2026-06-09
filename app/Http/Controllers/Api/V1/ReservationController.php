<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    use ApiResponse;

    public function __construct(private ReservationService $reservationService) {}

    public function index(Request $request): JsonResponse
    {
        $query = Reservation::query()->with('salle');

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        return $this->success($query->latest()->paginate(20));
    }

    public function store(StoreReservationRequest $request): JsonResponse
    {
        $start = Carbon::parse($request->input('start_at'));
        $end = Carbon::parse($request->input('end_at'));

        if ($this->reservationService->hasConflict($request->integer('salle_id'), $start, $end)) {
            return $this->error('Conflit de réservation pour cette salle.', 422);
        }

        $reservation = Reservation::query()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return $this->success($reservation->load('salle'), 'Réservation créée.', 201);
    }
}
