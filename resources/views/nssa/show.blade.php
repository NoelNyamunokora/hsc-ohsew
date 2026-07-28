<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Review Claim') }} — {{ $claim->claim_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Claim Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Claim Information</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Claim #</dt><dd class="text-sm">{{ $claim->claim_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Incident #</dt><dd class="text-sm">{{ $claim->incident->incident_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $claim->incident->worker_first_name }} {{ $claim->incident->worker_last_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Facility</dt><dd class="text-sm">{{ optional($claim->incident->facility)->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Status</dt><dd class="text-sm">{{ $claim->status }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Submitted By</dt><dd class="text-sm">{{ $claim->submittedBy->full_name ?? 'N/A' }}</dd></div>
                </dl>
                <h4 class="font-semibold mt-4">Documents</h4>
                <ul class="list-disc list-inside text-sm">
                    <li>Medical Assessment: {{ $claim->incident->medicalAssessment ? '✓ Present' : '✗ Missing' }}</li>
                    <li>Investigation Report: {{ $claim->incident->investigation ? '✓ Present' : '✗ Missing' }}</li>
                </ul>
            </div>

            <!-- NSSA Processing Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Process Claim</h3>
                <form action="{{ route('nssa.update', $claim) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="under_review" {{ $claim->status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="additional_info_requested" {{ $claim->status == 'additional_info_requested' ? 'selected' : '' }}>Additional Info Requested</option>
                                <option value="approved" {{ $claim->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="declined" {{ $claim->status == 'declined' ? 'selected' : '' }}>Declined</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="assigned_nssa_officer_id" :value="__('Assign Officer')" />
                            <select id="assigned_nssa_officer_id" name="assigned_nssa_officer_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                @foreach($officers as $officer)
                                    <option value="{{ $officer->id }}" {{ $claim->assigned_nssa_officer_id == $officer->id ? 'selected' : '' }}>{{ $officer->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="nssa_notes" :value="__('Notes')" />
                            <textarea id="nssa_notes" name="nssa_notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $claim->nssa_notes }}</textarea>
                        </div>
                        <div>
                            <x-input-label for="compensation_type" :value="__('Compensation Type')" />
                            <select id="compensation_type" name="compensation_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- None --</option>
                                <option value="TTD" {{ $claim->compensation_type == 'TTD' ? 'selected' : '' }}>Temporary Total Disability (TTD)</option>
                                <option value="PD" {{ $claim->compensation_type == 'PD' ? 'selected' : '' }}>Permanent Disability (PD)</option>
                                <option value="death_benefits" {{ $claim->compensation_type == 'death_benefits' ? 'selected' : '' }}>Death Benefits</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="compensation_amount" :value="__('Compensation Amount ($)')" />
                            <x-text-input id="compensation_amount" name="compensation_amount" type="number" step="0.01" class="mt-1 block w-full" value="{{ $claim->compensation_amount }}" />
                        </div>
                        <div>
                            <x-input-label for="payment_date" :value="__('Payment Date')" />
                            <x-text-input id="payment_date" name="payment_date" type="date" class="mt-1 block w-full" value="{{ optional($claim->payment_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="payment_reference" :value="__('Payment Reference')" />
                            <x-text-input id="payment_reference" name="payment_reference" class="mt-1 block w-full" value="{{ $claim->payment_reference }}" />
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update Claim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>