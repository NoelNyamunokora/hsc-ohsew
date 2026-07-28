<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pep_tracking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exposure_incident_id')->constrained()->cascadeOnDelete();
            $table->date('dose_date');
            $table->integer('dose_number');
            $table->string('medication');
            $table->boolean('taken')->default(false);
            $table->text('side_effects')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pep_tracking');
    }
};