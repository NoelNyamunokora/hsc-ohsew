<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Processing</title>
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
                    <i class="fa-solid fa-file-contract text-blue-600 text-sm"></i>
                    HR PROCESSING — <?php echo e($incident->incident_number); ?>

                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Review and process incident case</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Status Messages -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-3 rounded-lg mb-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-check-circle text-green-500 text-sm"></i>
                <p class="text-sm text-green-700"><?php echo e(session('success')); ?></p>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-3 rounded-lg mb-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-red-500 text-sm"></i>
                <p class="text-sm text-red-700"><?php echo e(session('error')); ?></p>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Incident Summary -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-blue-600 mb-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-clipboard text-blue-600"></i> Incident Summary
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Incident Number</dt>
                <dd class="text-sm font-bold text-gray-900 mt-0.5"><?php echo e($incident->incident_number); ?></dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Worker</dt>
                <dd class="text-sm font-bold text-gray-900 mt-0.5"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></dd>
                <dd class="text-[10px] text-gray-600"><?php echo e($incident->worker_employee_id); ?></dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Facility</dt>
                <dd class="text-sm font-bold text-gray-900 mt-0.5"><?php echo e(optional($incident->facility)->name); ?></dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Status</dt>
                <dd class="text-sm font-bold text-blue-700 mt-0.5">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 bg-blue-100 text-blue-800 rounded-full text-[10px] font-semibold">
                        <i class="fa-solid fa-circle text-[6px] text-blue-600"></i>
                        <?php echo e(str_replace('_', ' ', ucfirst($incident->status))); ?>

                    </span>
                </dd>
            </div>
        </div>
    </div>

    <!-- Incident Details -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-circle-info text-gray-600"></i> Incident Details
        </h3>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Incident Date & Time</dt>
                <dd class="text-sm text-gray-900 mt-0.5">
                    <?php echo e(optional($incident->incident_date)->format('d M Y')); ?> at <?php echo e(optional($incident->incident_time)->format('H:i')); ?>

                </dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Injury Type</dt>
                <dd class="text-sm text-gray-900 mt-0.5"><?php echo e(ucfirst($incident->injury_type)); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Body Part Affected</dt>
                <dd class="text-sm text-gray-900 mt-0.5"><?php echo e(ucfirst($incident->body_part_affected)); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Location</dt>
                <dd class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->location_within_facility); ?></dd>
            </div>
            <div class="md:col-span-2 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                <dd class="text-sm text-gray-900 mt-0.5 whitespace-pre-wrap"><?php echo e($incident->description); ?></dd>
            </div>
        </dl>
    </div>

    <!-- Supervisor Verification -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-green-600 mb-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-check-circle text-green-600"></i> Supervisor Verification
        </h3>

        <dl class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-2 text-sm">
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Verified By</dt>
                <dd class="text-sm text-gray-900 mt-0.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verifiedBy): ?>
                        <?php echo e($incident->verifiedBy->first_name); ?> <?php echo e($incident->verifiedBy->last_name); ?>

                    <?php else: ?>
                        <span class="text-gray-400">N/A</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Verified At</dt>
                <dd class="text-sm text-gray-900 mt-0.5"><?php echo e(optional($incident->verified_at)->format('d M Y H:i')); ?></dd>
            </div>
            <div>
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Medical Referral</dt>
                <dd class="text-sm text-gray-900 mt-0.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_referral_date): ?>
                        <span class="text-green-600">Yes</span>
                    <?php else: ?>
                        <span class="text-gray-400">No</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </dd>
            </div>
        </dl>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verification_notes): ?>
            <div class="mt-3 p-2.5 bg-gray-50 rounded border border-gray-200">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Verification Notes</dt>
                <dd class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->verification_notes); ?></dd>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Medical Report -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-amber-600 mb-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
            <i class="fa-solid fa-file-medical text-amber-600"></i> Medical Report
        </h3>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_report_uploaded && $incident->medical_report_files): ?>
            <div class="bg-green-50 border border-green-200 rounded p-3 mb-3">
                <p class="text-sm text-green-700 font-semibold">✓ Medical report uploaded</p>
                <p class="text-[10px] text-gray-600 mt-0.5"><?php echo e(optional($incident->medical_report_uploaded_at)->format('d M Y H:i')); ?></p>
            </div>

            <div class="space-y-1.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incident->medical_report_files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="flex items-center justify-between bg-gray-50 p-2.5 rounded border border-gray-200">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-file-pdf text-red-500 text-sm"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-900"><?php echo e($file['original_name']); ?></p>
                                <p class="text-[10px] text-gray-500"><?php echo e(round($file['size'] / 1024, 2)); ?> KB</p>
                            </div>
                        </div>
                        <a href="<?php echo e(Storage::url($file['path'])); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                            <i class="fa-solid fa-eye mr-1"></i> View
                        </a>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="bg-amber-50 border border-amber-200 rounded p-3">
                <p class="text-sm text-amber-700">⚠️ No medical report uploaded yet</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Acknowledge Receipt Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$incident->hr_acknowledged_receipt): ?>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-blue-600 mb-4">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-inbox text-blue-600"></i> Acknowledge Receipt of Incident
            </h3>

            <p class="text-xs text-gray-700 mb-4">
                Verify that all required documents are present before acknowledging receipt.
            </p>

            <!-- Required Documents Checklist -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <h4 class="text-[11px] font-semibold text-gray-900 mb-3 flex items-center gap-1.5">
                    <i class="fa-solid fa-list-check text-blue-600"></i> Required Documents Checklist
                </h4>

                <div class="space-y-2.5">
                    <!-- Medical Report -->
                    <label class="flex items-start gap-3 cursor-pointer hover:bg-white p-2 rounded transition">
                        <input type="checkbox" name="doc_medical_report" id="doc_medical_report" class="mt-0.5"
                            <?php echo e($incident->medical_report_uploaded ? 'checked disabled' : ''); ?>>
                        <div class="flex-1">
                            <p class="text-xs font-medium text-gray-900">Medical Report</p>
                            <p class="text-[10px] text-gray-600">From referred medical practitioner or clinic</p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_report_uploaded): ?>
                                <p class="text-[10px] text-green-600 mt-1 flex items-center gap-1">
                                    <i class="fa-solid fa-check text-[8px]"></i> Uploaded on <?php echo e(optional($incident->medical_report_uploaded_at)->format('d M Y')); ?>

                                </p>
                            <?php else: ?>
                                <p class="text-[10px] text-red-600 mt-1 flex items-center gap-1">
                                    <i class="fa-solid fa-times text-[8px]"></i> Not uploaded yet
                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </label>

                    <!-- Worker Banking Details -->
                    <label class="flex items-start gap-3 cursor-pointer hover:bg-white p-2 rounded transition">
                        <input type="checkbox" name="doc_banking_details" id="doc_banking_details" class="mt-0.5">
                        <div class="flex-1">
                            <p class="text-xs font-medium text-gray-900">Worker Banking Details</p>
                            <p class="text-[10px] text-gray-600">Bank account for compensation payments</p>
                        </div>
                    </label>

                    <!-- National ID / Employee ID -->
                    <label class="flex items-start gap-3 cursor-pointer hover:bg-white p-2 rounded transition">
                        <input type="checkbox" name="doc_id" id="doc_id" class="mt-0.5">
                        <div class="flex-1">
                            <p class="text-xs font-medium text-gray-900">National ID or Employee ID</p>
                            <p class="text-[10px] text-gray-600">Official identification document</p>
                        </div>
                    </label>

                    <!-- Incident Report Form -->
                    <label class="flex items-start gap-3 cursor-pointer hover:bg-white p-2 rounded transition">
                        <input type="checkbox" name="doc_incident_report" id="doc_incident_report" class="mt-0.5" checked disabled>
                        <div class="flex-1">
                            <p class="text-xs font-medium text-gray-900">Incident Report Form</p>
                            <p class="text-[10px] text-gray-600">Initial report from supervisor</p>
                            <p class="text-[10px] text-green-600 mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-check text-[8px]"></i> Completed
                            </p>
                        </div>
                    </label>

                    <!-- Verification Notes -->
                    <label class="flex items-start gap-3 cursor-pointer hover:bg-white p-2 rounded transition">
                        <input type="checkbox" name="doc_verification" id="doc_verification" class="mt-0.5" 
                            <?php echo e($incident->verified_at ? 'checked disabled' : ''); ?>>
                        <div class="flex-1">
                            <p class="text-xs font-medium text-gray-900">Supervisor Verification</p>
                            <p class="text-[10px] text-gray-600">Incident verified by supervisor</p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verified_at): ?>
                                <p class="text-[10px] text-green-600 mt-1 flex items-center gap-1">
                                    <i class="fa-solid fa-check text-[8px]"></i> Verified by <?php echo e(optional($incident->verifiedBy)->first_name); ?> <?php echo e(optional($incident->verifiedBy)->last_name); ?>

                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </label>
                </div>

                <!-- Checklist Summary -->
                <div class="mt-4 pt-3 border-t border-blue-200">
                    <p class="text-[10px] font-semibold text-gray-700 mb-2">Documents Status:</p>
                    <div class="flex items-center gap-2">
                        <div class="h-2 bg-gray-200 rounded-full flex-1" id="progress_bar">
                            <div class="h-2 bg-blue-600 rounded-full transition-all" id="progress_fill" style="width: 40%"></div>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-700" id="progress_text">2/5</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="<?php echo e(route('hr.incidents.acknowledge', $incident)); ?>" class="space-y-3">
                <?php echo csrf_field(); ?>

                <!-- Missing Documents Alert -->
                <div id="missing_docs_alert" class="bg-amber-50 border border-amber-200 rounded-lg p-3 hidden">
                    <p class="text-[11px] font-semibold text-amber-800 flex items-center gap-1.5 mb-1">
                        <i class="fa-solid fa-exclamation-triangle text-[10px]"></i> Missing Documents
                    </p>
                    <p class="text-[10px] text-amber-700" id="missing_docs_list"></p>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-comment text-gray-600 mr-1"></i> Acknowledgment Notes
                    </label>
                    <textarea name="hr_acknowledgment_notes" rows="2"
                        class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        placeholder="Add any notes about receiving this case..."></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['hr_acknowledgment_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-200">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition shadow-sm">
                        <i class="fa-solid fa-check text-[10px]"></i> Acknowledge Receipt
                    </button>
                    <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                        <i class="fa-solid fa-xmark text-[10px]"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    <?php else: ?>
        <!-- Already Acknowledged -->
        <div class="bg-green-50 border-l-4 border-green-600 rounded-lg shadow-md border border-green-200 p-4 mb-4">
            <h3 class="text-[11px] font-semibold text-gray-900 mb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-check-circle text-green-600"></i> Receipt Acknowledged
            </h3>
            <p class="text-xs text-gray-700">
                Acknowledged at <?php echo e(optional($incident->hr_acknowledged_at)->format('d M Y H:i')); ?>

            </p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->hr_acknowledgment_notes): ?>
                <div class="mt-2 p-2.5 bg-white rounded border border-gray-200">
                    <p class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Notes</p>
                    <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->hr_acknowledgment_notes); ?></p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Initiate Leave & Compensation Section -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->status !== 'hr_documents_complete' && !$incident->claim): ?>
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-purple-600 mb-4">
                <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                    <i class="fa-solid fa-file-lines text-purple-600"></i> Initiate Leave & Compensation Claim
                </h3>

                <p class="text-xs text-gray-700 mb-4">
                    Create compensatory leave record and compensation claim for this incident. This links both records to the incident for complete tracking.
                </p>

                <form method="POST" action="<?php echo e(route('hr.incidents.initiate-leave-and-claim', $incident)); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <!-- Worker Selection with Autocomplete -->
                    <div class="border-b border-gray-200 pb-4">
                        <h4 class="text-[10px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <i class="fa-solid fa-user text-purple-500"></i> Worker Details
                        </h4>

                        <div class="relative mb-3">
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                <i class="fa-solid fa-user text-gray-600 mr-1"></i> Worker (From Incident)
                            </label>
                            <input type="hidden" name="worker_user_id" id="worker_user_id">
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm font-semibold text-gray-900"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></p>
                                <p class="text-xs text-gray-600 mt-1">ID: <?php echo e($incident->worker_employee_id ?? 'N/A'); ?></p>
                                <p id="worker_lookup_status" class="text-xs text-amber-600 mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-spinner fa-spin text-[10px]"></i> Looking up user account...
                                </p>
                                <p id="worker_found" class="hidden text-xs text-green-600 mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-check-circle text-[10px]"></i> <strong id="found_worker_name"></strong> account found
                                </p>
                                <p id="worker_not_found" class="hidden text-xs text-blue-600 mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-info-circle text-[10px]"></i> No account in system (will be added later)
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                    <i class="fa-solid fa-calendar text-gray-600 mr-1"></i> Leave Start Date *
                                </label>
                                <input type="date" name="leave_start_date" required
                                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="<?php echo e(old('leave_start_date')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['leave_start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                    <i class="fa-solid fa-calendar-check text-gray-600 mr-1"></i> Leave End Date (Optional)
                                </label>
                                <input type="date" name="leave_end_date"
                                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    value="<?php echo e(old('leave_end_date')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['leave_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                <i class="fa-solid fa-comment text-gray-600 mr-1"></i> Leave History Notes *
                            </label>
                            <textarea name="leave_history_notes" rows="2" required
                                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                placeholder="Document the worker's leave history and circumstances..."><?php echo e(old('leave_history_notes')); ?></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['leave_history_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- Compensation Section -->
                    <div class="border-b border-gray-200 pb-4">
                        <h4 class="text-[10px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <i class="fa-solid fa-coins text-purple-500"></i> Compensation Claim Details
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                    <i class="fa-solid fa-list text-gray-600 mr-1"></i> Compensation Type *
                                </label>
                                <select name="compensation_type" required
                                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent bg-white">
                                    <option value="">Select type...</option>
                                    <option value="temporary_disability" <?php echo e(old('compensation_type') === 'temporary_disability' ? 'selected' : ''); ?>>Temporary Disability</option>
                                    <option value="permanent_disability" <?php echo e(old('compensation_type') === 'permanent_disability' ? 'selected' : ''); ?>>Permanent Disability</option>
                                    <option value="medical_expenses" <?php echo e(old('compensation_type') === 'medical_expenses' ? 'selected' : ''); ?>>Medical Expenses</option>
                                    <option value="income_replacement" <?php echo e(old('compensation_type') === 'income_replacement' ? 'selected' : ''); ?>>Income Replacement</option>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['compensation_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                    <i class="fa-solid fa-money-bill text-gray-600 mr-1"></i> Compensation Amount (Optional)
                                </label>
                                <input type="number" name="compensation_amount" step="0.01" min="0"
                                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    placeholder="0.00"
                                    value="<?php echo e(old('compensation_amount')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['compensation_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                                <i class="fa-solid fa-comment text-gray-600 mr-1"></i> Claim Notes *
                            </label>
                            <textarea name="claim_notes" rows="2" required
                                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                placeholder="Document compensation details and justification..."><?php echo e(old('claim_notes')); ?></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['claim_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <!-- HR Processing Notes -->
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                            <i class="fa-solid fa-memo text-gray-600 mr-1"></i> HR Processing Notes (Optional)
                        </label>
                        <textarea name="hr_processing_notes" rows="2"
                            class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            placeholder="Add any HR processing notes..."><?php echo e(old('hr_processing_notes')); ?></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['hr_processing_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Buttons -->
                    <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-purple-600 text-white text-xs font-medium rounded-lg hover:bg-purple-700 transition shadow-sm">
                            <i class="fa-solid fa-save text-[10px]"></i> Create Leave & Claim
                        </button>
                        <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                            <i class="fa-solid fa-xmark text-[10px]"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php elseif($incident->claim): ?>
            <!-- Already Has Claim -->
            <div class="bg-blue-50 border-l-4 border-blue-600 rounded-lg shadow-md border border-blue-200 p-4 mb-4">
                <h3 class="text-[11px] font-semibold text-gray-900 mb-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-check-circle text-blue-600"></i> Leave & Claim Already Initiated
                </h3>
                <p class="text-xs text-gray-700">
                    Claim #<strong><?php echo e($incident->claim->claim_number); ?></strong> created on <?php echo e(optional($incident->claim->submission_date)->format('d M Y H:i')); ?>

                </p>
                <p class="text-xs text-gray-600 mt-1">
                    Type: <strong><?php echo e(ucwords(str_replace('_', ' ', $incident->claim->compensation_type))); ?></strong>
                </p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Forward to DMO Section -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->status === 'hr_documents_complete' && !$incident->assigned_dmo_id): ?>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-orange-600 mb-4">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up-from-bracket text-orange-600"></i> Forward to District Medical Officer
            </h3>

            <p class="text-xs text-gray-700 mb-4">
                All documents and worker assistance records are complete. You can now forward this case to the District Medical Officer (DMO) for medical review and final assessment.
            </p>

            <form method="POST" action="<?php echo e(route('hr.incidents.forward-to-dmo', $incident)); ?>" class="space-y-3">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-memo text-gray-600 mr-1"></i> Forwarding Notes to DMO (Optional)
                    </label>
                    <textarea name="forwarding_notes" rows="2"
                        class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        placeholder="Add any notes or special instructions for DMO review..."><?php echo e(old('forwarding_notes')); ?></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['forwarding_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-600 text-xs mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded p-3">
                    <p class="text-[10px] text-blue-700">
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        <strong>Next Step:</strong> DMO will review medical findings, worker compensation eligibility, and determine next steps for recovery and claim processing.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 pt-2 border-t border-gray-200">
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-orange-600 text-white text-xs font-medium rounded-lg hover:bg-orange-700 transition shadow-sm">
                        <i class="fa-solid fa-arrow-right text-[10px]"></i> Forward to DMO
                    </button>
                    <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                        <i class="fa-solid fa-xmark text-[10px]"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    <?php elseif($incident->assigned_dmo_id): ?>
        <!-- Already Forwarded to DMO -->
        <div class="bg-orange-50 border-l-4 border-orange-600 rounded-lg shadow-md border border-orange-200 p-4 mb-4">
            <h3 class="text-[11px] font-semibold text-gray-900 mb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-check-circle text-orange-600"></i> Case Forwarded to DMO
            </h3>
            <p class="text-xs text-gray-700">
                Assigned to <strong><?php echo e(optional($incident->assignedDmo)->first_name); ?> <?php echo e(optional($incident->assignedDmo)->last_name); ?></strong> on <?php echo e(optional($incident->dmo_received_at)->format('d M Y H:i')); ?>

            </p>
            <p class="text-xs text-gray-600 mt-1">
                Status: <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-orange-100 text-orange-800 rounded text-[10px] font-semibold">
                    <i class="fa-solid fa-hourglass-half text-[8px]"></i>
                    Pending DMO Review
                </span>
            </p>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Previous Leave History -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previousLeaves->isNotEmpty()): ?>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-clock-rotate-left text-gray-600"></i> Leave History
            </h3>

            <div class="space-y-1.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $previousLeaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="border border-gray-200 rounded p-2.5 bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-semibold text-gray-900"><?php echo e($leave->incident->incident_number); ?></p>
                                <p class="text-[10px] text-gray-600 mt-0.5">
                                    <?php echo e(optional($leave->start_date)->format('d M Y')); ?> to <?php echo e(optional($leave->end_date)->format('d M Y')); ?>

                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-100 text-blue-800 rounded text-[10px] font-semibold">
                                <i class="fa-solid fa-calendar-day text-[8px]"></i>
                                <?php echo e($leave->duration_days); ?> days
                            </span>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Back Button -->
    <div class="flex flex-wrap gap-2">
        <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
        </a>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
// Worker Autocomplete functionality
const workerSearch = document.getElementById('worker_search');
const workerIdInput = document.getElementById('worker_user_id');
const workerDropdown = document.getElementById('worker_dropdown');

// Employee data from blade template
const employees = <?php echo json_encode($employees->map(fn($e) => [
    'id' => $e->id,
    'name' => $e->first_name . ' ' . $e->last_name,
    'email' => $e->email,
    'text' => $e->first_name . ' ' . $e->last_name . ' (' . $e->email . ')'
])); ?>;

// Filter and display suggestions
workerSearch.addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    
    if (query.length < 1) {
        workerDropdown.classList.add('hidden');
        return;
    }
    
    // Filter employees based on query
    const filtered = employees.filter(emp => 
        emp.name.toLowerCase().includes(query) || 
        emp.email.toLowerCase().includes(query)
    );
    
    if (filtered.length === 0) {
        workerDropdown.innerHTML = '<div class="px-3 py-2 text-sm text-gray-500">No employees found</div>';
        workerDropdown.classList.remove('hidden');
        return;
    }
    
    // Build dropdown items
    workerDropdown.innerHTML = filtered.map(emp => `
        <div class="px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0 text-sm"
             onclick="selectWorker(${emp.id}, '${emp.text.replace(/'/g, "\\'")}')"
        >
            <div class="font-medium text-gray-900">${emp.name}</div>
            <div class="text-xs text-gray-500">${emp.email}</div>
        </div>
    `).join('');
    
    workerDropdown.classList.remove('hidden');
});

// Select worker from dropdown
function selectWorker(id, text) {
    workerIdInput.value = id;
    workerSearch.value = text;
    workerDropdown.classList.add('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('#worker_search') && !event.target.closest('#worker_dropdown')) {
        workerDropdown.classList.add('hidden');
    }
});

// Show dropdown on focus if input has content
workerSearch.addEventListener('focus', function() {
    if (this.value.length > 0) {
        workerDropdown.classList.remove('hidden');
    }
});
</script>

</body>
</html>

<script>
// Auto-lookup worker from incident details and document checklist
document.addEventListener('DOMContentLoaded', function() {
    // Worker lookup
    const workerIdInput = document.getElementById('worker_user_id');
    if (workerIdInput) {
        const incidentWorkerName = '<?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?>';
        
        // Employee data from blade template
        const employees = <?php echo json_encode($employees->map(fn($e) => [
            'id' => $e->id,
            'name' => $e->first_name . ' ' . $e->last_name,
            'email' => $e->email
        ])); ?>;
        
        // Try to find matching user by name (case-insensitive)
        const foundUser = employees.find(emp => 
            emp.name.toLowerCase() === incidentWorkerName.toLowerCase()
        );
        
        if (foundUser) {
            // Set the hidden field automatically
            workerIdInput.value = foundUser.id;
            
            // Show success message
            if (document.getElementById('worker_lookup_status')) {
                document.getElementById('worker_lookup_status').classList.add('hidden');
                document.getElementById('worker_found').classList.remove('hidden');
                document.getElementById('found_worker_name').textContent = foundUser.name;
            }
        } else {
            // Could not find - show info message (not an error)
            if (document.getElementById('worker_lookup_status')) {
                document.getElementById('worker_lookup_status').classList.add('hidden');
                document.getElementById('worker_not_found').classList.remove('hidden');
            }
        }
    }

    // Document checklist functionality
    const checkboxes = document.querySelectorAll('#doc_medical_report, #doc_banking_details, #doc_id, #doc_incident_report, #doc_verification');
    
    if (checkboxes.length > 0) {
        // Update progress on checkbox change
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateDocumentProgress);
        });
        
        // Initialize progress
        updateDocumentProgress();
    }
});

function updateDocumentProgress() {
    const checkboxes = document.querySelectorAll('#doc_medical_report, #doc_banking_details, #doc_id, #doc_incident_report, #doc_verification');
    const checkedBoxes = document.querySelectorAll('#doc_medical_report:checked, #doc_banking_details:checked, #doc_id:checked, #doc_incident_report:checked, #doc_verification:checked');
    const total = checkboxes.length;
    const checked = checkedBoxes.length;
    
    // Update progress bar
    const progressPercent = (checked / total) * 100;
    if (document.getElementById('progress_fill')) {
        document.getElementById('progress_fill').style.width = progressPercent + '%';
        document.getElementById('progress_text').textContent = `${checked}/${total}`;
    }
    
    // Check for missing documents
    const missingDocs = [];
    const docLabels = {
        'doc_medical_report': 'Medical Report',
        'doc_banking_details': 'Worker Banking Details',
        'doc_id': 'National ID or Employee ID',
        'doc_incident_report': 'Incident Report Form',
        'doc_verification': 'Supervisor Verification'
    };
    
    checkboxes.forEach(checkbox => {
        if (!checkbox.checked && !checkbox.disabled) {
            missingDocs.push(docLabels[checkbox.id]);
        }
    });
    
    // Show/hide missing documents alert
    const alertDiv = document.getElementById('missing_docs_alert');
    const listDiv = document.getElementById('missing_docs_list');
    
    if (alertDiv && listDiv) {
        if (missingDocs.length > 0) {
            alertDiv.classList.remove('hidden');
            listDiv.innerHTML = `Missing: ${missingDocs.join(', ')}`;
        } else {
            alertDiv.classList.add('hidden');
        }
    }
    
    // Update button state based on checklist
    const submitBtn = document.querySelector('button[type="submit"]');
    if (submitBtn && checked < total) {
        submitBtn.classList.add('opacity-60', 'cursor-not-allowed');
        submitBtn.disabled = true;
        submitBtn.title = `Complete all required documents (${total - checked} remaining)`;
    } else if (submitBtn) {
        submitBtn.classList.remove('opacity-60', 'cursor-not-allowed');
        submitBtn.disabled = false;
        submitBtn.title = '';
    }
}
</script>
<?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/hr-process.blade.php ENDPATH**/ ?>