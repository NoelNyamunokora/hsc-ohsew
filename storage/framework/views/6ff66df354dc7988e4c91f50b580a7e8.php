<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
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
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-user-circle text-emerald-600 text-sm"></i>
                        PROFILE SETTINGS
                    </h1>
                    <p class="text-[11px] text-gray-500 mt-0.5">Manage your account information and preferences</p>
                </div>
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
            <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <!-- Update Password -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-4 mb-4">
            <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/profile/edit.blade.php ENDPATH**/ ?>