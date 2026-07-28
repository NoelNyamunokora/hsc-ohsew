<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Incident;
use App\Services\SupervisorAssignmentService;
use Illuminate\Support\Facades\Log;

class EscalateIncidents extends Command
{
    protected $signature = 'incidents:escalate';
    protected $description = 'Automatically escalate incidents that have passed their escalation deadline';

    protected SupervisorAssignmentService $assignmentService;

    public function __construct(SupervisorAssignmentService $assignmentService)
    {
        parent::__construct();
        $this->assignmentService = $assignmentService;
    }

    public function handle()
    {
        // Find incidents where escalation_deadline has passed
        $overdueIncidents = Incident::where('escalation_deadline', '<', now())
            ->where('status', '!=', 'closed')
            ->where('status', '!=', 'resolved')
            ->get();

        $count = 0;
        $failed = 0;

        foreach ($overdueIncidents as $incident) {
            try {
                $supervisor = $this->assignmentService->escalateIncident($incident);

                if ($supervisor) {
                    $this->info("✓ Escalated incident {$incident->incident_number} to level {$incident->current_escalation_level}");
                    $count++;
                } else {
                    $this->warn("✗ Failed to escalate incident {$incident->incident_number} - no supervisor found");
                    $failed++;
                }
            } catch (\Exception $e) {
                Log::error("EscalateIncidents: Error escalating incident {$incident->incident_number}", ['error' => $e->getMessage()]);
                $this->error("✗ Error escalating incident {$incident->incident_number}: {$e->getMessage()}");
                $failed++;
            }
        }

        Log::info("EscalateIncidents: Escalated {$count} incidents, {$failed} failures.");
        $this->info("\n✓ Escalation complete: {$count} escalated, {$failed} failed.");

        return Command::SUCCESS;
    }
}
