<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('HSC Disability Claims') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Pending Compilation -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8 p-6">
                <h3 class="text-xl font-semibold mb-4">Incidents Ready for HSC Claim</h3>
                @if($pendingIncidents->isEmpty())
                    <p class="text-gray-500">No incidents awaiting HSC claim compilation.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Incident #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Worker</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Facility</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($pendingIncidents as $incident)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $incident->incident_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($incident->facility)->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($incident->incident_date)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('hsc-claims.compile', $incident) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                            Compile HSC Claim
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <!-- Existing HSC Claims -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-semibold mb-4">Existing HSC Claims</h3>
                @if($claims->isEmpty())
                    <p class="text-gray-500">No HSC claims yet.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Claim #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Incident #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">HSC Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Treasury</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($claims as $claim)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->claim_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->incident->incident_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->hsc_status }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->treasury_status }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('hsc-claims.show', $claim) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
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