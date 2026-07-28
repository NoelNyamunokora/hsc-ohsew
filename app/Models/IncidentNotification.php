<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentNotification extends Model
{
    protected $table = 'incident_notifications';

    protected $casts = [
        'sent_at' => 'datetime',
        'read_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    /**
     * Notification belongs to an incident.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * Recipient user (if registered).
     */
    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }
}