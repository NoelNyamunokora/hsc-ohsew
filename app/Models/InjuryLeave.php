<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InjuryLeave extends Model
{
    protected $fillable = [
        'user_id',
        'incident_id',
        'claim_id',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    /**
     * The employee on leave.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The related incident (optional).
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * The related compensation claim.
     */
    public function claim()
    {
        return $this->belongsTo(Claim::class);
    }
}