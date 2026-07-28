<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MinistryHRDocument extends Model
{
    protected $fillable = [
        'incident_id',
        'uploaded_by_user_id',
        'physical_documents_received_date',
        'received_from',
        'documents_received_notes',
        'injury_on_duty_form_received',
        'supervisor_verification_received',
        'hr_leave_history_received',
        'clinical_assessment_received',
        'pmd_review_received',
        'medical_certificates_received',
        'witness_statements_received',
        'investigation_report_received',
        'other_documents_received',
        'documents_legible',
        'documents_complete',
        'missing_or_illegible_notes',
        'documents_scanned_date',
        'scanned_by_user_id',
        'uploaded_files',
        'logged_into_system_date',
        'digital_file_reference',
        'digital_system_notes',
        'case_summary',
        'injury_severity_classification',
        'urgency_level',
        'special_considerations',
        'ready_for_permanent_secretary',
        'submitted_to_permanent_secretary_at',
    ];

    protected $casts = [
        'physical_documents_received_date' => 'date',
        'injury_on_duty_form_received' => 'boolean',
        'supervisor_verification_received' => 'boolean',
        'hr_leave_history_received' => 'boolean',
        'clinical_assessment_received' => 'boolean',
        'pmd_review_received' => 'boolean',
        'medical_certificates_received' => 'boolean',
        'witness_statements_received' => 'boolean',
        'investigation_report_received' => 'boolean',
        'documents_legible' => 'boolean',
        'documents_complete' => 'boolean',
        'documents_scanned_date' => 'date',
        'uploaded_files' => 'array',
        'logged_into_system_date' => 'date',
        'ready_for_permanent_secretary' => 'boolean',
        'submitted_to_permanent_secretary_at' => 'datetime',
    ];

    /**
     * Ministry HR document belongs to an incident.
     */
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    /**
     * User who uploaded/received the documents.
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    /**
     * User who scanned the documents.
     */
    public function scannedBy()
    {
        return $this->belongsTo(User::class, 'scanned_by_user_id');
    }
}
