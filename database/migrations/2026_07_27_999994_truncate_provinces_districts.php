<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Disable foreign keys to allow truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        DB::table('districts')->truncate();
        DB::table('provinces')->truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        // Cannot safely restore
    }
};
