<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hsc_disability_claims', function (Blueprint $table) {
            $table->foreign('medical_board_assessment_id')
                  ->references('id')
                  ->on('medical_board_assessments')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('hsc_disability_claims', function (Blueprint $table) {
            $table->dropForeign(['medical_board_assessment_id']);
        });
    }
};