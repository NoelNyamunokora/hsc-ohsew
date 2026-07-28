<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provincial_medical_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pmd_user_id')->constrained('users')->cascadeOnDelete();
            
            // Review Details
            $table->date('review_date');
            
            // ========================================
            // MEDICO-LEGAL AUDIT
            // ========================================
            
            // 1. Clinical Findings Verification
            $table->text('clinical_findings_review')->nullable();
            $table->boolean('clinical_findings_verified')->default(false);
            $table->text('clinical_findings_discrepancies')->nullable();
            
            // 2. Accident Facts Verification (Legal Verification)
            $table->text('accident_facts_review');
            $table->boolean('accident_facts_verified')->default(false);
            $table->text('accident_inconsistencies')->nullable();
            $table->boolean('accident_circumstances_consistent')->default(true);
            $table->text('accident_verification_notes')->nullable();
            
            // 3. Work-Relatedness Legal Verification
            $table->boolean('work_relatedness_confirmed')->default(true);
            $table->text('work_relatedness_justification');
            $table->string('legal_classification'); // occupational_injury, work_related_injury, non_work_related
            
            // 4. Bodily Damage Quantification (Official Assessment)
            $table->text('bodily_damage_assessment');
            $table->string('injury_severity_classification'); // minor, moderate, severe, critical, life_threatening
            $table->integer('bodily_damage_percentage')->nullable(); // 0-100% official bodily damage rating
            $table->text('bodily_damage_justification');
            
            // 5. Functional Impairment Assessment
            $table->boolean('functional_impairment_present')->default(false);
            $table->text('functional_impairment_description')->nullable();
            $table->integer('functional_impairment_percentage')->nullable(); // 0-100%
            
            // 6. Permanent Disability Assessment
            $table->boolean('permanent_disability_likely')->default(false);
            $table->integer('estimated_disability_percentage')->nullable(); // 0-100%
            $table->text('disability_assessment_notes')->nullable();
            
            // 7. Treatment Appropriateness Review
            $table->boolean('treatment_appropriate')->default(true);
            $table->text('treatment_review_notes')->nullable();
            $table->boolean('additional_treatment_required')->default(false);
            $table->text('additional_treatment_recommendations')->nullable();
            
            // 8. Recovery Prognosis
            $table->string('recovery_prognosis'); // full_recovery, partial_recovery, no_recovery, uncertain
            $table->integer('revised_recovery_days')->nullable();
            $table->text('prognosis_justification')->nullable();
            
            // 9. Documentation Completeness
            $table->boolean('documentation_complete')->default(false);
            $table->text('missing_documents')->nullable();
            
            // ========================================
            // PMD MEDICO-LEGAL OPINION
            // ========================================
            $table->text('medico_legal_opinion');
            $table->text('legal_findings_summary');
            $table->text('bodily_damage_summary');
            
            // PMD Recommendation
            $table->string('recommendation'); // approve_for_escalation, request_additional_assessment, refer_medical_board, reject_claim
            $table->text('recommendation_justification');
            $table->text('additional_info_required')->nullable();
            
            // PMD Decision
            $table->string('decision'); // approved, additional_info_required, rejected
            $table->text('decision_notes')->nullable();
            
            // Documents
            $table->string('audit_report_path')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provincial_medical_reviews');
    }
};
