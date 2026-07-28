<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vaccination Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $vaccination->user->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Vaccine</dt><dd class="text-sm">{{ $vaccination->vaccine_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Dose</dt><dd class="text-sm">{{ $vaccination->dose_number ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Date Administered</dt><dd class="text-sm">{{ $vaccination->date_administered->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Next Due</dt><dd class="text-sm">{{ optional($vaccination->next_due_date)->format('d M Y') ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Batch Number</dt><dd class="text-sm">{{ $vaccination->batch_number ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Administered By</dt><dd class="text-sm">{{ $vaccination->administered_by ?? 'N/A' }}</dd></div>
                    @if($vaccination->notes)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Notes</dt><dd class="text-sm">{{ $vaccination->notes }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>