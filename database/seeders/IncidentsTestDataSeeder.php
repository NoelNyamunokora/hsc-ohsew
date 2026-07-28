<?php

namespace Database\Seeders;

use App\Models\Incident;
use App\Models\User;
use App\Models\Facility;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Seeder;

class IncidentsTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates 10 test incidents in Harare with:
     * - Maternity department
     * - Supervisor: Makanaka
     * - Facility: Clinic in District Harare
     * - Using Zimbabwean Shona names
     */
    public function run(): void
    {
        // Get or find key records
        $facility = Facility::where('name', 'like', '%clinic%')
            ->whereHas('district', function ($q) {
                $q->where('name', 'Harare');
            })
            ->first();

        if (!$facility) {
            $this->command->error('No clinic facility found in Harare district');
            return;
        }

        $department = Department::where('name', 'Maternity')->first();
        if (!$department) {
            $this->command->error('Maternity department not found');
            return;
        }

        $supervisor = User::where('first_name', 'Makanaka')->first();
        if (!$supervisor) {
            $this->command->error('Supervisor Makanaka not found');
            return;
        }

        $designation = Designation::first();
        if (!$designation) {
            $this->command->error('No designations found');
            return;
        }

        // Zimbabwean Shona names (both male and female)
        $firstNames = [
            'Tafadzwa', 'Tendai', 'Simone', 'Nokuthula', 'Charmaine',
            'Winston', 'Takudzwa', 'Patience', 'Gift', 'Shamiso'
        ];

        $lastNames = [
            'Mwale', 'Nyambi', 'Munyaradzi', 'Sibanda', 'Dube',
            'Khumalo', 'Chirwa', 'Mutamba', 'Chisaka', 'Zvimba'
        ];

        // Injury types
        $injuryTypes = [
            'laceration',
            'burn',
            'fracture',
            'puncture wound',
            'contusion',
            'strain',
            'sprain',
            'chemical burn',
            'needlestick injury',
            'infection exposure'
        ];

        // Body parts
        $bodyParts = [
            'hand',
            'arm',
            'leg',
            'foot',
            'finger',
            'face',
            'eye',
            'back',
            'chest',
            'shoulder'
        ];

        // Incident descriptions for maternity
        $descriptions = [
            'Sharp instrument injury while assisting with delivery',
            'Exposure to blood/bodily fluids during emergency cesarean',
            'Fall in patient ward due to wet floor',
            'Chemical exposure while preparing sterilization solution',
            'Needlestick injury during IV placement',
            'Burn injury from hot water during patient care',
            'Strain injury while lifting patient',
            'Cut from surgical instrument during delivery preparation',
            'Exposure during placental delivery complications',
            'Infection exposure from complicated birth case'
        ];

        // Create 10 test incidents
        for ($i = 0; $i < 10; $i++) {
            $workerFirstName = $firstNames[$i];
            $workerLastName = $lastNames[$i];

            Incident::create([
                'incident_number' => 'INC-' . now()->format('YmdHis') . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'reported_by_user_id' => $supervisor->id,
                'reporter_first_name' => $supervisor->first_name,
                'reporter_last_name' => $supervisor->last_name,
                'reporter_phone' => $supervisor->phone,
                'reporter_email' => $supervisor->email,
                'reporter_is_injured_worker' => false,
                
                // Worker details
                'worker_first_name' => $workerFirstName,
                'worker_last_name' => $workerLastName,
                'worker_employee_id' => 'EMP-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'worker_phone' => '0772' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT),
                
                // Facility and department
                'facility_id' => $facility->id,
                'department_id' => $department->id,
                'designation_id' => $designation->id,
                'assigned_supervisor_id' => $supervisor->id,
                'supervisor_first_name' => $supervisor->first_name,
                'supervisor_last_name' => $supervisor->last_name,
                
                // Incident details
                'incident_date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
                'incident_time' => sprintf('%02d:%02d', rand(6, 22), rand(0, 59)),
                'location_within_facility' => 'Maternity Ward',
                'injury_type' => $injuryTypes[$i],
                'body_part_affected' => $bodyParts[$i],
                'injury_description' => $descriptions[$i],
                'description' => $descriptions[$i],
                'immediate_action_taken' => 'First aid provided and worker referred for assessment',
                'witnesses_present' => true,
                'witness_details' => 'Nursing colleagues present',
                
                // Status - initial status when logged
                'status' => 'submitted',
                'self_reported' => false,
                
                // Escalation
                'escalation_level' => 0,
                'current_escalation_level' => 0,
                
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $this->command->info('Created 10 test incidents in Harare (Maternity, Clinic) with Zimbabwean names');
    }
}
