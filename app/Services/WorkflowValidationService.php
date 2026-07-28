<?php

namespace App\Services;

use App\Models\Incident;
use Illuminate\Support\Collection;

class WorkflowValidationService
{
    /**
     * Define workflow stages with their prerequisites and completion indicators
     */
    public static function getWorkflowStages(): array
    {
        return [
            'supervisor_verification' => [
                'name' => 'Supervisor Verification',
                'status' => 'verified',
                'required_fields' => ['verified_at', 'verified_by_user_id', 'verification_notes'],
                'timeout_days' => 2,
                'escalation_enabled' => true,
            ],
            'medical_referral' => [
                'name' => 'Medical Referral & Report',
                'status' => 'medical_report_received',
                'required_fields' => ['medical_report_uploaded', 'medical_report_uploaded_at'],
                'optional' => true, // Only if medical_referral_required = true
                'timeout_days' => 7,
            ],
            'supervisor_acknowledgment' => [
                'name' => 'Supervisor Acknowledge Medical',
                'status' => 'hr_acknowledged',
                'required_fields' => ['supervisor_acknowledged_medical_report', 'supervisor_acknowledged_at', 'forwarded_to_hr_with_medical'],
                'depends_on' => ['medical_referral'],
                'timeout_days' => 1,
            ],
            'hr_receipt' => [
                'name' => 'HR Receipt & Acknowledgment',
                'status' => 'hr_acknowledged',
                'required_fields' => ['hr_received_at', 'hr_acknowledged_receipt', 'hr_acknowledged_at'],
                'timeout_days' => 1,
                'escalation_enabled' => true,
            ],
            'hr_document_review' => [
                'name' => 'HR Document Review',
                'status' => 'hr_documents_complete',
                'required_fields' => ['hr_processed_at', 'hr_processed_by_user_id', 'hr_acknowledged_receipt'],
                'timeout_days' => 5,
                'escalation_enabled' => true,
            ],
            'dmo_clinical_assessment' => [
                'name' => 'DMO Clinical Assessment',
                'status' => 'dmo_assessed',
                'required_fields' => ['assigned_dmo_id', 'clinical_assessment_completed_at', 'dmo_acknowledged_receipt', 'dmo_acknowledged_at'],
                'timeout_days' => 5,
                'escalation_enabled' => true,
            ],
            'pmd_review' => [
                'name' => 'PMD Review & Board Initiation',
                'status' => 'awaiting_medical_board',
                'required_fields' => ['assigned_pmd_id', 'pmd_acknowledged_at', 'pmd_review_completed_at', 'pmd_board_members'],
                'timeout_days' => 7,
                'escalation_enabled' => true,
            ],
            'pmd_board_findings_upload' => [
                'name' => 'PMD Upload Board Findings',
                'status' => 'awaiting_medical_board',
                'required_fields' => ['pmd_uploaded_board_findings', 'pmd_uploaded_board_findings_at', 'pmd_board_findings_files'],
                'depends_on' => ['pmd_review'],
                'timeout_days' => 14,
                'escalation_enabled' => true,
            ],
            'pmd_acknowledge_findings' => [
                'name' => 'PMD Acknowledge Findings',
                'status' => 'awaiting_medical_board',
                'required_fields' => ['pmd_acknowledged_board_findings', 'pmd_acknowledged_board_findings_at'],
                'depends_on' => ['pmd_board_findings_upload'],
                'timeout_days' => 1,
            ],
            'pmd_review_completeness' => [
                'name' => 'PMD Review Completeness',
                'status' => 'awaiting_medical_board',
                'required_fields' => ['pmd_reviewed_board_findings_completeness', 'pmd_reviewed_findings_completeness_at', 'pmd_completeness_status'],
                'depends_on' => ['pmd_acknowledge_findings'],
                'timeout_days' => 3,
                'escalation_enabled' => true,
            ],
            'pmd_forward_to_ministry_hr' => [
                'name' => 'PMD Forward to Ministry HR',
                'required_fields' => ['pmd_forwarded_to_ministry_hr', 'pmd_forwarded_to_ministry_hr_at', 'pmd_completeness_status' => 'complete'],
                'depends_on' => ['pmd_review_completeness'],
                'status' => 'awaiting_ministry_hr_processing',
                'timeout_days' => 1,
            ],
            'ministry_hr_processing' => [
                'name' => 'Ministry HR Processing',
                'status' => 'awaiting_ministry_hr_processing',
                'required_fields' => ['assigned_ministry_hr_director_id', 'ministry_hr_received_at', 'ministry_hr_logged_at'],
                'timeout_days' => 5,
                'escalation_enabled' => true,
            ],
        ];
    }

    /**
     * Check if an incident has completed a specific stage
     */
    public static function hasCompletedStage(Incident $incident, string $stage): bool
    {
        $stages = self::getWorkflowStages();
        if (!isset($stages[$stage])) {
            return false;
        }

        $stageConfig = $stages[$stage];
        $requiredFields = $stageConfig['required_fields'];

        // Check all required fields are filled
        foreach ($requiredFields as $field => $expectedValue) {
            $actualValue = $incident->{$field} ?? null;
            
            // If expecting a specific value
            if (is_string($field)) {
                if ($actualValue !== $expectedValue) {
                    return false;
                }
            } else {
                // Just check field exists and not null/empty
                if (empty($actualValue)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get all incomplete stages for an incident
     */
    public static function getIncompleteStages(Incident $incident): Collection
    {
        $incomplete = collect();
        $stages = self::getWorkflowStages();

        foreach ($stages as $key => $config) {
            // Check if this stage is optional and conditions aren't met
            if (isset($config['optional']) && $config['optional']) {
                if (!$incident->medical_referral_required) {
                    continue;
                }
            }

            if (!self::hasCompletedStage($incident, $key)) {
                $incomplete->push([
                    'stage' => $key,
                    'name' => $config['name'],
                    'status' => $config['status'] ?? null,
                    'required_fields' => $config['required_fields'] ?? [],
                    'depends_on' => $config['depends_on'] ?? [],
                    'days_allowed' => $config['timeout_days'] ?? null,
                ]);
            }
        }

        return $incomplete;
    }

    /**
     * Check if an incident is overdue for any stage
     */
    public static function getOverdueStages(Incident $incident): Collection
    {
        $overdue = collect();
        $stages = self::getWorkflowStages();

        foreach ($stages as $key => $config) {
            if (!isset($config['timeout_days'])) {
                continue;
            }

            // Determine which timestamp to check
            $checkField = match ($key) {
                'supervisor_verification' => 'incident_date',
                'medical_referral' => 'medical_referral_date',
                'hr_receipt' => 'hr_received_at',
                'dmo_clinical_assessment' => 'dmo_review_completed_at',
                'pmd_review' => 'pmd_received_at',
                'pmd_board_findings_upload' => 'pmd_review_completed_at',
                'pmd_acknowledge_findings' => 'pmd_uploaded_board_findings_at',
                'pmd_review_completeness' => 'pmd_acknowledged_board_findings_at',
                'pmd_forward_to_ministry_hr' => 'pmd_reviewed_findings_completeness_at',
                default => null,
            };

            if (!$checkField || !$incident->$checkField) {
                continue;
            }

            // Ensure we have a datetime object, not a scalar value
            $dateValue = $incident->$checkField;
            if (!$dateValue instanceof \DateTime && !is_string($dateValue)) {
                continue; // Skip if it's not a date field (e.g., an ID)
            }

            // Convert to Carbon instance if needed
            if (is_string($dateValue)) {
                $dateValue = \Carbon\Carbon::parse($dateValue);
            }

            $deadline = $dateValue->addDays($config['timeout_days']);
            
            if (now()->isAfter($deadline) && !self::hasCompletedStage($incident, $key)) {
                $overdue->push([
                    'stage' => $key,
                    'name' => $config['name'],
                    'deadline' => $deadline,
                    'days_overdue' => now()->diffInDays($deadline),
                    'assigned_to' => $incident->getResponsibleUser($key),
                ]);
            }
        }

        return $overdue;
    }

    /**
     * Get next pending stage(s) for an incident
     */
    public static function getNextStages(Incident $incident): Collection
    {
        $incomplete = self::getIncompleteStages($incident);
        
        return $incomplete->filter(function ($stage) {
            // If stage has dependencies, check if all are met
            if (!empty($stage['depends_on'])) {
                foreach ($stage['depends_on'] as $dependency) {
                    if (!self::hasCompletedStage($incident, $dependency)) {
                        return false;
                    }
                }
            }
            return true;
        })->take(1); // Return only the immediate next stage
    }

    /**
     * Get workflow completion percentage
     */
    public static function getCompletionPercentage(Incident $incident): int
    {
        $stages = self::getWorkflowStages();
        $completed = 0;

        foreach ($stages as $key => $config) {
            if (self::hasCompletedStage($incident, $key)) {
                $completed++;
            }
        }

        return round(($completed / count($stages)) * 100);
    }

    /**
     * Get a progress timeline of all stages
     */
    public static function getProgressTimeline(Incident $incident): array
    {
        $timeline = [];
        $stages = self::getWorkflowStages();

        foreach ($stages as $key => $config) {
            $completed = self::hasCompletedStage($incident, $key);
            $timeline[] = [
                'stage' => $key,
                'name' => $config['name'],
                'completed' => $completed,
                'completed_at' => $completed ? $incident->getStageCompletedAt($key) : null,
                'status' => $config['status'] ?? null,
            ];
        }

        return $timeline;
    }
}
