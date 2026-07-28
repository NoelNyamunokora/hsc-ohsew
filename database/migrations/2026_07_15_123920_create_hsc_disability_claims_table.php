<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hsc_disability_claims', function (Blueprint $table) {
            $table->id();
            $table->string('claim_number')->unique();
            $table->foreignId('incident_id')->constrained('incidents')->cascadeOnDelete();
            $table->foreignId('submitted_by_user_id')->constrained('users');
            $table->date('submission_date');
            $table->string('hsc_status')->default('submitted'); // submitted, under_review, approved, declined
            $table->date('hsc_approval_date')->nullable();
            $table->text('hsc_notes')->nullable();
           $table->unsignedBigInteger('medical_board_assessment_id')->nullable();
            $table->decimal('disablement_percentage', 5, 2)->nullable();
            $table->boolean('retirement_recommended')->default(false);
            $table->string('treasury_status')->default('pending'); // pending, paid, partially_paid
            $table->decimal('payment_amount', 15, 2)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hsc_disability_claims');
    }
};