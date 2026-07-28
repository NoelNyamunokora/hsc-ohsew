<?php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class IncidentVerifiedForAssessment extends Notification
{
    use Queueable;

    protected Incident $incident;

    public function __construct(Incident $incident)
    {
        $this->incident = $incident;
    }

    /**
     * Delivery channels (database + email).
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Database notification payload.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'incident_id'   => $this->incident->id,
            'incident_number' => $this->incident->incident_number,
            'worker_name'   => $this->incident->worker_first_name . ' ' . $this->incident->worker_last_name,
            'message'       => "Incident {$this->incident->incident_number} has been verified and is ready for your medical assessment.",
            'verified_at'   => $this->incident->verified_at?->toDateTimeString(),
        ];
    }

    /**
     * Email representation.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Incident Verified – Medical Assessment Required')
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line('An incident has been verified and is now ready for your medical assessment.')
            ->line('**Incident Number:** ' . $this->incident->incident_number)
            ->line('**Worker:** ' . $this->incident->worker_first_name . ' ' . $this->incident->worker_last_name)
            ->line('**Facility:** ' . optional($this->incident->facility)->name)
            ->action('Start Assessment', route('medical-assessments.create', $this->incident->id))
            ->line('Please complete the medical assessment at your earliest convenience.');
    }
}