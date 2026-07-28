<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HscDisabilityClaim extends Model
{
    protected $fillable = [
        'claim_number',
        'incident_id',
        'submitted_by_user_id',
        'submission_date',
        'hsc_status',
        'hsc_approval_date',
        'hsc_notes',
        'medical_board_assessment_id',
        'disablement_percentage',
        'retirement_recommended',
        'treasury_status',
        'payment_amount',
        'payment_date',
        'payment_reference',
    ];

    protected $casts = [
        'submission_date'      => 'date',
        'hsc_approval_date'    => 'date',
        'payment_date'         => 'date',
        'retirement_recommended'=> 'boolean',
        'disablement_percentage'=> 'decimal:2',
        'payment_amount'       => 'decimal:2',
    ];

    /**
     * The incident this claim is for.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * The user (Hospital Administrator / HR Officer) who submitted the claim.
     */
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    /**
     * The Medical Board assessment linked to this claim.
     */
    public function medicalBoardAssessment()
    {
        return $this->belongsTo(MedicalBoardAssessment::class);
    }
}