<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Investigation extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'incident_id',
        'investigator_user_id',
        'start_date',
        'completion_date',
        'scope',
        'witnesses_interviewed',
        'site_visit_conducted',
        'site_visit_findings',
        'safety_protocols_followed',
        'protocol_violations',
        'root_cause_analysis',
        'contributing_factors',
        'injury_work_related',
        'negligence_finding',
        'recommendations',
        'preventive_measures',
        'conclusion',
        'status',
        'document_path',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'start_date'           => 'date',
        'completion_date'      => 'date',
        'contributing_factors' => 'array',
        'injury_work_related'  => 'boolean',
    ];

    /**
     * Investigation belongs to an incident.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * The user who conducted the investigation.
     */
    public function investigator()
    {
        return $this->belongsTo(User::class, 'investigator_user_id');
    }
}