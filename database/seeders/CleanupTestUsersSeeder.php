<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CleanupTestUsersSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== CLEANING UP TEST USERS ===\n\n";

        // Get emails to remove - test users created by seeders
        $testEmails = [
            // From ComprehensiveSupervisorAssignmentSeeder
            'supervisor.nursing.%@hsc.org.zw',
            'supervisor.medical.%@hsc.org.zw',
            'supervisor.pharmacy.%@hsc.org.zw',
            'supervisor.laboratory.%@hsc.org.zw',
            'supervisor.radiology.%@hsc.org.zw',
            'supervisor.environmental-health.%@hsc.org.zw',
            'supervisor.administration.%@hsc.org.zw',
            'supervisor.finance.%@hsc.org.zw',
            'supervisor.support-services.%@hsc.org.zw',
            'supervisor.dental.%@hsc.org.zw',
            'supervisor.physiotherapy.%@hsc.org.zw',
            'supervisor.nutrition.%@hsc.org.zw',
            'supervisor.mental-health.%@hsc.org.zw',
            'supervisor.maternity.%@hsc.org.zw',
            'supervisor.outpatients.%@hsc.org.zw',
            'supervisor.theatre.%@hsc.org.zw',
            // From AssignTestSupervisorsToFacilities
            'john.supervisor@hsc.org.zw',
            'mary.chief@hsc.org.zw',
            'david.manager@hsc.org.zw',
            // From DepartmentSupervisorsSeeder
            'supervisor.level0@hsc.org.zw',
            'supervisor.level1@hsc.org.zw',
            'supervisor.level2@hsc.org.zw',
            // Generic test supervisors from other seeders
            'general.supervisor@hsc.org.zw',
        ];

        $deletedCount = 0;

        foreach ($testEmails as $emailPattern) {
            if (strpos($emailPattern, '%') !== false) {
                // Use LIKE for pattern matching
                $users = User::where('email', 'LIKE', str_replace('%', '', $emailPattern))->get();
                foreach ($users as $user) {
                    $name = $user->first_name . ' ' . $user->last_name;
                    $user->delete();
                    echo "  ✓ Deleted: {$name} ({$user->email})\n";
                    $deletedCount++;
                }
            } else {
                // Exact match
                $user = User::where('email', $emailPattern)->first();
                if ($user) {
                    $name = $user->first_name . ' ' . $user->last_name;
                    $user->delete();
                    echo "  ✓ Deleted: {$name} ({$user->email})\n";
                    $deletedCount++;
                }
            }
        }

        // Also remove the generic "General Supervisor" if it exists and wasn't created by user
        $generalSup = User::where('first_name', 'General')
            ->where('last_name', 'Supervisor')
            ->where('email', '!=', 'admin@hsc.org.zw')
            ->first();
        
        if ($generalSup && $generalSup->email !== 'makanaka@hsc.org.zw') {
            $generalSup->delete();
            echo "  ✓ Deleted: General Supervisor ({$generalSup->email})\n";
            $deletedCount++;
        }

        echo "\n✓ Cleaned up {$deletedCount} test users\n";
        echo "\nRemaining users:\n";
        
        $remainingUsers = User::all();
        foreach ($remainingUsers as $user) {
            $roles = implode(', ', $user->getRoleNames()->toArray()) ?: 'NO ROLES';
            echo "  • {$user->first_name} {$user->last_name} ({$user->email}) - Roles: {$roles}\n";
        }

        echo "\n=== CLEANUP COMPLETE ===\n\n";
    }
}
