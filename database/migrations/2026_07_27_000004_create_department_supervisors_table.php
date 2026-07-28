<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Department Supervisors table - Maps specific supervisors to departments within facilities
     * Example: User "John Smith" (Matron) supervises Department "Maternity" in Facility "Parirenyatwa"
     */
    public function up(): void
    {
        Schema::create('department_supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supervisor_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();

            // Ensure one supervisor per facility-department combination (or null if removed)
            $table->unique(['facility_id', 'department_id'], 'unique_facility_department_supervisor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_supervisors');
    }
};
