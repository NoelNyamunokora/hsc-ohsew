<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->string('claim_number')->unique();
            $table->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submitted_by_user_id')->constrained('users');
            $table->date('submission_date');
            $table->date('incident_date');
            $table->string('status')->default('draft');
            $table->foreignId('assigned_nssa_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('nssa_notes')->nullable();
            $table->string('compensation_type')->nullable();
            $table->decimal('compensation_amount', 15, 2)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};