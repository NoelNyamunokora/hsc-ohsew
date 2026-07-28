<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            // WCIF Form No. 14 file upload tracking
            $table->string('wcif_form_file_path')->nullable()->after('nssa_notes');
            $table->string('wcif_form_original_name')->nullable()->after('wcif_form_file_path');
            $table->timestamp('wcif_form_uploaded_at')->nullable()->after('wcif_form_original_name');
            $table->timestamp('wcif_form_deadline')->nullable()->after('wcif_form_uploaded_at');
            $table->text('wcif_form_notes')->nullable()->after('wcif_form_deadline');
            $table->string('nssa_office_name')->nullable()->after('wcif_form_notes');
            $table->string('nssa_office_contact')->nullable()->after('nssa_office_name');
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->dropColumn([
                'wcif_form_file_path',
                'wcif_form_original_name',
                'wcif_form_uploaded_at',
                'wcif_form_deadline',
                'wcif_form_notes',
                'nssa_office_name',
                'nssa_office_contact',
            ]);
        });
    }
};
