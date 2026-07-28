<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <!-- Extra CSS to enforce fixed header -->
        <style>
            /* Force header to be fixed */
            .app-header {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                z-index: 9999 !important;
                background: white !important;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1) !important;
                height: 64px !important;
            }

            /* Main content scrolls under the header */
            .app-main {
                min-height: 100vh;
                position: relative;
                z-index: 1;
            }

            /* If your sidebar is fixed, adjust it too */
            .sidebar {
                top: 64px !important;
                height: calc(100vh - 64px) !important;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .min-h-screen {
                display: flex;
                flex-direction: column;
            }
        </style>
    </head>
    <body class="font-sans antialiased" style="margin: 0; padding: 0;">
        <!-- Header with explicit class -->
        <header class="app-header">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <?php if (! empty(trim($__env->yieldContent('header')))): ?>
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    <?php echo $__env->yieldContent('header'); ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </header>

        <!-- Main content with padding -->
        <main class="app-main" style="margin-top: 64px;">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <script>
            // Prevent browser back button from navigating away
            window.history.pushState(null, null, window.location.href);
            window.onpopstate = function() {
                window.history.pushState(null, null, window.location.href);
            };
        </script>
    </body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>