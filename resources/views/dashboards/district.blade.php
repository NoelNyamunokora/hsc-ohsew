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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Health Service Commission — DMO Dashboard</title>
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
            <img src="{{ asset('images/hsc-logo.png') }}" alt="HSC Logo" class="w-10 h-10 flex-shrink-0">
            <div class="leading-tight">
                <p class="text-[12px] font-bold text-navy leading-tight">Health Service</p>
                <p class="text-[12px] font-bold text-navy leading-tight">Commission of Zimbabwe</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 space-y-1">
            <div class="px-5 pt-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Navigation</div>
            <a href="{{ route('district.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-400 text-sm"></i><span>DMO Dashboard</span>
            </a>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-5 text-center text-amber-500 text-sm"></i>Medical Cases</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Cases</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-hourglass-end w-4 text-center text-slate-400"></i><span>Pending Assignment</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-chart-bar w-4 text-center text-slate-400"></i><span>Assessment Status</span>
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-stethoscope w-5 text-center text-red-500 text-sm"></i>Medical Doctors</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-400"></i><span>All Doctors</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-user-plus w-4 text-center text-slate-400"></i><span>Assign Doctor</span>
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-magnifying-glass w-5 text-center text-indigo-500 text-sm"></i>Reports</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-chart-bar w-4 text-center text-slate-400"></i><span>Assessment Reports</span>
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
                            @php
                                $fullName = auth()->user()->first_name . ' ' . auth()->user()->last_name;
                                $initials = implode('', array_map(fn($word) => substr($word, 0, 1), explode(' ', trim($fullName))));
                                echo strtoupper(substr($initials, 0, 3));
                            @endphp
                        </div>
                        <div class="hidden md:block leading-tight text-left">
                            <p class="text-[13px] font-semibold text-navy">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                            <p class="text-[10px] text-slate-400">{{ auth()->user()->getRoleNames()->first() ?? 'User' }}</p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-slate-400 text-[10px] ml-1 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>

                    <div x-show="open" @click="open = false" class="fixed inset-0 z-40"></div>

                    <div x-show="open" class="absolute right-0 mt-2 w-56 bg-white rounded-lg border border-border shadow-lg z-50" x-transition>
                        <div class="p-4 border-b border-border">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-brand to-brand-light flex items-center justify-center text-white font-semibold text-sm ring-2 ring-slate-100">
                                    @php
                                        $fullName = auth()->user()->first_name . ' ' . auth()->user()->last_name;
                                        $initials = implode('', array_map(fn($word) => substr($word, 0, 1), explode(' ', trim($fullName))));
                                        echo strtoupper(substr($initials, 0, 3));
                                    @endphp
                                </div>
                                <div>
                                    <p class="text-[13px] font-semibold text-navy">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-user text-slate-400 w-4"></i>
                                <span>My Profile</span>
                            </a>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-gear text-slate-400 w-4"></i>
                                <span>Settings</span>
                            </a>
                        </div>

                        <div class="p-2 border-t border-border">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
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
                        <h1 class="text-[15px] font-bold text-navy tracking-wide">DISTRICT MEDICAL OFFICER DASHBOARD</h1>
                        <p class="text-[12px] text-slate-400 mt-0.5">REAL-TIME OVERVIEW OF MEDICAL ASSESSMENTS</p>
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

                <!-- Key Metrics Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-folder-open text-indigo-600"></i>
                            <span class="text-[13px] font-medium">Total Cases</span>
                        </div>
                        <p class="text-3xl font-bold text-indigo-600 tracking-tight">0</p>
                        <p class="text-[12px] font-semibold text-indigo-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-xs"></i>All Cases
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-hourglass-end text-blue-600"></i>
                            <span class="text-[13px] font-medium">Pending Assignment</span>
                        </div>
                        <p class="text-3xl font-bold text-blue-600 tracking-tight">0</p>
                        <p class="text-[12px] font-semibold text-blue-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up text-xs"></i>Awaiting Doctor
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-clipboard-list text-amber-600"></i>
                            <span class="text-[13px] font-medium">Under Assessment</span>
                        </div>
                        <p class="text-3xl font-bold text-amber-600 tracking-tight">0</p>
                        <p class="text-[12px] font-semibold text-amber-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-spinner fa-spin text-xs"></i>In Progress
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-magnifying-glass text-orange-600"></i>
                            <span class="text-[13px] font-medium">Awaiting PMD</span>
                        </div>
                        <p class="text-3xl font-bold text-orange-600 tracking-tight">0</p>
                        <p class="text-[12px] font-semibold text-orange-600 mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up text-xs"></i>Pending Review
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3">
                            <i class="fa-solid fa-check-circle text-[#0d7a3d]"></i>
                            <span class="text-[13px] font-medium">Completed</span>
                        </div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight">0</p>
                        <p class="text-[12px] font-semibold text-[#0d7a3d] mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-xs"></i>This Month
                        </p>
                    </div>
                </div>

                <!-- Cases Pending Assignment Table -->
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-border bg-slate-50 flex items-center justify-between">
                        <div>
                            <h2 class="text-[14px] font-semibold text-navy">Cases Pending Assignment to Medical Doctor</h2>
                            <p class="text-[12px] text-slate-400 mt-1">Incidents awaiting medical doctor assignment</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                <tr>
                                    <th class="py-3 px-6">Incident #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-6">Injury Type</th>
                                    <th class="py-3 px-4">HR Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <i class="fa-solid fa-inbox text-slate-300 text-4xl mb-3 block"></i>
                                        <p class="text-sm text-slate-500">No cases pending assignment</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cases Under Assessment Table -->
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-border bg-slate-50">
                        <h2 class="text-[14px] font-semibold text-navy">Cases Under Medical Assessment</h2>
                        <p class="text-[12px] text-slate-400 mt-1">Medical cases assigned to doctors for clinical assessment</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                <tr>
                                    <th class="py-3 px-6">Incident #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Assigned Doctor</th>
                                    <th class="py-3 px-6">Deadline</th>
                                    <th class="py-3 px-6">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <i class="fa-solid fa-inbox text-slate-300 text-4xl mb-3 block"></i>
                                        <p class="text-sm text-slate-500">No cases under assessment</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cases Awaiting PMD Review Table -->
                <div class="bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-border bg-slate-50">
                        <h2 class="text-[14px] font-semibold text-navy">Cases Awaiting Provincial Medical Director Review</h2>
                        <p class="text-[12px] text-slate-400 mt-1">Completed medical assessments ready for PMD review</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                <tr>
                                    <th class="py-3 px-6">Incident #</th>
                                    <th class="py-3 px-6">Worker</th>
                                    <th class="py-3 px-6">Assessment Date</th>
                                    <th class="py-3 px-6">Days Pending</th>
                                    <th class="py-3 px-6">Priority</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <i class="fa-solid fa-inbox text-slate-300 text-4xl mb-3 block"></i>
                                        <p class="text-sm text-slate-500">No cases pending PMD review</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <footer id="footer" class="pt-6 pb-4 text-center border-t border-border mt-2">
                    <p class="text-[12px] text-slate-400 font-medium">© 2026 Health Service Commission of Zimbabwe. All rights reserved.</p>
                </footer>
            </div>
        </main>
    </div>

</body>
</html>
