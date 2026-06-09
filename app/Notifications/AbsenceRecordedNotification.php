<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AbsenceRecordedNotification extends Notification
{
    use Queueable;

    public $absence;

    /**
     * Create a new notification instance.
     */
    public function __construct(\App\Models\Absence $absence)
    {
        $this->absence = $absence;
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
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'absence_recorded',
            'title' => 'Nouvelle absence',
            'message' => 'Vous avez été marqué absent en ' . $this->absence->module->name . ' le ' . $this->absence->date->format('d/m/Y') . '.',
            'absence_id' => $this->absence->id,
            'module_id' => $this->absence->module_id,
        ];
    }
}
