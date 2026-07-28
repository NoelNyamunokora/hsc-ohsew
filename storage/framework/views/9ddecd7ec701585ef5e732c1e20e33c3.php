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
    <title>Health Service Commission – DMO Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
<body class="bg-surface text-slate-800 font-sans antialiased min-h-screen flex overflow-hidden selection:bg-brand-light selection:text-white">

    <!-- Sidebar -->
    <aside id="sidebar" class="w-[270px] bg-white border-r border-border flex-shrink-0 flex flex-col h-screen hidden md:flex z-20 shadow-sm">
        <!-- Sidebar Header / Logo -->
        <div class="px-6 py-5 border-b border-border flex items-center gap-3">
            <img src="<?php echo e(asset('images/hsc-logo.png')); ?>" alt="HSC Logo" class="w-10 h-10 flex-shrink-0">
            <div class="leading-tight">
                <p class="text-[12px] font-bold text-navy leading-tight">Health Service</p>
                <p class="text-[12px] font-bold text-navy leading-tight">Commission of Zimbabwe</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 space-y-1">
            <!-- Dashboard -->
            <div class="px-5 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Navigation</div>
            <a href="<?php echo e(route('district.dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-400 text-sm"></i><span>DMO Dashboard</span>
            </a>

            <!-- Cases Management -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-5 text-center text-amber-500 text-sm"></i>Cases Management</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('district.incidents.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Cases</span>
                    </a>
                </div>
            </div>
        </nav>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <!-- Top Nav -->
        <header id="header" class="h-20 bg-white border-b border-border flex items-center justify-between px-6 flex-shrink-0 z-10 shadow-sm">
            <div class="flex items-center gap-4">
                <h2 class="text-lg font-semibold text-navy">District Medical Officer</h2>
            </div>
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
                            <p class="text-[13px] font-semibold text-navy"><?php echo e(auth()->user()->first_name); ?> <?php echo e(auth()->user()->last_name); ?></p>
                            <p class="text-[10px] text-slate-400"><?php echo e(auth()->user()->getRoleNames()->first() ?? 'User'); ?></p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] ml-1 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <!-- Backdrop -->
                    <div x-show="open" @click="open = false" class="fixed inset-0 z-40"></div>

                    <!-- Dropdown Menu -->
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

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2">
                    <div>
                        <h1 class="text-[15px] font-bold text-navy tracking-wide">DMO DASHBOARD</h1>
                        <p class="text-[12px] text-slate-400 mt-0.25">CASE REVIEW & MEDICAL ASSESSMENT COORDINATION</p>
                    </div>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Row 1: Key Metrics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-inbox text-amber-500"></i><span class="text-[13px] font-medium">Pending Acknowledgment</span></div>
                        <p class="text-3xl font-bold text-amber-600 tracking-tight"><?php echo e(count($pendingAcknowledgment)); ?></p>
                        <p class="text-[12px] font-semibold text-amber-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-clock text-xs"></i>Action Required</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-magnifying-glass text-[#0d7a3d]"></i><span class="text-[13px] font-medium">Awaiting Review</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e(count($awaitingReview)); ?></p>
                        <p class="text-[12px] font-semibold text-slate-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-hourglass-half text-xs"></i>In Progress</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-check-circle text-green-500"></i><span class="text-[13px] font-medium">Assessed Cases</span></div>
                        <p class="text-3xl font-bold text-green-600 tracking-tight"><?php echo e(count($assessedCases)); ?></p>
                        <p class="text-[12px] font-semibold text-green-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-arrow-right text-xs"></i>Forwarded to PMD</p>
                    </div>
                </div>

                <!-- Cases Pending Acknowledgment -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">CASES PENDING YOUR ACKNOWLEDGMENT</h2>
                </div>
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="p-6 pb-4">
                        <h3 class="text-[15px] font-semibold text-navy">Awaiting Your Action</h3>
                        <p class="text-[12px] text-slate-400 mt-1">Cases forwarded from HR Officer awaiting your acknowledgment.</p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingAcknowledgment->isEmpty()): ?>
                        <div class="p-8 text-center">
                            <i class="fa-solid fa-check-circle text-slate-300 text-3xl mb-2 block"></i>
                            <p class="text-sm text-slate-500">No cases pending acknowledgment</p>
                        </div>
                    <?php else: ?>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                    <th class="py-3 px-6">Case #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-6">From HR Officer</th>
                                    <th class="py-3 px-6">Received</th>
                                    <th class="py-3 px-6">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingAcknowledgment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-6 font-medium text-navy"><?php echo e($incident->incident_number); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->facility)->name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->assignedHrOfficer): ?>
                                                <?php echo e($incident->assignedHrOfficer->first_name); ?> <?php echo e($incident->assignedHrOfficer->last_name); ?>

                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->dmo_received_at)->format('d M Y H:i')); ?></td>
                                        <td class="py-3.5 px-6">
                                            <a href="<?php echo e(route('district.incidents.show', $incident)); ?>" class="text-brand font-semibold hover:underline text-[12px]">Review →</a>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Cases Awaiting Review -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">CASES AWAITING YOUR REVIEW</h2>
                </div>
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="p-6 pb-4">
                        <h3 class="text-[15px] font-semibold text-navy">Medical Assessment Required</h3>
                        <p class="text-[12px] text-slate-400 mt-1">Cases you have acknowledged but not yet completed review.</p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($awaitingReview->isEmpty()): ?>
                        <div class="p-8 text-center">
                            <i class="fa-solid fa-inbox text-slate-300 text-3xl mb-2 block"></i>
                            <p class="text-sm text-slate-500">No cases awaiting review</p>
                        </div>
                    <?php else: ?>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                    <th class="py-3 px-6">Case #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-6">Acknowledged</th>
                                    <th class="py-3 px-6">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $awaitingReview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-6 font-medium text-navy"><?php echo e($incident->incident_number); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->facility)->name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->dmo_acknowledged_at)->format('d M Y H:i')); ?></td>
                                        <td class="py-3.5 px-6">
                                            <a href="<?php echo e(route('district.incidents.show', $incident)); ?>" class="text-brand font-semibold hover:underline text-[12px]">Review →</a>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Assessed Cases (Now with PMD) -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">ASSESSED CASES (FORWARDED TO PMD)</h2>
                </div>
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="p-6 pb-4">
                        <h3 class="text-[15px] font-semibold text-navy">Cases Under PMD Review</h3>
                        <p class="text-[12px] text-slate-400 mt-1">Cases you have assessed and forwarded to Provincial Medical Director. You remain in the loop.</p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($assessedCases->isEmpty()): ?>
                        <div class="p-8 text-center">
                            <i class="fa-solid fa-history text-slate-300 text-3xl mb-2 block"></i>
                            <p class="text-sm text-slate-500">No assessed cases yet</p>
                        </div>
                    <?php else: ?>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                    <th class="py-3 px-6">Case #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-6">Assigned PMD</th>
                                    <th class="py-3 px-6">Reviewed</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $assessedCases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-6 font-medium text-navy"><?php echo e($incident->incident_number); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->facility)->name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->assignedPmd): ?>
                                                <?php echo e($incident->assignedPmd->first_name); ?> <?php echo e($incident->assignedPmd->last_name); ?>

                                            <?php else: ?>
                                                Not assigned
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td class="py-3.5 px-6 text-slate-600 text-[12px]"><?php echo e(optional($incident->dmo_review_completed_at)->format('d M Y H:i')); ?></td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <footer id="footer" class="pt-6 pb-4 text-center border-t border-border mt-2">
                    <p class="text-[12px] text-slate-400 font-medium">© 2026 Health Service Commission of Zimbabwe. All rights reserved.</p>
                </footer>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH D:\hsc-ohsew-system\resources\views/dashboards/dmo.blade.php ENDPATH**/ ?>