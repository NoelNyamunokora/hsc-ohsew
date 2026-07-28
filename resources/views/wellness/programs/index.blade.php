<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Wellness Programs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('oh.wellness.programs.create') }}" class="px-4 py-2 bg-green-600 text-white font-bold rounded-md hover:bg-green-700">
                    + New Program
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($programs->isEmpty())
                    <p class="text-gray-500">No programs found.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">End</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($programs as $p)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $p->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $p->start_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ optional($p->end_date)->format('d M Y') ?? 'Ongoing' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $p->status }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('oh.wellness.programs.edit', $p) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
                                    <form action="{{ route('oh.wellness.programs.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $programs->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
