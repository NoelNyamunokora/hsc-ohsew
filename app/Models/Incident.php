<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Incident extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'incident_number',
        'reported_by_user_id',
        'reporter_first_name',
        'reporter_last_name',
        'reporter_phone',
        'reporter_email',
        'reporter_is_injured_worker',
        'worker_first_name',
        'worker_last_name',
        'worker_employee_id',
        'worker_phone',
        'facility_id',
        'department_id',
        'designation_id',
        'assigned_supervisor_id',
        'supervisor_first_name',
        'supervisor_last_name',
        'incident_date',
        'incident_time',
        'location_within_facility',
        'injury_type',
        'body_part_affected',
        'description',
        'immediate_action_taken',
        'witnesses_present',
        'witness_details',
        'status',
        'self_reported',
        'verification_deadline',
        'escalation_level',
        'current_escalation_level',
        'escalation_deadline',
        'escalation_history',
        'verified_at',
        'verified_by_user_id',
        'verification_notes',
        'first_aid_administered',
        // Early Medical Assessment (after verification)
        'medical_referral_required',
        'referred_medical_practitioner_id',
        'medical_referral_date',
        'medical_referral_notes',
        'medical_report_uploaded',
        'medical_report_uploaded_at',
        'medical_report_uploaded_by',
        'medical_report_files',
        'forwarded_to_hr_with_medical',
        'forwarded_to_hr_at',
        'supervisor_forwarding_notes',
        'assigned_investigator_id',
        'investigation_deadline',
        // HR Processing
        'assigned_hr_officer_id',
        'hr_received_at',
        'hr_processed_at',
        'hr_processed_by_user_id',
        'leave_history_notes',
        'hr_document_notes',
        'hr_forwarding_notes',
        'missing_documents_list',
        'documents_request_notes',
        'documents_requested_at',
        'documents_requested_by',
        'clinical_assessment_requested',
        'clinical_assessment_requested_at',
        // DMO Clinical Assessment
        'assigned_dmo_id',
        'dmo_assessment_deadline',
        'clinical_assessment_completed_at',
        'clinical_assessment_completed_by',
        // PMD Review
        'assigned_pmd_id',
        'pmd_received_at',
        'pmd_review_deadline',
        'pmd_reviewed_at',
        'pmd_reviewed_by',
        'pmd_review_notes',
        'pmd_decision',
        'pmd_additional_info_request',
        // Ministry HR (MoHCC Head Office)
        'assigned_ministry_hr_director_id',
        'ministry_hr_received_at',
        'ministry_hr_logged_at',
        'ministry_hr_logged_by',
        'ministry_case_file_number',
        'ministry_hr_notes',
        // Acknowledgments
        'supervisor_acknowledged_medical_report',
        'supervisor_acknowledged_at',
        'supervisor_acknowledgment_notes',
        'hr_acknowledged_receipt',
        'hr_acknowledged_at',
        'hr_acknowledgment_notes',
        'hr_uploaded_documents',
        'dmo_acknowledged_receipt',
        'dmo_acknowledged_at',
        'dmo_acknowledgment_notes',
        'disability_pension_requested',
        'disability_pension_request_notes',
        'pmd_acknowledged_receipt',
        'pmd_acknowledged_at',
        'pmd_acknowledgment_notes',
        'ministry_hr_acknowledged_receipt',
        'ministry_hr_acknowledged_at',
        'ministry_hr_acknowledgment_notes',
        // Permanent Secretary
        'assigned_permanent_secretary_id',
        'ps_received_at',
        'ps_acknowledged_receipt',
        'ps_acknowledged_at',
        'ps_acknowledgment_notes',
        'ps_audit_completed_at',
        'ps_audit_comments',
        'ps_decision',
        'ps_returned_to_ministry_hr_at',
        'ministry_hr_final_documents',
        'ministry_hr_final_upload_at',
        // Ministry of Labour
        'forwarded_to_labour_ministry_at',
        'labour_ministry_officer_id',
        'labour_ministry_acknowledged',
        'labour_ministry_acknowledged_at',
        'labour_ministry_acknowledgment_notes',
        'labour_ministry_instructions',
        'labour_ministry_instructed_at',
        // Medical Board
        'medical_board_instructed',
        'medical_board_instruction_date',
        'medical_board_coordinator_pmd_id',
        'medical_board_instruction_notes',
        // PMD Medical Board Findings Handover
        'pmd_uploaded_board_findings',
        'pmd_uploaded_board_findings_at',
        'pmd_board_findings_files',
        'pmd_findings_upload_notes',
        'pmd_acknowledged_board_findings',
        'pmd_acknowledged_board_findings_at',
        'pmd_findings_acknowledgment_notes',
        'pmd_reviewed_board_findings_completeness',
        'pmd_reviewed_findings_completeness_at',
        'pmd_completeness_review_notes',
        'pmd_completeness_status',
        'pmd_forwarded_to_ministry_hr',
        'pmd_forwarded_to_ministry_hr_at',
        'pmd_ministry_handover_notes',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'incident_time' => 'datetime',
        'verification_deadline' => 'datetime',
        'escalation_deadline' => 'datetime',
        'verified_at' => 'datetime',
        'witnesses_present' => 'boolean',
        'self_reported' => 'boolean',
        'escalation_history' => 'array',
        'investigation_deadline' => 'datetime',
        'medical_referral_required' => 'boolean',
        'medical_referral_date' => 'datetime',
        'medical_report_uploaded' => 'boolean',
        'medical_report_uploaded_at' => 'datetime',
        'medical_report_files' => 'array',
        'forwarded_to_hr_with_medical' => 'boolean',
        'forwarded_to_hr_at' => 'datetime',
        'hr_received_at' => 'datetime',
        'hr_processed_at' => 'datetime',
        'clinical_assessment_requested' => 'boolean',
        'clinical_assessment_requested_at' => 'datetime',
        'dmo_assessment_deadline' => 'datetime',
        'clinical_assessment_completed_at' => 'datetime',
        'pmd_received_at' => 'datetime',
        'pmd_review_deadline' => 'datetime',
        'pmd_reviewed_at' => 'datetime',
        'ministry_hr_received_at' => 'datetime',
        'ministry_hr_logged_at' => 'datetime',
        'supervisor_acknowledged_medical_report' => 'boolean',
        'supervisor_acknowledged_at' => 'datetime',
        'hr_acknowledged_receipt' => 'boolean',
        'hr_acknowledged_at' => 'datetime',
        'hr_uploaded_documents' => 'array',
        'dmo_acknowledged_receipt' => 'boolean',
        'dmo_acknowledged_at' => 'datetime',
        'disability_pension_requested' => 'boolean',
        'pmd_acknowledged_receipt' => 'boolean',
        'pmd_acknowledged_at' => 'datetime',
        'ministry_hr_acknowledged_receipt' => 'boolean',
        'ministry_hr_acknowledged_at' => 'datetime',
        'ps_received_at' => 'datetime',
        'ps_acknowledged_receipt' => 'boolean',
        'ps_acknowledged_at' => 'datetime',
        'ps_audit_completed_at' => 'datetime',
        'ps_returned_to_ministry_hr_at' => 'datetime',
        'ministry_hr_final_documents' => 'array',
        'ministry_hr_final_upload_at' => 'datetime',
        'forwarded_to_labour_ministry_at' => 'datetime',
        'labour_ministry_acknowledged' => 'boolean',
        'labour_ministry_acknowledged_at' => 'datetime',
        'labour_ministry_instructed_at' => 'datetime',
        'medical_board_instructed' => 'boolean',
        'medical_board_instruction_date' => 'datetime',
        // PMD Medical Board Findings Handover
        'pmd_uploaded_board_findings' => 'boolean',
        'pmd_uploaded_board_findings_at' => 'datetime',
        'pmd_board_findings_files' => 'array',
        'pmd_acknowledged_board_findings' => 'boolean',
        'pmd_acknowledged_board_findings_at' => 'datetime',
        'pmd_reviewed_board_findings_completeness' => 'boolean',
        'pmd_reviewed_findings_completeness_at' => 'datetime',
        'pmd_forwarded_to_ministry_hr' => 'boolean',
        'pmd_forwarded_to_ministry_hr_at' => 'datetime',
    ];

    /**
     * Incident belongs to a facility.
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Incident belongs to a department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Incident has a selected supervisor designation.
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    /**
     * Incident was reported by a user (nullable for public reports).
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }

    /**
     * Incident assigned to a specific supervisor for verification.
     */
    public function assignedSupervisor()
    {
        return $this->belongsTo(User::class, 'assigned_supervisor_id');
    }

    /**
     * Incident verified by a user.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    /**
     * Medical practitioner referred to for early assessment.
     */
    public function referredMedicalPractitioner()
    {
        return $this->belongsTo(User::class, 'referred_medical_practitioner_id');
    }

    /**
     * User who uploaded the medical report.
     */
    public function medicalReportUploadedBy()
    {
        return $this->belongsTo(User::class, 'medical_report_uploaded_by');
    }

    /**
     * Incident has one medical assessment.
     */
    public function medicalAssessment()
    {
        return $this->hasOne(MedicalAssessment::class);
    }

    /**
     * Incident has one investigation.
     */
    public function investigation()
    {
        return $this->hasOne(Investigation::class);
    }

    /**
     * Incident has one claim.
     */
    public function claim()
    {
        return $this->hasOne(Claim::class);
    }

    /**
     * Incident has many injury leaves.
     */
    public function injuryLeaves()
    {
        return $this->hasMany(InjuryLeave::class);
    }

    /**
     * Incident may have one exposure incident linked.
     */
    public function exposureIncident()
    {
        return $this->hasOne(ExposureIncident::class);
    }

    /**
     * Incident has many notifications.
     */
    public function notifications()
    {
        return $this->hasMany(IncidentNotification::class);
    }

    /**
     * Incident has many document uploads (polymorphic).
     */
    public function documents()
    {
        return $this->morphMany(DocumentUpload::class, 'documentable');
    }

    /**
     * Check if verification deadline has passed.
     */
    public function isVerificationOverdue(): bool
    {
        return $this->verification_deadline && now()->gt($this->verification_deadline);
    }
    /**
    * Incident assigned to an investigator.
    */
    public function assignedInvestigator()
    {
        return $this->belongsTo(User::class, 'assigned_investigator_id');
    }

    /**
     * Incident assigned to HR officer.
     */
    public function assignedHrOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_hr_officer_id');
    }

    /**
     * Incident processed by HR officer.
     */
    public function hrProcessedBy()
    {
        return $this->belongsTo(User::class, 'hr_processed_by_user_id');
    }

    /**
     * Incident assigned to DMO.
     */
    public function assignedDmo()
    {
        return $this->belongsTo(User::class, 'assigned_dmo_id');
    }

    /**
     * Clinical assessment completed by DMO.
     */
    public function clinicalAssessmentCompletedBy()
    {
        return $this->belongsTo(User::class, 'clinical_assessment_completed_by');
    }

    /**
     * Incident has one clinical assessment.
     */
    public function clinicalAssessment()
    {
        return $this->hasOne(ClinicalAssessment::class);
    }

    /**
     * Incident assigned to PMD.
     */
    public function assignedPmd()
    {
        return $this->belongsTo(User::class, 'assigned_pmd_id');
    }

    /**
     * PMD who reviewed the incident.
     */
    public function pmdReviewedBy()
    {
        return $this->belongsTo(User::class, 'pmd_reviewed_by');
    }

    /**
     * Incident has one provincial medical review.
     */
    public function provincialMedicalReview()
    {
        return $this->hasOne(ProvincialMedicalReview::class);
    }

    /**
     * Incident assigned to Ministry HR Director.
     */
    public function assignedMinistryHrDirector()
    {
        return $this->belongsTo(User::class, 'assigned_ministry_hr_director_id');
    }

    /**
     * Ministry HR staff who logged the case.
     */
    public function ministryHrLoggedBy()
    {
        return $this->belongsTo(User::class, 'ministry_hr_logged_by');
    }

    /**
     * Incident has one ministry HR document package.
     */
    public function ministryHrDocument()
    {
        return $this->hasOne(MinistryHRDocument::class);
    }

    /**
 * An incident may have one Medical Board Assessment.
 */
public function medicalBoardAssessment()
{
    return $this->hasOne(MedicalBoardAssessment::class);
}

/**
 * An incident may have one HSC Disability Claim.
 */
public function hscDisabilityClaim()
{
    return $this->hasOne(HscDisabilityClaim::class);
}

/**
 * Permanent Secretary assigned to review case.
 */
public function assignedPermanentSecretary()
{
    return $this->belongsTo(User::class, 'assigned_permanent_secretary_id');
}

/**
 * Labour Ministry officer assigned to case.
 */
public function labourMinistryOfficer()
{
    return $this->belongsTo(User::class, 'labour_ministry_officer_id');
}

/**
 * PMD coordinating Medical Board.
 */
public function medicalBoardCoordinator()
{
    return $this->belongsTo(User::class, 'medical_board_coordinator_pmd_id');
}

/**
 * Get the user responsible for a specific workflow stage
 */
public function getResponsibleUser(string $stage): ?User
{
    return match ($stage) {
        'supervisor_verification' => $this->assignedSupervisor,
        'medical_referral' => null,
        'hr_receipt', 'hr_document_review' => $this->assignedHrOfficer,
        'dmo_clinical_assessment' => $this->assignedDmo,
        'pmd_review', 'pmd_board_findings_upload', 'pmd_acknowledge_findings', 'pmd_review_completeness', 'pmd_forward_to_ministry_hr' => $this->assignedPmd,
        'ministry_hr_processing' => $this->assignedMinistryHrDirector,
        default => null,
    };
}

/**
 * Get the timestamp when a stage was completed
 */
public function getStageCompletedAt(string $stage): ?string
{
    return match ($stage) {
        'supervisor_verification' => $this->verified_at?->format('d M Y H:i'),
        'medical_referral' => $this->medical_report_uploaded_at?->format('d M Y H:i'),
        'hr_receipt' => $this->hr_acknowledged_at?->format('d M Y H:i'),
        'hr_document_review' => $this->hr_processed_at?->format('d M Y H:i'),
        'dmo_clinical_assessment' => $this->clinical_assessment_completed_at?->format('d M Y H:i'),
        'pmd_review' => $this->pmd_review_completed_at?->format('d M Y H:i'),
        'pmd_board_findings_upload' => $this->pmd_uploaded_board_findings_at?->format('d M Y H:i'),
        'pmd_acknowledge_findings' => $this->pmd_acknowledged_board_findings_at?->format('d M Y H:i'),
        'pmd_review_completeness' => $this->pmd_reviewed_findings_completeness_at?->format('d M Y H:i'),
        'pmd_forward_to_ministry_hr' => $this->pmd_forwarded_to_ministry_hr_at?->format('d M Y H:i'),
        'ministry_hr_processing' => $this->ministry_hr_logged_at?->format('d M Y H:i'),
        default => null,
    };
}
}