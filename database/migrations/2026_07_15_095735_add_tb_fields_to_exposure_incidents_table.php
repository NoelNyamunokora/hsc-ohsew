<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exposure_incidents', function (Blueprint $table) {
            // TB Screening
            $table->date('tb_screening_date')->nullable();
            $table->string('tb_screening_method')->nullable(); // TST, IGRA
            $table->string('tb_screening_result')->nullable(); // positive, negative

            // Chest X-ray
            $table->date('chest_xray_date')->nullable();
            $table->string('chest_xray_result')->nullable(); // normal, abnormal

            // Sputum test
            $table->date('sputum_test_date')->nullable();
            $table->string('sputum_result')->nullable(); // positive, negative

            // Culture test
            $table->date('culture_test_date')->nullable();
            $table->string('culture_result')->nullable(); // positive, negative

            // TB Treatment
            $table->date('tb_treatment_start')->nullable();
            $table->date('tb_treatment_end')->nullable();
            $table->string('tb_treatment_regimen')->nullable(); // e.g., 2HRZE/4HR

            // Clearance
            $table->date('tb_clearance_date')->nullable();
            $table->string('tb_clearance_status')->nullable(); // cleared, not_cleared
        });
    }

    public function down(): void
    {
        Schema::table('exposure_incidents', function (Blueprint $table) {
            $table->dropColumn([
                'tb_screening_date', 'tb_screening_method', 'tb_screening_result',
                'chest_xray_date', 'chest_xray_result',
                'sputum_test_date', 'sputum_result',
                'culture_test_date', 'culture_result',
                'tb_treatment_start', 'tb_treatment_end', 'tb_treatment_regimen',
                'tb_clearance_date', 'tb_clearance_status',
            ]);
        });
    }
};