<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->foreignId('assigned_investigator_id')
                ->nullable()
                ->after('assigned_supervisor_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('investigation_deadline')
                ->nullable()
                ->after('verification_deadline');
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropForeign(['assigned_investigator_id']);
            $table->dropColumn(['assigned_investigator_id', 'investigation_deadline']);
        });
    }
};