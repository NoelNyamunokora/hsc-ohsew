<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Incidents Ready for Investigation Assignment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($incidents->isEmpty())
                    <p class="text-gray-500">No incidents awaiting assignment.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Incident #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Worker</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Facility</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Incident Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($incidents as $incident)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $incident->incident_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($incident->facility)->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($incident->incident_date)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('supervisor.incidents.assign-investigator', $incident) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Assign Investigator
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>