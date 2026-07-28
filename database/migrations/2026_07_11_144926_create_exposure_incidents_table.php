<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exposure_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('exposure_number')->unique();

            $table->foreignId('incident_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exposed_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('exposed_first_name');
            $table->string('exposed_last_name');

            $table->string('exposure_type');
            $table->text('description');
            $table->date('exposure_date');
            $table->time('exposure_time');

            $table->string('source_patient_name')->nullable();
            $table->string('source_patient_id')->nullable();
            $table->string('source_hiv_status')->nullable();
            $table->string('source_hbv_status')->nullable();
            $table->string('source_hcv_status')->nullable();

            $table->text('immediate_action_taken');
            $table->boolean('pep_initiated')->default(false);
            $table->date('pep_start_date')->nullable();

            $table->string('status')->default('reported');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exposure_incidents');
    }
};