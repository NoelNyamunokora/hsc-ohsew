<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('designations', function (Blueprint $table) {
            // Add department_type if it doesn't exist
            if (!Schema::hasColumn('designations', 'department_type')) {
                $table->string('department_type')->nullable()->comment('nursing, medical, pharmacy, etc.');
            }
        });
    }

    public function down(): void
    {
        Schema::table('designations', function (Blueprint $table) {
            if (Schema::hasColumn('designations', 'department_type')) {
                $table->dropColumn('department_type');
            }
        });
    }
};
