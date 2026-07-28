<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalBoardAssessment extends Model
{
    protected $fillable = [
        'incident_id',
        'board_date',
        'board_members',
        'disablement_percentage',
        'fitness_for_duty',
        'retirement_recommended',
        'remarks',
        'assessed_by_user_id',
    ];

    protected $casts = [
        'board_date'             => 'date',
        'retirement_recommended' => 'boolean',
        'disablement_percentage' => 'decimal:2',
    ];

    /**
     * The incident being assessed.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * The HSC officer / chairperson who recorded the board's decision.
     */
    public function assessedBy()
    {
        return $this->belongsTo(User::class, 'assessed_by_user_id');
    }

    /**
     * The disability claim that may reference this assessment.
     */
    public function hscDisabilityClaim()
    {
        return $this->hasOne(HscDisabilityClaim::class, 'medical_board_assessment_id');
    }
}