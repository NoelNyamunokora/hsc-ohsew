<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        window.FontAwesomeConfig = {
            autoReplaceSvg: 'nest'
        };
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($pageTitle ?? 'Incidents'); ?> — Supervisor Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Inter"', 'sans-serif'] },
                    colors: {
                        brand: {
                            DEFAULT: '#0d7a3d',
                            light: '#1bb74d',
                            dark: '#0a5f30',
                        },
                        navy: '#1e3a5f',
                        surface: '#f8fafc',
                        border: '#e8ecf1',
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-surface text-slate-800 font-sans antialiased min-h-screen selection:bg-brand-light selection:text-white">

    <!-- Main Content Only -->
    <div class="w-full flex flex-col h-screen overflow-hidden relative">
        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2">
                    <div>
                        <h1 class="text-[15px] font-bold text-navy tracking-wide"><?php echo e($pageTitle ?? 'INCIDENTS'); ?></h1>
                        <p class="text-[12px] text-slate-400 mt-0.5">INCIDENT MANAGEMENT</p>
                    </div>
                    <button onclick="window.close()" class="flex items-center gap-2 px-3.5 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-medium hover:bg-slate-200 transition-colors shadow-sm w-fit">
                        <i class="fa-solid fa-times text-xs"></i>Close
                    </button>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Search Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <form method="GET" class="md:col-span-2" id="searchForm">
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by incident number, worker name, or facility..." class="w-full px-4 py-2.5 rounded-lg border border-border bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent">
                    </form>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
                        <a href="<?php echo e(route(Route::currentRouteName())); ?>" class="flex items-center justify-center px-4 py-2.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors text-sm font-medium">
                            <i class="fa-solid fa-xmark mr-2"></i>Clear Filters
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Results Table -->
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incidents->count() > 0): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50 border-b border-border">
                                    <tr>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Incident #</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Worker</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Facility</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Department</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Incident Date</th>
                                        <th class="px-6 py-3 text-center font-semibold text-slate-700">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <span class="font-semibold text-slate-900"><?php echo e($incident->incident_number ?? 'N/A'); ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-slate-700"><?php echo e($incident->worker_first_name ?? 'N/A'); ?> <?php echo e($incident->worker_last_name ?? ''); ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-slate-700"><?php echo e($incident->facility->name ?? 'N/A'); ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-slate-700"><?php echo e($incident->department->name ?? 'N/A'); ?></span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 text-xs">
                                                <?php echo e(optional($incident->incident_date)->format('d M Y') ?? 'N/A'); ?>

                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <a href="<?php echo e(route('supervisor.incidents.show', $incident)); ?>" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-brand text-white text-xs font-medium hover:bg-brand-dark transition-colors">
                                                    View
                                                    <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incidents->hasPages()): ?>
                            <div class="px-6 py-4 border-t border-border flex items-center justify-between">
                                <div class="text-xs text-slate-500">
                                    Showing <?php echo e($incidents->firstItem() ?? 0); ?> to <?php echo e($incidents->lastItem() ?? 0); ?> of <?php echo e($incidents->total() ?? 0); ?> incidents
                                </div>
                                <div class="flex gap-2">
                                    <?php echo e($incidents->links('pagination::tailwind')); ?>

                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <div class="p-12 text-center">
                            <i class="fa-solid fa-inbox text-4xl text-slate-300 mb-3"></i>
                            <p class="text-slate-500 font-medium">No incidents found</p>
                            <p class="text-slate-400 text-sm mt-1">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('search')): ?>
                                    Try adjusting your search criteria
                                <?php else: ?>
                                    There are no incidents to display
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <footer id="footer" class="pt-6 pb-4 text-center border-t border-border mt-2">
                    <p class="text-[12px] text-slate-400 font-medium">© <?php echo e(date('Y')); ?> Health Service Commission of Zimbabwe. All rights reserved.</p>
                </footer>
            </div>
        </main>
    </div>

    <script>
        // Auto-submit search form
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('change', function() {
                document.getElementById('searchForm').submit();
            });
        }
    </script>
</body>
</html>
<?php /**PATH D:\hsc-ohsew-system\resources\views/supervisor/incidents-list.blade.php ENDPATH**/ ?>