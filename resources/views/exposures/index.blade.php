<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exposure Incidents') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Exposure #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Worker</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($exposures as $exposure)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $exposure->exposure_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $exposure->exposed_first_name }} {{ $exposure->exposed_last_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $exposure->exposure_type }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $exposure->exposure_date->format('d M Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $exposure->status }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('oh.exposures.show', $exposure) }}" class="text-indigo-600 hover:text-indigo-900">
                                    View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $exposures->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>