<?php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class IncidentAssignedToSupervisor extends Notification
{
    use Queueable;

    protected Incident $incident;

    /**
     * Create a new notification instance.
     */
    public function __construct(Incident $incident)
    {
        $this->incident = $incident;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable  (the User model)
     * @return array
     */
    public function via($notifiable): array
    {
        // Send via database (in‑app) and email
        return ['database', 'mail'];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'incident_id' => $this->incident->id,
            'incident_number' => $this->incident->incident_number,
            'worker_name' => $this->incident->worker_first_name . ' ' . $this->incident->worker_last_name,
            'message' => "New incident {$this->incident->incident_number} requires your verification.",
            'deadline' => $this->incident->verification_deadline->toDateTimeString(),
        ];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Incident Requires Your Verification')
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line('A new workplace incident has been reported and assigned to you for verification.')
            ->line('**Incident Number:** ' . $this->incident->incident_number)
            ->line('**Worker:** ' . $this->incident->worker_first_name . ' ' . $this->incident->worker_last_name)
            ->line('**Facility:** ' . optional($this->incident->facility)->name)
            ->line('**Description:** ' . $this->incident->description)
            ->line('**Deadline:** ' . $this->incident->verification_deadline->format('d M Y H:i'))
            ->action('View Incident', route('supervisor.incidents.show', $this->incident->id))
            ->line('Please verify this incident within 48 hours to avoid automatic escalation.');
    }
}