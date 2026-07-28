<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Cases Assigned to You</title>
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
                    <i class="fa-solid fa-list text-blue-600 text-sm"></i>
                    ALL CASES ASSIGNED TO YOU
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">View, search, and filter all cases in your workload</p>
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

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <!-- Live Search -->
            <div>
                <label class="block text-[10px] font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-search text-gray-600 mr-1"></i> Search Cases
                </label>
                <form method="GET" id="search-form" class="flex gap-1.5">
                    <input type="text" name="search" placeholder="Case #, worker name, employee ID..." 
                        class="flex-1 px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        value="<?php echo e(request('search')); ?>">
                    <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition shadow-sm">
                        <i class="fa-solid fa-search text-[10px]"></i>
                    </button>
                </form>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[10px] font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-filter text-gray-600 mr-1"></i> Filter by Status
                </label>
                <form method="GET" id="status-form">
                    <input type="hidden" name="search" value="<?php echo e(request('search')); ?>">
                    <select name="status" onchange="this.form.submit()"
                        class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                        <option value="">All Statuses</option>
                        <option value="pending_dmo_review" <?php echo e(request('status') === 'pending_dmo_review' ? 'selected' : ''); ?>>Pending Review</option>
                        <option value="dmo_assessed" <?php echo e(request('status') === 'dmo_assessed' ? 'selected' : ''); ?>>Assessed</option>
                        <option value="awaiting_medical_board" <?php echo e(request('status') === 'awaiting_medical_board' ? 'selected' : ''); ?>>With PMD</option>
                    </select>
                </form>
            </div>

            <!-- Clear Filters -->
            <div>
                <label class="block text-[10px] font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    <i class="fa-solid fa-rotate text-gray-600 mr-1"></i> Actions
                </label>
                <a href="<?php echo e(route('district.incidents.index')); ?>" class="w-full block px-3 py-1.5 bg-gray-400 text-white text-xs font-medium rounded-lg hover:bg-gray-500 transition text-center shadow-sm">
                    Clear All Filters
                </a>
            </div>
        </div>
    </div>

    <!-- Cases Table -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incidents->isEmpty()): ?>
            <div class="p-6 text-center">
                <i class="fa-solid fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                <p class="text-gray-500 font-medium text-sm">No cases found</p>
                <p class="text-gray-400 text-xs mt-1">Try adjusting your search or filter criteria</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Case #</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Worker</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Employee ID</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Facility</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Department</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Verified By</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-3 py-2 text-center text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                                <td class="px-3 py-2 font-bold text-blue-600 text-sm"><?php echo e($incident->incident_number); ?></td>
                                <td class="px-3 py-2 text-sm text-gray-900">
                                    <?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?>

                                </td>
                                <td class="px-3 py-2 text-sm text-gray-600"><?php echo e($incident->worker_employee_id); ?></td>
                                <td class="px-3 py-2 text-sm text-gray-600"><?php echo e(optional($incident->facility)->name); ?></td>
                                <td class="px-3 py-2 text-sm text-gray-600"><?php echo e(optional($incident->department)->name); ?></td>
                                <td class="px-3 py-2 text-sm text-gray-600">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verifiedBy): ?>
                                        <?php echo e($incident->verifiedBy->first_name); ?> <?php echo e($incident->verifiedBy->last_name); ?>

                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs">N/A</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-3 py-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($incident->status):
                                        case ('pending_dmo_review'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-semibold rounded-full">
                                                <i class="fa-solid fa-clock text-[8px]"></i> Pending Review
                                            </span>
                                            <?php break; ?>
                                        <?php case ('dmo_assessed'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-semibold rounded-full">
                                                <i class="fa-solid fa-check text-[8px]"></i> Assessed
                                            </span>
                                            <?php break; ?>
                                        <?php case ('awaiting_medical_board'): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-purple-100 text-purple-800 text-[10px] font-semibold rounded-full">
                                                <i class="fa-solid fa-user-doctor text-[8px]"></i> With PMD
                                            </span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-semibold rounded-full">
                                                <?php echo e(str_replace('_', ' ', ucfirst($incident->status))); ?>

                                            </span>
                                    <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <a href="<?php echo e(route('district.incidents.show', $incident)); ?>" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
                                        View <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-3 py-2.5 bg-gray-50 border-t border-gray-200">
                <?php echo e($incidents->links()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Back Button (bottom) -->
    <div class="mt-4">
        <a href="<?php echo e(route('district.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
        </a>
    </div>
</div>

<script>
    // Live search as user types
    document.querySelector('input[name="search"]').addEventListener('input', function() {
        clearTimeout(window.searchTimeout);
        window.searchTimeout = setTimeout(() => {
            document.getElementById('search-form').submit();
        }, 500);
    });
</script>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/dmo/incidents-list.blade.php ENDPATH**/ ?>