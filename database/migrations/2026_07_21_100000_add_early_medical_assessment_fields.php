<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Early Medical Assessment (right after supervisor verification)
            $table->boolean('medical_referral_required')->default(false)->after('verification_notes');
            $table->foreignId('referred_medical_practitioner_id')->nullable()->after('medical_referral_required')->constrained('users')->nullOnDelete();
            $table->timestamp('medical_referral_date')->nullable()->after('referred_medical_practitioner_id');
            $table->text('medical_referral_notes')->nullable()->after('medical_referral_date');
            
            // Medical Report Upload (by worker or supervisor)
            $table->boolean('medical_report_uploaded')->default(false)->after('medical_referral_notes');
            $table->timestamp('medical_report_uploaded_at')->nullable()->after('medical_report_uploaded');
            $table->foreignId('medical_report_uploaded_by')->nullable()->after('medical_report_uploaded_at')->constrained('users')->nullOnDelete();
            $table->json('medical_report_files')->nullable()->after('medical_report_uploaded_by');
            
            // Supervisor forwards to HR with medical report
            $table->boolean('forwarded_to_hr_with_medical')->default(false)->after('medical_report_files');
            $table->timestamp('forwarded_to_hr_at')->nullable()->after('forwarded_to_hr_with_medical');
            $table->text('supervisor_forwarding_notes')->nullable()->after('forwarded_to_hr_at');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropForeign(['referred_medical_practitioner_id']);
            $table->dropForeign(['medical_report_uploaded_by']);
            $table->dropColumn([
                'medical_referral_required',
                'referred_medical_practitioner_id',
                'medical_referral_date',
                'medical_referral_notes',
                'medical_report_uploaded',
                'medical_report_uploaded_at',
                'medical_report_uploaded_by',
                'medical_report_files',
                'forwarded_to_hr_with_medical',
                'forwarded_to_hr_at',
                'supervisor_forwarding_notes',
            ]);
        });
    }
};
