<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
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
        $reservations = Reservation::query()->with(['salle', 'user'])->latest()->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $salles = Salle::query()->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();

        return view('admin.reservations.create', compact('salles', 'users'));
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $start = Carbon::parse($request->input('start_at'));
        $end = Carbon::parse($request->input('end_at'));
        $userId = $request->input('user_id') ?: Auth::id();

        if ($this->reservationService->hasConflict($request->integer('salle_id'), $start, $end)) {
            return back()->withInput()->with('error', 'Conflit de réservation pour cette salle à cet horaire.');
        }

        Reservation::query()->create([
            'salle_id' => $request->input('salle_id'),
            'user_id' => $userId,
            'title' => $request->input('title'),
            'purpose' => $request->input('purpose'),
            'start_at' => $start,
            'end_at' => $end,
            'status' => 'approved',
        ]);

        return redirect()->route('admin.reservations.index')->with('success', 'Réservation créée.');
    }

    public function edit(Reservation $reservation): View
    {
        $salles = Salle::query()->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get();

        return view('admin.reservations.edit', compact('reservation', 'salles', 'users'));
    }

    public function update(StoreReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        $start = Carbon::parse($request->input('start_at'));
        $end = Carbon::parse($request->input('end_at'));
        $userId = $request->input('user_id') ?: $reservation->user_id;

        if ($this->reservationService->hasConflict($request->integer('salle_id'), $start, $end, $reservation->id)) {
            return back()->withInput()->with('error', 'Conflit de réservation pour cette salle à cet horaire.');
        }

        $reservation->update([
            'salle_id' => $request->input('salle_id'),
            'user_id' => $userId,
            'title' => $request->input('title'),
            'purpose' => $request->input('purpose'),
            'start_at' => $start,
            'end_at' => $end,
            'status' => 'approved',
        ]);

        return redirect()->route('admin.reservations.index')->with('success', 'Réservation mise à jour.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reservation->delete();

        return redirect()->route('admin.reservations.index')->with('success', 'Réservation annulée.');
    }

    public function approve(Reservation $reservation): RedirectResponse
    {
        $reservation->update(['status' => 'approved']);

        return back()->with('success', 'Réservation approuvée.');
    }

    public function reject(Reservation $reservation): RedirectResponse
    {
        $reservation->update(['status' => 'rejected']);

        return back()->with('success', 'Réservation rejetée.');
    }
}
