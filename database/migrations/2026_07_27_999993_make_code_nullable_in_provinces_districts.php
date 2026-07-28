<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Make code nullable in provinces table only (districts doesn't have code)
        Schema::table('provinces', function (Blueprint $table) {
            $table->string('code', 10)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('provinces', function (Blueprint $table) {
            $table->string('code', 10)->change();
        });
    }
};
