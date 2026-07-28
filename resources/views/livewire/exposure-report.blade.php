<div>
    <style>
        /* Custom form styles - Only style improvements */
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="time"],
        select,
        textarea {
            border: 1.5px solid #d1d5db !important;
            border-radius: 8px !important;
            padding: 0.625rem 0.75rem !important;
            font-size: 0.875rem !important;
            transition: all 0.2s ease !important;
            background-color: white !important;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="date"]:focus,
        input[type="time"]:focus,
        select:focus,
        textarea:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1) !important;
            outline: none !important;
        }

        /* Section styling */
        .bg-gray-50 {
            background: #fafbfc !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
        }

        .bg-white {
            background: white !important;
        }

        .space-y-8 > * + * {
            margin-top: 1.25rem !important;
        }

        .space-y-4 > * + * {
            margin-top: 1rem !important;
        }

        /* Headings */
        .text-xl {
            font-size: 1.05rem !important;
            font-weight: 700 !important;
            color: #0f172a !important;
        }

        .text-3xl {
            font-size: 1.875rem !important;
        }

        .font-bold {
            font-weight: 700 !important;
        }

        .mb-4 {
            margin-bottom: 1rem !important;
        }

        .mb-6 {
            margin-bottom: 1rem !important;
        }

        .mb-8 {
            margin-bottom: 1.5rem !important;
        }

        .mt-6 {
            margin-top: 1.25rem !important;
        }

        .mt-3 {
            margin-top: 0.75rem !important;
        }

        .mt-1 {
            margin-top: 0.375rem !important;
        }

        .ml-2 {
            margin-left: 0.5rem !important;
        }

        /* Grid */
        .gap-6 {
            gap: 1rem !important;
        }

        .gap-4 {
            gap: 0.75rem !important;
        }

        .grid-cols-1 {
            grid-template-columns: 1fr !important;
        }

        .md\:grid-cols-2 {
            grid-template-columns: repeat(3, 1fr) !important;
        }

        .md\:col-span-2 {
            grid-column: auto !important;
        }

        @media (min-width: 1024px) {
            .md\:grid-cols-2 {
                grid-template-columns: repeat(4, 1fr) !important;
            }
        }

        /* Labels */
        .text-sm.font-medium {
            font-size: 0.8125rem !important;
            font-weight: 600 !important;
            color: #1e293b !important;
        }

        /* Error messages */
        .text-red-500 {
            color: #ef4444 !important;
            font-size: 0.75rem !important;
            font-weight: 500 !important;
        }

        /* Checkboxes */
        input[type="checkbox"] {
            width: 1rem !important;
            height: 1rem !important;
            accent-color: #059669 !important;
        }

        .inline-flex.items-center {
            gap: 0.5rem !important;
        }

        .text-gray-600 {
            color: #475569 !important;
            font-size: 0.875rem !important;
        }

        .text-gray-700 {
            color: #374151 !important;
        }

        .text-gray-900 {
            color: #0f172a !important;
        }

        /* Submit button */
        .text-right {
            text-align: right !important;
        }

        button[type="submit"] {
            background-color: #059669 !important;
            padding: 0.75rem 1.75rem !important;
            font-size: 0.875rem !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.3) !important;
            transition: all 0.3s ease !important;
        }

        button[type="submit"]:hover {
            background-color: #047857 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 15px -3px rgba(5, 150, 105, 0.4) !important;
        }

        button[type="submit"]:active {
            transform: translateY(0) !important;
        }

        /* Rounded and border */
        .rounded-lg {
            border-radius: 12px !important;
        }

        .rounded-md {
            border-radius: 8px !important;
        }

        .border {
            border: 1px solid #e5e7eb !important;
        }

        /* Padding */
        .p-6 {
            padding: 1.25rem !important;
        }

        /* Placeholder text */
        ::placeholder {
            color: #94a3b8 !important;
        }

        .block {
            display: block !important;
        }

        .w-full {
            width: 100% !important;
        }

        @media (max-width: 768px) {
            button[type="submit"] {
                width: 100% !important;
                text-align: center !important;
            }

            .md\:col-span-2,
            .md\:grid {
                grid-column: 1 / -1 !important;
            }
        }
    </style>

    <form wire:submit.prevent="submit" class="space-y-8">
        <!-- Facility & Department -->
        <div class="bg-gray-50 p-6 rounded-lg">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Facility & Department</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Facility *</label>
                    <select wire:model.live="facility_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Select --</option>
                        @foreach($facilities as $facility)
                            <option value="{{ $facility->id }}">{{ $facility->name }}</option>
                        @endforeach
                    </select>
                    @error('facility_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Department *</label>
                    <select wire:model.live="department_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Select --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Exposed Worker Details -->
        <div class="bg-white p-6 rounded-lg border">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Exposed Worker Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">First Name *</label>
                    <input type="text" wire:model="exposed_first_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('exposed_first_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Last Name *</label>
                    <input type="text" wire:model="exposed_last_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('exposed_last_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Registered User (optional)</label>
                    <select wire:model="exposed_user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Select Worker --</option>
                        @foreach(\App\Models\User::where('status','active')->orderBy('last_name')->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Exposure Details -->
        <div class="bg-white p-6 rounded-lg border">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Exposure Details</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Exposure Type *</label>
                    <select wire:model="exposure_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Select --</option>
                        <option value="needle_stick">Needle Stick</option>
                        <option value="blood_body_fluid">Blood / Body Fluid</option>
                        <option value="airborne">Airborne</option>
                        <option value="chemical">Chemical</option>
                        <option value="radiation">Radiation</option>
                        <option value="other">Other</option>
                    </select>
                    @error('exposure_type') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Exposure Date *</label>
                        <input type="date" wire:model="exposure_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('exposure_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Exposure Time *</label>
                        <input type="time" wire:model="exposure_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('exposure_time') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Description of Exposure *</label>
                    <textarea wire:model="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Describe how the exposure occurred..."></textarea>
                    @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Source Patient Details -->
        <div class="bg-white p-6 rounded-lg border">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Source Patient Details (if known)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Patient Name</label>
                    <input type="text" wire:model="source_patient_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Patient ID</label>
                    <input type="text" wire:model="source_patient_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">HIV Status</label>
                    <select wire:model="source_hiv_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Unknown</option>
                        <option value="positive">Positive</option>
                        <option value="negative">Negative</option>
                        <option value="unknown">Unknown</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">HBV Status</label>
                    <select wire:model="source_hbv_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Unknown</option>
                        <option value="positive">Positive</option>
                        <option value="negative">Negative</option>
                        <option value="unknown">Unknown</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">HCV Status</label>
                    <select wire:model="source_hcv_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Unknown</option>
                        <option value="positive">Positive</option>
                        <option value="negative">Negative</option>
                        <option value="unknown">Unknown</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Immediate Action & PEP -->
        <div class="bg-white p-6 rounded-lg border">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Immediate Actions</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Immediate Action Taken *</label>
                    <textarea wire:model="immediate_action_taken" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="e.g., washed wound, applied antiseptic..."></textarea>
                    @error('immediate_action_taken') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="pep_initiated" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-600">PEP Initiated</span>
                    </label>
                </div>
                @if($pep_initiated)
                <div>
                    <label class="block text-sm font-medium text-gray-700">PEP Start Date</label>
                    <input type="date" wire:model="pep_start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                @endif
            </div>
        </div>

        <!-- Link to General Incident (optional) -->
        <div class="bg-white p-6 rounded-lg border">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Link to Incident (optional)</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700">Incident Number</label>
                <select wire:model="incident_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">-- None --</option>
                    @foreach(\App\Models\Incident::where('status','!=','closed')->orderBy('incident_date','desc')->take(100)->get() as $inc)
                        <option value="{{ $inc->id }}">{{ $inc->incident_number }} - {{ $inc->worker_first_name }} {{ $inc->worker_last_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="text-right">
            <button type="submit" style="display: inline-block; padding: 0.75rem 1.75rem; background-color: #059669; color: white; font-weight: bold; font-size: 0.875rem; border: none; border-radius: 8px; cursor: pointer;">
                Submit Exposure Report
            </button>
        </div>
    </form>
</div>
