<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DepartmentSupervisor;
use App\Models\Facility;
use App\Models\Department;
use App\Models\User;
use App\Models\Designation;
use Illuminate\Support\Facades\DB;

class ComprehensiveSupervisorAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== COMPREHENSIVE SUPERVISOR ASSIGNMENT ===\n";

        // Department -> Supervisor mapping by hierarchy level
        $departmentSupervisors = [
            'nursing' => ['Sister-in-Charge', 'Matron', 'Senior Nursing Officer', 'Principal Nursing Officer'],
            'medical' => ['Senior Medical Officer', 'Principal Medical Officer', 'Consultant', 'Medical Superintendent'],
            'pharmacy' => ['Senior Pharmacist', 'Chief Pharmacist'],
            'laboratory' => ['Senior Laboratory Scientist', 'Chief Laboratory Scientist', 'Lab Manager'],
            'radiology' => ['Senior Radiographer', 'Chief Radiographer'],
            'environmental-health' => ['Senior EHT', 'District Environmental Health Officer (DEHO)'],
            'administration' => ['Senior Admin Officer', 'Hospital Administrator'],
            'finance' => ['Senior Accountant', 'Finance Officer'],
            'support-services' => ['Hospital Administrator'],
            'dental' => ['Senior Dental Surgeon', 'Principal Dental Surgeon'],
            'physiotherapy' => ['Senior Physiotherapist', 'Principal Physiotherapist'],
            'nutrition' => ['Senior Nutritionist', 'Chief Nutritionist'],
            'mental-health' => ['Senior Psychiatric Nurse', 'Consultant Psychiatrist', 'Medical Superintendent'],
            'maternity' => ['Senior Midwife', 'Sister-in-Charge (Maternity)', 'Matron (Maternity)'],
            'outpatients' => ['Senior Registered Nurse', 'Sister-in-Charge (OPD)', 'Matron (OPD)'],
            'theatre' => ['Senior Theatre Nurse', 'Sister-in-Charge', 'Consultant Surgeon'],
        ];

        // Create or get supervisors for each department
        $supervisorsByDept = [];
        $supervisorCounter = 1;

        foreach ($departmentSupervisors as $deptSlug => $designationNames) {
            $supervisorsByDept[$deptSlug] = [];

            foreach ($designationNames as $idx => $designationName) {
                $email = 'supervisor.' . $deptSlug . '.' . ($idx + 1) . '@hsc.org.zw';
                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'first_name' => ucfirst($deptSlug) . ' Supervisor ' . ($idx + 1),
                        'last_name' => 'L' . $supervisorCounter,
                        'password' => bcrypt('password123'),
                        'status' => 'active',
                    ]
                );

                // Assign Supervisor role
                if (!$user->hasRole('Supervisor')) {
                    $user->syncRoles('Supervisor');
                }

                $supervisorsByDept[$deptSlug][] = $user;
                $supervisorCounter++;
            }
        }

        echo "✓ Created supervisor accounts\n";

        // Get all facilities and departments
        $facilities = Facility::all();
        $departments = Department::all();

        if ($facilities->isEmpty() || $departments->isEmpty()) {
            echo "⚠️  Not enough facilities or departments. Skipping assignment.\n";
            return;
        }

        $totalAssignments = 0;

        // Assign supervisors to facilities
        // For each facility, assign a supervisor to each department
        foreach ($facilities as $facility) {
            foreach ($departments as $department) {
                // Check if already exists
                $existing = DepartmentSupervisor::where('facility_id', $facility->id)
                    ->where('department_id', $department->id)
                    ->whereNull('removed_at')
                    ->first();

                if ($existing) {
                    continue; // Skip if already assigned
                }

                // Find appropriate supervisor for this department
                $deptSlug = $department->slug;
                if (isset($supervisorsByDept[$deptSlug]) && !empty($supervisorsByDept[$deptSlug])) {
                    // Rotate through supervisors for load balancing
                    $supervisorIndex = ($facility->id + $department->id) % count($supervisorsByDept[$deptSlug]);
                    $assignedSupervisor = $supervisorsByDept[$deptSlug][$supervisorIndex];

                    DepartmentSupervisor::create([
                        'facility_id' => $facility->id,
                        'department_id' => $department->id,
                        'supervisor_user_id' => $assignedSupervisor->id,
                        'assigned_at' => now(),
                    ]);
                    $totalAssignments++;
                }
            }
        }

        echo "✓ Assigned supervisors to " . $totalAssignments . " facility-department combinations\n";
        echo "=== ASSIGNMENT COMPLETE ===\n\n";
    }
}
