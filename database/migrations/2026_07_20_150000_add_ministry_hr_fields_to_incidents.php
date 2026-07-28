<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Director of HR (MoHCC Head Office) fields
            $table->foreignId('assigned_ministry_hr_director_id')->nullable()->after('pmd_additional_info_request')->constrained('users')->nullOnDelete();
            $table->timestamp('ministry_hr_received_at')->nullable()->after('assigned_ministry_hr_director_id');
            $table->timestamp('ministry_hr_logged_at')->nullable()->after('ministry_hr_received_at');
            $table->foreignId('ministry_hr_logged_by')->nullable()->after('ministry_hr_logged_at')->constrained('users')->nullOnDelete();
            $table->string('ministry_case_file_number')->nullable()->unique()->after('ministry_hr_logged_by');
            $table->text('ministry_hr_notes')->nullable()->after('ministry_case_file_number');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropForeign(['assigned_ministry_hr_director_id']);
            $table->dropForeign(['ministry_hr_logged_by']);
            $table->dropColumn([
                'assigned_ministry_hr_director_id',
                'ministry_hr_received_at',
                'ministry_hr_logged_at',
                'ministry_hr_logged_by',
                'ministry_case_file_number',
                'ministry_hr_notes',
            ]);
        });
    }
};
