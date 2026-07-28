<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Records') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($employees->isEmpty())
                    <p class="text-gray-500">No employees found.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Facility</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Designation</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($employees as $emp)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $emp->full_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $emp->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($emp->facility)->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($emp->department)->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ optional($emp->designation)->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('hr.employees.show', $emp) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $employees->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>