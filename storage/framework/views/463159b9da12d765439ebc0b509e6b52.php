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
    <title><?php echo e($pageTitle ?? 'All Incidents'); ?> — PMD Portal</title>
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
<body class="bg-surface text-slate-800 font-sans antialiased min-h-screen flex overflow-hidden selection:bg-brand-light selection:text-white">

    <!-- Sidebar -->
    <aside id="sidebar" class="w-[270px] bg-white border-r border-border flex-shrink-0 flex flex-col h-screen hidden md:flex z-20 shadow-sm">
        <div class="px-6 py-5 border-b border-border flex items-center gap-3">
            <img src="<?php echo e(asset('images/hsc-logo.png')); ?>" alt="HSC Logo" class="w-10 h-10 flex-shrink-0">
            <div class="leading-tight">
                <p class="text-[12px] font-bold text-navy leading-tight">Health Service</p>
                <p class="text-[12px] font-bold text-navy leading-tight">Commission of Zimbabwe</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 space-y-1">
            <div class="px-5 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Navigation</div>

            <a href="<?php echo e(route('provincial.dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-400 text-sm"></i><span>Provincial Dashboard</span>
            </a>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-5 text-center text-amber-500 text-sm"></i>Incidents</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('provincial.incidents.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Incidents</span>
                    </a>
                    <a href="<?php echo e(route('provincial.incidents.pending-acknowledgment')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-clock w-4 text-center text-slate-400"></i><span>Pending Acknowledgment</span>
                    </a>
                    <a href="<?php echo e(route('provincial.incidents.escalated')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-arrow-trend-up w-4 text-center text-slate-400"></i><span>Escalated Cases</span>
                    </a>
                </div>
            </div>
        </nav>

        <footer class="px-4 py-3 border-t border-border text-[11px] text-slate-400 text-center">
            <p>© <?php echo e(date('Y')); ?> HSC Zimbabwe</p>
        </footer>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Top Nav -->
        <header id="header" class="h-20 bg-white border-b border-border flex items-center justify-between px-6 flex-shrink-0 z-10 shadow-sm">
            <div class="flex items-center gap-4"></div>
            <div class="flex items-center gap-3">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 pl-2 border-l border-slate-200 hover:bg-slate-50 rounded px-2 py-1 transition-colors">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand to-brand-light flex items-center justify-center text-white font-semibold text-xs ring-2 ring-slate-100">
                            <?php
                                $fullName = auth()->user()->first_name . ' ' . auth()->user()->last_name;
                                $initials = implode('', array_map(fn($word) => substr($word, 0, 1), explode(' ', trim($fullName))));
                                echo strtoupper(substr($initials, 0, 3));
                            ?>
                        </div>
                        <div class="hidden md:block leading-tight text-left">
                            <p class="text-[13px] font-semibold text-navy"><?php echo e(auth()->user()->first_name); ?></p>
                            <p class="text-[10px] text-slate-400">PMD</p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] ml-1 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <div x-show="open" @click="open = false" class="fixed inset-0 z-40"></div>

                    <div x-show="open" class="absolute right-0 mt-2 w-56 bg-white rounded-lg border border-border shadow-lg z-50" x-transition>
                        <div class="p-4 border-b border-border">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-brand to-brand-light flex items-center justify-center text-white font-semibold text-sm ring-2 ring-slate-100">
                                    <?php
                                        $fullName = auth()->user()->first_name . ' ' . auth()->user()->last_name;
                                        $initials = implode('', array_map(fn($word) => substr($word, 0, 1), explode(' ', trim($fullName))));
                                        echo strtoupper(substr($initials, 0, 3));
                                    ?>
                                </div>
                                <div>
                                    <p class="text-[13px] font-semibold text-navy"><?php echo e(auth()->user()->first_name); ?> <?php echo e(auth()->user()->last_name); ?></p>
                                    <p class="text-[11px] text-slate-500"><?php echo e(auth()->user()->email); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-user text-slate-400 w-4"></i>
                                <span>My Profile</span>
                            </a>
                        </div>

                        <div class="p-2 border-t border-border">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket text-red-500 w-4"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            <div class="max-w-[1400px] mx-auto space-y-6">

                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2">
                    <div>
                        <h1 class="text-[15px] font-bold text-navy tracking-wide"><?php echo e($pageTitle ?? 'ALL INCIDENTS'); ?></h1>
                        <p class="text-[12px] text-slate-400 mt-0.5">MANAGE AND REVIEW INCIDENTS</p>
                    </div>
                    <a href="<?php echo e(route('provincial.dashboard')); ?>" class="flex items-center gap-2 px-3.5 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-xs font-medium hover:bg-slate-200 transition-colors shadow-sm w-fit">
                        <i class="fa-solid fa-chevron-left text-xs"></i>Back to Dashboard
                    </a>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Search and Filter Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <form method="GET" class="md:col-span-2" id="searchForm">
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Search by case number, facility, or injury..." class="w-full px-4 py-2.5 rounded-lg border border-border bg-white text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent">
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
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Case #</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Facility</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Injury Type</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Status</th>
                                        <th class="px-6 py-3 text-left font-semibold text-slate-700">Date Received</th>
                                        <th class="px-6 py-3 text-center font-semibold text-slate-700">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $incidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <tr class="hover:bg-slate-50 transition-colors">
                                            <td class="px-6 py-4">
                                                <span class="font-semibold text-slate-900"><?php echo e($incident->case_number ?? 'N/A'); ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-slate-700"><?php echo e($incident->facility->name ?? 'N/A'); ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="text-slate-700 truncate"><?php echo e(Str::limit($incident->injury_description ?? 'N/A', 30)); ?></span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <?php
                                                    $statusMap = [
                                                        'dmo_assessed' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800'],
                                                        'awaiting_medical_board' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800'],
                                                        'medical_board_assessment' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800'],
                                                        'awaiting_compensation_action' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800'],
                                                    ];
                                                    $colors = $statusMap[$incident->status] ?? ['bg' => 'bg-slate-100', 'text' => 'text-slate-800'];
                                                    $statusLabel = str_replace('_', ' ', strtoupper($incident->status));
                                                ?>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?php echo e($colors['bg']); ?> <?php echo e($colors['text']); ?>">
                                                    <?php echo e($statusLabel); ?>

                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 text-xs">
                                                <?php echo e(optional($incident->pmd_received_at)->format('d M Y') ?? 'N/A'); ?>

                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <a href="<?php echo e(route('provincial.incidents.show', $incident)); ?>" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-brand text-white text-xs font-medium hover:bg-brand-dark transition-colors">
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
<?php /**PATH D:\hsc-ohsew-system\resources\views/pmd/incidents-list.blade.php ENDPATH**/ ?>