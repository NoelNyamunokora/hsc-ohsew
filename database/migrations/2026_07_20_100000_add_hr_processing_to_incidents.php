<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // HR Processing fields
            $table->foreignId('assigned_hr_officer_id')->nullable()->after('verified_by_user_id')->constrained('users')->nullOnDelete();
            $table->timestamp('hr_received_at')->nullable()->after('assigned_hr_officer_id');
            $table->timestamp('hr_processed_at')->nullable()->after('hr_received_at');
            $table->foreignId('hr_processed_by_user_id')->nullable()->after('hr_processed_at')->constrained('users')->nullOnDelete();
            $table->text('leave_history_notes')->nullable()->after('hr_processed_by_user_id');
            $table->boolean('clinical_assessment_requested')->default(false)->after('leave_history_notes');
            $table->timestamp('clinical_assessment_requested_at')->nullable()->after('clinical_assessment_requested');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropForeign(['assigned_hr_officer_id']);
            $table->dropForeign(['hr_processed_by_user_id']);
            $table->dropColumn([
                'assigned_hr_officer_id',
                'hr_received_at',
                'hr_processed_at',
                'hr_processed_by_user_id',
                'leave_history_notes',
                'clinical_assessment_requested',
                'clinical_assessment_requested_at',
            ]);
        });
    }
};
