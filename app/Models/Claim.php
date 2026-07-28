<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $fillable = [
        'claim_number',
        'incident_id',
        'submitted_by_user_id',
        'submission_date',
        'incident_date',
        'status',
        'assigned_nssa_officer_id',
        'nssa_notes',
        'compensation_type',
        'compensation_amount',
        'payment_date',
        'payment_reference',
        'wcif_form_file_path',
        'wcif_form_original_name',
        'wcif_form_uploaded_at',
        'wcif_form_deadline',
        'wcif_form_notes',
        'nssa_office_name',
        'nssa_office_contact',
    ];

    protected $casts = [
        'submission_date' => 'date',
        'incident_date'   => 'date',
        'payment_date'    => 'date',
        'compensation_amount' => 'decimal:2',
        'wcif_form_uploaded_at' => 'datetime',
        'wcif_form_deadline' => 'datetime',
    ];

    /**
     * A claim belongs to an incident.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * The user who submitted the claim (usually Hospital Administrator).
     */
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    /**
     * The NSSA officer assigned to process the claim.
     */
    public function assignedNssaOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_nssa_officer_id');
    }
}