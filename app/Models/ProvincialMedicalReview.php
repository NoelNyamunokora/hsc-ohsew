<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProvincialMedicalReview extends Model
{
    protected $fillable = [
        'incident_id',
        'pmd_user_id',
        'review_date',
        // Clinical Findings Verification
        'clinical_findings_review',
        'clinical_findings_verified',
        'clinical_findings_discrepancies',
        // Accident Facts Verification
        'accident_facts_review',
        'accident_facts_verified',
        'accident_inconsistencies',
        'accident_circumstances_consistent',
        'accident_verification_notes',
        // Work-Relatedness Legal Verification
        'work_relatedness_confirmed',
        'work_relatedness_justification',
        'legal_classification',
        // Bodily Damage Quantification
        'bodily_damage_assessment',
        'injury_severity_classification',
        'bodily_damage_percentage',
        'bodily_damage_justification',
        // Functional Impairment
        'functional_impairment_present',
        'functional_impairment_description',
        'functional_impairment_percentage',
        // Permanent Disability
        'permanent_disability_likely',
        'estimated_disability_percentage',
        'disability_assessment_notes',
        // Treatment Review
        'treatment_appropriate',
        'treatment_review_notes',
        'additional_treatment_required',
        'additional_treatment_recommendations',
        // Recovery Prognosis
        'recovery_prognosis',
        'revised_recovery_days',
        'prognosis_justification',
        // Documentation
        'documentation_complete',
        'missing_documents',
        // PMD Medico-Legal Opinion
        'medico_legal_opinion',
        'legal_findings_summary',
        'bodily_damage_summary',
        // PMD Recommendation & Decision
        'recommendation',
        'recommendation_justification',
        'additional_info_required',
        'decision',
        'decision_notes',
        'audit_report_path',
    ];

    protected $casts = [
        'review_date' => 'date',
        'clinical_findings_verified' => 'boolean',
        'accident_facts_verified' => 'boolean',
        'accident_circumstances_consistent' => 'boolean',
        'work_relatedness_confirmed' => 'boolean',
        'functional_impairment_present' => 'boolean',
        'permanent_disability_likely' => 'boolean',
        'treatment_appropriate' => 'boolean',
        'additional_treatment_required' => 'boolean',
        'documentation_complete' => 'boolean',
    ];

    /**
     * Provincial medical review belongs to an incident.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * PMD who performed the review.
     */
    public function pmd()
    {
        return $this->belongsTo(User::class, 'pmd_user_id');
    }
}
