<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verify Incident') }} — {{ $incident->incident_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Incident Details -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Incident Details</h3>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Injured Worker</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Facility</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->facility->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Department</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->department->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date & Time</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->incident_date->format('d M Y') }} at {{ $incident->incident_time->format('H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Injury Type</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->injury_type }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Location</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->location_within_facility }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Verification Deadline</dt>
                            <dd class="text-sm {{ $incident->verification_deadline && $incident->verification_deadline->isPast() ? 'text-red-600 font-bold' : 'text-gray-900' }}">
                                {{ $incident->verification_deadline?->format('d M Y H:i') ?? 'N/A' }}
                                @if($incident->verification_deadline && $incident->verification_deadline->isPast())
                                    — OVERDUE
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Reported By</dt>
                            <dd class="text-sm text-gray-900">{{ $incident->reporter_first_name }} {{ $incident->reporter_last_name }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4">
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="text-sm text-gray-900 mt-1 p-3 bg-gray-50 rounded">{{ $incident->description }}</dd>
                    </div>

                    @if($incident->witnesses_present)
                        <div class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Witnesses</dt>
                            <dd class="text-sm text-gray-900 mt-1">{{ $incident->witness_details }}</dd>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Verification Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Your Verification</h3>

                    <form action="{{ route('supervisor.incidents.verify', $incident) }}" method="POST" id="verificationForm">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="verification_notes" :value="__('Verification Notes')" />
                            <textarea id="verification_notes" name="verification_notes" rows="3"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Add any notes about your verification..."></textarea>
                            <x-input-error :messages="$errors->get('verification_notes')" class="mt-2" />
                        </div>

                        <!-- Medical Referral Section -->
                        <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <h4 class="text-md font-semibold text-blue-900 mb-3">🏥 Medical Assessment Required?</h4>
                            <p class="text-sm text-gray-600 mb-4">Does this worker need to see a medical practitioner for assessment before proceeding?</p>

                            <div class="mb-4">
                                <label class="flex items-center mb-2">
                                    <input type="radio" name="medical_referral_required" value="1" id="medical_yes" class="mr-2" onclick="showMedicalFields()">
                                    <span class="text-sm font-medium">Yes, refer to Medical Practitioner</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="medical_referral_required" value="0" id="medical_no" class="mr-2" onclick="hideMedicalFields()" checked>
                                    <span class="text-sm font-medium">No medical assessment needed</span>
                                </label>
                                <x-input-error :messages="$errors->get('medical_referral_required')" class="mt-2" />
                            </div>

                            <div id="medicalFields" style="display: none;">
                                <div class="mb-4">
                                    <x-input-label for="referred_medical_practitioner_id" :value="__('Select Medical Practitioner')" />
                                    <select id="referred_medical_practitioner_id" name="referred_medical_practitioner_id"
                                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">-- Select Doctor --</option>
                                        @php
                                            $medicalPractitioners = \App\Models\User::role('Medical Practitioner')
                                                ->where('status', 'active')
                                                ->where('facility_id', $incident->facility_id)
                                                ->get();
                                        @endphp
                                        @foreach($medicalPractitioners as $doctor)
                                            <option value="{{ $doctor->id }}">{{ $doctor->name }} - {{ $doctor->facility->name ?? 'N/A' }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('referred_medical_practitioner_id')" class="mt-2" />
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="medical_referral_notes" :value="__('Referral Instructions')" />
                                    <textarea id="medical_referral_notes" name="medical_referral_notes" rows="2"
                                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Instructions for the medical practitioner..."></textarea>
                                    <x-input-error :messages="$errors->get('medical_referral_notes')" class="mt-2" />
                                </div>

                                <div class="bg-blue-100 border border-blue-300 rounded p-3 text-sm text-blue-900">
                                    <strong>Note:</strong> Worker will be able to track their case and upload medical report using their incident number ({{ $incident->incident_number }}) and phone number.
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Verify Incident
                            </button>

                            <a href="{{ route('supervisor.dashboard') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                Back to Dashboard
                            </a>
                        </div>
                    </form>

                    <script>
                        function showMedicalFields() {
                            document.getElementById('medicalFields').style.display = 'block';
                            document.getElementById('referred_medical_practitioner_id').required = true;
                        }

                        function hideMedicalFields() {
                            document.getElementById('medicalFields').style.display = 'none';
                            document.getElementById('referred_medical_practitioner_id').required = false;
                        }

                        // Show medical fields if there are validation errors
                        @if($errors->has('referred_medical_practitioner_id') || $errors->has('medical_referral_notes'))
                            document.getElementById('medical_yes').checked = true;
                            showMedicalFields();
                        @endif
                    </script>

                    <!-- Manual Escalation -->
                    <div class="mt-6 pt-6 border-t">
                        <h4 class="text-md font-semibold text-red-600 mb-2">Manual Escalation</h4>
                        <form action="{{ route('supervisor.incidents.escalate', $incident) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <x-input-label for="escalation_reason" :value="__('Reason for Escalation')" />
                                <textarea id="escalation_reason" name="escalation_reason" rows="2" required
                                    class="block mt-1 w-full rounded-md border-red-300 shadow-sm focus:border-red-500 focus:ring-red-500"
                                    placeholder="Explain why this incident is being escalated..."></textarea>
                                <x-input-error :messages="$errors->get('escalation_reason')" class="mt-2" />
                            </div>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Escalate Incident
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>