<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DiagnosticIncidentsSupervisorsSeeder extends Seeder
{
    public function run(): void
    {
        echo "\n=== INCIDENTS vs SUPERVISORS DIAGNOSTIC ===\n\n";

        // Get all incidents
        $incidents = DB::table('incidents')->get();
        echo "Total Incidents: " . count($incidents) . "\n";

        if (count($incidents) === 0) {
            echo "No incidents in database.\n";
            return;
        }

        // Show incident table columns
        echo "\n=== INCIDENTS TABLE COLUMNS ===\n";
        $incidentColumns = Schema::getColumnListing('incidents');
        foreach ($incidentColumns as $col) {
            echo "- $col\n";
        }

        // Check the first incident in detail
        echo "\n=== CHECKING FIRST INCIDENT ===\n\n";
        
        $incident = $incidents->first();
        echo "Incident ID: {$incident->id}\n";
        echo "Description: " . substr($incident->description ?? 'N/A', 0, 50) . "...\n";
        echo "Facility ID: {$incident->facility_id}\n";
        echo "Status: " . ($incident->status ?? 'N/A') . "\n";

        // All incident properties
        echo "\nAll Incident Properties:\n";
        foreach ((array)$incident as $key => $value) {
            $displayValue = is_null($value) ? 'NULL' : substr((string)$value, 0, 50);
            echo "  {$key}: {$displayValue}\n";
        }

        // Find the facility
        if ($incident->facility_id) {
            $facility = DB::table('facilities')->where('id', $incident->facility_id)->first();
            if ($facility) {
                echo "\n✓ Facility FOUND: {$facility->name}\n";
                echo "  District ID: {$facility->district_id}\n";
                echo "  Province ID: {$facility->province_id}\n";

                // Try to find supervisors for this facility
                $supervisors = DB::table('supervisory_hierarchies')
                    ->where('facility_id', $facility->id)
                    ->get();

                echo "\nSupervisors for this facility: " . count($supervisors) . "\n";
                foreach ($supervisors as $super) {
                    $user = DB::table('users')->where('id', $super->supervisor_id)->first();
                    if ($user) {
                        echo "  ✓ {$user->first_name} {$user->last_name} (ID: {$super->supervisor_id})\n";
                    } else {
                        echo "  ✗ Supervisor ID {$super->supervisor_id} (USER NOT FOUND)\n";
                    }
                }

                if (count($supervisors) === 0) {
                    echo "  ⚠️ NO SUPERVISORS FOR THIS FACILITY\n";
                    
                    // Try district level
                    $districtSupervisors = DB::table('supervisory_hierarchies')
                        ->where('district_id', $facility->district_id)
                        ->whereNull('facility_id')
                        ->get();
                    
                    echo "\n  Checking district-level supervisors: " . count($districtSupervisors) . "\n";
                    foreach ($districtSupervisors as $super) {
                        $user = DB::table('users')->where('id', $super->supervisor_id)->first();
                        if ($user) {
                            echo "    ✓ {$user->first_name} {$user->last_name} (District)\n";
                        }
                    }
                }
            } else {
                echo "\n✗ Facility NOT FOUND (ID: {$incident->facility_id})\n";
            }
        }

        // Summary statistics
        echo "\n\n=== SUMMARY STATISTICS ===\n\n";

        $incidentsWithoutFacility = DB::table('incidents')->whereNull('facility_id')->count();
        echo "Incidents without facility: {$incidentsWithoutFacility}\n";

        $facilitiesTotal = DB::table('facilities')->count();
        $facilitiesWithSupervisors = DB::table('supervisory_hierarchies')
            ->whereNotNull('facility_id')
            ->distinct('facility_id')
            ->pluck('facility_id')
            ->count();
        
        echo "Total facilities: {$facilitiesTotal}\n";
        echo "Facilities with supervisors: {$facilitiesWithSupervisors}\n";
        echo "Facilities WITHOUT supervisors: " . ($facilitiesTotal - $facilitiesWithSupervisors) . "\n";

        // Check supervisory hierarchy structure
        echo "\n=== SUPERVISORY HIERARCHY STRUCTURE ===\n\n";
        
        $supervisoryCount = DB::table('supervisory_hierarchies')->count();
        echo "Total supervisory relationships: {$supervisoryCount}\n";

        $facilitySupervisors = DB::table('supervisory_hierarchies')->whereNotNull('facility_id')->count();
        echo "Facility-level supervisors: {$facilitySupervisors}\n";

        $districtSupervisors = DB::table('supervisory_hierarchies')->whereNotNull('district_id')->whereNull('facility_id')->count();
        echo "District-level supervisors: {$districtSupervisors}\n";

        $provinceSupervisors = DB::table('supervisory_hierarchies')->whereNotNull('province_id')->count();
        echo "Province-level supervisors: {$provinceSupervisors}\n";

        // Check for orphaned supervisor IDs
        echo "\n=== CHECKING FOR ORPHANED SUPERVISORS ===\n\n";
        
        $allSupervisorIds = DB::table('supervisory_hierarchies')->pluck('supervisor_id')->unique();
        $validUserIds = DB::table('users')->pluck('id')->unique();
        
        $orphanedCount = 0;
        foreach ($allSupervisorIds as $supervisorId) {
            if (!$validUserIds->contains($supervisorId)) {
                $orphanedCount++;
            }
        }
        
        if ($orphanedCount > 0) {
            echo "⚠️ Found {$orphanedCount} supervisors that don't exist as users\n";
        } else {
            echo "✓ All supervisors are valid users\n";
        }

        // Show all users with roles
        echo "\n=== USERS IN SYSTEM ===\n\n";
        $users = DB::table('users')->get();
        echo "Total users: " . count($users) . "\n";
        foreach ($users as $user) {
            $roles = DB::table('model_has_roles')
                ->where('model_id', $user->id)
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->pluck('roles.name')
                ->toArray();
            
            $roleStr = !empty($roles) ? implode(', ', $roles) : 'NO ROLES';
            echo "  - {$user->first_name} {$user->last_name} ({$roleStr})\n";
        }

        echo "\n";
    }
}
