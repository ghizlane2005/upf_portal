<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\Salle;
use App\Services\ReservationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService) {}

    public function index(): View
    {
        $reservations = Reservation::query()
            ->with('salle')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        $salles = Salle::query()->orderBy('name')->get();
        $batiments = Salle::query()->whereNotNull('batiment')->distinct()->pluck('batiment');

        return view('professeur.reservations.index', compact('reservations', 'salles', 'batiments'));
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $start = Carbon::parse($request->input('start_at'));
        $end = Carbon::parse($request->input('end_at'));

        if ($this->reservationService->hasConflict($request->integer('salle_id'), $start, $end)) {
            return back()->withInput()->with('error', 'Conflit de réservation pour cette salle à cet horaire.');
        }

        Reservation::query()->create([
            ...$request->validated(),
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Demande de réservation envoyée.');
    }
}
