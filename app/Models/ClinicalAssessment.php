<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicalAssessment extends Model
{
    protected $fillable = [
        'incident_id',
        'dmo_user_id',
        'examination_date',
        'patient_history',
        'physical_examination_findings',
        'primary_diagnosis',
        'icd10_code',
        'secondary_diagnoses',
        'injury_severity',
        'injury_description',
        'injury_work_related',
        'work_relation_explanation',
        'treatment_provided',
        'medications_prescribed',
        'hospitalization_required',
        'hospitalization_start_date',
        'hospitalization_end_date',
        'hospital_name',
        'work_capacity_status',
        'work_restrictions',
        'estimated_recovery_days',
        'expected_return_to_work_date',
        'follow_up_required',
        'follow_up_date',
        'follow_up_notes',
        'permanent_disability_suspected',
        'disability_notes',
        'preliminary_disability_percentage',
        'specialist_referral_required',
        'specialist_type',
        'referral_reason',
        'clinical_opinion',
        'recommendations',
        'document_path',
    ];

    protected $casts = [
        'examination_date' => 'date',
        'hospitalization_start_date' => 'date',
        'hospitalization_end_date' => 'date',
        'expected_return_to_work_date' => 'date',
        'follow_up_date' => 'date',
        'injury_work_related' => 'boolean',
        'hospitalization_required' => 'boolean',
        'follow_up_required' => 'boolean',
        'permanent_disability_suspected' => 'boolean',
        'specialist_referral_required' => 'boolean',
    ];

    /**
     * Clinical assessment belongs to an incident.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * DMO who performed the clinical assessment.
     */
    public function dmo()
    {
        return $this->belongsTo(User::class, 'dmo_user_id');
    }
}
