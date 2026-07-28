<!-- resources/views/livewire/incident-report.blade.php -->
<form wire:submit.prevent="submit">
    <!-- ===== FACILITY & SUPERVISOR SELECTION ===== -->
    <div class="field-group">
        <label>Facility Type *</label>
        <select wire:model.live="facility_type_id">
            <option value="">-- Select --</option>
            @foreach($facilityTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
        </select>
        @error('facility_type_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    @if($facility_type_id && optional(\App\Models\FacilityType::find($facility_type_id))->slug !== 'central')
    <div class="field-group">
        <label>Province *</label>
        <select wire:model.live="province_id">
            <option value="">-- Select --</option>
            @foreach($provinces as $province)
                <option value="{{ $province->id }}">{{ $province->name }}</option>
            @endforeach
        </select>
        @error('province_id') <div class="error">{{ $message }}</div> @enderror
    </div>
    @endif

    @if($province_id)
    <div class="field-group">
        <label>District</label>
        <select wire:model.live="district_id">
            <option value="">-- Select --</option>
            @foreach($districts as $district)
                <option value="{{ $district->id }}">{{ $district->name }}</option>
            @endforeach
        </select>
    </div>
    @endif

    <div class="field-group">
        <label>Facility *</label>
        <select wire:model.live="facility_id">
            <option value="">-- Select --</option>
            @foreach($facilities as $facility)
                <option value="{{ $facility->id }}">{{ $facility->name }}</option>
            @endforeach
        </select>
        @error('facility_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Department *</label>
        <select wire:model.live="department_id">
            <option value="">-- Select --</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}">{{ $department->name }}</option>
            @endforeach
        </select>
        @error('department_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Supervisor Designation *</label>
        <select wire:model.live="designation_id" required>
            <option value="">-- Select Your Supervisor's Designation --</option>
            @foreach($designations as $designation)
                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
            @endforeach
        </select>
        @error('designation_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    @if(count($availableSupervisors) > 0)
        <div class="field-group">
            <label>Select Your Supervisor *</label>
            <select wire:model="supervisor_user_id" required>
                <option value="">-- Select --</option>
                @foreach($availableSupervisors as $sup)
                    <option value="{{ $sup['id'] }}">{{ $sup['first_name'] }} {{ $sup['last_name'] }}</option>
                @endforeach
            </select>
            @error('supervisor_user_id') <div class="error">{{ $message }}</div> @enderror
        </div>
    @elseif($designation_id)
        <div class="field-group">
            <label style="color: #dc3545;">No supervisors found</label>
            <p style="color: #dc3545; font-size: 0.9rem;">No supervisors with this designation found in {{ $facility_id ? 'your facility' : 'the selected facility' }}. Please select a different designation or contact your facility administrator.</p>
        </div>
    @endif

    <!-- ===== YOUR (INJURED WORKER) DETAILS ===== -->
    <div class="field-group" style="margin-top: 1rem;">
        <label>Your First Name *</label>
        <input type="text" wire:model="reporter_first_name" required>
        @error('reporter_first_name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Your Last Name *</label>
        <input type="text" wire:model="reporter_last_name" required>
        @error('reporter_last_name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Your Employee ID (if known)</label>
        <input type="text" wire:model="reporter_employee_id">
        @error('reporter_employee_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Your Phone</label>
        <input type="text" wire:model="reporter_phone">
        @error('reporter_phone') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Your Email</label>
        <input type="email" wire:model="reporter_email">
        @error('reporter_email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <!-- ===== INCIDENT DETAILS ===== -->
    <div class="field-group" style="margin-top: 1rem;">
        <label>Date of Incident *</label>
        <input type="date" wire:model="incident_date" required>
        @error('incident_date') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Time of Incident *</label>
        <input type="time" wire:model="incident_time" required>
        @error('incident_time') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Location within Facility *</label>
        <input type="text" wire:model="location_within_facility" placeholder="e.g., Ward 3, Pharmacy" required>
        @error('location_within_facility') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Type of Injury *</label>
        <select wire:model="injury_type" required>
            <option value="">-- Select --</option>
            <option value="Needle stick">Needle stick</option>
            <option value="Fall">Fall</option>
            <option value="Assault">Assault</option>
            <option value="Burn">Burn</option>
            <option value="Cut/Laceration">Cut/Laceration</option>
            <option value="Chemical exposure">Chemical exposure</option>
            <option value="Musculoskeletal">Musculoskeletal (lifting/straining)</option>
            <option value="Other">Other</option>
        </select>
        @error('injury_type') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Body Part Affected</label>
        <input type="text" wire:model="body_part_affected">
    </div>

    <div class="field-group">
        <label>Description of Incident *</label>
        <textarea wire:model="description" rows="4" placeholder="Describe what happened in detail..."></textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-group">
        <label>Immediate Action Taken</label>
        <textarea wire:model="immediate_action_taken" rows="2" placeholder="First aid, sent to casualty, etc."></textarea>
    </div>

    <div class="inline-checkbox">
        <input type="checkbox" wire:model="witnesses_present">
        <label>Witnesses were present</label>
    </div>

    @if($witnesses_present)
    <div class="field-group" style="margin-top: 0.75rem;">
        <label>Witness Details</label>
        <textarea wire:model="witness_details" rows="2" placeholder="Names and contact details"></textarea>
    </div>
    @endif

    <button type="submit" class="btn-submit">Submit Incident Report</button>
</form>