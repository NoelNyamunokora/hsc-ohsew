<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMO Case Review</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { transition: all 0.3s ease; }
        ::-webkit-scrollbar { height: 8px; width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-gray-50 p-6">

<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-blue-600 text-sm"></i>
                    DMO CASE REVIEW — <?php echo e($incident->incident_number); ?>

                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Review and process medical case</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                <a href="<?php echo e(route('district.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Incident Summary -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
        <div class="p-4 bg-gradient-to-r from-blue-50 to-white border-b border-gray-100">
            <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-circle-info text-blue-600"></i> Incident Summary
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Incident Number</p>
                    <p class="text-sm font-bold text-gray-900"><?php echo e($incident->incident_number); ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Worker</p>
                    <p class="text-sm font-bold text-gray-900"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Facility</p>
                    <p class="text-sm font-bold text-gray-900"><?php echo e(optional($incident->facility)->name); ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Incident Date</p>
                    <p class="text-sm font-bold text-gray-900"><?php echo e($incident->incident_date->format('d M Y')); ?></p>
                </div>
            </div>
        </div>

        <div class="p-4 pt-0">
            <h4 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                <i class="fa-solid fa-list-ul text-gray-600"></i> Incident Details
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Injury Type</p>
                    <p class="text-sm text-gray-900"><?php echo e(ucfirst($incident->injury_type)); ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Body Part Affected</p>
                    <p class="text-sm text-gray-900"><?php echo e(ucfirst($incident->body_part_affected)); ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Location</p>
                    <p class="text-sm text-gray-900"><?php echo e($incident->location_within_facility); ?></p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">First Aid Administered</p>
                    <p class="text-sm text-gray-900"><?php echo e($incident->first_aid_administered ? 'Yes' : 'No'); ?></p>
                </div>
            </div>
            <div class="mt-3">
                <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Description</p>
                <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->description); ?></p>
            </div>
        </div>
    </div>

    <!-- Medical Report Section -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
        <div class="p-4 border-b border-gray-100">
            <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-file-medical text-blue-600"></i> Medical Report
            </h3>
        </div>
        <div class="p-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medical_report_uploaded && $incident->medical_report_files): ?>
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3">
                    <p class="text-sm text-green-700 font-semibold">✓ Medical report on file</p>
                    <p class="text-[10px] text-gray-600 mt-0.5">Uploaded <?php echo e(optional($incident->medical_report_uploaded_at)->format('d M Y H:i')); ?></p>
                </div>

                <div class="space-y-1.5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incident->medical_report_files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-center justify-between bg-gray-50 p-2.5 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-file-pdf text-red-500 text-lg"></i>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900"><?php echo e($file['original_name']); ?></p>
                                    <p class="text-[10px] text-gray-500"><?php echo e(number_format($file['size'] / 1024, 2)); ?> KB</p>
                                </div>
                            </div>
                            <a href="<?php echo e(Storage::url($file['path'])); ?>" target="_blank" class="text-green-600 hover:text-green-800 font-semibold text-xs">
                                View <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                            </a>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                    <p class="text-sm text-red-700">⚠️ No medical report uploaded</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- HR Processing Information -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
        <div class="p-4 border-b border-gray-100">
            <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-file-contract text-gray-600"></i> HR Processing
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">HR Officer</p>
                    <p class="text-sm text-gray-900">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->assignedHrOfficer): ?>
                            <?php echo e($incident->assignedHrOfficer->first_name); ?> <?php echo e($incident->assignedHrOfficer->last_name); ?>

                        <?php else: ?>
                            <span class="text-gray-400 text-xs">N/A</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">HR Processed At</p>
                    <p class="text-sm text-gray-900"><?php echo e(optional($incident->hr_processed_at)->format('d M Y H:i') ?? 'Pending'); ?></p>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->leave_history_notes): ?>
                <div class="mt-3">
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Leave History Notes</p>
                    <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->leave_history_notes); ?></p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- STEP 1: Acknowledge Receipt -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$incident->dmo_acknowledged_receipt): ?>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
            <div class="p-4 bg-gradient-to-r from-blue-50 to-white">
                <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-inbox text-blue-600"></i> Step 1: Acknowledge Receipt
                </h3>
                <p class="text-xs text-gray-600 mt-1">Acknowledge that you have received the case from HR for medical review.</p>
            </div>
            <div class="p-4">
                <form method="POST" action="<?php echo e(route('district.incidents.acknowledge', $incident)); ?>" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">Acknowledgment Notes (Optional)</label>
                        <textarea name="dmo_acknowledgment_notes" rows="2" class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Any initial notes about receiving this case..."></textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow-sm transition">
                        <i class="fa-solid fa-check text-[10px]"></i> Acknowledge Receipt
                    </button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Receipt Acknowledged -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
            <div class="p-4 border-b border-gray-100">
                <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-check-circle text-green-600"></i> Receipt Acknowledged
                </h3>
            </div>
            <div class="p-4">
                <p class="text-sm text-gray-600">
                    Acknowledged at <?php echo e(optional($incident->dmo_acknowledged_at)->format('d M Y H:i')); ?>

                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->dmo_acknowledgment_notes): ?>
                    <div class="mt-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200">
                        <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Notes</p>
                        <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->dmo_acknowledgment_notes); ?></p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- STEP 2: Complete Medical Review -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$incident->dmo_review_completed_at): ?>
            <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
                <div class="p-4 bg-gradient-to-r from-green-50 to-white">
                    <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-magnifying-glass text-green-600"></i> Step 2: Complete Medical Review
                    </h3>
                    <p class="text-xs text-gray-600 mt-1">
                        Review the existing medical report and entire case record to validate completeness and consistency.
                        <strong>Note: You are NOT performing a new clinical examination.</strong>
                    </p>
                </div>
                <div class="p-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-blue-700 font-semibold">Your Review Should Assess:</p>
                        <ul class="text-xs text-blue-700 mt-1.5 space-y-0.5 ml-4 list-disc">
                            <li>Medical report is complete and legible</li>
                            <li>Medical findings are consistent with incident description</li>
                            <li>All required documentation is present</li>
                            <li>Clinical information supports fitness determination</li>
                            <li>Any inconsistencies or gaps in the record</li>
                        </ul>
                    </div>

                    <form method="POST" action="<?php echo e(route('district.incidents.complete-review', $incident)); ?>" class="space-y-3">
                        <?php echo csrf_field(); ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-3">
                                <p class="text-xs text-red-700 font-semibold">❌ Validation Errors:</p>
                                <ul class="text-xs text-red-600 mt-1.5 space-y-0.5 ml-4 list-disc">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">Review Notes *</label>
                            <textarea name="dmo_review_notes" rows="4" required class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Document your findings:
- Assessment of medical report completeness
- Consistency of findings with incident
- Any gaps or concerns identified
- Recommendations or observations"><?php echo e(old('dmo_review_notes')); ?></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['dmo_review_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                            <p class="text-xs text-blue-700">
                                <strong>Note:</strong> Upon completion, this case will automatically escalate to the PMD in your province for the next stage of the statutory process. You will remain in the loop regarding case progress.
                            </p>
                        </div>

                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg shadow-sm transition">
                            <i class="fa-solid fa-check-double text-[10px]"></i> Complete Review & Escalate to PMD
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Review Completed -->
            <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden mb-4">
                <div class="p-4 border-b border-gray-100">
                    <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-check-double text-green-600"></i> Medical Review Completed
                    </h3>
                </div>
                <div class="p-4">
                    <p class="text-sm text-gray-600">
                        Review completed at <?php echo e(optional($incident->dmo_review_completed_at)->format('d M Y H:i')); ?>

                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->dmo_review_notes): ?>
                        <div class="mt-3 bg-gray-50 p-3 rounded-lg border border-gray-200">
                            <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Review Notes</p>
                            <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->dmo_review_notes); ?></p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-700 font-semibold">→ Case forwarded to Provincial Medical Director (PMD)</p>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Back Button (bottom) -->
    <div class="mt-4">
        <a href="<?php echo e(route('district.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-600 hover:bg-gray-700 text-white text-xs font-medium rounded-lg shadow-sm transition">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
        </a>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/dmo-review.blade.php ENDPATH**/ ?>