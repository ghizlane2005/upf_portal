<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AbsenceWarningNotification extends Notification
{
    use Queueable;

    public $absence;
    public $count;

    /**
     * Create a new notification instance.
     */
    public function __construct(\App\Models\Absence $absence, int $count)
    {
        $this->absence = $absence;
        $this->count = $count;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'absence_warning',
            'title' => 'Attention : Limite d\'absences dépassée',
            'message' => 'Vous avez dépassé la limite autorisée avec ' . $this->count . ' absences en ' . $this->absence->module->name . '. Votre note risque d\'être diminuée.',
            'absence_id' => $this->absence->id,
            'module_id' => $this->absence->module_id,
            'count' => $this->count,
        ];
    }
}
