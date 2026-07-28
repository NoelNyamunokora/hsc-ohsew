@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-info-circle text-blue-600 mr-3"></i>Incident Details — {{ $incident->incident_number }}
        </h1>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Incident Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-600">
            <h3 class="text-lg font-semibold mb-4 text-gray-900">Incident Information</h3>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Incident Number</dt>
                    <dd class="text-sm font-semibold text-gray-900">{{ $incident->incident_number }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="text-sm text-gray-900">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                            {{ str_replace('_', ' ', ucfirst($incident->status)) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Employee</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Employee ID</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->worker_employee_id ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Facility</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->facility?->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Department</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->department?->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of Incident</dt>
                    <dd class="text-sm text-gray-900">{{ optional($incident->incident_date)->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Time of Incident</dt>
                    <dd class="text-sm text-gray-900">{{ optional($incident->incident_time)->format('H:i') ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Location</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->location_within_facility ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Injury Type</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->injury_type ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Body Part Affected</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->body_part_affected ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Reported By</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->reporter?->full_name ?? 'Self-Reported' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $incident->description }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Immediate Action Taken</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->immediate_action_taken ?? 'None recorded' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Witnesses</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->witness_details ?? 'None reported' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('supervisor.dashboard') }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
