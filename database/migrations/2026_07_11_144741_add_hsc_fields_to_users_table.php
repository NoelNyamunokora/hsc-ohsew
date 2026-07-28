<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add all HSC fields to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->after('id');
            $table->string('last_name')->after('first_name');
            $table->string('phone')->nullable()->after('email');
            $table->foreignId('facility_id')->nullable()->after('phone')->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('facility_id')->constrained()->nullOnDelete();
            $table->foreignId('designation_id')->nullable()->after('department_id')->constrained()->nullOnDelete();
            $table->string('professional_id')->nullable()->after('designation_id');
            $table->string('organization')->nullable()->after('professional_id');
            $table->string('status')->default('pending')->after('organization');
            $table->string('employee_id')->nullable()->after('status');
            $table->boolean('is_supervisor')->default(false)->after('employee_id');
            $table->softDeletes()->after('is_supervisor');
        });

        // Drop the default 'name' column — we use first_name + last_name
        if (Schema::hasColumn('users', 'name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('name');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['facility_id']);
            $table->dropForeign(['department_id']);
            $table->dropForeign(['designation_id']);
            $table->dropColumn([
                'first_name', 'last_name', 'phone',
                'facility_id', 'department_id', 'designation_id',
                'professional_id', 'organization', 'status',
                'employee_id', 'is_supervisor', 'deleted_at'
            ]);

            // Restore the name column
            $table->string('name')->after('id');
        });
    }
};