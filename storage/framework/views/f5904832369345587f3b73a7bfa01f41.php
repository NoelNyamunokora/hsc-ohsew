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
    <title>Health Service Commission — Supervisor Dashboard</title>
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
</head>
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
            <!-- Navigation -->
            <div class="px-5 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Navigation</div>
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-400 text-sm"></i><span>Supervisor Dashboard</span>
            </a>

            <!-- Verification Tasks -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-check-double w-5 text-center text-amber-500 text-sm"></i>Verification Tasks</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('supervisor.incidents.pending-verification')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>Pending Verification</span>
                        <span class="ml-auto text-[11px] font-bold bg-amber-50 text-amber-600 px-2 py-0.5 rounded-full"><?php echo e($pendingVerification->count()); ?></span>
                    </a>
                    <a href="<?php echo e(route('supervisor.incidents.awaiting-medical')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-hourglass w-4 text-center text-slate-400"></i><span>Awaiting Medical</span>
                        <span class="ml-auto text-[11px] font-bold bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full"><?php echo e($awaitingMedicalReports->count()); ?></span>
                    </a>
                    <a href="<?php echo e(route('supervisor.incidents.medical-reports')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-file-check w-4 text-center text-slate-400"></i><span>Medical Reports</span>
                        <span class="ml-auto text-[11px] font-bold bg-green-50 text-green-600 px-2 py-0.5 rounded-full"><?php echo e($medicalReportsAwaitingAcknowledgement->count()); ?></span>
                    </a>
                </div>
            </div>

            <!-- Forwarded & Returned -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-paper-plane w-5 text-center text-indigo-500 text-sm"></i>Case Status</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('supervisor.incidents.forwarded')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-check-circle w-4 text-center text-slate-400"></i><span>Forwarded to HR</span>
                        <span class="ml-auto text-[11px] font-bold bg-green-50 text-green-600 px-2 py-0.5 rounded-full"><?php echo e($forwardedToHr->count()); ?></span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-reply w-4 text-center text-slate-400"></i><span>Returned Cases</span>
                        <span class="ml-auto text-[11px] font-bold bg-yellow-50 text-yellow-600 px-2 py-0.5 rounded-full"><?php echo e($returnedCases->count()); ?></span>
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
                <div class="hidden sm:block">
                    <p class="text-[13px] font-semibold text-navy">Supervisor Dashboard</p>
                    <p class="text-[11px] text-slate-400"><?php echo e(auth()->user()->facility?->name ?? 'N/A'); ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-colors"><i class="fa-solid fa-gear text-sm"></i></button>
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
                            <p class="text-[10px] text-slate-400">Supervisor</p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] ml-1 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <!-- Backdrop -->
                    <div x-show="open" @click="open = false" class="fixed inset-0 z-40"></div>

                    <!-- Dropdown Menu -->
                    <div x-show="open" class="absolute right-0 mt-2 w-56 bg-white rounded-lg border border-border shadow-lg z-50" x-transition>
                        <div class="p-4 border-b border-border">
                            <p class="text-[13px] font-semibold text-navy"><?php echo e(auth()->user()->first_name); ?> <?php echo e(auth()->user()->last_name); ?></p>
                            <p class="text-[11px] text-slate-500 mt-1"><?php echo e(auth()->user()->email); ?></p>
                        </div>
                        <div class="p-2 space-y-1">
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-user text-slate-400 w-4"></i><span>My Profile</span>
                            </a>
                        </div>
                        <div class="p-2 border-t border-border">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket text-red-500 w-4"></i><span>Logout</span>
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
                        <h1 class="text-[15px] font-bold text-navy tracking-wide">SUPERVISOR DASHBOARD</h1>
                        <p class="text-[12px] text-slate-400 mt-0.25">INCIDENT VERIFICATION & ASSIGNMENT</p>
                    </div>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Key Metrics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-clipboard-check text-amber-500"></i><span class="text-[13px] font-medium">Pending Verification</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e($pendingVerification->count()); ?></p>
                        <p class="text-[12px] font-semibold text-amber-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up text-xs"></i>Awaiting action</p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-hourglass-end text-blue-500"></i><span class="text-[13px] font-medium">Awaiting Medical</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e($awaitingMedicalReports->count()); ?></p>
                        <p class="text-[12px] font-semibold text-blue-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-clock text-xs"></i>In progress</p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-file-check text-emerald-500"></i><span class="text-[13px] font-medium">Medical Reports</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e($medicalReportsAwaitingAcknowledgement->count()); ?></p>
                        <p class="text-[12px] font-semibold text-emerald-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-check-circle text-xs"></i>Ready to forward</p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-paper-plane text-green-500"></i><span class="text-[13px] font-medium">Forwarded to HR</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e($forwardedToHr->count()); ?></p>
                        <p class="text-[12px] font-semibold text-green-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-check text-xs"></i>Role complete</p>
                    </div>
                </div>

                <!-- Pending Verification Section -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">INCIDENTS AWAITING VERIFICATION</h2>
                </div>
                <div class="bg-white rounded-xl border border-border shadow-sm p-6 overflow-hidden">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingVerification->isEmpty()): ?>
                        <div class="text-center py-12">
                            <i class="fa-solid fa-inbox text-slate-300 text-4xl mb-3 block"></i>
                            <p class="text-slate-500 font-medium">No incidents awaiting verification</p>
                        </div>
                    <?php else: ?>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                    <th class="py-3 px-6">Incident #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-6">Incident Date</th>
                                    <th class="py-3 px-6">Deadline</th>
                                    <th class="py-3 px-4">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingVerification; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-6 font-medium text-navy">#<?php echo e($incident->id); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($incident->worker_first_name ?? 'N/A'); ?> <?php echo e($incident->worker_last_name ?? ''); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($incident->facility?->name ?? 'N/A'); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->incident_date)->format('d M Y')); ?></td>
                                        <td class="py-3.5 px-6">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verification_deadline && $incident->verification_deadline->isPast()): ?>
                                                <span class="text-red-600 font-semibold text-[11px]">OVERDUE</span>
                                            <?php else: ?>
                                                <span class="text-slate-600 text-[12px]"><?php echo e(optional($incident->verification_deadline)?->diffForHumans()); ?></span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <a href="<?php echo e(route('supervisor.incidents.show', $incident)); ?>" class="text-brand hover:text-brand-dark font-semibold text-[12px]">Verify →</a>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <footer id="footer" class="pt-6 pb-4 text-center border-t border-border mt-8">
                    <p class="text-[12px] text-slate-400 font-medium">© 2026 Health Service Commission of Zimbabwe. All rights reserved.</p>
                </footer>
            </div>
        </main>
    </div>

</body>
</html>
<?php /**PATH D:\hsc-ohsew-system\resources\views/dashboards/supervisor.blade.php ENDPATH**/ ?>