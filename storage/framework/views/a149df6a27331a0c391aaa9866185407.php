<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Injury Leave Record</title>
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

<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-green-600 text-sm"></i>
                    CREATE INJURY LEAVE RECORD
                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Record compensatory leave for an injured worker</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                <a href="<?php echo e(route('hr.leaves.index')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <form method="POST" action="<?php echo e(route('hr.leaves.store')); ?>" class="bg-white rounded-lg shadow-md border border-gray-200 p-4 space-y-4">
        <?php echo csrf_field(); ?>

        <!-- Employee Selection with Autocomplete -->
        <div class="relative">
            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                <i class="fa-solid fa-user text-gray-600 mr-1"></i> Employee *
            </label>
            <input type="hidden" name="user_id" id="user_id" required>
            <input 
                type="text" 
                id="employee_search" 
                placeholder="Start typing employee name or email..." 
                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                autocomplete="off"
            >
            
            <!-- Autocomplete Dropdown -->
            <div id="autocomplete_dropdown" class="hidden absolute top-full left-0 right-0 mt-1 bg-white border border-gray-300 rounded-lg shadow-lg z-10 max-h-48 overflow-y-auto">
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['user_id'];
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

        <!-- Related Incident -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                <i class="fa-solid fa-triangle-exclamation text-gray-600 mr-1"></i> Related Incident (Optional)
            </label>
            <select name="incident_id"
                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white">
                <option value="">No incident</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($incident->id); ?>" <?php echo e(old('incident_id') == $incident->id ? 'selected' : ''); ?>>
                        <?php echo e($incident->incident_number); ?> - <?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['incident_id'];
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

        <!-- Start Date -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                <i class="fa-solid fa-calendar text-gray-600 mr-1"></i> Start Date *
            </label>
            <input type="date" name="start_date" required
                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                value="<?php echo e(old('start_date')); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['start_date'];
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

        <!-- End Date -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                <i class="fa-solid fa-calendar-check text-gray-600 mr-1"></i> End Date (Optional)
            </label>
            <input type="date" name="end_date"
                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                value="<?php echo e(old('end_date')); ?>">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['end_date'];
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

        <!-- Status -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                <i class="fa-solid fa-info-circle text-gray-600 mr-1"></i> Status *
            </label>
            <select name="status" required
                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white">
                <option value="">Select status...</option>
                <option value="active" <?php echo e(old('status') === 'active' ? 'selected' : ''); ?>>Active</option>
                <option value="completed" <?php echo e(old('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                <option value="extended" <?php echo e(old('status') === 'extended' ? 'selected' : ''); ?>>Extended</option>
            </select>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status'];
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

        <!-- Notes -->
        <div>
            <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                <i class="fa-solid fa-comment text-gray-600 mr-1"></i> Notes (Optional)
            </label>
            <textarea name="notes" rows="2"
                class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Add any relevant notes..."><?php echo e(old('notes')); ?></textarea>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['notes'];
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
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition shadow-sm">
                <i class="fa-solid fa-save text-[10px]"></i> Create Leave Record
            </button>
            <a href="<?php echo e(route('hr.leaves.index')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                <i class="fa-solid fa-xmark text-[10px]"></i> Cancel
            </a>
        </div>
    </form>
</div>

<script>
// Autocomplete functionality
const employeeSearch = document.getElementById('employee_search');
const userIdInput = document.getElementById('user_id');
const autocompleteDropdown = document.getElementById('autocomplete_dropdown');

// Employee data from blade template
const employees = <?php echo json_encode($employees->map(fn($e) => [
    'id' => $e->id,
    'name' => $e->first_name . ' ' . $e->last_name,
    'email' => $e->email,
    'text' => $e->first_name . ' ' . $e->last_name . ' (' . $e->email . ')'
])); ?>;

// Filter and display suggestions
employeeSearch.addEventListener('input', function() {
    const query = this.value.toLowerCase().trim();
    
    if (query.length < 1) {
        autocompleteDropdown.classList.add('hidden');
        return;
    }
    
    // Filter employees based on query
    const filtered = employees.filter(emp => 
        emp.name.toLowerCase().includes(query) || 
        emp.email.toLowerCase().includes(query)
    );
    
    if (filtered.length === 0) {
        autocompleteDropdown.innerHTML = '<div class="px-3 py-2 text-sm text-gray-500">No employees found</div>';
        autocompleteDropdown.classList.remove('hidden');
        return;
    }
    
    // Build dropdown items
    autocompleteDropdown.innerHTML = filtered.map(emp => `
        <div class="px-3 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0 text-sm"
             onclick="selectEmployee(${emp.id}, '${emp.text.replace(/'/g, "\\'")}')"
        >
            <div class="font-medium text-gray-900">${emp.name}</div>
            <div class="text-xs text-gray-500">${emp.email}</div>
        </div>
    `).join('');
    
    autocompleteDropdown.classList.remove('hidden');
});

// Select employee from dropdown
function selectEmployee(id, text) {
    userIdInput.value = id;
    employeeSearch.value = text;
    autocompleteDropdown.classList.add('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('#employee_search') && !event.target.closest('#autocomplete_dropdown')) {
        autocompleteDropdown.classList.add('hidden');
    }
});

// Show dropdown on focus if input has content
employeeSearch.addEventListener('focus', function() {
    if (this.value.length > 0) {
        autocompleteDropdown.classList.remove('hidden');
    }
});
</script>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/hr/leaves/create.blade.php ENDPATH**/ ?>