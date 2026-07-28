<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investigations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('investigator_user_id')->constrained('users');
            $table->date('start_date');
            $table->date('completion_date')->nullable();
            $table->text('scope')->nullable();
            $table->boolean('witnesses_interviewed')->default(false);
            $table->boolean('site_visit_conducted')->default(false);
            $table->text('site_visit_findings')->nullable();
            $table->boolean('safety_protocols_followed')->nullable();
            $table->text('protocol_violations')->nullable();
            $table->text('root_cause_analysis');
            $table->json('contributing_factors')->nullable();
            $table->boolean('injury_work_related');
            $table->string('negligence_finding')->nullable();
            $table->text('recommendations');
            $table->text('preventive_measures')->nullable();
            $table->text('conclusion');
            $table->string('status')->default('in_progress');
            $table->string('document_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investigations');
    }
};