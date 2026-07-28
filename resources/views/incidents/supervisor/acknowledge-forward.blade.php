<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acknowledge & Forward to HR</title>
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

<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-check-double text-green-600 text-sm"></i>
                    ACKNOWLEDGE & FORWARD TO HR — {{ $incident->incident_number }}
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Acknowledge medical report and forward case to HR</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                <a href="{{ route('supervisor.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Status Alert -->
    <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded-lg mb-4">
        <p class="font-semibold text-green-900 text-sm">✓ Medical Report Received</p>
        <p class="text-xs mt-0.5 text-green-800">
            The medical report has been uploaded. Please acknowledge receipt and the case will be automatically forwarded to HR for processing.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4">

        <!-- Incident Summary -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-blue-600">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3">
                <i class="fa-solid fa-file-lines text-blue-600 mr-1.5"></i> Incident Details
            </h3>

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <div class="border-b border-gray-100 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Incident Number</dt>
                    <dd class="text-sm font-semibold text-gray-900">{{ $incident->incident_number }}</dd>
                </div>
                <div class="border-b border-gray-100 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Employee</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->worker_first_name }} {{ $incident->worker_last_name }}</dd>
                </div>
                <div class="border-b border-gray-100 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Facility</dt>
                    <dd class="text-sm text-gray-900">{{ $incident->facility?->name ?? 'N/A' }}</dd>
                </div>
                <div class="border-b border-gray-100 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Verified Date</dt>
                    <dd class="text-sm text-gray-900">{{ optional($incident->verified_at)->format('d M Y') ?? 'Pending' }}</dd>
                </div>
                <div class="border-b border-gray-100 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Medical Report Received</dt>
                    <dd class="text-sm text-gray-900">{{ optional($incident->medical_report_uploaded_at)->format('d M Y H:i') ?? 'N/A' }}</dd>
                </div>
                <div class="border-b border-gray-100 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Medical Report Files</dt>
                    <dd class="text-sm text-gray-900">
                        @if($incident->medical_report_files && is_array($incident->medical_report_files))
                            {{ count($incident->medical_report_files) }} file(s)
                        @else
                            No files
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Medical Report Files -->
        @if($incident->medical_report_files && is_array($incident->medical_report_files) && count($incident->medical_report_files) > 0)
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
                <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                    <i class="fa-solid fa-file-pdf text-red-500"></i> Uploaded Medical Reports
                </h3>

                <div class="space-y-1.5">
                    @foreach($incident->medical_report_files as $file)
                        <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded border border-gray-200">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-file-pdf text-red-500 text-sm"></i>
                                <div>
                                    <p class="font-medium text-sm">{{ $file['original_name'] }}</p>
                                    <p class="text-[10px] text-gray-500">
                                        {{ round($file['size'] / 1024, 2) }} KB • Uploaded: {{ $file['uploaded_at'] }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ Storage::url($file['path']) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                <i class="fa-solid fa-eye mr-1"></i> View
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Acknowledge Form -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-check-double text-green-600"></i> Acknowledge & Forward to HR
            </h3>

            <form action="{{ route('supervisor.incidents.acknowledge-medical', $incident) }}" method="POST">
                @csrf

                <!-- Information -->
                <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-500 rounded">
                    <p class="text-xs text-gray-700">
                        <strong>Important:</strong> By acknowledging receipt of the medical report, the case will be automatically forwarded to the HR Officer for leave history processing and further administration.
                    </p>
                </div>

                <!-- Acknowledgement Notes -->
                <div class="mb-4">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-clipboard text-gray-600 mr-1"></i> Acknowledgement Notes
                    </label>
                    <textarea name="acknowledgement_notes" rows="2"
                        class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Any additional notes or observations...">{{ old('acknowledgement_notes') }}</textarea>
                    @error('acknowledgement_notes')
                        <p class="mt-1 text-xs text-red-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition shadow-sm">
                        <i class="fa-solid fa-check-double text-[10px]"></i> Acknowledge & Forward to HR
                    </button>
                    <a href="{{ route('supervisor.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>

        <!-- Workflow Note -->
        <div class="p-3 bg-amber-50 border-l-4 border-amber-500 rounded">
            <p class="text-[11px] font-semibold text-amber-900">Workflow Information:</p>
            <p class="text-xs text-gray-700 mt-0.5">Once you acknowledge and forward this case to HR:</p>
            <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs text-gray-700">
                <li>Your verification role is complete</li>
                <li>HR Officer will take over case processing</li>
                <li>You will have read-only access to track progress</li>
                <li>Case may be returned to you if HR needs clarification</li>
            </ul>
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>