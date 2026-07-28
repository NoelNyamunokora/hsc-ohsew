<?php

namespace App\Services;

use App\Models\Incident;
use App\Models\DepartmentSupervisor;
use App\Models\User;
use App\Models\EscalationRule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SupervisorAssignmentService
{
    /**
     * Assign initial supervisor to a newly created incident (level 0).
     */
    public function assignInitialSupervisor(Incident $incident): ?User
    {
        // Look for a supervisor in DepartmentSupervisor table
        $deptSupervisor = DepartmentSupervisor::where('facility_id', $incident->facility_id)
            ->where('department_id', $incident->department_id)
            ->whereNull('removed_at')
            ->first();

        if ($deptSupervisor && $deptSupervisor->supervisor) {
            $supervisor = $deptSupervisor->supervisor;
            $this->updateIncidentAssignment($incident, $supervisor, 0);
            Log::info("SupervisorAssignment: Assigned {$supervisor->full_name} to incident {$incident->incident_number}");
            return $supervisor;
        }

        // Fallback: Find any supervisor in the facility
        $supervisor = User::where('facility_id', $incident->facility_id)
            ->where('is_supervisor', true)
            ->where('status', 'active')
            ->first();

        if ($supervisor) {
            $this->updateIncidentAssignment($incident, $supervisor, 0);
            Log::info("SupervisorAssignment: Assigned facility supervisor {$supervisor->full_name} to incident {$incident->incident_number}");
            return $supervisor;
        }

        // Fallback 2: Try EscalationRule for facility type
        if ($incident->facility) {
            $rule = EscalationRule::where('facility_type_id', $incident->facility->facility_type_id)
                ->where('escalation_level', 0)
                ->first();

            if ($rule && $rule->designation_id) {
                $user = User::where('designation_id', $rule->designation_id)
                    ->where('facility_id', $incident->facility_id)
                    ->where('status', 'active')
                    ->first();

                if ($user) {
                    $this->updateIncidentAssignment($incident, $user, 0);
                    Log::info("SupervisorAssignment: Assigned {$user->full_name} via EscalationRule to incident {$incident->incident_number}");
                    return $user;
                }
            }
        }

        // Fallback 3: Assign to admin
        $admin = User::whereHas('roles', function ($q) {
            $q->where('name', 'National Administrator');
        })->first() ?? User::where('email', 'admin@hsc.org.zw')->first();

        if ($admin) {
            Log::warning("SupervisorAssignment: Assigned to admin {$admin->full_name} for incident {$incident->incident_number}");
            $this->updateIncidentAssignment($incident, $admin, 0);
            return $admin;
        }

        Log::error("SupervisorAssignment: No supervisor found for incident {$incident->incident_number}");
        return null;
    }

    /**
     * Escalate incident to the next supervisor level.
     */
    public function escalateIncident(Incident $incident): ?User
    {
        // For now, escalate to admin if not already
        if ($incident->assigned_supervisor_id) {
            $admin = User::whereHas('roles', function ($q) {
                $q->where('name', 'National Administrator');
            })->first();

            if ($admin && $admin->id !== $incident->assigned_supervisor_id) {
                $this->updateIncidentAssignment($incident, $admin, $incident->current_escalation_level + 1);
                Log::info("SupervisorAssignment: Escalated incident {$incident->incident_number} to {$admin->full_name}");
                return $admin;
            }
        }

        return null;
    }

    /**
     * Update incident with new supervisor assignment.
     */
    protected function updateIncidentAssignment(Incident $incident, User $supervisor, int $level): void
    {
        $escalationHistory = $incident->escalation_history ?? [];
        $escalationHistory[] = [
            'level' => $level,
            'assigned_to_id' => $supervisor->id,
            'assigned_to_name' => $supervisor->full_name,
            'assigned_at' => now()->toDateTimeString(),
        ];

        $incident->update([
            'assigned_supervisor_id' => $supervisor->id,
            'current_escalation_level' => $level,
            'escalation_deadline' => Carbon::now()->addHours(48),
            'escalation_history' => $escalationHistory,
        ]);
    }
}
