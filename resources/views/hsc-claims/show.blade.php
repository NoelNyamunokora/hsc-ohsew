<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('HSC Claim Details') }} — {{ $claim->claim_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Claim Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Claim Information</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Claim Number</dt><dd class="text-sm">{{ $claim->claim_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Incident</dt><dd class="text-sm">{{ $claim->incident->incident_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $claim->incident->worker_first_name }} {{ $claim->incident->worker_last_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Facility</dt><dd class="text-sm">{{ optional($claim->incident->facility)->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">HSC Status</dt><dd class="text-sm">{{ $claim->hsc_status }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Treasury Status</dt><dd class="text-sm">{{ $claim->treasury_status }}</dd></div>
                    @if($claim->disablement_percentage)
                    <div><dt class="text-sm font-medium text-gray-500">Disablement %</dt><dd class="text-sm">{{ $claim->disablement_percentage }}%</dd></div>
                    @endif
                    @if($claim->retirement_recommended)
                    <div><dt class="text-sm font-medium text-gray-500">Retirement Recommended</dt><dd class="text-sm">Yes</dd></div>
                    @endif
                </dl>

                <h4 class="font-semibold mt-4">Documents</h4>
                <ul class="list-disc list-inside text-sm">
                    <li>Medical Assessment: {{ $claim->incident->medicalAssessment ? '✓ Present' : '✗ Missing' }}</li>
                    <li>Investigation Report: {{ $claim->incident->investigation ? '✓ Present' : '✗ Missing' }}</li>
                    <li>Medical Board Assessment: {{ $claim->medicalBoardAssessment ? '✓ Present' : '✗ Not yet' }}</li>
                </ul>

                {{-- ★ NEW: Button to record Medical Board Assessment --}}
                @if(!$claim->medicalBoardAssessment && Auth::user()->hasRole('HSC Desk Officer'))
                    <div class="mt-4">
                        <a href="{{ route('medical-board.create', $claim->incident) }}" class="inline-block px-4 py-2 bg-orange-600 text-green font-semibold rounded-md hover:bg-orange-700">
                            Record Medical Board Assessment
                        </a>
                    </div>
                @endif
            </div>

            <!-- HSC Processing Form (for HSC Desk Officer) -->
            @if(Auth::user()->hasRole('HSC Desk Officer'))
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">HSC Processing</h3>
                <form action="{{ route('hsc-claims.update', $claim) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="hsc_status" :value="__('HSC Status')" />
                            <select id="hsc_status" name="hsc_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="under_review" {{ $claim->hsc_status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="approved" {{ $claim->hsc_status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="declined" {{ $claim->hsc_status == 'declined' ? 'selected' : '' }}>Declined</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="hsc_approval_date" :value="__('Approval Date')" />
                            <x-text-input id="hsc_approval_date" name="hsc_approval_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($claim->hsc_approval_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="disablement_percentage" :value="__('Disablement %')" />
                            <x-text-input id="disablement_percentage" name="disablement_percentage" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full"
                                value="{{ $claim->disablement_percentage }}" />
                        </div>
                        <div>
                            <label class="inline-flex items-center mt-6">
                                <input type="checkbox" name="retirement_recommended" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                    {{ $claim->retirement_recommended ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-600">Retirement Recommended</span>
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="hsc_notes" :value="__('Notes')" />
                            <textarea id="hsc_notes" name="hsc_notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $claim->hsc_notes }}</textarea>
                        </div>
                    </div>

                    <h4 class="font-semibold mb-2">Treasury Payment</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="treasury_status" :value="__('Treasury Status')" />
                            <select id="treasury_status" name="treasury_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="pending" {{ $claim->treasury_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $claim->treasury_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partially_paid" {{ $claim->treasury_status == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="payment_amount" :value="__('Payment Amount ($)')" />
                            <x-text-input id="payment_amount" name="payment_amount" type="number" step="0.01" class="mt-1 block w-full"
                                value="{{ $claim->payment_amount }}" />
                        </div>
                        <div>
                            <x-input-label for="payment_date" :value="__('Payment Date')" />
                            <x-text-input id="payment_date" name="payment_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($claim->payment_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="payment_reference" :value="__('Payment Reference')" />
                            <x-text-input id="payment_reference" name="payment_reference" class="mt-1 block w-full"
                                value="{{ $claim->payment_reference }}" />
                        </div>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-green font-semibold rounded-md hover:bg-indigo-700">
                            Update HSC Claim
                        </button>
                    </div>
                </form>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>