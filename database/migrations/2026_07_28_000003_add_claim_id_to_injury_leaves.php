<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('injury_leaves', function (Blueprint $table) {
            $table->unsignedBigInteger('claim_id')->nullable()->after('incident_id');
        });
    }

    /**
     * Rollback the migrations.
     */
    public function down(): void
    {
        Schema::table('injury_leaves', function (Blueprint $table) {
            $table->dropColumn('claim_id');
        });
    }
};
