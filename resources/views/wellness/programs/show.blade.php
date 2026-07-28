<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Wellness Program Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Name</dt><dd class="text-sm">{{ $program->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Facility</dt><dd class="text-sm">{{ $program->facility->name ?? 'All Facilities' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Start Date</dt><dd class="text-sm">{{ $program->start_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">End Date</dt><dd class="text-sm">{{ optional($program->end_date)->format('d M Y') ?? 'Ongoing' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Status</dt><dd class="text-sm">{{ $program->status }}</dd></div>
                    @if($program->description)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Description</dt><dd class="text-sm">{{ $program->description }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>