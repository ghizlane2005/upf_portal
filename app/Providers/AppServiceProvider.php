<?php

namespace App\Providers;

use App\Models\Demande;
use App\Models\Note;
use App\Models\Reservation;
use App\Policies\DemandePolicy;
use App\Policies\NotePolicy;
use App\Policies\ReservationPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Note::class, NotePolicy::class);
        Gate::policy(Reservation::class, ReservationPolicy::class);
        Gate::policy(Demande::class, DemandePolicy::class);

        \App\Models\Absence::observe(\App\Observers\AbsenceObserver::class);

        // ── Rate Limiters ──
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });
    }
}
