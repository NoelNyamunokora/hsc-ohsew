<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            // Add location column if it doesn't exist to support CSV import
            if (!Schema::hasColumn('facilities', 'location')) {
                $table->string('location')->nullable()->after('ownership');
            }
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            if (Schema::hasColumn('facilities', 'location')) {
                $table->dropColumn('location');
            }
        });
    }
};
