<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_number')->unique();

            $table->foreignId('reported_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reporter_first_name');
            $table->string('reporter_last_name');
            $table->string('reporter_phone')->nullable();
            $table->string('reporter_email')->nullable();
            $table->boolean('reporter_is_injured_worker')->default(true);

            $table->string('worker_first_name');
            $table->string('worker_last_name');
            $table->string('worker_employee_id')->nullable();
            $table->string('worker_phone')->nullable();

            $table->foreignId('facility_id')->constrained();
            $table->foreignId('department_id')->constrained();
            $table->foreignId('designation_id')->nullable()->constrained();

            $table->foreignId('assigned_supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('supervisor_first_name')->nullable();
            $table->string('supervisor_last_name')->nullable();

            $table->date('incident_date');
            $table->time('incident_time');
            $table->string('location_within_facility');
            $table->text('description');
            $table->string('injury_type');
            $table->string('body_part_affected')->nullable();
            $table->boolean('witnesses_present')->default(false);
            $table->text('witness_details')->nullable();
            $table->text('immediate_action_taken')->nullable();

            $table->string('status')->default('submitted');
            $table->integer('escalation_level')->default(0);
            $table->timestamp('verification_deadline')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('verification_notes')->nullable();
            $table->boolean('self_reported')->default(false);
            $table->json('escalation_history')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};