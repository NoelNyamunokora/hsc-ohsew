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
        Schema::table('facilities', function (Blueprint $table) {
            // Add ownership type (government, mission, private, council)
            $table->enum('ownership', ['government', 'mission', 'private', 'council', 'other'])->nullable()->after('name');
            
            // Add facility level (primary, secondary, tertiary)
            $table->enum('level', ['primary', 'secondary', 'tertiary'])->nullable()->after('ownership');
            
            // Add detailed location information
            $table->text('location_details')->nullable()->after('city');
            
            // Add coordinates if available
            $table->decimal('latitude', 10, 8)->nullable()->after('location_details');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn(['ownership', 'level', 'location_details', 'latitude', 'longitude']);
        });
    }
};
