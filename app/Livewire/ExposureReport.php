<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Facility;
use App\Models\Department;
use App\Models\ExposureIncident;
use App\Models\Incident;
use Carbon\Carbon;

class ExposureReport extends Component
{
    // --- Form fields ---
    public $facility_id;
    public $department_id;
    public $exposure_type;              // needle_stick, blood_body_fluid, airborne, chemical, radiation, other
    public $description;
    public $exposure_date;
    public $exposure_time;
    public $exposed_first_name;
    public $exposed_last_name;
    public $exposed_user_id;            // if registered worker
    public $source_patient_name;
    public $source_patient_id;
    public $source_hiv_status;
    public $source_hbv_status;
    public $source_hcv_status;
    public $immediate_action_taken;
    public $pep_initiated = false;
    public $pep_start_date;
    public $incident_id;               // optional link to a general incident

    // --- Dropdown data ---
    public $facilities = [];
    public $departments = [];

    public function mount()
    {
        $this->facilities = Facility::orderBy('name')->get();

        // Pre‑select exposure type if passed as a query parameter
        if (request()->query('type') === 'airborne') {
            $this->exposure_type = 'airborne';
        }
    }

    public function updatedFacilityId()
    {
        $this->departments = Department::orderBy('name')->get();
        $this->department_id = null;
    }

    public function submit()
    {
        $this->validate([
            'facility_id'          => 'required|exists:facilities,id',
            'department_id'        => 'required|exists:departments,id',
            'exposure_type'        => 'required|string|max:255',
            'description'          => 'required|string|min:10',
            'exposure_date'        => 'required|date',
            'exposure_time'        => 'required',
            'exposed_first_name'   => 'required|string|max:255',
            'exposed_last_name'    => 'required|string|max:255',
            'exposed_user_id'      => 'nullable|exists:users,id',
            'source_patient_name'  => 'nullable|string|max:255',
            'source_patient_id'    => 'nullable|string|max:100',
            'source_hiv_status'    => 'nullable|in:positive,negative,unknown',
            'source_hbv_status'    => 'nullable|in:positive,negative,unknown',
            'source_hcv_status'    => 'nullable|in:positive,negative,unknown',
            'immediate_action_taken' => 'required|string',
            'pep_initiated'       => 'boolean',
            'pep_start_date'      => 'nullable|date',
            'incident_id'         => 'nullable|exists:incidents,id',
        ]);

        $exposureNumber = 'EXP-' . date('Y') . '-' . str_pad(ExposureIncident::count() + 1, 5, '0', STR_PAD_LEFT);

        $exposure = ExposureIncident::create([
            'exposure_number'        => $exposureNumber,
            'facility_id'            => $this->facility_id,
            'department_id'          => $this->department_id,
            'exposed_first_name'     => $this->exposed_first_name,
            'exposed_last_name'      => $this->exposed_last_name,
            'exposed_user_id'        => $this->exposed_user_id,
            'exposure_type'          => $this->exposure_type,
            'description'            => $this->description,
            'exposure_date'          => $this->exposure_date,
            'exposure_time'          => $this->exposure_time,
            'source_patient_name'    => $this->source_patient_name,
            'source_patient_id'      => $this->source_patient_id,
            'source_hiv_status'      => $this->source_hiv_status,
            'source_hbv_status'      => $this->source_hbv_status,
            'source_hcv_status'      => $this->source_hcv_status,
            'immediate_action_taken' => $this->immediate_action_taken,
            'pep_initiated'          => $this->pep_initiated,
            'pep_start_date'         => $this->pep_start_date,
            'incident_id'            => $this->incident_id,
            'status'                 => 'reported',
        ]);

        session()->flash('exposure_number', $exposureNumber);
        return redirect()->route('exposures.confirmation', $exposure);
    }

    public function render()
    {
        return view('livewire.exposure-report');
    }
}