<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Assign Investigator') }} — {{ $incident->incident_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Incident Summary</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Worker</dt>
                        <dd class="text-sm text-gray-900">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Facility</dt>
                        <dd class="text-sm text-gray-900">{{ optional($incident->facility)->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Injury Type</dt>
                        <dd class="text-sm text-gray-900">{{ $incident->injury_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="text-sm text-gray-900">{{ $incident->description }}</dd>
                    </div>
                </dl>

                <form action="{{ route('supervisor.incidents.assign-investigator.store', $incident) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <x-input-label for="assigned_investigator_id" :value="__('Select Investigator')" />
                        <select id="assigned_investigator_id" name="assigned_investigator_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="">-- Select Hospital Administrator --</option>
                            @foreach($investigators as $investigator)
                                <option value="{{ $investigator->id }}">{{ $investigator->full_name }} ({{ $investigator->email }})</option>
                            @endforeach
                        </select>
                        @error('assigned_investigator_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-6">
                        <x-input-label for="investigation_deadline" :value="__('Investigation Deadline')" />
                        <x-text-input id="investigation_deadline" name="investigation_deadline" type="date" class="mt-1 block w-full" />
                        <p class="text-sm text-gray-500">Default: 7 days from now</p>
                    </div>
                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Assign Investigation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>