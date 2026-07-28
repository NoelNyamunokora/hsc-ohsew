<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medical Board Assessment') }} — {{ $assessment->incident->incident_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Incident</dt><dd class="text-sm">{{ $assessment->incident->incident_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">HSC Claim</dt><dd class="text-sm">{{ optional($assessment->incident->hscDisabilityClaim)->claim_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Board Date</dt><dd class="text-sm">{{ $assessment->board_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Disablement %</dt><dd class="text-sm">{{ $assessment->disablement_percentage }}%</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Fitness for Duty</dt><dd class="text-sm">{{ ucfirst(str_replace('_', ' ', $assessment->fitness_for_duty)) }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Retirement Recommended</dt><dd class="text-sm">{{ $assessment->retirement_recommended ? 'Yes' : 'No' }}</dd></div>
                    @if($assessment->board_members)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Board Members</dt><dd class="text-sm">{{ $assessment->board_members }}</dd></div>
                    @endif
                    @if($assessment->remarks)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Remarks</dt><dd class="text-sm">{{ $assessment->remarks }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>