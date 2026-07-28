<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Investigation Report') }} — {{ $investigation->incident->incident_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Investigator</dt><dd class="text-sm">{{ $investigation->investigator->full_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Start Date</dt><dd class="text-sm">{{ $investigation->start_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Completion Date</dt><dd class="text-sm">{{ optional($investigation->completion_date)->format('d M Y') ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Injury Work-Related</dt><dd class="text-sm">{{ $investigation->injury_work_related ? 'Yes' : 'No' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Negligence Finding</dt><dd class="text-sm">{{ $investigation->negligence_finding ?? 'None' }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Root Cause Analysis</dt><dd class="text-sm">{{ $investigation->root_cause_analysis }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Recommendations</dt><dd class="text-sm">{{ $investigation->recommendations }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Conclusion</dt><dd class="text-sm">{{ $investigation->conclusion }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>