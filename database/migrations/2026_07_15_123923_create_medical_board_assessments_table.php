<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_board_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained('incidents')->cascadeOnDelete();
            $table->date('board_date');
            $table->text('board_members')->nullable();
            $table->decimal('disablement_percentage', 5, 2)->nullable();
            $table->string('fitness_for_duty')->nullable(); // fit, temporarily_unfit, permanently_unfit, retired
            $table->boolean('retirement_recommended')->default(false);
            $table->text('remarks')->nullable();
            $table->foreignId('assessed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_board_assessments');
    }
};