<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ministry_hr_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by_user_id')->constrained('users')->cascadeOnDelete();
            
            // Document Reception Details
            $table->date('physical_documents_received_date');
            $table->string('received_from'); // e.g., "Provincial Medical Director - Harare"
            $table->text('documents_received_notes')->nullable();
            
            // Document Checklist (what was received)
            $table->boolean('injury_on_duty_form_received')->default(false);
            $table->boolean('supervisor_verification_received')->default(false);
            $table->boolean('hr_leave_history_received')->default(false);
            $table->boolean('clinical_assessment_received')->default(false);
            $table->boolean('pmd_review_received')->default(false);
            $table->boolean('medical_certificates_received')->default(false);
            $table->boolean('witness_statements_received')->default(false);
            $table->boolean('investigation_report_received')->default(false);
            $table->text('other_documents_received')->nullable();
            
            // Document Quality Check
            $table->boolean('documents_legible')->default(true);
            $table->boolean('documents_complete')->default(true);
            $table->text('missing_or_illegible_notes')->nullable();
            
            // Digital Upload Details
            $table->date('documents_scanned_date')->nullable();
            $table->foreignId('scanned_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('uploaded_files')->nullable(); // Array of file paths
            
            // Digital System Logging
            $table->date('logged_into_system_date')->nullable();
            $table->string('digital_file_reference')->nullable();
            $table->text('digital_system_notes')->nullable();
            
            // Case Summary (for ministry records)
            $table->text('case_summary');
            $table->string('injury_severity_classification'); // minor, moderate, severe, critical, permanent_disability
            $table->string('urgency_level')->default('normal'); // normal, urgent, critical
            $table->text('special_considerations')->nullable();
            
            // Verification
            $table->boolean('ready_for_permanent_secretary')->default(false);
            $table->timestamp('submitted_to_permanent_secretary_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ministry_hr_documents');
    }
};
