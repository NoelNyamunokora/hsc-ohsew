<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Provincial Medical Director (PMD) fields
            $table->foreignId('assigned_pmd_id')->nullable()->after('clinical_assessment_completed_by')->constrained('users')->nullOnDelete();
            $table->timestamp('pmd_received_at')->nullable()->after('assigned_pmd_id');
            $table->timestamp('pmd_review_deadline')->nullable()->after('pmd_received_at');
            $table->timestamp('pmd_reviewed_at')->nullable()->after('pmd_review_deadline');
            $table->foreignId('pmd_reviewed_by')->nullable()->after('pmd_reviewed_at')->constrained('users')->nullOnDelete();
            $table->text('pmd_review_notes')->nullable()->after('pmd_reviewed_by');
            $table->string('pmd_decision')->nullable()->after('pmd_review_notes'); // approved, additional_info_required, rejected
            $table->text('pmd_additional_info_request')->nullable()->after('pmd_decision');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropForeign(['assigned_pmd_id']);
            $table->dropForeign(['pmd_reviewed_by']);
            $table->dropColumn([
                'assigned_pmd_id',
                'pmd_received_at',
                'pmd_review_deadline',
                'pmd_reviewed_at',
                'pmd_reviewed_by',
                'pmd_review_notes',
                'pmd_decision',
                'pmd_additional_info_request',
            ]);
        });
    }
};
