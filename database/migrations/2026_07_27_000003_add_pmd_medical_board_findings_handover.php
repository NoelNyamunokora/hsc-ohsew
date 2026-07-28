<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * PMD workflow for receiving, uploading, reviewing, and forwarding Medical Board findings:
     * 1. PMD uploads Medical Board findings (hard copies scanned/uploaded)
     * 2. PMD acknowledges receipt of board findings in system
     * 3. PMD reviews findings for completeness
     * 4. PMD forwards complete file to Ministry HR Director
     */
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Step 1: PMD uploads Medical Board findings (hard copies scanned/uploaded)
            $table->boolean('pmd_uploaded_board_findings')->default(false)->after('dmo_review_notes');
            $table->timestamp('pmd_uploaded_board_findings_at')->nullable()->after('pmd_uploaded_board_findings');
            $table->json('pmd_board_findings_files')->nullable()->after('pmd_uploaded_board_findings_at');
            $table->text('pmd_findings_upload_notes')->nullable()->after('pmd_board_findings_files');

            // Step 2: PMD acknowledges receipt of board findings in system
            $table->boolean('pmd_acknowledged_board_findings')->default(false)->after('pmd_findings_upload_notes');
            $table->timestamp('pmd_acknowledged_board_findings_at')->nullable()->after('pmd_acknowledged_board_findings');
            $table->text('pmd_findings_acknowledgment_notes')->nullable()->after('pmd_acknowledged_board_findings_at');

            // Step 3: PMD reviews findings for completeness
            $table->boolean('pmd_reviewed_board_findings_completeness')->default(false)->after('pmd_findings_acknowledgment_notes');
            $table->timestamp('pmd_reviewed_findings_completeness_at')->nullable()->after('pmd_reviewed_board_findings_completeness');
            $table->text('pmd_completeness_review_notes')->nullable()->after('pmd_reviewed_findings_completeness_at');
            $table->string('pmd_completeness_status')->nullable()->after('pmd_completeness_review_notes'); // complete, incomplete, requires_amendment

            // Step 4: PMD forwards complete file to Ministry HR Director
            $table->boolean('pmd_forwarded_to_ministry_hr')->default(false)->after('pmd_completeness_status');
            $table->timestamp('pmd_forwarded_to_ministry_hr_at')->nullable()->after('pmd_forwarded_to_ministry_hr');
            $table->text('pmd_ministry_handover_notes')->nullable()->after('pmd_forwarded_to_ministry_hr_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
