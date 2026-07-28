<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\FacilityType;
use App\Models\Province;
use App\Models\District;
use App\Models\Facility;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Incident;
use App\Models\User;
use App\Models\DepartmentSupervisor;
use App\Notifications\IncidentAssignedToSupervisor;
use Carbon\Carbon;

class IncidentReport extends Component
{
    // Form fields
    public $facility_type_id;
    public $province_id;
    public $district_id;
    public $facility_id;
    public $department_id;
    public $designation_id;
    public $supervisor_user_id;

    // Reporter = Injured Worker (self-report only)
    public $reporter_first_name;
    public $reporter_last_name;
    public $reporter_employee_id;   // <-- NEW (was worker_employee_id)
    public $reporter_phone;
    public $reporter_email;

    // Incident details
    public $incident_date;
    public $incident_time;
    public $location_within_facility;
    public $injury_type;
    public $body_part_affected;
    public $description;
    public $immediate_action_taken;
    public $witnesses_present = false;
    public $witness_details;

    // Dropdown data
    public $facilityTypes = [];
    public $provinces = [];
    public $districts = [];
    public $facilities = [];
    public $departments = [];
    public $designations = [];
    public $availableSupervisors = [];

    public function mount()
    {
        $this->facilityTypes = FacilityType::orderBy('name')->get();
        $this->provinces = Province::orderBy('name')->get();
    }

    // --- Cascading dropdown logic (unchanged) ---
    public function updatedFacilityTypeId()
    {
        $this->reset(['province_id', 'district_id', 'facility_id', 'department_id', 'designation_id',
            'supervisor_user_id']);
        $type = FacilityType::find($this->facility_type_id);
        if ($type && $type->slug === 'central') {
            $this->districts = [];
            $this->facilities = Facility::where('facility_type_id', $this->facility_type_id)->orderBy('name')->get();
        } else {
            $this->districts = [];
            $this->facilities = [];
        }
        $this->departments = [];
        $this->designations = [];
        $this->availableSupervisors = [];
    }

    public function updatedProvinceId()
    {
        $this->reset(['district_id', 'facility_id', 'department_id', 'designation_id',
            'supervisor_user_id']);
        if ($this->province_id) {
            $this->districts = District::where('province_id', $this->province_id)->orderBy('name')->get();
            $this->facilities = Facility::where('province_id', $this->province_id)
                ->whereNull('district_id')
                ->orderBy('name')->get();
        } else {
            $this->districts = [];
            $this->facilities = [];
        }
        $this->departments = [];
        $this->designations = [];
        $this->availableSupervisors = [];
    }

    public function updatedDistrictId()
    {
        $this->reset(['facility_id', 'department_id', 'designation_id',
            'supervisor_user_id']);
        if ($this->district_id) {
            $this->facilities = Facility::where('district_id', $this->district_id)
                ->orderBy('name')->get();
        } else {
            $this->facilities = [];
        }
        $this->departments = [];
        $this->designations = [];
        $this->availableSupervisors = [];
    }

    public function updatedFacilityId()
    {
        $this->reset(['department_id', 'designation_id',
            'supervisor_user_id']);
        $this->departments = Department::orderBy('name')->get();
        $this->designations = [];
        $this->availableSupervisors = [];
    }

    public function updatedDepartmentId()
    {
        $this->reset(['designation_id', 'supervisor_user_id']);
        if ($this->department_id) {
            $department = Department::find($this->department_id);
            // Get all designations linked to this department via the many-to-many relationship
            $this->designations = $department ? $department->designations()->orderBy('hierarchy_level')->orderBy('name')->get() : [];
        } else {
            $this->designations = [];
        }
        $this->availableSupervisors = [];
    }

    public function updatedDesignationId()
    {
        $this->reset(['supervisor_user_id']);
        $this->loadSupervisors();
    }

    public function loadSupervisors()
    {
        // Need facility, department, AND designation to find supervisors
        if (!$this->facility_id || !$this->department_id || !$this->designation_id) {
            $this->supervisor_user_id = null;
            $this->availableSupervisors = [];
            return;
        }

        // Find all users who:
        // 1. Have this designation
        // 2. Are in the same facility
        // 3. Are in the same department
        // 4. Have Supervisor role
        // 5. Are active
        $supervisors = User::where('status', 'active')
            ->where('facility_id', $this->facility_id)
            ->where('department_id', $this->department_id)
            ->where('designation_id', $this->designation_id)
            ->whereHas('roles', function($q) {
                $q->where('name', 'Supervisor');
            })
            ->get();

        if ($supervisors->isNotEmpty()) {
            // Convert to array format for Livewire
            $this->availableSupervisors = $supervisors->map(function($user) {
                return [
                    'id' => $user->id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                ];
            })->values()->toArray();
        } else {
            $this->availableSupervisors = [];
        }
    }

    // --- SUBMIT METHOD (UPDATED WITH ASSIGNMENT SERVICE) ---
    public function submit()
    {
        // VALIDATION RULES
        $this->validate([
            // Facility / supervisor
            'facility_type_id' => 'required|exists:facility_types,id',
            'facility_id' => 'required|exists:facilities,id',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'supervisor_user_id' => 'required|exists:users,id', // Must have an assigned supervisor

            // Reporter (the injured worker)
            'reporter_first_name' => 'required|string|max:255',
            'reporter_last_name' => 'required|string|max:255',
            'reporter_employee_id' => 'nullable|string|max:50',
            'reporter_phone' => 'nullable|string|max:20',
            'reporter_email' => 'nullable|email|max:255',

            // Incident details
            'incident_date' => 'required|date',
            'incident_time' => 'required',
            'location_within_facility' => 'required|string|max:255',
            'injury_type' => 'required|string|max:255',
            'body_part_affected' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'immediate_action_taken' => 'nullable|string',
            'witnesses_present' => 'boolean',
            'witness_details' => 'nullable|string',
        ]);

        // Generate incident number
        $incidentNumber = 'INC-' . date('Y') . '-' . str_pad(Incident::count() + 1, 5, '0', STR_PAD_LEFT);

        // Get supervisor details for storage
        $supervisor = User::find($this->supervisor_user_id);
        $supervisorFirstName = $supervisor->first_name;
        $supervisorLastName = $supervisor->last_name;

        // Create the incident (reporter data is also worker data)
        $incident = Incident::create([
            'incident_number' => $incidentNumber,

            // Reporter = Injured Worker
            'reported_by_user_id' => auth()->id(), // can be null if not logged in
            'reporter_first_name' => $this->reporter_first_name,
            'reporter_last_name' => $this->reporter_last_name,
            'reporter_phone' => $this->reporter_phone,
            'reporter_email' => $this->reporter_email,
            'reporter_is_injured_worker' => true, // always true now

            // Worker fields = same as reporter (self-report only)
            'worker_first_name' => $this->reporter_first_name,
            'worker_last_name' => $this->reporter_last_name,
            'worker_employee_id' => $this->reporter_employee_id,
            'worker_phone' => $this->reporter_phone,

            // Facility / department / supervisor
            'facility_id' => $this->facility_id,
            'department_id' => $this->department_id,
            'designation_id' => $this->designation_id,
            'assigned_supervisor_id' => $this->supervisor_user_id,
            'supervisor_first_name' => $supervisorFirstName,
            'supervisor_last_name' => $supervisorLastName,

            // Incident details
            'incident_date' => $this->incident_date,
            'incident_time' => $this->incident_time,
            'location_within_facility' => $this->location_within_facility,
            'injury_type' => $this->injury_type,
            'body_part_affected' => $this->body_part_affected,
            'description' => $this->description,
            'immediate_action_taken' => $this->immediate_action_taken,
            'witnesses_present' => $this->witnesses_present,
            'witness_details' => $this->witness_details,

            'status' => 'awaiting_supervisor_verification',
            'self_reported' => true, // always true now
            'verification_deadline' => Carbon::now()->addHours(48),
            'escalation_level' => 0,
        ]);

        // Get the supervisor the user selected
        $supervisor = User::find($this->supervisor_user_id);

        // Notify the selected supervisor
        try {
            $supervisor->notify(new IncidentAssignedToSupervisor($incident));
        } catch (\Exception $e) {
            // Log notification error but don't fail the incident creation
        }

        session()->flash('incident_number', $incident->incident_number);
        return redirect()->route('incidents.confirmation', $incident);
    }

    public function render()
    {
        return view('livewire.incident-report');
    }
}