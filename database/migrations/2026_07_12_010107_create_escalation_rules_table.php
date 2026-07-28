<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escalation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_type_id')->constrained()->cascadeOnDelete();
            $table->integer('escalation_level');
            $table->foreignId('designation_id')->constrained();
            $table->integer('hours_before_escalation')->default(48);
            $table->text('description')->nullable();
            $table->unique(['facility_type_id', 'escalation_level']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escalation_rules');
    }
};