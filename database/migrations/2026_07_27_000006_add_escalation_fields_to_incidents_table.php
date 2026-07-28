<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Add if they don't exist
            if (!Schema::hasColumn('incidents', 'current_escalation_level')) {
                $table->unsignedSmallInteger('current_escalation_level')->default(0)->after('escalation_level');
            }
            if (!Schema::hasColumn('incidents', 'escalation_deadline')) {
                $table->timestamp('escalation_deadline')->nullable()->after('verification_deadline');
            }
            if (!Schema::hasColumn('incidents', 'escalation_history')) {
                $table->json('escalation_history')->nullable()->after('escalation_deadline');
            }
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn(['current_escalation_level', 'escalation_deadline', 'escalation_history']);
        });
    }
};
