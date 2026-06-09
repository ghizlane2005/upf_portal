<?php

namespace App\Observers;

use App\Models\Absence;

class AbsenceObserver
{
    /**
     * Handle the Absence "created" event.
     */
    public function created(Absence $absence): void
    {
        // Notification for general absence
        $absence->user->notify(new \App\Notifications\AbsenceRecordedNotification($absence));

        // Check total absences for this module
        $count = Absence::where('user_id', $absence->user_id)
            ->where('module_id', $absence->module_id)
            ->count();

        if ($count > 4) {
            $absence->user->notify(new \App\Notifications\AbsenceWarningNotification($absence, $count));
        }
    }

    /**
     * Handle the Absence "updated" event.
     */
    public function updated(Absence $absence): void
    {
        //
    }

    /**
     * Handle the Absence "deleted" event.
     */
    public function deleted(Absence $absence): void
    {
        //
    }

    /**
     * Handle the Absence "restored" event.
     */
    public function restored(Absence $absence): void
    {
        //
    }

    /**
     * Handle the Absence "force deleted" event.
     */
    public function forceDeleted(Absence $absence): void
    {
        //
    }
}
