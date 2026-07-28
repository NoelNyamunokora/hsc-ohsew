<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claim Details</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-gray-50 p-6">

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice-dollar text-pink-600 text-sm"></i>
                    CLAIM {{ $claim->claim_number }}
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">{{ optional($claim->incident)->incident_number }}</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                @if($claim->status === 'draft')
                    <form method="POST" action="{{ route('claims.submit', $claim) }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow transition">
                            <i class="fa-solid fa-paper-plane text-[10px]"></i> Submit to NSSA
                        </button>
                    </form>
                @endif
                <a href="{{ route('claims.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-300 hover:bg-gray-400 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Status Messages -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded-lg mb-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-check-circle text-green-500 text-sm"></i>
                <p class="text-sm text-green-700">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded-lg mb-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-red-500 text-sm"></i>
                <p class="text-sm text-red-700">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Claim Status -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-info-circle text-gray-600"></i> Claim Status
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Status</dt>
                <dd class="text-sm font-bold mt-0.5">
                    @switch($claim->status)
                        @case('draft')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-gray-100 text-gray-800 text-[10px] font-semibold rounded-full">Draft - Ready to Submit</span>
                            @break
                        @case('submitted')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-semibold rounded-full">Submitted to NSSA</span>
                            @break
                        @case('approved')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-green-100 text-green-800 text-[10px] font-semibold rounded-full">Approved</span>
                            @break
                        @case('rejected')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-red-100 text-red-800 text-[10px] font-semibold rounded-full">Rejected</span>
                            @break
                    @endswitch
                </dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Created</dt>
                <dd class="text-sm text-gray-900 mt-0.5">{{ optional($claim->created_at)->format('d M Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Last Updated</dt>
                <dd class="text-sm text-gray-900 mt-0.5">{{ optional($claim->updated_at)->format('d M Y H:i') }}</dd>
            </div>
        </div>
    </div>

    <!-- Claim Details -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-clipboard text-gray-600"></i> Claim Information
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Claim Number</dt>
                <dd class="text-sm font-bold text-pink-600 mt-0.5">{{ $claim->claim_number }}</dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Incident Number</dt>
                <dd class="text-sm font-bold text-blue-600 mt-0.5">{{ optional($claim->incident)->incident_number }}</dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Incident Date</dt>
                <dd class="text-sm text-gray-900 mt-0.5">{{ optional($claim->incident_date)->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Submitted By</dt>
                <dd class="text-sm text-gray-900 mt-0.5">
                    @if($claim->submittedBy)
                        {{ $claim->submittedBy->first_name }} {{ $claim->submittedBy->last_name }}
                    @else
                        <span class="text-gray-400 text-xs">System</span>
                    @endif
                </dd>
            </div>
        </div>
    </div>

    <!-- Incident Information -->
    @if($claim->incident)
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4 border-l-4 border-blue-600">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-triangle-exclamation text-blue-600"></i> Related Incident
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Worker</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">
                        {{ $claim->incident->worker_first_name }} {{ $claim->incident->worker_last_name }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Employee ID</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">{{ $claim->incident->worker_employee_id }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Facility</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">{{ optional($claim->incident->facility)->name }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Injury Type</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">{{ ucfirst($claim->incident->injury_type) }}</dd>
                </div>
            </div>

            <div class="mt-3">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                <dd class="text-sm text-gray-900 mt-0.5 whitespace-pre-wrap">{{ $claim->incident->description }}</dd>
            </div>

            <a href="{{ route('hr.incidents.show', $claim->incident) }}" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs font-medium mt-3 transition">
                View Full Incident Details <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    @endif

    <!-- Medical Assessment -->
    @if($claim->incident && $claim->incident->medicalAssessment)
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4 border-l-4 border-green-600">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-stethoscope text-green-600"></i> Medical Assessment
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Assessed By</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">
                        {{ optional($claim->incident->medicalAssessment->assessedBy)->first_name }}
                        {{ optional($claim->incident->medicalAssessment->assessedBy)->last_name }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Assessment Date</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">
                        {{ optional($claim->incident->medicalAssessment->assessment_date)->format('d M Y') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Disability Status</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">
                        {{ ucfirst($claim->incident->medicalAssessment->disability_status) }}
                    </dd>
                </div>
            </div>
        </div>
    @endif

    <!-- Investigation Report -->
    @if($claim->incident && $claim->incident->investigation)
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4 border-l-4 border-amber-600">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-magnifying-glass text-amber-600"></i> Investigation Report
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Investigated By</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">
                        {{ optional($claim->incident->investigation->investigatedBy)->first_name }}
                        {{ optional($claim->incident->investigation->investigatedBy)->last_name }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Investigation Date</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">
                        {{ optional($claim->incident->investigation->investigation_date)->format('d M Y') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Findings</dt>
                    <dd class="text-sm text-gray-900 mt-0.5">
                        {{ Str::limit($claim->incident->investigation->findings, 50) }}
                    </dd>
                </div>
            </div>
        </div>
    @endif

    <!-- Claim Details Summary -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-file-alt text-gray-600"></i> Claim Details
        </h3>

        <div class="space-y-2 text-sm">
            @if($claim->compensation_type)
                <div class="flex justify-between py-1 border-b border-gray-100">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Compensation Type</dt>
                    <dd class="text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $claim->compensation_type)) }}</dd>
                </div>
            @endif

            @if($claim->compensation_amount)
                <div class="flex justify-between py-1 border-b border-gray-100">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Compensation Amount</dt>
                    <dd class="text-sm text-gray-900 font-bold">ZWL {{ number_format($claim->compensation_amount, 2) }}</dd>
                </div>
            @endif

            @if($claim->nssa_notes)
                <div class="py-1.5 border-b border-gray-100">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">NSSA Notes</dt>
                    <dd class="text-sm text-gray-900 mt-0.5 whitespace-pre-wrap">{{ $claim->nssa_notes }}</dd>
                </div>
            @endif

            @if($claim->wcif_form_deadline)
                <div class="flex justify-between py-1 border-b border-gray-100">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">WCIF Form Deadline</dt>
                    <dd class="text-sm text-gray-900">{{ optional($claim->wcif_form_deadline)->format('d M Y') }}</dd>
                </div>
            @endif

            @if($claim->wcif_form_uploaded_at)
                <div class="py-1.5 bg-green-50 p-3 rounded border border-green-200 mt-2">
                    <dt class="text-[10px] font-medium text-green-700 uppercase tracking-wider">✓ WCIF Form Submitted</dt>
                    <dd class="text-sm text-green-700 mt-0.5">{{ optional($claim->wcif_form_uploaded_at)->format('d M Y H:i') }}</dd>
                </div>
            @endif
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4">
        <a href="{{ route('claims.index') }}" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Claims
        </a>
    </div>
</div>

</body>
</html>