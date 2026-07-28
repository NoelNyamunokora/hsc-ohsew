<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Designation;

class UpdateDesignationHierarchySeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== Updating Designations with Department Type and Hierarchy ===\n";

        // Define the hierarchical mapping for all 16 departments
        $hierarchyMap = [
            // 1. Nursing / Clinical
            'nursing' => [
                ['name' => 'Senior Registered Nurse', 'hierarchy' => 1],
                ['name' => 'Sister-in-Charge', 'hierarchy' => 2],
                ['name' => 'Matron', 'hierarchy' => 3],
                ['name' => 'Senior Nursing Officer', 'hierarchy' => 3],
                ['name' => 'Principal Nursing Officer', 'hierarchy' => 4],
            ],
            // 2. Medical (Doctors)
            'medical' => [
                ['name' => 'Senior Medical Officer', 'hierarchy' => 1],
                ['name' => 'Senior Resident Medical Officer', 'hierarchy' => 1],
                ['name' => 'Principal Medical Officer', 'hierarchy' => 2],
                ['name' => 'Consultant', 'hierarchy' => 3],
                ['name' => 'Senior Consultant', 'hierarchy' => 4],
                ['name' => 'Medical Superintendent', 'hierarchy' => 4],
            ],
            // 3. Pharmacy
            'pharmacy' => [
                ['name' => 'Senior Pharmacist', 'hierarchy' => 1],
                ['name' => 'Principal Pharmacist', 'hierarchy' => 2],
                ['name' => 'Chief Pharmacist', 'hierarchy' => 2],
                ['name' => 'Director of Pharmacy Services', 'hierarchy' => 3],
            ],
            // 4. Laboratory
            'laboratory' => [
                ['name' => 'Senior Laboratory Scientist', 'hierarchy' => 1],
                ['name' => 'Senior Lab Scientist', 'hierarchy' => 1],
                ['name' => 'Principal Medical Laboratory Scientist', 'hierarchy' => 2],
                ['name' => 'Chief Laboratory Scientist', 'hierarchy' => 2],
                ['name' => 'Lab Manager', 'hierarchy' => 3],
            ],
            // 5. Radiology
            'radiology' => [
                ['name' => 'Senior Radiographer', 'hierarchy' => 1],
                ['name' => 'Principal Radiographer', 'hierarchy' => 2],
                ['name' => 'Chief Radiographer', 'hierarchy' => 2],
                ['name' => 'Director of Imaging & Radiology Services', 'hierarchy' => 3],
            ],
            // 6. Environmental Health
            'environmental-health' => [
                ['name' => 'Senior EHT', 'hierarchy' => 1],
                ['name' => 'District Environmental Health Officer', 'hierarchy' => 2],
                ['name' => 'Provincial Environmental Health Officer', 'hierarchy' => 3],
            ],
            // 7. Administration
            'administration' => [
                ['name' => 'Senior Admin Officer', 'hierarchy' => 1],
                ['name' => 'Senior Administrative Officer', 'hierarchy' => 1],
                ['name' => 'Hospital Administrator', 'hierarchy' => 2],
                ['name' => 'Director of Operations', 'hierarchy' => 3],
            ],
            // 8. Finance
            'finance' => [
                ['name' => 'Senior Accounts Clerk', 'hierarchy' => 1],
                ['name' => 'Senior Accountant', 'hierarchy' => 1],
                ['name' => 'Finance Officer', 'hierarchy' => 2],
                ['name' => 'Director of Finance', 'hierarchy' => 3],
                ['name' => 'Chief Accountant', 'hierarchy' => 3],
            ],
            // 9. General / Support Services
            'support-services' => [
                ['name' => 'Support Services Supervisor', 'hierarchy' => 1],
                ['name' => 'General Services Officer', 'hierarchy' => 2],
                ['name' => 'Support Services Manager', 'hierarchy' => 2],
                ['name' => 'Hospital Administrator', 'hierarchy' => 3],
            ],
            // 10. Dental
            'dental' => [
                ['name' => 'Senior Dental Therapist', 'hierarchy' => 1],
                ['name' => 'Senior Dental Surgeon', 'hierarchy' => 1],
                ['name' => 'Principal Dental Surgeon', 'hierarchy' => 2],
                ['name' => 'Dental Therapist-in-Charge', 'hierarchy' => 2],
            ],
            // 11. Physiotherapy
            'physiotherapy' => [
                ['name' => 'Senior Physiotherapist', 'hierarchy' => 1],
                ['name' => 'Principal Physiotherapist', 'hierarchy' => 2],
                ['name' => 'Head of Rehabilitation Services', 'hierarchy' => 3],
            ],
            // 12. Nutrition
            'nutrition' => [
                ['name' => 'Senior Nutritionist', 'hierarchy' => 1],
                ['name' => 'Principal Nutritionist', 'hierarchy' => 2],
                ['name' => 'Chief Nutritionist', 'hierarchy' => 2],
                ['name' => 'Head of Nutrition Services', 'hierarchy' => 3],
            ],
            // 13. Mental Health / Psychiatry
            'mental-health' => [
                ['name' => 'Senior Psychiatric Nurse', 'hierarchy' => 1],
                ['name' => 'Sister-in-Charge', 'hierarchy' => 2],
                ['name' => 'Consultant Psychiatrist', 'hierarchy' => 2],
                ['name' => 'Senior Psychiatrist', 'hierarchy' => 3],
                ['name' => 'Medical Superintendent', 'hierarchy' => 4],
            ],
            // 14. Maternity
            'maternity' => [
                ['name' => 'Senior Midwife', 'hierarchy' => 1],
                ['name' => 'Sister-in-Charge (Maternity)', 'hierarchy' => 2],
                ['name' => 'Matron (Maternity)', 'hierarchy' => 3],
                ['name' => 'Matron-in-Charge', 'hierarchy' => 3],
            ],
            // 15. Outpatients / OPD
            'outpatients' => [
                ['name' => 'Senior Registered Nurse', 'hierarchy' => 1],
                ['name' => 'Sister-in-Charge (OPD)', 'hierarchy' => 2],
                ['name' => 'Matron (OPD)', 'hierarchy' => 3],
                ['name' => 'Head of General Outpatients', 'hierarchy' => 3],
            ],
            // 16. Theatre / Surgery
            'theatre' => [
                ['name' => 'Senior Theatre Nurse', 'hierarchy' => 1],
                ['name' => 'Sister-in-Charge', 'hierarchy' => 2],
                ['name' => 'Principal Surgical Registrar', 'hierarchy' => 3],
                ['name' => 'Consultant Surgeon', 'hierarchy' => 3],
                ['name' => 'Head of Surgery Department', 'hierarchy' => 4],
            ],
        ];

        $updated = 0;

        // Update designations with department type and hierarchy
        foreach ($hierarchyMap as $deptSlug => $designations) {
            foreach ($designations as $desData) {
                $designation = Designation::where('name', 'LIKE', '%' . $desData['name'] . '%')
                    ->first();

                if ($designation) {
                    $designation->update([
                        'department_type' => $deptSlug,
                        'hierarchy_level' => $desData['hierarchy'],
                    ]);
                    $updated++;
                    echo "✓ " . $designation->name . " → $deptSlug (Level {$desData['hierarchy']})\n";
                }
            }
        }

        echo "\n✓ Updated $updated designations with department type and hierarchy level\n";
        echo "=== COMPLETE ===\n\n";
    }
}
