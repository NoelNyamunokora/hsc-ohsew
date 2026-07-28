<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProvincesSeeder::class,
            DistrictsSeeder::class,
            FacilityTypesSeeder::class,
            FacilitiesSeeder::class,
            DepartmentsSeeder::class,
            DesignationsSeeder::class,
            DepartmentDesignationSeeder::class,
            EscalationRulesSeeder::class,
            RolesAndPermissionsSeeder::class,
            SuperAdminSeeder::class,  // ← Must be INSIDE the run() method
        ]);
    }
}