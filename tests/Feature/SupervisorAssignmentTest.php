<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Incident;
use App\Models\DepartmentSupervisor;
use App\Models\Facility;
use App\Models\Department;
use App\Models\User;
use App\Services\SupervisorAssignmentService;
use Carbon\Carbon;

class SupervisorAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected SupervisorAssignmentService $assignmentService;

    public function setUp(): void
    {
        parent::setUp();
        $this->assignmentService = new SupervisorAssignmentService();
    }

    /** @test */
    public function can_assign_initial_supervisor_from_department_supervisors()
    {
        // Create test data
        $facility = Facility::factory()->create();
        $department = Department::factory()->create();
        $supervisor = User::factory()->create();

        // Create assignment chain (level 0, 1, 2)
        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor->id,
            'level' => 0,
        ]);

        // Create incident
        $incident = Incident::factory()->create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
        ]);

        // Assign initial supervisor
        $assigned = $this->assignmentService->assignInitialSupervisor($incident);

        $this->assertNotNull($assigned);
        $this->assertEquals($supervisor->id, $assigned->id);
        $this->assertEquals($supervisor->id, $incident->refresh()->assigned_supervisor_id);
        $this->assertEquals(0, $incident->current_escalation_level);
        $this->assertNotNull($incident->escalation_deadline);
    }

    /** @test */
    public function can_escalate_incident_to_next_level()
    {
        // Create test data
        $facility = Facility::factory()->create();
        $department = Department::factory()->create();
        $supervisor0 = User::factory()->create();
        $supervisor1 = User::factory()->create();

        // Create escalation chain
        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor0->id,
            'level' => 0,
        ]);

        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor1->id,
            'level' => 1,
        ]);

        // Create incident at level 0
        $incident = Incident::factory()->create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'assigned_supervisor_id' => $supervisor0->id,
            'current_escalation_level' => 0,
            'escalation_deadline' => Carbon::now()->subMinutes(5), // Past deadline
        ]);

        // Escalate
        $assigned = $this->assignmentService->escalateIncident($incident);

        $this->assertNotNull($assigned);
        $this->assertEquals($supervisor1->id, $assigned->id);
        $this->assertEquals($supervisor1->id, $incident->refresh()->assigned_supervisor_id);
        $this->assertEquals(1, $incident->current_escalation_level);
    }

    /** @test */
    public function escalation_history_is_recorded()
    {
        // Create test data
        $facility = Facility::factory()->create();
        $department = Department::factory()->create();
        $supervisor0 = User::factory()->create();
        $supervisor1 = User::factory()->create();

        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor0->id,
            'level' => 0,
        ]);

        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor1->id,
            'level' => 1,
        ]);

        // Create and escalate incident
        $incident = Incident::factory()->create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
        ]);

        $this->assignmentService->assignInitialSupervisor($incident);
        $incident->update(['escalation_deadline' => Carbon::now()->subMinutes(5)]);
        $this->assignmentService->escalateIncident($incident);

        $history = $incident->refresh()->escalation_history;
        $this->assertIsArray($history);
        $this->assertCount(2, $history);
        $this->assertEquals(0, $history[0]['level']);
        $this->assertEquals(1, $history[1]['level']);
    }

    /** @test */
    public function can_run_escalation_command()
    {
        // Create test data
        $facility = Facility::factory()->create();
        $department = Department::factory()->create();
        $supervisor0 = User::factory()->create();
        $supervisor1 = User::factory()->create();

        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor0->id,
            'level' => 0,
        ]);

        DepartmentSupervisor::create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'user_id' => $supervisor1->id,
            'level' => 1,
        ]);

        // Create multiple incidents with past deadlines
        $incidents = Incident::factory(3)->create([
            'facility_id' => $facility->id,
            'department_id' => $department->id,
            'assigned_supervisor_id' => $supervisor0->id,
            'current_escalation_level' => 0,
            'escalation_deadline' => Carbon::now()->subHours(2),
        ]);

        // Run the command
        $this->artisan('incidents:escalate')
            ->assertExitCode(0);

        // Verify escalation
        foreach ($incidents as $incident) {
            $incident->refresh();
            $this->assertEquals($supervisor1->id, $incident->assigned_supervisor_id);
            $this->assertEquals(1, $incident->current_escalation_level);
        }
    }
}
