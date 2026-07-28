<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Seed facility types needed for the CSV import
        $facilityTypes = [
            ['name' => 'Central Hospital'],
            ['name' => 'Provincial Hospital'],
            ['name' => 'District Hospital'],
            ['name' => 'General Hospital'],
            ['name' => 'Rural Hospital'],
            ['name' => 'Clinic'],
            ['name' => 'Health Center'],
            ['name' => 'Dispensary'],
            ['name' => 'Maternity Clinic'],
            ['name' => 'TB Hospital'],
            ['name' => 'Psychiatric Hospital'],
            ['name' => 'Specialized Hospital'],
            ['name' => 'Mission Hospital'],
        ];

        foreach ($facilityTypes as $type) {
            DB::table('facility_types')->insertOrIgnore([
                'name' => $type['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Cannot safely revert as we don't know which types were pre-existing
    }
};
