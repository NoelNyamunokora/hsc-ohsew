<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('NSSA Claims Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($claims->isEmpty())
                    <p class="text-gray-500">No claims to review.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Claim #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Incident #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Worker</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($claims as $claim)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->claim_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->incident->incident_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->incident->worker_first_name }} {{ $claim->incident->worker_last_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $claim->status }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('nssa.show', $claim) }}" class="text-indigo-600 hover:text-indigo-900">Review</a>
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