<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Details') }} — {{ $user->full_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Name</dt><dd class="text-sm">{{ $user->full_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Email</dt><dd class="text-sm">{{ $user->email }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Phone</dt><dd class="text-sm">{{ $user->phone ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Organization</dt><dd class="text-sm">{{ $user->organization }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Facility</dt><dd class="text-sm">{{ optional($user->facility)->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Department</dt><dd class="text-sm">{{ optional($user->department)->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Designation</dt><dd class="text-sm">{{ optional($user->designation)->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Professional ID</dt><dd class="text-sm">{{ $user->professional_id ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Employee ID</dt><dd class="text-sm">{{ $user->employee_id ?? 'N/A' }}</dd></div>
                </dl>

                <h3 class="text-lg font-semibold mt-6 mb-2">Injury Leaves</h3>
                @if($user->injuryLeaves->isEmpty())
                    <p class="text-sm text-gray-500">No injury leaves recorded.</p>
                @else
                    <ul class="list-disc list-inside text-sm">
                        @foreach($user->injuryLeaves as $leave)
                            <li>{{ $leave->start_date->format('d M Y') }} – {{ optional($leave->end_date)->format('d M Y') ?? 'Ongoing' }} ({{ $leave->status }})</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>