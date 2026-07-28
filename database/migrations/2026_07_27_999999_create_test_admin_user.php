<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Admin user is created by SuperAdminSeeder, not here
    }

    public function down(): void
    {
        // No changes to revert
    }
};
