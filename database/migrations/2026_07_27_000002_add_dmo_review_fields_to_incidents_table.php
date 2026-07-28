<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // DMO Review Completion Fields (dmo_acknowledged_receipt and assigned_pmd_id already exist from earlier migrations)
            $table->timestamp('dmo_review_completed_at')->nullable()->after('dmo_acknowledgment_notes');
            $table->text('dmo_review_notes')->nullable()->after('dmo_review_completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn([
                'dmo_review_completed_at',
                'dmo_review_notes',
            ]);
        });
    }
};
