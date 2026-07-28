<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Occupational Health Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $record->user->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Record Type</dt><dd class="text-sm">{{ str_replace('_', ' ', $record->record_type) }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Examination Date</dt><dd class="text-sm">{{ $record->examination_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Doctor</dt><dd class="text-sm">{{ $record->doctor->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Fitness Status</dt><dd class="text-sm">{{ str_replace('_', ' ', $record->fitness_status) }}</dd></div>
                    @if($record->restrictions)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Restrictions</dt><dd class="text-sm">{{ $record->restrictions }}</dd></div>
                    @endif
                    @if($record->findings)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Findings</dt><dd class="text-sm">{{ $record->findings }}</dd></div>
                    @endif
                    @if($record->next_review_date)
                    <div><dt class="text-sm font-medium text-gray-500">Next Review</dt><dd class="text-sm">{{ $record->next_review_date->format('d M Y') }}</dd></div>
                    @endif
                </dl>
                <div class="mt-6">
                    <a href="{{ route('oh.records.edit', $record) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                    <form action="{{ route('oh.records.destroy', $record) }}" method="POST" class="inline" onsubmit="return confirm('Delete this record?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>