<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Designation;

class DesignationsSeeder extends Seeder
{
    public function run(): void
    {
        $designations = [
            // Hierarchy level 1 = immediate supervisor, 2 = department head, etc.
            ['name' => 'Matron', 'slug' => 'matron', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Sister-in-Charge', 'slug' => 'sister-in-charge', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Nurse', 'slug' => 'senior-nurse', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Deputy Matron', 'slug' => 'deputy-matron', 'hierarchy_level' => 2, 'is_supervisor' => true],
            ['name' => 'Matron-in-Charge', 'slug' => 'matron-in-charge', 'hierarchy_level' => 2, 'is_supervisor' => true],
            ['name' => 'Senior Medical Officer', 'slug' => 'senior-medical-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Consultant', 'slug' => 'consultant', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Registrar', 'slug' => 'senior-registrar', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Medical Superintendent', 'slug' => 'medical-superintendent', 'hierarchy_level' => 3, 'is_supervisor' => true],
            ['name' => 'Clinical Director', 'slug' => 'clinical-director', 'hierarchy_level' => 2, 'is_supervisor' => true],
            ['name' => 'Hospital Administrator', 'slug' => 'hospital-administrator', 'hierarchy_level' => 2, 'is_supervisor' => true],
            ['name' => 'Chief Pharmacist', 'slug' => 'chief-pharmacist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Pharmacist', 'slug' => 'senior-pharmacist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Pharmacist-in-Charge', 'slug' => 'pharmacist-in-charge', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Chief Laboratory Scientist', 'slug' => 'chief-lab-scientist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Laboratory Scientist', 'slug' => 'senior-lab-scientist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Lab Manager', 'slug' => 'lab-manager', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Chief Radiographer', 'slug' => 'chief-radiographer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Radiographer', 'slug' => 'senior-radiographer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'District Environmental Health Officer (DEHO)', 'slug' => 'deho', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior EHT', 'slug' => 'senior-eht', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Admin Officer', 'slug' => 'senior-admin-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'HR Officer', 'slug' => 'hr-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Finance Officer', 'slug' => 'finance-officer', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Accounts Clerk', 'slug' => 'senior-accounts-clerk', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Dental Surgeon', 'slug' => 'senior-dental-surgeon', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Dental Therapist-in-Charge', 'slug' => 'dental-therapist-in-charge', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Physiotherapist', 'slug' => 'senior-physiotherapist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Chief Nutritionist', 'slug' => 'chief-nutritionist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Nutritionist', 'slug' => 'senior-nutritionist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Psychiatrist', 'slug' => 'senior-psychiatrist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Consultant Psychiatrist', 'slug' => 'consultant-psychiatrist', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Matron (Psych)', 'slug' => 'matron-psych', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Matron (Maternity)', 'slug' => 'matron-maternity', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Sister-in-Charge (Maternity)', 'slug' => 'sister-in-charge-maternity', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Midwife', 'slug' => 'senior-midwife', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Sister-in-Charge (OPD)', 'slug' => 'sister-in-charge-opd', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Matron (Theatre)', 'slug' => 'matron-theatre', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Senior Theatre Nurse', 'slug' => 'senior-theatre-nurse', 'hierarchy_level' => 1, 'is_supervisor' => true],
            ['name' => 'Consultant Surgeon', 'slug' => 'consultant-surgeon', 'hierarchy_level' => 1, 'is_supervisor' => true],
            // Non-supervisor designations (if needed)
            ['name' => 'Medical Officer', 'slug' => 'medical-officer', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'Nurse', 'slug' => 'nurse', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'Primary Care Nurse', 'slug' => 'primary-care-nurse', 'hierarchy_level' => 0, 'is_supervisor' => false],
            // External stakeholder roles
            ['name' => 'District Medical Officer (DMO)', 'slug' => 'dmo', 'hierarchy_level' => 3, 'is_supervisor' => true],
            ['name' => 'Provincial Medical Director (PMD)', 'slug' => 'pmd', 'hierarchy_level' => 4, 'is_supervisor' => true],
            ['name' => 'Director of Hospital Services', 'slug' => 'director-hospital-services', 'hierarchy_level' => 5, 'is_supervisor' => true],
            ['name' => 'Director of Nursing', 'slug' => 'director-nursing', 'hierarchy_level' => 5, 'is_supervisor' => true],
            ['name' => 'NSSA Claims Officer', 'slug' => 'nssa-claims-officer', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'NSSA Medical Assessor', 'slug' => 'nssa-medical-assessor', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'Labour Inspector', 'slug' => 'labour-inspector', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'Social Welfare Officer', 'slug' => 'social-welfare-officer', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'SSB Payroll Officer', 'slug' => 'ssb-payroll-officer', 'hierarchy_level' => 0, 'is_supervisor' => false],
            ['name' => 'HSC Desk Officer', 'slug' => 'hsc-desk-officer', 'hierarchy_level' => 0, 'is_supervisor' => false],
        ];

        foreach ($designations as $des) {
            Designation::create($des);
        }
    }
}