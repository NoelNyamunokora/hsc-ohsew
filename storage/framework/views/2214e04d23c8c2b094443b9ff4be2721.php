<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Confirmation</title>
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

<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                    INCIDENT CONFIRMATION
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Your report has been submitted successfully</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
        <!-- Success Message -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('incident_number')): ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 mb-4 flex items-center gap-2 text-sm text-emerald-700">
                <i class="fa-solid fa-check-circle text-emerald-600"></i>
                Incident #<?php echo e(session('incident_number')); ?> submitted successfully!
            </div>
        <?php else: ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 mb-4 flex items-center gap-2 text-sm text-emerald-700">
                <i class="fa-solid fa-check-circle text-emerald-600"></i>
                Your incident report has been submitted successfully!
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Incident Number -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-center mb-4">
            <span class="text-xs font-semibold text-blue-700 uppercase tracking-wider">Incident Number</span>
            <p class="text-xl font-bold text-blue-700"><?php echo e($incident->incident_number); ?></p>
            <p class="text-[10px] text-gray-500 mt-0.5">Please save this number for future reference</p>
        </div>

        <!-- Incident Summary -->
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3">Incident Summary</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Reporter</span>
                <p class="text-gray-900"><?php echo e($incident->reporter_first_name); ?> <?php echo e($incident->reporter_last_name); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Injured Worker</span>
                <p class="text-gray-900"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Facility</span>
                <p class="text-gray-900"><?php echo e($incident->facility->name ?? 'N/A'); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Department</span>
                <p class="text-gray-900"><?php echo e($incident->department->name ?? 'N/A'); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Supervisor</span>
                <p class="text-gray-900"><?php echo e($incident->supervisor_first_name); ?> <?php echo e($incident->supervisor_last_name); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Date / Time</span>
                <p class="text-gray-900"><?php echo e(\Carbon\Carbon::parse($incident->incident_date)->format('M d, Y')); ?> at <?php echo e($incident->incident_time); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Injury Type</span>
                <p class="text-gray-900"><?php echo e($incident->injury_type); ?></p>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Location</span>
                <p class="text-gray-900"><?php echo e($incident->location_within_facility); ?></p>
            </div>
            <div class="md:col-span-2 border-b border-gray-100 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Description</span>
                <p class="text-gray-900 whitespace-pre-wrap"><?php echo e($incident->description); ?></p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->witnesses_present && $incident->witness_details): ?>
            <div class="md:col-span-2 py-1.5">
                <span class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Witnesses</span>
                <p class="text-gray-900"><?php echo e($incident->witness_details); ?></p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-200">
            <a href="<?php echo e(route('incidents.track')); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-lg hover:bg-emerald-700 transition">
                <i class="fa-solid fa-location-dot text-[10px]"></i> Track Your Case
            </a>
            <a href="<?php echo e(url('/')); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-gray-200 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-300 transition">
                <i class="fa-solid fa-house text-[10px]"></i> Return Home
            </a>
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition">
                <i class="fa-solid fa-print text-[10px]"></i> Print
            </button>
        </div>

        <!-- Important Information -->
        <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
            <h4 class="text-[11px] font-semibold text-yellow-800 flex items-center gap-1.5">
                <i class="fa-solid fa-circle-info"></i> Important Information
            </h4>
            <ul class="mt-1.5 space-y-1 text-xs text-yellow-800 list-disc list-inside">
                <li>Save your incident number: <strong><?php echo e($incident->incident_number); ?></strong></li>
                <li>Keep your phone number: <strong><?php echo e($incident->worker_phone); ?></strong></li>
                <li>You can track your case progress using the "Track Your Case" button above</li>
                <li>If your supervisor refers you for a medical assessment, you'll be able to upload your medical report using this system</li>
            </ul>
        </div>

        <p class="mt-4 text-[10px] text-gray-400 text-center">
            A copy of this report has also been sent to your supervisor for review.
        </p>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/confirmation.blade.php ENDPATH**/ ?>