<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Incident</title>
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
        /* Custom checkbox/radio accent */
        .accent-indigo-600 {
            accent-color: #4f46e5;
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
                    <i class="fa-solid fa-check-circle text-indigo-600 text-sm"></i>
                    VERIFY INCIDENT — <?php echo e($incident->incident_number); ?>

                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Review and verify the reported incident</p>
            </div>
            <div class="flex items-center gap-2">
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
                <a href="<?php echo e(route('supervisor.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Incident Summary -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4 border-l-4 border-indigo-600">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3">
            <i class="fa-solid fa-file-lines text-indigo-600 mr-1.5"></i> Incident Details
        </h3>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-sm">
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Incident Number</dt>
                <dd class="text-sm font-semibold text-gray-900"><?php echo e($incident->incident_number); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Employee</dt>
                <dd class="text-sm text-gray-900"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Facility</dt>
                <dd class="text-sm text-gray-900"><?php echo e($incident->facility?->name ?? 'N/A'); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Department</dt>
                <dd class="text-sm text-gray-900"><?php echo e($incident->department?->name ?? 'N/A'); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Date of Incident</dt>
                <dd class="text-sm text-gray-900"><?php echo e(optional($incident->incident_date)->format('d M Y')); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Time of Incident</dt>
                <dd class="text-sm text-gray-900"><?php echo e(optional($incident->incident_time)->format('H:i') ?? 'N/A'); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Location</dt>
                <dd class="text-sm text-gray-900"><?php echo e($incident->location_within_facility ?? 'N/A'); ?></dd>
            </div>
            <div class="border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Injury Type</dt>
                <dd class="text-sm text-gray-900"><?php echo e($incident->injury_type ?? 'N/A'); ?></dd>
            </div>
            <div class="md:col-span-2 border-b border-gray-100 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                <dd class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo e($incident->description); ?></dd>
            </div>
            <div class="md:col-span-2 py-1.5">
                <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Witnesses</dt>
                <dd class="text-sm text-gray-900"><?php echo e($incident->witness_details ?? 'None reported'); ?></dd>
            </div>
        </dl>
    </div>

    <!-- Verification Form -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
        <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3">
            <i class="fa-solid fa-clipboard-check text-indigo-600 mr-1.5"></i> Verification & Medical Referral
        </h3>

        <form action="<?php echo e(route('supervisor.incidents.verify', $incident)); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <!-- Verification Decision -->
            <div class="mb-4">
                <label class="block text-[11px] font-semibold text-gray-700 mb-2">
                    <i class="fa-solid fa-tasks text-indigo-600 mr-1"></i> Verification Decision *
                </label>
                <div class="space-y-1.5">
                    <label class="flex items-center hover:bg-gray-50 p-1.5 rounded transition-colors cursor-pointer">
                        <input type="radio" name="verification_status" value="verified" class="w-4 h-4 text-indigo-600 accent-indigo-600" required
                            <?php echo e(old('verification_status') === 'verified' ? 'checked' : ''); ?>>
                        <span class="ml-2.5 text-sm text-gray-700">Verify incident (injury occurred on duty)</span>
                    </label>
                    <label class="flex items-center hover:bg-gray-50 p-1.5 rounded transition-colors cursor-pointer">
                        <input type="radio" name="verification_status" value="return_for_information" class="w-4 h-4 text-indigo-600 accent-indigo-600" required
                            <?php echo e(old('verification_status') === 'return_for_information' ? 'checked' : ''); ?>>
                        <span class="ml-2.5 text-sm text-gray-700">Return for additional information</span>
                    </label>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['verification_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- First Aid Verification -->
            <div class="mb-4 p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                <label class="block text-[11px] font-semibold text-gray-700 mb-2">
                    <i class="fa-solid fa-kit-medical text-yellow-600 mr-1"></i> First Aid Administration *
                </label>
                <div class="space-y-1.5">
                    <label class="flex items-center hover:bg-yellow-100/50 p-1.5 rounded transition-colors cursor-pointer">
                        <input type="radio" name="first_aid_administered" value="1" class="w-4 h-4 text-yellow-600 accent-yellow-600" required
                            <?php echo e(old('first_aid_administered') === '1' || old('first_aid_administered') === true ? 'checked' : ''); ?>>
                        <span class="ml-2.5 text-sm text-gray-700">Yes, first aid was administered</span>
                    </label>
                    <label class="flex items-center hover:bg-yellow-100/50 p-1.5 rounded transition-colors cursor-pointer">
                        <input type="radio" name="first_aid_administered" value="0" class="w-4 h-4 text-yellow-600 accent-yellow-600" required
                            <?php echo e(old('first_aid_administered') === '0' || old('first_aid_administered') === false ? 'checked' : ''); ?>>
                        <span class="ml-2.5 text-sm text-gray-700">No, first aid was not administered</span>
                    </label>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['first_aid_administered'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Verification Notes -->
            <div class="mb-4">
                <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-pen-to-square text-gray-600 mr-1"></i> Verification Notes (Internal Record) *
                </label>
                <textarea name="verification_notes" rows="3" required
                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    placeholder="Record your verification observations, findings, and details of the accident..."><?php echo e(old('verification_notes')); ?></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['verification_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Medical Referral -->
            <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-400 rounded">
                <label class="block text-[11px] font-semibold text-gray-700 mb-2">
                    <i class="fa-solid fa-stethoscope text-blue-600 mr-1"></i> Medical Examination Required? *
                </label>
                <div class="space-y-1.5">
                    <label class="flex items-center hover:bg-blue-100/50 p-1.5 rounded transition-colors cursor-pointer">
                        <input type="radio" name="medical_referral_required" value="1" class="w-4 h-4 text-blue-600 accent-blue-600" required
                            @change="showMedicalNotes = this.checked"
                            <?php echo e(old('medical_referral_required') === '1' || old('medical_referral_required') === true ? 'checked' : ''); ?>>
                        <span class="ml-2.5 text-sm text-gray-700">Yes, refer employee for medical examination</span>
                    </label>
                    <label class="flex items-center hover:bg-blue-100/50 p-1.5 rounded transition-colors cursor-pointer">
                        <input type="radio" name="medical_referral_required" value="0" class="w-4 h-4 text-blue-600 accent-blue-600" required
                            @change="showMedicalNotes = !this.checked"
                            <?php echo e(old('medical_referral_required') === '0' || old('medical_referral_required') === false ? 'checked' : ''); ?>>
                        <span class="ml-2.5 text-sm text-gray-700">No, no medical examination needed</span>
                    </label>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['medical_referral_required'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Medical Referral Notes (conditional) -->
            <div class="mb-4" x-data="{ showMedicalNotes: <?php echo e(old('medical_referral_required') === '1' || old('medical_referral_required') === true ? 'true' : 'false'); ?> }"
                x-show="showMedicalNotes" x-transition>
                <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                    <i class="fa-solid fa-clipboard text-gray-600 mr-1"></i> Referral Notes
                </label>
                <textarea name="medical_referral_notes" rows="2"
                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    placeholder="Notes about the medical referral..."><?php echo e(old('medical_referral_notes')); ?></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['medical_referral_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-xs text-red-600"><i class="fa-solid fa-circle-exclamation mr-1"></i> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200">
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg hover:bg-indigo-700 transition shadow-sm">
                    <i class="fa-solid fa-check text-[10px]"></i> Submit Verification
                </button>
                <a href="<?php echo e(route('supervisor.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                    <i class="fa-solid fa-xmark text-[10px]"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/supervisor/verify.blade.php ENDPATH**/ ?>