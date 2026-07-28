<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Report Upload</title>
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
        /* File drop zone hover */
        .drop-zone {
            border: 2px dashed #93c5fd;
            background: #f8fafc;
            transition: all 0.3s ease;
        }
        .drop-zone:hover {
            border-color: #3b82f6;
            background: #eff6ff;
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
                    <i class="fa-solid fa-file-medical text-blue-600 text-sm"></i>
                    MEDICAL REPORT UPLOAD — <?php echo e($incident->incident_number); ?>

                </h1>
                <p class="text-[11px] text-gray-500 mt-0.5">Upload medical report for this incident</p>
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

    <div class="grid grid-cols-1 gap-4">
        <!-- Incident Summary -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 border-l-4 border-blue-600">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3">
                <i class="fa-solid fa-file-lines text-blue-600 mr-1.5"></i> Incident Details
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
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Injury Type</dt>
                    <dd class="text-sm text-gray-900"><?php echo e($incident->injury_type ?? 'N/A'); ?></dd>
                </div>
                <div class="md:col-span-2 py-1.5">
                    <dt class="text-[10px] font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                    <dd class="text-sm text-gray-900 whitespace-pre-wrap"><?php echo e($incident->description); ?></dd>
                </div>
            </dl>
        </div>

        <!-- Medical Report Upload -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
            <h3 class="text-[11px] font-semibold text-gray-900 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-upload text-blue-600"></i> Upload Medical Report
            </h3>

            <p class="text-xs text-gray-700 mb-3">
                Employee has been referred for medical examination. Please upload the medical report or supporting documents.
            </p>

            <form action="<?php echo e(route('supervisor.incidents.upload-medical', $incident)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="mb-4">
                    <label class="block text-[11px] font-semibold text-gray-700 mb-1.5">
                        <i class="fa-solid fa-file text-gray-600 mr-1"></i> Medical Report Files *
                    </label>
                    
                    <div class="drop-zone rounded-lg p-4 text-center cursor-pointer"
                        x-data @click="document.getElementById('file-input').click()">
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-blue-400 mb-1"></i>
                        <p class="text-sm text-gray-600">Click to upload or drag and drop</p>
                        <p class="text-[10px] text-gray-500">PDF, JPG, PNG (max 10MB each)</p>
                    </div>

                    <input type="file" id="file-input" name="medical_report_files[]" multiple accept=".pdf,.jpg,.jpeg,.png" required
                        class="hidden"
                        @change="document.querySelector('[name=file-list]').textContent = this.files.length + ' file(s) selected'">

                    <p class="text-xs text-gray-600 mt-1.5" name="file-list">No files selected</p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['medical_report_files'];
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
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition shadow-sm">
                        <i class="fa-solid fa-upload text-[10px]"></i> Upload Medical Report
                    </button>
                    <a href="<?php echo e(route('supervisor.dashboard')); ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-400 transition shadow-sm">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/incidents/supervisor/upload-medical.blade.php ENDPATH**/ ?>