<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permission Management</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .bg-gradient-to-br {
            background-image: linear-gradient(to bottom right, #f1f5f9, #e2e8f0);
        }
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
<body>

<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-key text-emerald-600 text-sm"></i>
                        PERMISSION MANAGEMENT
                    </h1>
                    <p class="text-[11px] text-gray-500 mt-0.5">Manage system permissions and access controls</p>
                </div>
                <div class="flex items-center gap-2">
                    <!-- Back to Home Button -->
                    <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                        <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                    </a>
                    <a href="<?php echo e(route('admin.permissions.create')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-lg shadow transition">
                        <i class="fa-solid fa-plus text-[10px]"></i> Add Permission
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-wider">Total Permissions</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5"><?php echo e($permissions->total()); ?></p>
                    </div>
                    <div class="text-emerald-600 text-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-wider">Categories</p>
                        <p class="text-xl font-bold text-blue-600 mt-0.5"><?php echo e($categories->count()); ?></p>
                    </div>
                    <div class="text-blue-500 text-xl">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-wider">Currently Filtering</p>
                        <p class="text-xl font-bold text-purple-600 mt-0.5"><?php echo e(request('category') ? '1' : 'All'); ?></p>
                    </div>
                    <div class="text-purple-500 text-xl">
                        <i class="fa-solid fa-filter"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200">
            <!-- Filter Section -->
            <div class="border-b border-gray-200 p-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="mb-3 bg-green-50 border border-green-200 rounded-lg p-2.5 flex items-center gap-2 text-sm">
                        <i class="fa-solid fa-check-circle text-green-600 text-xs"></i>
                        <span class="text-green-700 text-xs"><?php echo e(session('success')); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                    <div class="mb-3 bg-red-50 border border-red-200 rounded-lg p-2.5 flex items-center gap-2 text-sm">
                        <i class="fa-solid fa-exclamation-circle text-red-600 text-xs"></i>
                        <span class="text-red-700 text-xs"><?php echo e(session('error')); ?></span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Search -->
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-900 uppercase tracking-wider mb-1">Search</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Search permissions..." 
                                value="<?php echo e(request('search')); ?>"
                                class="w-full px-3 py-1.5 pl-8 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                            >
                            <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-gray-400 text-xs"></i>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-900 uppercase tracking-wider mb-1">Category</label>
                        <select name="category" class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent bg-white">
                            <option value="">All Categories</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($cat); ?>" <?php echo e(request('category') === $cat ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst(str_replace('_', ' ', $cat))); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-end gap-1.5">
                        <button type="submit" class="flex-1 px-3 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                            <i class="fa-solid fa-filter mr-1 text-[10px]"></i>Filter
                        </button>
                        <a href="<?php echo e(route('admin.permissions.index')); ?>" class="flex-1 px-3 py-1.5 bg-gray-200 text-gray-900 text-xs font-medium rounded-lg hover:bg-gray-300 transition-colors text-center">
                            <i class="fa-solid fa-times mr-1 text-[10px]"></i>Clear
                        </a>
                    </div>
                </form>
            </div>

            <!-- Permissions Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Permission Name</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Description</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Assigned to Roles</th>
                            <th class="px-3 py-2 text-center text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-emerald-50 transition-colors duration-150">
                                <td class="px-3 py-2">
                                    <p class="font-semibold text-gray-900 text-sm"><?php echo e($permission->name); ?></p>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="text-sm text-gray-600"><?php echo e($permission->description ?? '—'); ?></span>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-100 text-blue-700">
                                        <i class="fa-solid fa-shield text-[9px]"></i>
                                        <?php echo e($permission->roles_count ?? 0); ?> Roles
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="<?php echo e(route('admin.permissions.edit', $permission)); ?>" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                                            <i class="fa-solid fa-edit text-[9px]"></i> Edit
                                        </a>
                                        <form action="<?php echo e(route('admin.permissions.delete', $permission)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure? This cannot be undone.')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors <?php echo e($permission->roles_count > 0 ? 'opacity-50 cursor-not-allowed' : ''); ?>" <?php echo e($permission->roles_count > 0 ? 'disabled' : ''); ?>>
                                                <i class="fa-solid fa-trash text-[9px]"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center">
                                    <i class="fa-solid fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                                    <p class="text-gray-500 font-medium text-sm">No permissions found</p>
                                    <p class="text-gray-400 text-xs mt-1">Adjust your filters or create a new permission</p>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-200 px-3 py-2.5 bg-gray-50 text-sm">
                <?php echo e($permissions->links()); ?>

            </div>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/admin/roles-permissions/permissions/index.blade.php ENDPATH**/ ?>