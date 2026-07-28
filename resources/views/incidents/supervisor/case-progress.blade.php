@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-chart-line text-blue-600 mr-3"></i>Case Progress — {{ $incident->incident_number }}
        </h1>
    </div>

    <!-- Incident Summary -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-600 mb-6">
        <h3 class="text-lg font-semibold mb-4">Incident Details</h3>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Incident Number</dt>
                <dd class="text-sm font-semibold text-gray-900">{{ $incident->incident_number }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Employee</dt>
                <dd class="text-sm text-gray-900">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Facility</dt>
                <dd class="text-sm text-gray-900">{{ $incident->facility?->name ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Current Status</dt>
                <dd class="text-sm">
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                        {{ ucfirst(str_replace('_', ' ', $incident->status)) }}
                    </span>
                </dd>
            </div>
        </dl>
    </div>

    <!-- Workflow Timeline -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold mb-6">Case Progress Timeline</h3>

        <div class="space-y-4">
            <!-- Worker Submitted -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full bg-green-500"></div>
                    <div class="w-1 h-16 bg-green-200 mt-1"></div>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Worker Submitted</p>
                    <p class="text-sm text-gray-500">{{ optional($incident->created_at)->format('d M Y H:i') }}</p>
                </div>
            </div>

            <!-- Supervisor Verified -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full {{ $incident->verified_at ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    @if($incident->status !== 'awaiting_supervisor_verification')
                        <div class="w-1 h-16 bg-green-200 mt-1"></div>
                    @else
                        <div class="w-1 h-16 bg-gray-200 mt-1"></div>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Supervisor Verified</p>
                    @if($incident->verified_at)
                        <p class="text-sm text-gray-500">{{ $incident->verified_at->format('d M Y H:i') }}</p>
                        <p class="text-xs text-gray-600 mt-1">Notes: {{ $incident->verification_notes ?? 'None' }}</p>
                    @else
                        <p class="text-sm text-gray-500">Pending</p>
                    @endif
                </div>
            </div>

            <!-- Medical Referral -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full {{ $incident->medical_referral_date ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    @if($incident->medical_report_uploaded_at)
                        <div class="w-1 h-16 bg-green-200 mt-1"></div>
                    @else
                        <div class="w-1 h-16 bg-gray-200 mt-1"></div>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Medical Referral</p>
                    @if($incident->medical_referral_date)
                        <p class="text-sm text-gray-500">{{ $incident->medical_referral_date->format('d M Y') }}</p>
                    @else
                        <p class="text-sm text-gray-500">Not required</p>
                    @endif
                </div>
            </div>

            <!-- Medical Report Uploaded -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full {{ $incident->medical_report_uploaded_at ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    @if($incident->supervisor_acknowledged_at)
                        <div class="w-1 h-16 bg-green-200 mt-1"></div>
                    @else
                        <div class="w-1 h-16 bg-gray-200 mt-1"></div>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Medical Report Uploaded</p>
                    @if($incident->medical_report_uploaded_at)
                        <p class="text-sm text-gray-500">{{ $incident->medical_report_uploaded_at->format('d M Y H:i') }}</p>
                    @else
                        <p class="text-sm text-gray-500">Not yet uploaded</p>
                    @endif
                </div>
            </div>

            <!-- Supervisor Acknowledged -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full {{ $incident->supervisor_acknowledged_at ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    @if($incident->hr_received_at)
                        <div class="w-1 h-16 bg-green-200 mt-1"></div>
                    @else
                        <div class="w-1 h-16 bg-gray-200 mt-1"></div>
                    @endif
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Supervisor Acknowledged</p>
                    @if($incident->supervisor_acknowledged_at)
                        <p class="text-sm text-gray-500">{{ $incident->supervisor_acknowledged_at->format('d M Y H:i') }}</p>
                    @else
                        <p class="text-sm text-gray-500">Pending</p>
                    @endif
                </div>
            </div>

            <!-- Forwarded to HR -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full {{ $incident->hr_received_at ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    <div class="w-1 h-16 bg-gray-200 mt-1"></div>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Forwarded to HR</p>
                    @if($incident->hr_received_at)
                        <p class="text-sm text-gray-500">{{ $incident->hr_received_at->format('d M Y H:i') }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            HR Officer: {{ $incident->assignedHrOfficer?->full_name ?? 'Not assigned' }}
                        </p>
                    @else
                        <p class="text-sm text-gray-500">Pending</p>
                    @endif
                </div>
            </div>

            <!-- HR Review -->
            <div class="flex gap-4">
                <div class="flex flex-col items-center">
                    <div class="w-4 h-4 rounded-full {{ $incident->hr_processed_at ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    <div class="w-1 h-8 bg-gray-200 mt-1"></div>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">HR Review & Processing</p>
                    @if($incident->hr_processed_at)
                        <p class="text-sm text-gray-500">{{ $incident->hr_processed_at->format('d M Y H:i') }}</p>
                    @else
                        <p class="text-sm text-gray-500">In progress or pending</p>
                    @endif
                </div>
            </div>

            <!-- Further Processing -->
            <div class="flex gap-4">
                <div class="w-4 h-4 rounded-full bg-gray-300"></div>
                <div>
                    <p class="font-semibold text-gray-900">Subsequent Processing</p>
                    <p class="text-sm text-gray-500">DMO Assessment → PMD Review → Ministry HR → Permanent Secretary</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Read-Only Notice -->
    <div class="p-4 bg-gray-50 border-l-4 border-gray-400 rounded-lg mb-6">
        <p class="font-semibold text-gray-900">Read-Only Mode</p>
        <p class="mt-2 text-gray-700">
            Your verification role is complete. You can view case progress here. If HR requires additional information, the case will be returned to you for correction.
        </p>
    </div>

    <!-- Back Button -->
    <div>
        <a href="{{ route('supervisor.dashboard') }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
