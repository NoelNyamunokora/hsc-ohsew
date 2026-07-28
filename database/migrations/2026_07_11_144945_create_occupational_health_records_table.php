<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('occupational_health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('record_type');
            $table->date('examination_date');
            $table->foreignId('doctor_user_id')->constrained('users');
            $table->text('findings')->nullable();
            $table->string('fitness_status');
            $table->text('restrictions')->nullable();
            $table->date('next_review_date')->nullable();
            $table->string('document_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('occupational_health_records');
    }
};