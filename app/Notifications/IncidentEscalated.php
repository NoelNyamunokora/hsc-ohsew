<?php

namespace App\Notifications;

use App\Models\Incident;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class IncidentEscalated extends Notification
{
    use Queueable;

    protected Incident $incident;
    protected int $newLevel;

    /**
     * Create a new notification instance.
     */
    public function __construct(Incident $incident, int $newLevel)
    {
        $this->incident = $incident;
        $this->newLevel = $newLevel;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the database representation.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'incident_id' => $this->incident->id,
            'incident_number' => $this->incident->incident_number,
            'message' => "Incident {$this->incident->incident_number} has been escalated to level {$this->newLevel} and requires your action.",
            'escalation_level' => $this->newLevel,
        ];
    }

    /**
     * Get the mail representation.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Incident Escalated – Requires Your Attention')
            ->greeting('Hello ' . $notifiable->first_name . ',')
            ->line("An incident that was not verified in time has been escalated to level {$this->newLevel} and assigned to you.")
            ->line('**Incident Number:** ' . $this->incident->incident_number)
            ->line('**Worker:** ' . $this->incident->worker_first_name . ' ' . $this->incident->worker_last_name)
            ->action('View Incident', route('supervisor.incidents.show', $this->incident->id))
            ->line('Please take immediate action.');
    }
}