<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Wellness Assessment Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $assessment->user->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Type</dt><dd class="text-sm">{{ $assessment->assessment_type }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Date</dt><dd class="text-sm">{{ $assessment->assessment_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Stress Score</dt><dd class="text-sm">{{ $assessment->stress_score ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Risk Level</dt><dd class="text-sm">{{ $assessment->risk_level ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Referral Needed</dt><dd class="text-sm">{{ $assessment->referral_needed ? 'Yes' : 'No' }}</dd></div>
                    @if($assessment->notes)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Notes</dt><dd class="text-sm">{{ $assessment->notes }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>