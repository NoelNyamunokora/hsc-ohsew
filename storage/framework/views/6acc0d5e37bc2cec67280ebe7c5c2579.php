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
    <title>Health Service Commission — Provincial Dashboard</title>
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
                    <span class="flex items-center gap-3"><i class="fa-solid fa-hospital w-5 text-center text-cyan-500 text-sm"></i>Facilities</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Facilities</span>
                        <span class="ml-auto text-[10px] font-bold bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full"><?php echo e($totalFacilities ?? 0); ?></span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-400"></i><span>Add Facility</span>
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-5 text-center text-amber-500 text-sm"></i>Incidents</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('provincial.incidents.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Incidents</span>
                        <span class="ml-auto text-[10px] font-bold bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full"><?php echo e($totalIncidents ?? 0); ?></span>
                    </a>
                    <a href="<?php echo e(route('provincial.incidents.pending-acknowledgment')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-clock w-4 text-center text-slate-400"></i><span>Pending Acknowledgment</span>
                        <span class="ml-auto text-[10px] font-bold bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full"><?php echo e($pendingAcknowledgment->count() ?? 0); ?></span>
                    </a>
                    <a href="<?php echo e(route('provincial.incidents.escalated')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-arrow-trend-up w-4 text-center text-slate-400"></i><span>Escalated</span>
                        <span class="ml-auto text-[10px] font-bold bg-red-100 text-red-600 px-2 py-0.5 rounded-full"><?php echo e($escalatedIncidents ?? 0); ?></span>
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-file-lines w-5 text-center text-pink-500 text-sm"></i>Claims</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Claims</span>
                        <span class="ml-auto text-[10px] font-bold bg-green-100 text-green-600 px-2 py-0.5 rounded-full"><?php echo e($pendingClaims ?? 0); ?></span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-clock w-4 text-center text-slate-400"></i><span>Pending Claims</span>
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-chart-bar w-5 text-center text-indigo-500 text-sm"></i>Reports</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-chart-bar w-4 text-center text-slate-400"></i><span>Incident Reports</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-file-export w-4 text-center text-slate-400"></i><span>Export Data</span>
                    </a>
                </div>
            </div>
        </nav>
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
                            <p class="text-[13px] font-semibold text-navy"><?php echo e(auth()->user()->first_name); ?> <?php echo e(auth()->user()->last_name); ?></p>
                            <p class="text-[10px] text-slate-400"><?php echo e(auth()->user()->getRoleNames()->first() ?? 'User'); ?></p>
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
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-gear text-slate-400 w-4"></i>
                                <span>Settings</span>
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
                        <h1 class="text-[15px] font-bold text-navy tracking-wide">PROVINCIAL DASHBOARD</h1>
                        <p class="text-[12px] text-slate-400 mt-0.5">PROVINCIAL OVERSIGHT & COORDINATION — <?php echo e($provinceName ?? 'Province'); ?></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-3.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-sm">
                            <i class="fa-regular fa-calendar text-slate-400"></i>Last 30 days
                            <i class="fa-solid fa-chevron-down text-slate-400 ml-1 text-xs"></i>
                        </button>
                        <button class="flex items-center gap-2 px-3.5 py-1.5 bg-[#0d7a3d] text-white rounded-lg text-xs font-medium hover:bg-[#0a5f30] transition-colors shadow-sm">
                            <i class="fa-solid fa-file-export text-xs"></i>Export Report
                        </button>
                    </div>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-hospital text-cyan-600"></i>
                            <span class="text-[13px] font-medium">Facilities</span>
                        </div>
                        <p class="text-3xl font-bold text-cyan-600 tracking-tight"><?php echo e($totalFacilities ?? 0); ?></p>
                        <p class="text-[12px] font-semibold text-cyan-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-xs"></i><?php echo e(intval(($totalFacilities ?? 0) * 0.3)); ?> Hospitals
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-triangle-exclamation text-purple-600"></i>
                            <span class="text-[13px] font-medium">Total Incidents</span>
                        </div>
                        <p class="text-3xl font-bold text-purple-600 tracking-tight"><?php echo e($totalIncidents ?? 0); ?></p>
                        <p class="text-[12px] font-semibold text-purple-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up text-xs"></i><?php echo e($pendingVerifications ?? 0); ?> Pending
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-clock text-yellow-600"></i>
                            <span class="text-[13px] font-medium">Pending Verification</span>
                        </div>
                        <p class="text-3xl font-bold text-yellow-600 tracking-tight"><?php echo e($pendingVerifications ?? 0); ?></p>
                        <p class="text-[12px] font-semibold text-yellow-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-hourglass-end text-xs"></i>Awaiting Review
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-file-lines text-pink-600"></i>
                            <span class="text-[13px] font-medium">Pending Claims</span>
                        </div>
                        <p class="text-3xl font-bold text-pink-600 tracking-tight"><?php echo e($pendingClaims ?? 0); ?></p>
                        <p class="text-[12px] font-semibold text-pink-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-clock text-xs"></i>In Progress
                        </p>
                    </div>
                </div>

                <!-- Provincial Overview Charts -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">📊 PROVINCIAL ANALYTICS</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Chart 1: Cases by Facility Type -->
                    <div class="bg-white rounded-xl border border-border shadow-sm p-6">
                        <h3 class="text-[15px] font-semibold text-navy mb-4">Incidents by Facility Type</h3>
                        <div class="relative h-80">
                            <canvas id="casesByFacilityChart"></canvas>
                        </div>
                    </div>

                    <!-- Chart 2: Incident Status Distribution -->
                    <div class="bg-white rounded-xl border border-border shadow-sm p-6">
                        <h3 class="text-[15px] font-semibold text-navy mb-4">Incident Status Distribution</h3>
                        <div class="relative h-80">
                            <canvas id="incidentStatusChart"></canvas>
                        </div>
                    </div>
                </div>

                <footer id="footer" class="pt-6 pb-4 text-center border-t border-border mt-2">
                    <p class="text-[12px] text-slate-400 font-medium">© <?php echo e(date('Y')); ?> Health Service Commission of Zimbabwe. All rights reserved.</p>
                </footer>
            </div>
        </main>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Chart 1: Cases by Facility Type
        const casesByFacilityCtx = document.getElementById('casesByFacilityChart').getContext('2d');
        new Chart(casesByFacilityCtx, {
            type: 'bar',
            data: {
                labels: <?php echo e(json_encode($facilityTypeLabels)); ?>,
                datasets: [{
                    label: 'Number of Incidents',
                    data: <?php echo e(json_encode($facilityTypeCounts)); ?>,
                    backgroundColor: <?php echo e(json_encode($facilityTypeColors)); ?>,
                    borderColor: [
                        '#0a5f30',
                        '#158038',
                        '#0891b2',
                        '#7c3aed',
                        '#d97706',
                        '#dc2626'
                    ],
                    borderWidth: 1,
                    borderRadius: 6,
                    hoverBackgroundColor: [
                        '#0a5f30',
                        '#158038',
                        '#0891b2',
                        '#7c3aed',
                        '#d97706',
                        '#dc2626'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            font: { size: 12, weight: '500' },
                            color: '#1e3a5f',
                            padding: 15,
                            usePointStyle: true
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 11 },
                            color: '#64748b',
                            stepSize: 5
                        },
                        grid: {
                            color: '#f1f5f9',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: { size: 11 },
                            color: '#64748b'
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Chart 2: Incident Status Distribution
        const incidentStatusCtx = document.getElementById('incidentStatusChart').getContext('2d');
        new Chart(incidentStatusCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo e(json_encode($statusLabels)); ?>,
                datasets: [{
                    data: <?php echo e(json_encode($statusCounts)); ?>,
                    backgroundColor: <?php echo e(json_encode($statusColors)); ?>,
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            font: { size: 11, weight: '500' },
                            color: '#1e3a5f',
                            padding: 12,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    </script>




<?php /**PATH D:\hsc-ohsew-system\resources\views/dashboards/provincial.blade.php ENDPATH**/ ?>