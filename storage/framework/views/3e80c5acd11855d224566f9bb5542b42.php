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
    <title>Health Service Commission — HR Dashboard</title>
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
    <script>
        function globalSearch() {
            return {
                query: '',
                results: [],
                open: false,
                search: async function(value) {
                    this.query = value;
                    
                    if (value.length < 2) {
                        this.results = [];
                        return;
                    }

                    try {
                        const response = await fetch(`/api/search?q=${encodeURIComponent(value)}`);
                        const data = await response.json();
                        this.results = data.results || [];
                    } catch (error) {
                        console.error('Search error:', error);
                        this.results = [];
                    }
                }
            };
        }
    </script>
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
            <!-- Dashboard -->
            <div class="px-5 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Navigation</div>
            <a href="<?php echo e(route('hr.dashboard')); ?>" class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-700 text-sm"></i><span>HR Dashboard</span>
            </a>

            <!-- Incident Management -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-5 text-center text-slate-700 text-sm"></i>Incident Management</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('hr.incidents.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Incidents</span>
                    </a>
                    <a href="<?php echo e(route('hr.incidents.awaiting-documents')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-file-circle-exclamation w-4 text-center text-slate-700"></i><span>Awaiting Documents</span>
                    </a>
                    <a href="<?php echo e(route('hr.incidents.ready-for-dmo')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-arrow-right w-4 text-center text-slate-700"></i><span>Ready to Forward to DMO</span>
                    </a>
                    <a href="<?php echo e(route('hr.incidents.recently-processed')); ?>" target="_blank" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-check-double w-4 text-center text-slate-700"></i><span>Recently Processed</span>
                    </a>
                    <a href="<?php echo e(route('incidents.create')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-700"></i><span>Report New Incident</span>
                    </a>
                </div>
            </div>

            <!-- Health Records -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-heart-pulse w-5 text-center text-slate-700 text-sm"></i>Health Records</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-file-medical w-4 text-center text-slate-700"></i><span>Employee Health Records</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-syringe w-4 text-center text-slate-700"></i><span>Vaccination Records</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-certificate w-4 text-center text-slate-700"></i><span>Fitness Certificates</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-stethoscope w-4 text-center text-slate-700"></i><span>Clinical Assessments</span>
                    </a>
                </div>
            </div>

            <!-- Investigations -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-magnifying-glass w-5 text-center text-slate-700 text-sm"></i>Investigations</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Investigations</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-700"></i><span>New Investigation</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-chart-bar w-4 text-center text-slate-700"></i><span>Investigation Reports</span>
                    </a>
                </div>
            </div>

            <!-- Employee Wellness -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-person-hiking w-5 text-center text-slate-700 text-sm"></i>Employee Records</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-file-medical w-4 text-center text-slate-700"></i><span>Employee Health Records</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-briefcase w-4 text-center text-slate-700"></i><span>Employment History</span>
                    </a>
                </div>
            </div>

            <!-- Leave Management -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-calendar-xmark w-5 text-center text-slate-700 text-sm"></i>Leave Management</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('hr.incidents.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-triangle-exclamation w-4 text-center text-slate-700"></i><span>All Incidents (Create from here)</span>
                    </a>
                    <a href="<?php echo e(route('hr.leaves.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Leave Records</span>
                    </a>
                </div>
            </div>

            <!-- Compensation Claims -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-file-lines w-5 text-center text-slate-700 text-sm"></i>Compensation Claims</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('claims.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Claims</span>
                    </a>
                    <a href="<?php echo e(route('claims.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-700"></i><span>Submit New Claim</span>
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
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Home
                </a>
                <div class="relative hidden sm:block" x-data="globalSearch()">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input 
                        type="text" 
                        placeholder="Search facilities, claims, incidents…" 
                        class="pl-8 pr-4 py-2 w-72 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:border-[#1bb74d] transition-all placeholder:text-slate-400"
                        @input="search($event.target.value)"
                        @focus="open = true"
                        @keydown.escape="open = false"
                        x-model="query"
                    >
                    
                    <!-- Backdrop -->
                    <div x-show="open" @click="open = false" class="fixed inset-0 z-40"></div>

                    <!-- Results Dropdown -->
                    <div x-show="open && results.length > 0" class="absolute top-full left-0 mt-2 w-96 bg-white rounded-lg border border-border shadow-lg z-50 max-h-96 overflow-hidden flex flex-col" x-transition>
                        <div class="p-3 border-b border-border bg-slate-50">
                            <p class="text-[11px] font-semibold text-slate-400 uppercase">Search Results</p>
                        </div>
                        
                        <div class="overflow-y-auto flex-1">
                            <template x-for="result in results" :key="result.id + result.type">
                                <a 
                                    :href="result.url" 
                                    class="flex items-center gap-3 p-3 border-b border-slate-100 hover:bg-slate-50 transition-colors"
                                    @click="open = false"
                                >
                                    <div :class="['w-8 h-8 rounded-lg flex items-center justify-center text-white text-sm flex-shrink-0', 
                                        result.color === 'emerald' ? 'bg-emerald-500' :
                                        result.color === 'amber' ? 'bg-amber-500' :
                                        result.color === 'pink' ? 'bg-pink-500' :
                                        result.color === 'blue' ? 'bg-blue-500' : 'bg-slate-500'
                                    ]">
                                        <i :class="['fa-solid', result.icon]"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[13px] font-semibold text-navy" x-text="result.title"></p>
                                        <p class="text-[11px] text-slate-500" x-text="result.subtitle"></p>
                                    </div>
                                    <span :class="['text-[10px] font-bold px-2 py-1 rounded flex-shrink-0',
                                        result.color === 'emerald' ? 'bg-emerald-50 text-emerald-600' :
                                        result.color === 'amber' ? 'bg-amber-50 text-amber-600' :
                                        result.color === 'pink' ? 'bg-pink-50 text-pink-600' :
                                        result.color === 'blue' ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-600'
                                    ]" x-text="result.type"></span>
                                </a>
                            </template>
                        </div>
                    </div>

                    <!-- No Results Message -->
                    <div x-show="open && query.length >= 2 && results.length === 0" class="absolute top-full left-0 mt-2 w-96 bg-white rounded-lg border border-border shadow-lg z-50 p-6 text-center" x-transition>
                        <i class="fa-solid fa-search text-slate-300 text-3xl mb-2 block"></i>
                        <p class="text-sm text-slate-500">No results found for "<span x-text="query"></span>"</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative" x-data="{ notificationsOpen: false }">
                    <button @click="notificationsOpen = !notificationsOpen" class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-colors relative" title="Notifications">
                        <i class="fa-solid fa-bell text-sm"></i>
                    </button>
                </div>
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
                                    <p class="text-[10px] text-slate-400 mt-1"><?php echo e(auth()->user()->organization); ?></p>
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
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-clock-rotate-left text-slate-400 w-4"></i>
                                <span>Activity Log</span>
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
                        <h1 class="text-[15px] font-bold text-navy tracking-wide">HR DASHBOARD</h1>
                        <p class="text-[12px] text-slate-400 mt-0.25">INCIDENT PROCESSING, EMPLOYEE MANAGEMENT & CLAIMS TRACKING</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-3.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-sm"><i class="fa-regular fa-calendar text-slate-400"></i>Last 30 days<i class="fa-solid fa-chevron-down text-slate-400 ml-1 text-xs"></i></button>
                        <button class="flex items-center gap-2 px-3.5 py-1.5 bg-[#0d7a3d] text-white rounded-lg text-xs font-medium hover:bg-[#0a5f30] transition-colors shadow-sm"><i class="fa-solid fa-file-export text-xs"></i>Export Report</button>
                    </div>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Row 1: HR Key Metrics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-triangle-exclamation text-amber-500"></i><span class="text-[13px] font-medium">Pending Acknowledgment</span></div>
                        <p class="text-3xl font-bold text-amber-600 tracking-tight"><?php echo e($pendingIncidents->count()); ?></p>
                        <p class="text-[12px] font-semibold text-amber-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-clock text-xs"></i>Action Required</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-file-lines text-[#0d7a3d]"></i><span class="text-[13px] font-medium">Awaiting Documents</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e($awaitingDocuments->count()); ?></p>
                        <p class="text-[12px] font-semibold text-slate-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-hourglass-half text-xs"></i>Waiting for Worker</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-check-circle text-emerald-500"></i><span class="text-[13px] font-medium">Ready for DMO</span></div>
                        <p class="text-3xl font-bold text-emerald-600 tracking-tight"><?php echo e($readyForDMO->count()); ?></p>
                        <p class="text-[12px] font-semibold text-emerald-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-arrow-right text-xs"></i>Can Forward</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-file-invoice-dollar text-pink-500"></i><span class="text-[13px] font-medium">Pending Claims</span></div>
                        <p class="text-3xl font-bold text-pink-600 tracking-tight"><?php echo e($pendingClaims ?? 0); ?></p>
                        <p class="text-[12px] font-semibold text-pink-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-pause text-xs"></i>Submitted</p>
                    </div>
                </div>


                <!-- Incidents Pending Acknowledgment -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">INCIDENTS PENDING ACKNOWLEDGMENT</h2>
                </div>
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="p-6 pb-4">
                        <h3 class="text-[15px] font-semibold text-navy">Awaiting Your Action</h3>
                        <p class="text-[12px] text-slate-400 mt-1">These incidents have been forwarded to you by supervisors. Acknowledge receipt to begin processing.</p>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingIncidents->isEmpty()): ?>
                        <div class="p-8 text-center">
                            <i class="fa-solid fa-check-circle text-slate-300 text-3xl mb-2 block"></i>
                            <p class="text-sm text-slate-500">No incidents pending acknowledgment</p>
                        </div>
                    <?php else: ?>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                    <th class="py-3 px-6">Incident #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-6">Verified By</th>
                                    <th class="py-3 px-6">Received</th>
                                    <th class="py-3 px-6">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingIncidents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $incident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-6 font-medium text-navy"><?php echo e($incident->incident_number); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($incident->worker_first_name); ?> <?php echo e($incident->worker_last_name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->facility)->name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($incident->verifiedBy): ?>
                                                <?php echo e($incident->verifiedBy->first_name); ?> <?php echo e($incident->verifiedBy->last_name); ?>

                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e(optional($incident->hr_received_at)->format('d M Y H:i')); ?></td>
                                        <td class="py-3.5 px-6">
                                            <a href="<?php echo e(route('hr.incidents.show', $incident)); ?>" class="text-brand font-semibold hover:underline text-[12px]">Acknowledge →</a>
                                        </td>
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
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/dashboards/hr.blade.php ENDPATH**/ ?>