<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>PMD Case Review — <?php echo e($incident->incident_number); ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Smooth transitions */
        * { transition: all 0.3s ease; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .bg-gradient-to-r {
            background-image: linear-gradient(to right, #faf5ff, #ffffff);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased p-6">

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-purple-600 text-sm"></i>
                    PMD CASE REVIEW — <?php echo e($incident->incident_number); ?>

                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Provincial Medical Director case review</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Home
                </a>
                <a href="<?php echo e(route('provincial.incidents.index')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Incidents
                </a>
            </div>
        </div>
    </div>

    <!-- Workflow Status Overview -->
    <div class="mb-4">
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
            <div class="flex flex-wrap items-center gap-4">
                <span class="text-[11px] font-semibold text-gray-700 uppercase tracking-wider">Workflow Status</span>
                <div class="flex flex-wrap gap-2">
                    <?php
                        $statuses = [
                            ['label' => 'Reported', 'icon' => 'fa-check-circle', 'color' => 'green'],
                            ['label' => 'Verified', 'icon' => 'fa-check-circle', 'color' => 'green'],
                            ['label' => 'HR Processed', 'icon' => 'fa-check-circle', 'color' => 'green'],
                            ['label' => 'DMO Reviewed', 'icon' => 'fa-check-circle', 'color' => 'green'],
                            ['label' => 'PMD Review', 'icon' => 'fa-arrow-right', 'color' => 'purple', 'current' => true],
                        ];
                    ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full
                            <?php if($status['color'] === 'green'): ?> bg-green-100 text-green-700
                            <?php elseif($status['color'] === 'purple'): ?> bg-purple-100 text-purple-700 ring-2 ring-purple-300
                            <?php else: ?> bg-gray-100 text-gray-600 <?php endif; ?>">
                            <i class="fa-solid <?php echo e($status['icon']); ?> text-[10px]"></i>
                            <?php echo e($status['label']); ?>

                        </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Incident Summary -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
        <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-white rounded-t-lg">
            <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-clipboard-list text-purple-600"></i> Incident Summary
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
                <i class="fa-solid fa-circle-info text-gray-600"></i> Incident Details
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

    <!-- DMO Review Information -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                <i class="fa-solid fa-stethoscope text-blue-600"></i> DMO Review Notes
            </h3>
        </div>
        <div class="p-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->dmo_review_notes): ?>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                    <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">DMO Assessment</p>
                    <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->dmo_review_notes); ?></p>
                    <p class="text-[10px] text-gray-500 mt-2">
                        Reviewed by <?php echo e(optional($incident->assignedDmo)->first_name); ?> <?php echo e(optional($incident->assignedDmo)->last_name); ?>

                        on <?php echo e(optional($incident->clinical_assessment_completed_at)->format('d M Y H:i')); ?>

                    </p>
                </div>
            <?php else: ?>
                <p class="text-sm text-gray-600">No DMO review notes available.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- STEP 1: Acknowledge Receipt -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_null($incident->pmd_acknowledged_at)): ?>
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
            <div class="p-4 bg-gradient-to-r from-blue-50 to-white rounded-t-lg border-b border-gray-200">
                <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-inbox text-blue-600"></i> Step 1: Acknowledge Receipt from DMO
                </h3>
                <p class="text-xs text-gray-600 mt-1">Acknowledge that you have received this case escalation from the DMO for Medical Board assessment.</p>
            </div>
            <div class="p-4">
                <form method="POST" action="<?php echo e(route('provincial.incidents.acknowledge', $incident)); ?>" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">Acknowledgment Notes (Optional)</label>
                        <textarea name="pmd_acknowledgment_notes" rows="2" class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Any initial notes about this case..."></textarea>
                    </div>

                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow-sm transition">
                        <i class="fa-solid fa-check text-[10px]"></i> Acknowledge Receipt
                    </button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Receipt Acknowledged -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                    <i class="fa-solid fa-check-circle text-green-600"></i> Receipt Acknowledged
                </h3>
            </div>
            <div class="p-4">
                <p class="text-sm text-gray-600">
                    Acknowledged on <?php echo e(optional($incident->pmd_acknowledged_at)->format('d M Y H:i')); ?>

                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->pmd_acknowledgment_notes): ?>
                    <div class="mt-3 bg-gray-50 p-2.5 rounded-lg border border-gray-200">
                        <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Notes</p>
                        <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->pmd_acknowledgment_notes); ?></p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- STEP 2: Confirm Referral & Initiate Medical Board -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(is_null($incident->pmd_review_completed_at)): ?>
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
                <div class="p-4 bg-gradient-to-r from-green-50 to-white rounded-t-lg border-b border-gray-200">
                    <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-building-columns text-green-600"></i> Step 2: Confirm Referral & Initiate Medical Board
                    </h3>
                    <p class="text-xs text-gray-600 mt-1">
                        Confirm the referral from DMO and formally initiate a Medical Board assessment for permanent disability evaluation.
                        <strong>You must name the Medical Board members by name.</strong>
                    </p>
                </div>
                <div class="p-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                        <p class="text-xs text-blue-700 font-semibold">Medical Board Role:</p>
                        <ul class="text-xs text-blue-700 mt-1.5 space-y-0.5 ml-4 list-disc">
                            <li>Conduct formal permanent disability assessment</li>
                            <li>Evaluate worker's fitness for duty</li>
                            <li>Produce official written report with findings</li>
                            <li>Make recommendations for retirement/redeployment if needed</li>
                        </ul>
                    </div>

                    <form method="POST" action="<?php echo e(route('provincial.incidents.complete-review', $incident)); ?>" class="space-y-3">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">PMD Review Notes *</label>
                            <textarea name="pmd_review_notes" rows="3" required class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Document your confirmation..."></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['pmd_review_notes'];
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

                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">Medical Board Members (Named) *</label>
                            <textarea name="board_members" rows="3" required class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="List board members by full names and titles..."></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['board_members'];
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

                        <div>
                            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">Medical Board Assessment Date *</label>
                            <input type="date" name="board_scheduled_date" required class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['board_scheduled_date'];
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

                        <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                            <p class="text-sm text-green-700 font-semibold">
                                → Case will be formally escalated to Medical Board with named members for permanent disability assessment.
                            </p>
                        </div>

                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded-lg shadow-sm transition">
                            <i class="fa-solid fa-check-double text-[10px]"></i> Confirm & Initiate Medical Board Assessment
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Review Completed -->
            <div class="bg-white rounded-lg shadow-md border border-gray-200 mb-4">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-[11px] font-bold text-gray-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-check-double text-green-600"></i> Medical Board Assessment Initiated
                    </h3>
                </div>
                <div class="p-4">
                    <p class="text-sm text-gray-600 mb-3">
                        Review completed on <?php echo e(optional($incident->pmd_review_completed_at)->format('d M Y H:i')); ?>

                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->medicalBoardAssessment): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Board Members</p>
                                <p class="text-sm text-gray-900 mt-0.5 whitespace-pre-line"><?php echo e($incident->medicalBoardAssessment->board_members); ?></p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Assessment Date</p>
                                <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->medicalBoardAssessment->board_date->format('d M Y')); ?></p>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->pmd_review_notes): ?>
                        <div class="mt-3 bg-gray-50 p-3 rounded-lg border border-gray-200">
                            <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Review Notes</p>
                            <p class="text-sm text-gray-900 mt-0.5"><?php echo e($incident->pmd_review_notes); ?></p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-700 font-semibold">→ Case forwarded to Medical Board for permanent disability assessment</p>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Footer -->
    <div class="mt-6 pt-4 pb-2 text-center border-t border-gray-200">
        <p class="text-[12px] text-gray-400 font-medium">© <?php echo e(date('Y')); ?> Health Service Commission of Zimbabwe. All rights reserved.</p>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/pmd-review.blade.php ENDPATH**/ ?>