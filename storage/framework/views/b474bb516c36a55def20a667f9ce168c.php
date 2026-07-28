<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Management</title>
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
                        <i class="fa-solid fa-shield text-emerald-600 text-sm"></i>
                        ROLE MANAGEMENT
                    </h1>
                    <p class="text-[11px] text-gray-500 mt-0.5">Manage system roles and permissions</p>
                </div>
                <div class="flex items-center gap-2">
                    <!-- Back to Home Button -->
                    <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                        <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                    </a>
                    <a href="<?php echo e(route('admin.roles.create')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded-lg shadow transition">
                        <i class="fa-solid fa-plus text-[10px]"></i> Create Role
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-wider">Total Roles</p>
                        <p class="text-xl font-bold text-gray-900 mt-0.5"><?php echo e($roles->count()); ?></p>
                    </div>
                    <div class="text-emerald-600 text-xl">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-wider">Total Permissions</p>
                        <p class="text-xl font-bold text-blue-600 mt-0.5"><?php echo e($totalPermissions); ?></p>
                    </div>
                    <div class="text-blue-500 text-xl">
                        <i class="fa-solid fa-key"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-[10px] font-medium uppercase tracking-wider">System Roles</p>
                        <p class="text-xl font-bold text-purple-600 mt-0.5"><?php echo e(count(['National Administrator', 'Provincial Administrator', 'District Administrator', 'Supervisor', 'Medical Practitioner', 'Provincial Medical Director', 'HR Officer', 'Director of HR'])); ?></p>
                    </div>
                    <div class="text-purple-500 text-xl">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200">
            <!-- Filter Section -->
            <div class="border-b border-gray-200 p-3">
                <div class="flex gap-3">
                    <form method="GET" class="flex-1">
                        <div class="relative">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Search roles..." 
                                value="<?php echo e(request('search')); ?>"
                                class="w-full px-3 py-1.5 pl-8 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                            >
                            <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-gray-400 text-xs"></i>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Roles Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Role Name</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Description</th>
                            <th class="px-3 py-2 text-left text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Permissions</th>
                            <th class="px-3 py-2 text-center text-[10px] font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-emerald-50 transition-colors duration-150">
                                <td class="px-3 py-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-bold text-xs">
                                            <?php echo e(strtoupper(substr($role->name, 0, 1))); ?>

                                        </div>
                                        <p class="font-semibold text-gray-900 text-sm"><?php echo e($role->name); ?></p>
                                    </div>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="text-sm text-gray-600"><?php echo e($role->description ?? '—'); ?></span>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-100 text-blue-700">
                                        <i class="fa-solid fa-check text-[8px]"></i>
                                        <?php echo e($role->permissions_count ?? $role->permissions()->count()); ?> Permissions
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="<?php echo e(route('admin.roles.edit', $role)); ?>" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                                            <i class="fa-solid fa-edit text-[9px]"></i> Edit
                                        </a>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!in_array($role->name, ['National Administrator', 'Provincial Administrator', 'District Administrator', 'Supervisor', 'Medical Practitioner', 'Provincial Medical Director', 'HR Officer', 'Director of HR', 'Investigator', 'NSSA Claims Officer', 'HSC Desk Officer', 'Occupational Health Officer'])): ?>
                                            <form action="<?php echo e(route('admin.roles.delete', $role)); ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this role?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors">
                                                    <i class="fa-solid fa-trash text-[9px]"></i> Delete
                                                </button>
                                            </form>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center">
                                    <i class="fa-solid fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                                    <p class="text-gray-500 font-medium text-sm">No roles found</p>
                                    <p class="text-gray-400 text-xs mt-1">Create your first role to get started</p>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2.5 rounded-lg shadow-lg flex items-center gap-2 text-sm">
                <i class="fa-solid fa-check-circle"></i>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
            <div class="fixed bottom-4 right-4 bg-red-500 text-white px-4 py-2.5 rounded-lg shadow-lg flex items-center gap-2 text-sm">
                <i class="fa-solid fa-exclamation-circle"></i>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/admin/roles-permissions/roles/index.blade.php ENDPATH**/ ?>