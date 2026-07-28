<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddMissingDepartmentsAndHierarchiesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Add missing departments
        $newDepartments = [
            ['name' => 'Accident & Emergency (Casualty)', 'slug' => 'accident-emergency'],
            ['name' => 'Anaesthetics', 'slug' => 'anaesthetics'],
            ['name' => 'Billing & Costing', 'slug' => 'billing'],
            ['name' => 'Information Technology', 'slug' => 'it'],
            ['name' => 'Infection Prevention & Control (IPC)', 'slug' => 'ipc'],
            ['name' => 'Laundry', 'slug' => 'laundry'],
            ['name' => 'Occupational Disease', 'slug' => 'occupational-disease'],
            ['name' => 'Oncology', 'slug' => 'oncology'],
            ['name' => 'Ophthalmology', 'slug' => 'ophthalmology'],
            ['name' => 'Public Health / Immunisation', 'slug' => 'public-health'],
            ['name' => 'Rehabilitation', 'slug' => 'rehabilitation'],
            ['name' => 'Renal Unit', 'slug' => 'renal'],
            ['name' => 'Urology', 'slug' => 'urology'],
            ['name' => 'Laboratory Safety', 'slug' => 'lab-safety'],
            ['name' => 'Radiation Safety', 'slug' => 'radiation-safety'],
        ];

        foreach ($newDepartments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['slug' => $dept['slug']],
                ['name' => $dept['name'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // 2. Add corresponding designations that are missing
        $newDesignations = [
            ['name' => 'Oncologist', 'slug' => 'oncologist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Ophthalmologist', 'slug' => 'ophthalmologist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Urologist', 'slug' => 'urologist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Anaesthetist', 'slug' => 'anaesthetist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Renal Specialist', 'slug' => 'renal-specialist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'IPC Coordinator', 'slug' => 'ipc-coordinator', 'hierarchy_level' => 2, 'is_supervisor' => true],
            ['name' => 'IT Manager', 'slug' => 'it-manager', 'hierarchy_level' => 2, 'is_supervisor' => true],
            ['name' => 'Billing Officer', 'slug' => 'billing-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Laundry Supervisor', 'slug' => 'laundry-supervisor', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Rehabilitation Specialist', 'slug' => 'rehabilitation-specialist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Public Health Officer', 'slug' => 'public-health-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Occupational Disease Specialist', 'slug' => 'occ-disease-specialist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Lab Safety Officer', 'slug' => 'lab-safety-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Radiation Safety Officer', 'slug' => 'radiation-safety-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
        ];

        foreach ($newDesignations as $desig) {
            DB::table('designations')->updateOrInsert(
                ['slug' => $desig['slug']],
                [
                    'name' => $desig['name'],
                    'hierarchy_level' => $desig['hierarchy_level'],
                    'is_supervisor' => $desig['is_supervisor'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 3. Link designations to departments (pivot table `department_designation`)
        $link = function ($deptSlug, $desigSlugs) {
            $deptId = DB::table('departments')->where('slug', $deptSlug)->value('id');
            foreach ((array) $desigSlugs as $slug) {
                $desigId = DB::table('designations')->where('slug', $slug)->value('id');
                if ($deptId && $desigId) {
                    DB::table('department_designation')->updateOrInsert(
                        ['department_id' => $deptId, 'designation_id' => $desigId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        };

        $link('accident-emergency', ['medical-officer', 'senior-medical-officer', 'sister-in-charge']);
        $link('anaesthetics', ['anaesthetist']);
        $link('billing', ['billing-officer', 'finance-officer']);
        $link('it', ['it-manager', 'senior-admin-officer']);
        $link('ipc', ['ipc-coordinator', 'matron']);
        $link('laundry', ['laundry-supervisor', 'senior-admin-officer']);
        $link('occupational-disease', ['occ-disease-specialist', 'senior-medical-officer']);
        $link('oncology', ['oncologist', 'consultant']);
        $link('ophthalmology', ['ophthalmologist', 'consultant']);
        $link('public-health', ['public-health-officer', 'district-environmental-health-officer-deho']);
        $link('rehabilitation', ['rehabilitation-specialist', 'senior-physiotherapist']);
        $link('renal', ['renal-specialist', 'consultant']);
        $link('urology', ['urologist', 'consultant']);
        $link('lab-safety', ['lab-safety-officer', 'chief-laboratory-scientist']);
        $link('radiation-safety', ['radiation-safety-officer', 'chief-radiographer']);

        // 4. Supervisory hierarchies for the new departments
        $designation = fn($name) => DB::table('designations')->where('name', $name)->value('id');
        $dept = fn($slug) => DB::table('departments')->where('slug', $slug)->value('id');

        $entries = [
            // Accident & Emergency
            [$designation('Sister-in-Charge'), $designation('Matron'), $dept('accident-emergency')],
            // Anaesthetics
            [$designation('Anaesthetist'), $designation('Consultant'), $dept('anaesthetics')],
            // Billing
            [$designation('Billing Officer'), $designation('Finance Officer'), $dept('billing')],
            // IT
            [$designation('IT Manager'), $designation('Hospital Administrator'), $dept('it')],
            // IPC
            [$designation('IPC Coordinator'), $designation('Matron'), $dept('ipc')],
            // Laundry
            [$designation('Laundry Supervisor'), $designation('Hospital Administrator'), $dept('laundry')],
            // Occupational Disease
            [$designation('Occupational Disease Specialist'), $designation('Senior Medical Officer'), $dept('occupational-disease')],
            // Oncology
            [$designation('Oncologist'), $designation('Consultant'), $dept('oncology')],
            // Ophthalmology
            [$designation('Ophthalmologist'), $designation('Consultant'), $dept('ophthalmology')],
            // Public Health
            [$designation('Public Health Officer'), $designation('District Environmental Health Officer (DEHO)'), $dept('public-health')],
            // Rehabilitation
            [$designation('Rehabilitation Specialist'), $designation('Senior Physiotherapist'), $dept('rehabilitation')],
            // Renal
            [$designation('Renal Specialist'), $designation('Consultant'), $dept('renal')],
            // Urology
            [$designation('Urologist'), $designation('Consultant'), $dept('urology')],
            // Lab Safety
            [$designation('Lab Safety Officer'), $designation('Chief Laboratory Scientist'), $dept('lab-safety')],
            // Radiation Safety
            [$designation('Radiation Safety Officer'), $designation('Chief Radiographer'), $dept('radiation-safety')],
        ];

        foreach ($entries as $entry) {
            if ($entry[0] && $entry[1]) {
                DB::table('supervisory_hierarchies')->updateOrInsert(
                    [
                        'designation_id'          => $entry[0],
                        'superior_designation_id' => $entry[1],
                        'department_id'           => $entry[2],
                    ],
                    [
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }

        $this->command->info('Missing departments, designations, and hierarchies added successfully.');
    }
}