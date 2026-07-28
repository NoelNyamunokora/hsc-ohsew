@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-exclamation-circle text-amber-600 mr-3"></i>Case Returned for Correction — {{ $incident->incident_number }}
        </h1>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Alert -->
        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-amber-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-amber-700">
                        HR has returned this case for additional information or corrections. Please review and resubmit.
                    </p>
                </div>
            </div>
        </div>

        <!-- Incident Summary -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-600">
            <h3 class="text-lg font-semibold mb-4 text-gray-900">Incident Details</h3>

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
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="text-sm text-gray-900">
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">Returned</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date Returned</dt>
                    <dd class="text-sm text-gray-900">{{ optional($incident->returned_at)->format('d M Y H:i') ?? 'N/A' }}</dd>
                </div>
            </dl>
        </div>

        <!-- HR Feedback -->
        @if($incident->hr_feedback)
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <h3 class="text-lg font-semibold mb-3 text-gray-900">
                <i class="fas fa-comment-dots text-red-600 mr-2"></i>HR Feedback
            </h3>
            <p class="text-gray-700 whitespace-pre-wrap">{{ $incident->hr_feedback }}</p>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('supervisor.dashboard') }}" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
