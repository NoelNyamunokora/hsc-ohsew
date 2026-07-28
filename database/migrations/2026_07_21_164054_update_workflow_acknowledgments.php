<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Supervisor acknowledgment (instead of approval)
            $table->boolean('supervisor_acknowledged_medical_report')->default(false)->after('medical_report_files');
            $table->timestamp('supervisor_acknowledged_at')->nullable()->after('supervisor_acknowledged_medical_report');
            $table->text('supervisor_acknowledgment_notes')->nullable()->after('supervisor_acknowledged_at');
            
            // HR Officer acknowledgment and document uploads
            $table->boolean('hr_acknowledged_receipt')->default(false)->after('assigned_hr_officer_id');
            $table->timestamp('hr_acknowledged_at')->nullable()->after('hr_acknowledged_receipt');
            $table->text('hr_acknowledgment_notes')->nullable()->after('hr_acknowledged_at');
            $table->json('hr_uploaded_documents')->nullable()->after('leave_history_notes');
            $table->text('hr_document_notes')->nullable()->after('hr_uploaded_documents');
            $table->text('hr_forwarding_notes')->nullable()->after('hr_document_notes');
            
            // Missing documents request
            $table->text('missing_documents_list')->nullable()->after('hr_forwarding_notes');
            $table->text('documents_request_notes')->nullable()->after('missing_documents_list');
            $table->timestamp('documents_requested_at')->nullable()->after('documents_request_notes');
            $table->foreignId('documents_requested_by')->nullable()->constrained('users')->after('documents_requested_at');
            
            // DMO fields
            $table->timestamp('dmo_received_at')->nullable()->after('assigned_dmo_id');
            $table->boolean('dmo_acknowledged_receipt')->default(false)->after('dmo_received_at');
            $table->timestamp('dmo_acknowledged_at')->nullable()->after('dmo_acknowledged_receipt');
            $table->text('dmo_acknowledgment_notes')->nullable()->after('dmo_acknowledged_at');
            $table->boolean('disability_pension_requested')->default(false)->after('clinical_assessment_completed_by');
            $table->text('disability_pension_request_notes')->nullable()->after('disability_pension_requested');
            
            // PMD acknowledgment
            $table->boolean('pmd_acknowledged_receipt')->default(false)->after('assigned_pmd_id');
            $table->timestamp('pmd_acknowledged_at')->nullable()->after('pmd_acknowledged_receipt');
            $table->text('pmd_acknowledgment_notes')->nullable()->after('pmd_acknowledged_at');
            
            // Ministry HR Director acknowledgment
            $table->boolean('ministry_hr_acknowledged_receipt')->default(false)->after('assigned_ministry_hr_director_id');
            $table->timestamp('ministry_hr_acknowledged_at')->nullable()->after('ministry_hr_acknowledged_receipt');
            $table->text('ministry_hr_acknowledgment_notes')->nullable()->after('ministry_hr_acknowledged_at');
            
            // Permanent Secretary fields
            $table->foreignId('assigned_permanent_secretary_id')->nullable()->constrained('users')->after('ministry_hr_logged_by');
            $table->timestamp('ps_received_at')->nullable()->after('assigned_permanent_secretary_id');
            $table->boolean('ps_acknowledged_receipt')->default(false)->after('ps_received_at');
            $table->timestamp('ps_acknowledged_at')->nullable()->after('ps_acknowledged_receipt');
            $table->text('ps_acknowledgment_notes')->nullable()->after('ps_acknowledged_at');
            $table->timestamp('ps_audit_completed_at')->nullable()->after('ps_acknowledgment_notes');
            $table->text('ps_audit_comments')->nullable()->after('ps_audit_completed_at');
            $table->string('ps_decision')->nullable()->after('ps_audit_comments'); // approved, revise, rejected
            $table->timestamp('ps_returned_to_ministry_hr_at')->nullable()->after('ps_decision');
            
            // Ministry HR - after PS review
            $table->json('ministry_hr_final_documents')->nullable()->after('ministry_case_file_number');
            $table->timestamp('ministry_hr_final_upload_at')->nullable()->after('ministry_hr_final_documents');
            
            // Ministry of Labour and Social Welfare fields
            $table->timestamp('forwarded_to_labour_ministry_at')->nullable()->after('ministry_hr_final_upload_at');
            $table->foreignId('labour_ministry_officer_id')->nullable()->constrained('users')->after('forwarded_to_labour_ministry_at');
            $table->boolean('labour_ministry_acknowledged')->default(false)->after('labour_ministry_officer_id');
            $table->timestamp('labour_ministry_acknowledged_at')->nullable()->after('labour_ministry_acknowledged');
            $table->text('labour_ministry_acknowledgment_notes')->nullable()->after('labour_ministry_acknowledged_at');
            $table->text('labour_ministry_instructions')->nullable()->after('labour_ministry_acknowledgment_notes');
            $table->timestamp('labour_ministry_instructed_at')->nullable()->after('labour_ministry_instructions');
            
            // Medical Board (instructed by Labour Ministry)
            $table->boolean('medical_board_instructed')->default(false)->after('labour_ministry_instructed_at');
            $table->timestamp('medical_board_instruction_date')->nullable()->after('medical_board_instructed');
            $table->foreignId('medical_board_coordinator_pmd_id')->nullable()->constrained('users')->after('medical_board_instruction_date');
            $table->text('medical_board_instruction_notes')->nullable()->after('medical_board_coordinator_pmd_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn([
                'supervisor_acknowledged_medical_report',
                'supervisor_acknowledged_at',
                'supervisor_acknowledgment_notes',
                'hr_acknowledged_receipt',
                'hr_acknowledged_at',
                'hr_acknowledgment_notes',
                'hr_uploaded_documents',
                'hr_document_notes',
                'hr_forwarding_notes',
                'missing_documents_list',
                'documents_request_notes',
                'documents_requested_at',
                'documents_requested_by',
                'dmo_received_at',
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
                'forwarded_to_labour_ministry_at',
                'labour_ministry_officer_id',
                'labour_ministry_acknowledged',
                'labour_ministry_acknowledged_at',
                'labour_ministry_acknowledgment_notes',
                'labour_ministry_instructions',
                'labour_ministry_instructed_at',
                'medical_board_instructed',
                'medical_board_instruction_date',
                'medical_board_coordinator_pmd_id',
                'medical_board_instruction_notes',
            ]);
        });
    }
};
