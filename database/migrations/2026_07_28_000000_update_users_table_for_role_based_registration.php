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
        Schema::table('users', function (Blueprint $table) {
            // Make facility_id nullable for non-facility roles
            $table->foreignId('facility_id')->nullable()->change();
            
            // Add province_id for province-level roles (PMD)
            $table->foreignId('province_id')->nullable()->constrained()->onDelete('set null');
            
            // Add district_id for district-level roles (DMO, Labour Inspector)
            $table->foreignId('district_id')->nullable()->constrained()->onDelete('set null');
            
            // Assignment type to determine organizational context
            $table->enum('assignment_type', ['facility', 'province', 'district', 'national'])->default('facility');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeignKeyIfExists('users_province_id_foreign');
            $table->dropForeignKeyIfExists('users_district_id_foreign');
            $table->dropColumn(['province_id', 'district_id', 'assignment_type']);
            
            // Revert facility_id back to required
            $table->foreignId('facility_id')->nullable(false)->change();
        });
    }
};
