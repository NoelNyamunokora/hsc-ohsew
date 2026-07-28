<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dmo_user_id')->constrained('users')->cascadeOnDelete();
            
            // Examination Details
            $table->date('examination_date');
            $table->text('patient_history')->nullable();
            $table->text('physical_examination_findings');
            
            // Diagnosis
            $table->string('primary_diagnosis');
            $table->string('icd10_code')->nullable();
            $table->text('secondary_diagnoses')->nullable();
            
            // Injury Assessment
            $table->string('injury_severity')->nullable(); // mild, moderate, severe, critical
            $table->text('injury_description');
            $table->boolean('injury_work_related')->default(true);
            $table->text('work_relation_explanation')->nullable();
            
            // Treatment
            $table->text('treatment_provided');
            $table->text('medications_prescribed')->nullable();
            $table->boolean('hospitalization_required')->default(false);
            $table->date('hospitalization_start_date')->nullable();
            $table->date('hospitalization_end_date')->nullable();
            $table->string('hospital_name')->nullable();
            
            // Work Capacity
            $table->string('work_capacity_status'); // fit, unfit, restricted
            $table->text('work_restrictions')->nullable();
            $table->integer('estimated_recovery_days')->nullable();
            $table->date('expected_return_to_work_date')->nullable();
            
            // Follow-up
            $table->boolean('follow_up_required')->default(false);
            $table->date('follow_up_date')->nullable();
            $table->text('follow_up_notes')->nullable();
            
            // Disability Assessment (if applicable)
            $table->boolean('permanent_disability_suspected')->default(false);
            $table->text('disability_notes')->nullable();
            $table->integer('preliminary_disability_percentage')->nullable();
            
            // Referrals
            $table->boolean('specialist_referral_required')->default(false);
            $table->string('specialist_type')->nullable();
            $table->text('referral_reason')->nullable();
            
            // Clinical Opinion
            $table->text('clinical_opinion');
            $table->text('recommendations');
            
            // Documents
            $table->string('document_path')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_assessments');
    }
};
