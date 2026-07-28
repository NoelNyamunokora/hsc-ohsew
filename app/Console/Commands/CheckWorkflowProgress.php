<?php

namespace App\Console\Commands;

use App\Models\Incident;
use App\Services\WorkflowValidationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckWorkflowProgress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'workflow:check-progress {--overdue-only} {--incident-id=} {--verbose}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check incident workflow progress and identify stuck/overdue cases';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Checking incident workflow progress...');

        $query = Incident::query();

        // Filter by specific incident if provided
        if ($this->option('incident-id')) {
            $query->where('id', $this->option('incident-id'));
        }

        // Get overdue cases
        $incidents = $query->whereNull('deleted_at')->get();
        $overdueCount = 0;
        $stuckCount = 0;

        foreach ($incidents as $incident) {
            $overdue = WorkflowValidationService::getOverdueStages($incident);
            $incomplete = WorkflowValidationService::getIncompleteStages($incident);
            $completion = WorkflowValidationService::getCompletionPercentage($incident);

            if ($overdue->isNotEmpty()) {
                $overdueCount++;
                if (!$this->option('overdue-only') || $this->option('verbose')) {
                    $this->warn("\n⏰ OVERDUE: {$incident->incident_number}");
                    $this->line("   Worker: {$incident->worker_first_name} {$incident->worker_last_name}");
                    $this->line("   Status: {$incident->status}");
                    $this->line("   Progress: {$completion}%");

                    foreach ($overdue as $stage) {
                        $this->line("   ❌ {$stage['name']} - {$stage['days_overdue']} days overdue");
                        if ($stage['assigned_to']) {
                            $this->line("      Assigned to: {$stage['assigned_to']->full_name}");
                        }
                    }
                }
            }

            // Check if stuck (incomplete for a long time)
            if ($incomplete->isNotEmpty() && $completion < 50) {
                $stuckCount++;
                if ($this->option('verbose')) {
                    $this->warn("\n🚫 STUCK: {$incident->incident_number}");
                    $this->line("   Progress: {$completion}%");
                    $this->line("   Incomplete stages:");
                    foreach ($incomplete as $stage) {
                        $this->line("   - {$stage['name']}");
                    }
                }
            }
        }

        // Summary
        $this->newLine();
        $this->info("📊 SUMMARY");
        $this->line("Total incidents checked: " . $incidents->count());
        $this->line("Overdue incidents: " . $overdueCount);
        $this->line("Stuck incidents: " . $stuckCount);

        // Log results
        Log::channel('workflow')->info('Workflow check completed', [
            'total' => $incidents->count(),
            'overdue' => $overdueCount,
            'stuck' => $stuckCount,
        ]);

        return 0;
    }
}
