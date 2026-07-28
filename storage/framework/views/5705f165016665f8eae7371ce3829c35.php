<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .bg-navy { background-color: #1a2a4a; }
        .bg-brand { background-color: #0d9488; }
        .bg-brand-dark { background-color: #0f766e; }
        .bg-brand-light { background-color: #14b8a6; }
        .text-navy { color: #1a2a4a; }
        .border-border { border-color: #e5e7eb; }
        .bg-border { background-color: #e5e7eb; }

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

<div class="max-w-6xl mx-auto space-y-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2">
        <div>
            <h1 class="text-sm font-bold text-navy tracking-wide">USER PROFILE</h1>
            <p class="text-[11px] text-slate-400 mt-0.5">MANAGE USER ACCOUNT & PERMISSIONS</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('admin.users.index')); ?>" class="flex items-center gap-2 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-sm">
                <i class="fa-solid fa-arrow-left text-slate-400 text-xs"></i>Back to Users
            </a>
        </div>
    </div>

    <div class="h-px w-full bg-border"></div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg flex items-center gap-2 text-sm">
            <i class="fa-solid fa-circle-check text-emerald-500"></i>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- User Info Card -->
    <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
        <!-- Header Section -->
        <div class="p-4 border-b border-border bg-slate-50 flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-brand to-brand-light flex items-center justify-center text-white font-bold text-xl ring-2 ring-slate-100">
                <?php echo e(strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1))); ?>

            </div>
            <div>
                <h2 class="text-lg font-bold text-navy"><?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></h2>
                <p class="text-sm text-slate-500"><?php echo e($user->email); ?></p>
                <p class="text-xs text-slate-400"><?php echo e($user->organization ?? 'No organization'); ?></p>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium mt-1 
                    <?php if($user->status == 'active'): ?> bg-emerald-100 text-emerald-700
                    <?php elseif($user->status == 'suspended'): ?> bg-amber-100 text-amber-700
                    <?php elseif($user->status == 'pending'): ?> bg-yellow-100 text-yellow-700
                    <?php else: ?> bg-rose-100 text-rose-700 <?php endif; ?>">
                    <?php echo e(ucfirst($user->status ?? 'inactive')); ?>

                </span>
            </div>
        </div>

        <!-- Main Content -->
        <div class="p-4 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- LEFT: Edit Basic Info -->
            <div>
                <h3 class="text-[13px] font-semibold text-navy mb-3">Edit Profile Information</h3>
                <form action="<?php echo e(route('admin.users.update', $user)); ?>" method="POST" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">First Name</label>
                            <input type="text" name="first_name" value="<?php echo e(old('first_name', $user->first_name)); ?>" class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">Last Name</label>
                            <input type="text" name="last_name" value="<?php echo e(old('last_name', $user->last_name)); ?>" class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Organization</label>
                        <input type="text" name="organization" value="<?php echo e(old('organization', $user->organization)); ?>" class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent">
                    </div>
                    <button type="submit" class="px-3.5 py-1.5 bg-brand text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">
                        <i class="fa-solid fa-save mr-1.5 text-xs"></i>Update Profile
                    </button>
                </form>

                <!-- Additional Info (Read-only) -->
                <div class="mt-4 pt-4 border-t border-border">
                    <h4 class="text-[12px] font-semibold text-navy mb-2">Additional Information</h4>
                    <dl class="grid grid-cols-1 gap-1.5 text-sm">
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <dt class="text-slate-500 text-xs">Phone</dt>
                            <dd class="font-medium text-navy text-sm"><?php echo e($user->phone ?? 'N/A'); ?></dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <dt class="text-slate-500 text-xs">Facility</dt>
                            <dd class="font-medium text-navy text-sm"><?php echo e($user->facility?->name ?? 'N/A'); ?></dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <dt class="text-slate-500 text-xs">Department</dt>
                            <dd class="font-medium text-navy text-sm"><?php echo e($user->department?->name ?? 'N/A'); ?></dd>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-50">
                            <dt class="text-slate-500 text-xs">Designation</dt>
                            <dd class="font-medium text-navy text-sm"><?php echo e($user->designation?->name ?? 'N/A'); ?></dd>
                        </div>
                        <div class="flex justify-between py-1">
                            <dt class="text-slate-500 text-xs">Professional ID</dt>
                            <dd class="font-medium text-navy text-sm"><?php echo e($user->professional_id ?? 'N/A'); ?></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- RIGHT: Status & Roles -->
            <div>
                <!-- Status Management -->
                <div class="mb-5">
                    <h3 class="text-[13px] font-semibold text-navy mb-3">Account Status</h3>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->status == 'pending'): ?>
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-3">
                            <p class="text-sm text-amber-700 mb-2">This account is pending approval.</p>
                            <div class="flex gap-2">
                                <form action="<?php echo e(route('admin.users.approve', $user)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="active">
                                    <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition-colors">
                                        <i class="fa-solid fa-check mr-1.5 text-xs"></i>Approve
                                    </button>
                                </form>
                                <form action="<?php echo e(route('admin.users.reject', $user)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-3.5 py-1.5 bg-rose-600 text-white text-sm font-medium rounded-lg hover:bg-rose-700 transition-colors">
                                        <i class="fa-solid fa-xmark mr-1.5 text-xs"></i>Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form action="<?php echo e(route('admin.users.toggle-status', $user)); ?>" method="POST" class="flex flex-wrap gap-1.5">
                        <?php echo csrf_field(); ?>
                        <button type="submit" name="status" value="active" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-emerald-200 text-emerald-700 hover:bg-emerald-50 transition-colors <?php if($user->status == 'active'): ?> bg-emerald-50 border-emerald-400 <?php endif; ?>">
                            <i class="fa-solid fa-circle-check mr-1 text-[10px]"></i> Active
                        </button>
                        <button type="submit" name="status" value="suspended" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-amber-200 text-amber-700 hover:bg-amber-50 transition-colors <?php if($user->status == 'suspended'): ?> bg-amber-50 border-amber-400 <?php endif; ?>">
                            <i class="fa-solid fa-pause mr-1 text-[10px]"></i> Suspended
                        </button>
                        <button type="submit" name="status" value="inactive" class="px-3 py-1.5 text-xs font-medium rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 transition-colors <?php if($user->status == 'inactive'): ?> bg-rose-50 border-rose-400 <?php endif; ?>">
                            <i class="fa-solid fa-ban mr-1 text-[10px]"></i> Inactive
                        </button>
                    </form>
                </div>

                <!-- Role Assignment -->
                <div>
                    <h3 class="text-[13px] font-semibold text-navy mb-3">Assign Roles</h3>
                    <form action="<?php echo e(route('admin.users.assign-role', $user)); ?>" method="POST" class="space-y-2">
                        <?php echo csrf_field(); ?>
                        <div class="space-y-1 max-h-40 overflow-y-auto pr-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <label class="flex items-center gap-2 text-sm text-slate-700 hover:bg-slate-50 p-1.5 rounded-lg transition-colors cursor-pointer">
                                    <input type="checkbox" name="roles[]" value="<?php echo e($role->name); ?>" 
                                        <?php if($user->hasRole($role->name)): ?> checked <?php endif; ?>
                                        class="rounded border-slate-300 text-brand focus:ring-brand">
                                    <span class="text-xs"><?php echo e($role->name); ?></span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->hasRole($role->name)): ?>
                                        <span class="text-[10px] font-semibold text-emerald-600 ml-auto">✓ Assigned</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <button type="submit" class="px-3.5 py-1.5 bg-brand text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors mt-1">
                            <i class="fa-solid fa-save mr-1.5 text-xs"></i>Save Roles
                        </button>
                    </form>
                    <p class="text-[10px] text-slate-400 mt-1.5">Checking a role will assign it; unchecking will remove it.</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/admin/users/show.blade.php ENDPATH**/ ?>