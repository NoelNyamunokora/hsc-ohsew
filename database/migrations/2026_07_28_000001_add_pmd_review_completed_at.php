<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add missing pmd_review_completed_at column that is referenced in PMDDashboardController
     * and other parts of the codebase for tracking when PMD completes review.
     */
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // PMD review completion timestamp (tracks when PMD completes review and initiates Medical Board)
            $table->timestamp('pmd_review_completed_at')->nullable()->after('pmd_acknowledgment_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn('pmd_review_completed_at');
        });
    }
};
