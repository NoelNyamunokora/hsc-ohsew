@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-eye text-blue-600 mr-3"></i>Leave Record Details
        </h1>
        <div class="space-x-2">
            <a href="{{ route('hr.leaves.edit', $leave) }}" class="px-4 py-2 bg-amber-600 text-white rounded-md hover:bg-amber-700 transition inline-flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form method="POST" action="{{ route('hr.leaves.destroy', $leave) }}" class="inline" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition inline-flex items-center gap-2">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Leave Details Card -->
    <div class="bg-white rounded-lg shadow-md p-6 space-y-6">
        <!-- Employee Info -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-user text-gray-600 mr-2"></i>Employee Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</dt>
                    <dd class="text-sm text-gray-900 mt-1 font-medium">
                        @if($leave->user)
                            {{ $leave->user->first_name }} {{ $leave->user->last_name }}
                        @else
                            N/A
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</dt>
                    <dd class="text-sm text-gray-900 mt-1">
                        @if($leave->user)
                            {{ $leave->user->email }}
                        @else
                            N/A
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</dt>
                    <dd class="text-sm text-gray-900 mt-1">
                        @if($leave->user)
                            {{ $leave->user->employee_id ?? '—' }}
                        @else
                            N/A
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Facility</dt>
                    <dd class="text-sm text-gray-900 mt-1">
                        @if($leave->user && $leave->user->facility)
                            {{ $leave->user->facility->name }}
                        @else
                            N/A
                        @endif
                    </dd>
                </div>
            </div>
        </div>

        <!-- Leave Dates -->
        <div class="border-t pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-calendar text-gray-600 mr-2"></i>Leave Period
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</dt>
                    <dd class="text-sm text-gray-900 mt-1 font-medium">{{ $leave->start_date->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">End Date</dt>
                    <dd class="text-sm text-gray-900 mt-1 font-medium">
                        {{ $leave->end_date ? $leave->end_date->format('d M Y') : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</dt>
                    <dd class="text-sm text-gray-900 mt-1 font-medium">
                        @if($leave->start_date && $leave->end_date)
                            {{ $leave->end_date->diffInDays($leave->start_date) + 1 }} days
                        @else
                            —
                        @endif
                    </dd>
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="border-t pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-info-circle text-gray-600 mr-2"></i>Status
            </h3>
            <div>
                @switch($leave->status)
                    @case('active')
                        <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full font-semibold text-sm">Active</span>
                        @break
                    @case('completed')
                        <span class="px-4 py-2 bg-blue-100 text-blue-800 rounded-full font-semibold text-sm">Completed</span>
                        @break
                    @case('extended')
                        <span class="px-4 py-2 bg-amber-100 text-amber-800 rounded-full font-semibold text-sm">Extended</span>
                        @break
                @endswitch
            </div>
        </div>

        <!-- Related Incident -->
        @if($leave->incident)
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-link text-gray-600 mr-2"></i>Related Incident
                </h3>
                <div class="p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm font-semibold text-blue-900">{{ $leave->incident->incident_number }}</p>
                    <p class="text-sm text-blue-700 mt-1">
                        {{ $leave->incident->worker_first_name }} {{ $leave->incident->worker_last_name }}
                    </p>
                    <a href="{{ route('hr.incidents.show', $leave->incident) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium mt-3 inline-block">
                        View Incident →
                    </a>
                </div>
            </div>
        @endif

        <!-- Notes -->
        @if($leave->notes)
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-comment text-gray-600 mr-2"></i>Notes
                </h3>
                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $leave->notes }}</p>
            </div>
        @endif

        <!-- Timestamps -->
        <div class="border-t pt-6 text-xs text-gray-500">
            <p>Created: {{ $leave->created_at->format('d M Y H:i') }}</p>
            <p>Updated: {{ $leave->updated_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-6">
        <a href="{{ route('hr.leaves.index') }}" class="text-blue-600 hover:text-blue-900 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Back to Leave Records
        </a>
    </div>
</div>
@endsection
