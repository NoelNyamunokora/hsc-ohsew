<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compensation Claims Management</title>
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
        /* Tab styles */
        .tab-button.active {
            border-bottom-color: #2563eb;
            color: #2563eb;
        }
        .tab-button {
            border-bottom: 2px solid transparent;
            padding: 0.5rem 1rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #4b5563;
            cursor: pointer;
        }
        .tab-button:hover {
            border-bottom-color: #9ca3af;
            color: #1f2937;
        }
        .tab-content.hidden {
            display: none;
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
                    COMPENSATION CLAIMS MANAGEMENT
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Manage compensation claims for work-related incidents</p>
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

    <!-- Tabs for Pending Incidents and Claims -->
    <div class="flex gap-2 mb-4 border-b border-gray-200">
        <button class="tab-button active" data-tab="incidents">
            <i class="fa-solid fa-triangle-exclamation mr-1.5"></i>Incidents Ready for Claims
            <span class="ml-1.5 px-2 py-0.5 bg-amber-100 text-amber-800 rounded-full text-[10px] font-bold"><?php echo e(count($pendingIncidents)); ?></span>
        </button>
        <button class="tab-button" data-tab="claims">
            <i class="fa-solid fa-folder-open mr-1.5"></i>All Claims
            <span class="ml-1.5 px-2 py-0.5 bg-pink-100 text-pink-800 rounded-full text-[10px] font-bold"><?php echo e(count($claims)); ?></span>
        </button>
    </div>

    <!-- Tab 1: Incidents Ready for Claims -->
    <div id="incidents-tab" class="tab-content">
        <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingIncidents->isEmpty()): ?>
                <div class="p-6 text-center">
                    <i class="fa-solid fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                    <p class="text-gray-500 font-medium text-sm">No incidents ready for claim compilation</p>
                    <p class="text-gray-400 text-xs mt-1">Incidents must complete investigation before claims can be compiled</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Case #</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Worker</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Facility</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Incident Date</th>
                                <th class="px-3 py-2 text-center text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingIncidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                                    <td class="px-3 py-2 font-bold text-blue-600 text-sm"><?php echo e($incident->incident_number); ?></td>
                                    <td class="px-3 py-2 text-sm text-gray-900">
                                        <?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?>

                                    </td>
                                    <td class="px-3 py-2 text-sm text-gray-600"><?php echo e(optional($incident->facility)->name); ?></td>
                                    <td class="px-3 py-2 text-sm text-gray-600"><?php echo e(optional($incident->incident_date)->format('d M Y')); ?></td>
                                    <td class="px-3 py-2 text-center">
                                        <a href="<?php echo e(route('claims.compile', $incident)); ?>" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
                                            Compile Claim <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Tab 2: All Claims -->
    <div id="claims-tab" class="tab-content hidden">
        <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($claims->isEmpty()): ?>
                <div class="p-6 text-center">
                    <i class="fa-solid fa-files text-gray-300 text-3xl mb-2 block"></i>
                    <p class="text-gray-500 font-medium text-sm">No claims found</p>
                    <p class="text-gray-400 text-xs mt-1">Claims will appear here once they are compiled from incidents</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Claim #</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Incident #</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Worker</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Incident Date</th>
                                <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-3 py-2 text-center text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $claims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $claim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                                    <td class="px-3 py-2 font-bold text-pink-600 text-sm"><?php echo e($claim->claim_number); ?></td>
                                    <td class="px-3 py-2 font-medium text-blue-600 text-sm"><?php echo e(optional($claim->incident)->incident_number); ?></td>
                                    <td class="px-3 py-2 text-sm text-gray-900">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($claim->incident): ?>
                                            <?php echo e($claim->incident->worker_first_name); ?> <?php echo e($claim->incident->worker_last_name); ?>

                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs">N/A</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="px-3 py-2 text-sm text-gray-600"><?php echo e(optional($claim->incident_date)->format('d M Y')); ?></td>
                                    <td class="px-3 py-2">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($claim->status):
                                            case ('draft'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-800 text-[10px] font-semibold rounded-full">Draft</span>
                                                <?php break; ?>
                                            <?php case ('submitted'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-semibold rounded-full">Submitted</span>
                                                <?php break; ?>
                                            <?php case ('approved'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-800 text-[10px] font-semibold rounded-full">Approved</span>
                                                <?php break; ?>
                                            <?php case ('rejected'): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-100 text-red-800 text-[10px] font-semibold rounded-full">Rejected</span>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-semibold rounded-full"><?php echo e(ucfirst($claim->status)); ?></span>
                                        <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <a href="<?php echo e(route('claims.show', $claim)); ?>" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
                                            View <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Back Button (bottom) -->
    <div class="mt-4">
        <a href="<?php echo e(route('hr.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 text-xs font-medium transition">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
        </a>
    </div>
</div>

<script>
    // Tab switching
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Show the selected tab content
            document.getElementById(tabName + '-tab').classList.remove('hidden');
            
            // Update tab button styles
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
    
    // Set first tab as active by default (already has 'active' class)
    // Ensure the active tab content is shown (in case the first tab is not visible due to hidden class)
    document.addEventListener('DOMContentLoaded', function() {
        // If incidents tab is hidden, show it
        const incidentsTab = document.getElementById('incidents-tab');
        if (incidentsTab.classList.contains('hidden')) {
            incidentsTab.classList.remove('hidden');
        }
        // Ensure claims tab is hidden
        document.getElementById('claims-tab').classList.add('hidden');
    });
</script>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/claims/index.blade.php ENDPATH**/ ?>