<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DepartmentSupervisor;
use App\Models\Facility;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DepartmentSupervisorsSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== SEEDING DEPARTMENT SUPERVISORS ===\n";

        // Get test data
        $facilities = Facility::limit(3)->get();
        $departments = Department::limit(3)->get();

        if ($facilities->isEmpty() || $departments->isEmpty()) {
            echo "⚠️  Not enough facilities or departments. Skipping seeder.\n";
            return;
        }

        // Get or create test supervisors
        $supervisors = [
            User::firstOrCreate(
                ['email' => 'supervisor.level0@hsc.org.zw'],
                [
                    'first_name' => 'Alice',
                    'last_name' => 'Primary',
                    'password' => bcrypt('password123'),
                    'status' => 'active',
                ]
            ),
            User::firstOrCreate(
                ['email' => 'supervisor.level1@hsc.org.zw'],
                [
                    'first_name' => 'Bob',
                    'last_name' => 'Secondary',
                    'password' => bcrypt('password123'),
                    'status' => 'active',
                ]
            ),
            User::firstOrCreate(
                ['email' => 'supervisor.level2@hsc.org.zw'],
                [
                    'first_name' => 'Charlie',
                    'last_name' => 'Tertiary',
                    'password' => bcrypt('password123'),
                    'status' => 'active',
                ]
            ),
        ];

        $count = 0;

        // Create one supervisor per facility-department combo (use first supervisor as default)
        foreach ($facilities as $facility) {
            foreach ($departments as $department) {
                // Check if already exists
                $existing = DepartmentSupervisor::where('facility_id', $facility->id)
                    ->where('department_id', $department->id)
                    ->whereNull('removed_at')
                    ->first();

                if (!$existing) {
                    DepartmentSupervisor::create([
                        'facility_id' => $facility->id,
                        'department_id' => $department->id,
                        'supervisor_user_id' => $supervisors[0]->id,
                        'assigned_at' => now(),
                    ]);
                    $count++;
                }

                echo "✓ Assigned {$supervisors[0]->first_name} {$supervisors[0]->last_name} to {$facility->name} - {$department->name}\n";
            }
        }

        echo "✓ Seeded {$count} department supervisors\n";
        echo "=== SEEDING COMPLETE ===\n\n";
    }
}
