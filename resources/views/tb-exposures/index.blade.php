<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('TB Exposure Cases') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- ★ NEW: Quick button to report a TB exposure -->
            <div class="mb-4">
                <a href="{{ url('/report-exposure?type=airborne') }}" 
                   class="inline-block px-4 py-2 bg-green-600 text-white font-bold rounded-md hover:bg-green-700">
                    + Report TB Exposure
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($exposures->isEmpty())
                    <p class="text-gray-500">No TB exposure cases found.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Exposure #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Worker</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Facility</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clearance</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($exposures as $e)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $e->exposure_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $e->exposed_first_name }} {{ $e->exposed_last_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ optional($e->facility)->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $e->exposure_date?->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $e->tb_clearance_status ? ucfirst(str_replace('_',' ',$e->tb_clearance_status)) : 'Pending' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('oh.tb-exposures.show', $e) }}" class="text-indigo-600 hover:text-indigo-900">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $exposures->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>