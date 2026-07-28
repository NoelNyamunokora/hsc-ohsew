<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Department;
use App\Models\DepartmentSupervisor;
use App\Models\User;

class AssignTestSupervisorsToFacilities extends Seeder
{
    /**
     * Assign test supervisors to facility-department combinations
     */
    public function run(): void
    {
        echo "\n=== ASSIGNING TEST SUPERVISORS TO FACILITIES ===\n\n";

        // Get test facilities (first few from database)
        $facilities = Facility::limit(5)->get();
        
        if ($facilities->isEmpty()) {
            echo "No facilities found. Run facility import seeder first.\n";
            return;
        }

        // Get or create test supervisors
        $departments = Department::limit(3)->get();
        
        if ($departments->isEmpty()) {
            echo "No departments found. Run department seeder first.\n";
            return;
        }

        // Create test supervisor users if they don't exist
        $supervisorData = [
            ['first_name' => 'John', 'last_name' => 'Supervisor', 'email' => 'john.supervisor@hsc.org.zw'],
            ['first_name' => 'Mary', 'last_name' => 'Chief', 'email' => 'mary.chief@hsc.org.zw'],
            ['first_name' => 'David', 'last_name' => 'Manager', 'email' => 'david.manager@hsc.org.zw'],
        ];

        $supervisors = [];
        foreach ($supervisorData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'password' => bcrypt('password123'),
                    'is_supervisor' => true,
                    'facility_id' => $facilities->first()->id,
                ]
            );
            $supervisors[] = $user;
            echo "✓ Supervisor: {$user->first_name} {$user->last_name} (ID: {$user->id})\n";
        }

        // Assign each supervisor to different facility-department combinations
        $supervisorIndex = 0;
        foreach ($facilities as $facility) {
            foreach ($departments as $department) {
                $supervisor = $supervisors[$supervisorIndex % count($supervisors)];
                $supervisorIndex++;

                // Check if assignment already exists
                $existing = DepartmentSupervisor::where('facility_id', $facility->id)
                    ->where('department_id', $department->id)
                    ->whereNull('removed_at')
                    ->first();

                if (!$existing) {
                    DepartmentSupervisor::create([
                        'facility_id' => $facility->id,
                        'department_id' => $department->id,
                        'supervisor_user_id' => $supervisor->id,
                        'assigned_at' => now(),
                    ]);

                    echo "  ✓ Assigned {$supervisor->first_name} to {$facility->name} - {$department->name}\n";
                } else {
                    echo "  • Already assigned: {$facility->name} - {$department->name}\n";
                }
            }
        }

        echo "\n=== ASSIGNMENT COMPLETE ===\n\n";
    }
}
