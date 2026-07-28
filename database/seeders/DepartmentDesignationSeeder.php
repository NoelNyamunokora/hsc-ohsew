<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Designation;

class DepartmentDesignationSeeder extends Seeder
{
    public function run(): void
    {
        $mappings = [
            'Nursing / Clinical' => ['Matron', 'Sister-in-Charge', 'Senior Nurse', 'Deputy Matron', 'Matron-in-Charge'],
            'Medical (Doctors)' => ['Senior Medical Officer', 'Consultant', 'Senior Registrar', 'Medical Superintendent', 'Clinical Director'],
            'Pharmacy' => ['Chief Pharmacist', 'Senior Pharmacist', 'Pharmacist-in-Charge'],
            'Laboratory' => ['Chief Laboratory Scientist', 'Senior Laboratory Scientist', 'Lab Manager'],
            'Radiology' => ['Chief Radiographer', 'Senior Radiographer'],
            'Environmental Health' => ['District Environmental Health Officer (DEHO)', 'Senior EHT'],
            'Administration' => ['Hospital Administrator', 'Senior Admin Officer', 'HR Officer'],
            'Finance' => ['Finance Officer', 'Senior Accounts Clerk'],
            'General / Support Services' => ['Matron', 'Hospital Administrator', 'Senior Admin Officer'],
            'Dental' => ['Senior Dental Surgeon', 'Dental Therapist-in-Charge'],
            'Physiotherapy' => ['Senior Physiotherapist'],
            'Nutrition' => ['Chief Nutritionist', 'Senior Nutritionist'],
            'Mental Health / Psychiatry' => ['Senior Psychiatrist', 'Consultant Psychiatrist', 'Matron (Psych)'],
            'Maternity' => ['Matron (Maternity)', 'Sister-in-Charge (Maternity)', 'Senior Midwife'],
            'Outpatients / OPD' => ['Sister-in-Charge (OPD)', 'Matron'],
            'Theatre / Surgery' => ['Matron (Theatre)', 'Senior Theatre Nurse', 'Consultant Surgeon'],
        ];

        foreach ($mappings as $deptName => $designations) {
            $department = Department::where('name', $deptName)->first();
            foreach ($designations as $desName) {
                $designation = Designation::where('name', $desName)->first();
                if ($department && $designation) {
                    $department->designations()->attach($designation->id);
                }
            }
        }
    }
}