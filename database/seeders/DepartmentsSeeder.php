<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Nursing / Clinical', 'slug' => 'nursing'],
            ['name' => 'Medical (Doctors)', 'slug' => 'medical'],
            ['name' => 'Pharmacy', 'slug' => 'pharmacy'],
            ['name' => 'Laboratory', 'slug' => 'laboratory'],
            ['name' => 'Radiology', 'slug' => 'radiology'],
            ['name' => 'Environmental Health', 'slug' => 'environmental-health'],
            ['name' => 'Administration', 'slug' => 'administration'],
            ['name' => 'Finance', 'slug' => 'finance'],
            ['name' => 'General / Support Services', 'slug' => 'support-services'],
            ['name' => 'Dental', 'slug' => 'dental'],
            ['name' => 'Physiotherapy', 'slug' => 'physiotherapy'],
            ['name' => 'Nutrition', 'slug' => 'nutrition'],
            ['name' => 'Mental Health / Psychiatry', 'slug' => 'mental-health'],
            ['name' => 'Maternity', 'slug' => 'maternity'],
            ['name' => 'Outpatients / OPD', 'slug' => 'outpatients'],
            ['name' => 'Theatre / Surgery', 'slug' => 'theatre'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}