<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FacilityType;

class FacilityTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Central Hospital',
                'slug' => 'central',
                'escalation_designation' => 'Medical Superintendent',
                'escalation_levels' => 5,
                'description' => 'Semi-autonomous, reports to MoHCC Head Office',
            ],
            [
                'name' => 'Provincial Hospital',
                'slug' => 'provincial',
                'escalation_designation' => 'Provincial Medical Director',
                'escalation_levels' => 6,
                'description' => 'Reports to Provincial Medical Director',
            ],
            [
                'name' => 'District Hospital',
                'slug' => 'district',
                'escalation_designation' => 'District Medical Officer',
                'escalation_levels' => 5,
                'description' => 'Reports to District Medical Officer',
            ],
            [
                'name' => 'Mission Hospital',
                'slug' => 'mission',
                'escalation_designation' => 'District Medical Officer',
                'escalation_levels' => 5,
                'description' => 'Reports to DMO of host district',
            ],
            [
                'name' => 'Rural Hospital',
                'slug' => 'rural',
                'escalation_designation' => 'District Medical Officer',
                'escalation_levels' => 4,
                'description' => 'Nurse-led, under district supervision',
            ],
            [
                'name' => 'Clinic / Health Centre',
                'slug' => 'clinic',
                'escalation_designation' => 'District Medical Officer',
                'escalation_levels' => 4,
                'description' => 'Primary care, reports to nearest hospital/DMO',
            ],
        ];

        foreach ($types as $type) {
            FacilityType::create($type);
        }
    }
}