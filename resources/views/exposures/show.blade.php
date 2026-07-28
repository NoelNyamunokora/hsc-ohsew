<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exposure Details') }} — {{ $exposureIncident->exposure_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Exposure Information</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $exposureIncident->exposed_first_name }} {{ $exposureIncident->exposed_last_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Facility</dt><dd class="text-sm">{{ $exposureIncident->facility->name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Exposure Type</dt><dd class="text-sm">{{ $exposureIncident->exposure_type }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Date / Time</dt><dd class="text-sm">{{ $exposureIncident->exposure_date->format('d M Y') }} at {{ $exposureIncident->exposure_time->format('H:i') }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Description</dt><dd class="text-sm">{{ $exposureIncident->description }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Immediate Action</dt><dd class="text-sm">{{ $exposureIncident->immediate_action_taken }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">PEP Initiated</dt><dd class="text-sm">{{ $exposureIncident->pep_initiated ? 'Yes' : 'No' }}</dd></div>
                    @if($exposureIncident->pep_start_date)
                    <div><dt class="text-sm font-medium text-gray-500">PEP Start Date</dt><dd class="text-sm">{{ $exposureIncident->pep_start_date->format('d M Y') }}</dd></div>
                    @endif
                </dl>
            </div>

            <!-- PEP Tracking Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">PEP Tracking</h3>
                @if($exposureIncident->pepTracking->isNotEmpty())
                    <table class="min-w-full divide-y divide-gray-200 mb-4">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dose #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Medication</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Taken</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Side Effects</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($exposureIncident->pepTracking as $dose)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $dose->dose_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $dose->dose_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $dose->medication }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $dose->taken ? 'Yes' : 'No' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $dose->side_effects ?? 'None' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-gray-500">No PEP doses recorded yet.</p>
                @endif

                <!-- Form to add PEP doses -->
                <div class="border-t pt-4">
                    <h4 class="font-semibold mb-2">Update PEP Schedule</h4>
                    {{-- ★ The only line changed: route name corrected to oh.exposures.updatePep --}}
                    <form action="{{ route('oh.exposures.updatePep', $exposureIncident) }}" method="POST">
                        @csrf
                        <div id="pep-doses-container">
                            <p class="text-sm text-gray-500 mb-2">Enter doses in order. All existing entries will be replaced.</p>
                            <template id="dose-template">
                                <div class="flex space-x-2 mb-2 dose-row">
                                    <input type="date" name="doses[0][dose_date]" class="flex-1 rounded-md border-gray-300 shadow-sm" required>
                                    <input type="number" name="doses[0][dose_number]" placeholder="Dose #" class="w-20 rounded-md border-gray-300 shadow-sm" required>
                                    <input type="text" name="doses[0][medication]" placeholder="Medication" class="flex-1 rounded-md border-gray-300 shadow-sm" required>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="doses[0][taken]" value="1" class="rounded border-gray-300">
                                        <span class="ml-1 text-sm">Taken</span>
                                    </label>
                                    <input type="text" name="doses[0][side_effects]" placeholder="Side effects" class="flex-1 rounded-md border-gray-300 shadow-sm">
                                    <button type="button" onclick="this.parentElement.remove()" class="text-red-500">✕</button>
                                </div>
                            </template>
                            <div id="doses-list"></div>
                            <button type="button" onclick="addDoseRow()" class="text-indigo-600 hover:text-indigo-900 text-sm">+ Add Dose</button>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update PEP</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let doseIndex = 0;
        function addDoseRow() {
            const template = document.getElementById('dose-template');
            const clone = template.content.cloneNode(true);
            clone.querySelectorAll('[name]').forEach(el => {
                el.name = el.name.replace(/doses\[\d+\]/, `doses[${doseIndex}]`);
            });
            document.getElementById('doses-list').appendChild(clone);
            doseIndex++;
        }
        @if($exposureIncident->pepTracking->isEmpty())
        window.addEventListener('DOMContentLoaded', () => addDoseRow());
        @endif
    </script>
    @endpush
</x-app-layout>