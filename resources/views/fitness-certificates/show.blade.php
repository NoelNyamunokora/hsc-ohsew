<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Fitness Certificate Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $certificate->user->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Certificate #</dt><dd class="text-sm">{{ $certificate->certificate_number }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Issue Date</dt><dd class="text-sm">{{ $certificate->issue_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Expiry Date</dt><dd class="text-sm">{{ $certificate->expiry_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Status</dt><dd class="text-sm">{{ ucfirst($certificate->status) }}</dd></div>
                    @if($certificate->conditions)
                        <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Conditions</dt><dd class="text-sm">{{ $certificate->conditions }}</dd></div>
                    @endif
                    @if($certificate->occupationalHealthRecord)
                        <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Linked Health Record</dt><dd class="text-sm">{{ $certificate->occupationalHealthRecord->examination_date->format('d M Y') }} – {{ $certificate->occupationalHealthRecord->record_type }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>