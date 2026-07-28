<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // DMO (District Medical Officer) fields
            $table->foreignId('assigned_dmo_id')->nullable()->after('clinical_assessment_requested_at')->constrained('users')->nullOnDelete();
            $table->timestamp('dmo_assessment_deadline')->nullable()->after('assigned_dmo_id');
            $table->timestamp('clinical_assessment_completed_at')->nullable()->after('dmo_assessment_deadline');
            $table->foreignId('clinical_assessment_completed_by')->nullable()->after('clinical_assessment_completed_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropForeign(['assigned_dmo_id']);
            $table->dropForeign(['clinical_assessment_completed_by']);
            $table->dropColumn([
                'assigned_dmo_id',
                'dmo_assessment_deadline',
                'clinical_assessment_completed_at',
                'clinical_assessment_completed_by',
            ]);
        });
    }
};
