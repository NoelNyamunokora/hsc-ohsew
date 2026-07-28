<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Injury Leave Records</title>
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
                    <i class="fa-solid fa-calendar-xmark text-amber-600 text-sm"></i>
                    INJURY LEAVE RECORDS
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Manage compensatory leave for injured workers</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                </a>
                <a href="<?php echo e(route('hr.leaves.create')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-plus text-[10px]"></i> Create Leave Record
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

    <!-- Leave Records Table -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leaves->isEmpty()): ?>
            <div class="p-6 text-center">
                <i class="fa-solid fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                <p class="text-gray-500 font-medium text-sm">No leave records found</p>
                <a href="<?php echo e(route('hr.leaves.create')); ?>" class="inline-block mt-2 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
                    Create the first leave record <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Employee</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Start Date</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">End Date</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Duration</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Related Incident</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-3 py-2 text-center text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                                <td class="px-3 py-2">
                                    <span class="text-sm font-medium text-gray-900">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leave->user): ?>
                                            <?php echo e($leave->user->first_name); ?> <?php echo e($leave->user->last_name); ?>

                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">N/A</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-sm text-gray-600">
                                    <?php echo e(optional($leave->start_date)->format('d M Y')); ?>

                                </td>
                                <td class="px-3 py-2 text-sm text-gray-600">
                                    <?php echo e(optional($leave->end_date)->format('d M Y') ?? '—'); ?>

                                </td>
                                <td class="px-3 py-2 text-sm text-gray-600">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leave->start_date && $leave->end_date): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 rounded text-[10px] font-semibold text-gray-700">
                                            <i class="fa-solid fa-calendar-day text-[8px]"></i>
                                            <?php echo e($leave->end_date->diffInDays($leave->start_date) + 1); ?> days
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs">—</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-3 py-2 text-sm">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($leave->incident): ?>
                                        <a href="<?php echo e(route('hr.incidents.show', $leave->incident)); ?>" class="text-blue-600 hover:text-blue-800 font-medium text-xs">
                                            <?php echo e($leave->incident->incident_number); ?>

                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs">—</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-3 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($leave->status):
                                        case ('active'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-800 text-[10px] font-semibold rounded-full">
                                                <i class="fa-solid fa-circle text-[6px] text-green-600"></i> Active
                                            </span>
                                            <?php break; ?>
                                        <?php case ('completed'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-semibold rounded-full">
                                                <i class="fa-solid fa-check text-[8px]"></i> Completed
                                            </span>
                                            <?php break; ?>
                                        <?php case ('extended'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-semibold rounded-full">
                                                <i class="fa-solid fa-arrow-right text-[8px]"></i> Extended
                                            </span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-semibold rounded-full">
                                                <?php echo e(ucfirst($leave->status)); ?>

                                            </span>
                                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="<?php echo e(route('hr.leaves.show', $leave)); ?>" class="inline-flex items-center gap-0.5 text-blue-600 hover:text-blue-800 text-[10px] font-medium transition">
                                            <i class="fa-solid fa-eye text-[9px]"></i> View
                                        </a>
                                        <a href="<?php echo e(route('hr.leaves.edit', $leave)); ?>" class="inline-flex items-center gap-0.5 text-amber-600 hover:text-amber-800 text-[10px] font-medium transition">
                                            <i class="fa-solid fa-pen text-[9px]"></i> Edit
                                        </a>
                                        <form method="POST" action="<?php echo e(route('hr.leaves.destroy', $leave)); ?>" class="inline" onsubmit="return confirm('Are you sure you want to delete this leave record?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="inline-flex items-center gap-0.5 text-red-600 hover:text-red-800 text-[10px] font-medium transition">
                                                <i class="fa-solid fa-trash text-[9px]"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-3 py-2.5 bg-gray-50 border-t border-gray-200">
                <?php echo e($leaves->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/hr/leaves/index.blade.php ENDPATH**/ ?>