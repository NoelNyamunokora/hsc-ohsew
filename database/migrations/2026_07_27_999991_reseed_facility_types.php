<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Clear and reseed facility types
        DB::table('facility_types')->delete();
        
        $facilityTypes = [
            'Central Hospital',
            'Provincial Hospital', 
            'District Hospital',
            'General Hospital',
            'Rural Hospital',
            'Clinic',
            'Health Center',
            'Dispensary',
            'Maternity Clinic',
            'TB Hospital', 
            'Psychiatric Hospital',
            'Specialized Hospital',
            'Mission Hospital',
        ];

        foreach ($facilityTypes as $typeName) {
            DB::table('facility_types')->insert([
                'name' => $typeName,
                'slug' => strtolower(str_replace(' ', '-', $typeName)),
                'escalation_designation' => 'facility-admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('facility_types')->delete();
    }
};