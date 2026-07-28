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
    <title>Health Service Commission — National Dashboard</title>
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

        function settingsMenu() {
            return {
                settingsOpen: false,
                passwordModalOpen: false,
                password: '',
                passwordError: '',
                isVerifying: false,
                
                init() {
                    this.settingsOpen = false;
                    this.passwordModalOpen = false;
                    this.password = '';
                    this.passwordError = '';
                    this.isVerifying = false;
                },
                
                openPasswordModal: function() {
                    this.settingsOpen = false;
                    this.passwordModalOpen = true;
                    this.password = '';
                    this.passwordError = '';
                    setTimeout(() => {
                        document.querySelector('input[type="password"]')?.focus();
                    }, 100);
                },
                
                closePasswordModal: function() {
                    this.passwordModalOpen = false;
                    this.password = '';
                    this.passwordError = '';
                    this.isVerifying = false;
                },
                
                verifyPassword: async function() {
                    if (!this.password.trim()) {
                        this.passwordError = 'Password is required';
                        return;
                    }

                    this.isVerifying = true;
                    this.passwordError = '';

                    try {
                        const response = await fetch('/api/settings/verify-password', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            body: JSON.stringify({ password: this.password })
                        });

                        const data = await response.json();

                        if (data.verified) {
                            alert('Password verified! Settings would open here.');
                            this.closePasswordModal();
                        } else {
                            this.passwordError = data.message || 'Password verification failed';
                        }
                    } catch (error) {
                        console.error('Verification error:', error);
                        this.passwordError = 'An error occurred. Please try again.';
                    } finally {
                        this.isVerifying = false;
                    }
                }
            };
        }
    </script>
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
            <a href="#" class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-700 text-sm"></i><span>National Dashboard</span>
            </a>

            <!-- Incident Management -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-triangle-exclamation w-5 text-center text-slate-700 text-sm"></i>Incident Management</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Incidents</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-700"></i><span>Report New Incident</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-chart-bar w-4 text-center text-slate-700"></i><span>Incident Reports</span>
                    </a>
                </div>
            </div>

            <!-- Claims Processing -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-file-lines w-5 text-center text-slate-700 text-sm"></i>Claims Processing</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Claims</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-700"></i><span>Submit Claim</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-chart-bar w-4 text-center text-slate-700"></i><span>Claims Reports</span>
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
                    <span class="flex items-center gap-3"><i class="fa-solid fa-person-hiking w-5 text-center text-slate-700 text-sm"></i>Employee Wellness</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-spa w-4 text-center text-slate-700"></i><span>Wellness Programs</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-heart w-4 text-center text-slate-700"></i><span>Wellness Assessments</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-comments w-4 text-center text-slate-700"></i><span>Counseling Sessions</span>
                    </a>
                </div>
            </div>

            <!-- Facilities Management -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-hospital w-5 text-center text-slate-700 text-sm"></i>Facilities Management</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Facilities</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-plus w-4 text-center text-slate-700"></i><span>Add/Edit Facility</span>
                    </a>
                </div>
            </div>

            <!-- User Administration -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-users w-5 text-center text-slate-700 text-sm"></i>User Administration</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-list w-4 text-center text-slate-700"></i><span>All Users</span>
                    </a>
                    <a href="<?php echo e(route('admin.roles.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-shield w-4 text-center text-slate-700"></i><span>Roles</span>
                    </a>
                    <a href="<?php echo e(route('admin.permissions.index')); ?>" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-key w-4 text-center text-slate-700"></i><span>Permissions</span>
                    </a>
                </div>
            </div>

            <!-- System Settings -->
            <div x-data="{ open: false }" class="space-y-1">
                <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2.5 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-[#1bb74d] transition-all font-medium text-[13px]">
                    <span class="flex items-center gap-3"><i class="fa-solid fa-gear w-5 text-center text-slate-700 text-sm"></i>System Settings</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
                </button>
                <div x-show="open" class="space-y-1 pl-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-sliders w-4 text-center text-slate-700"></i><span>General Settings</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-clock-rotate-left w-4 text-center text-slate-700"></i><span>Audit Logs</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2 mx-2 rounded-lg text-slate-600 hover:bg-slate-50 border-l-[3px] border-transparent hover:border-slate-300 transition-all text-[12px]">
                        <i class="fa-solid fa-cloud-arrow-up w-4 text-center text-slate-700"></i><span>Backup & Maintenance</span>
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
                <div class="relative" x-data="settingsMenu()">
                    <button @click="settingsOpen = !settingsOpen" class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-colors" title="System Settings">
                        <i class="fa-solid fa-gear text-sm"></i>
                    </button>

                    <!-- Backdrop -->
                    <div x-show="settingsOpen" @click="settingsOpen = false" class="fixed inset-0 z-40"></div>

                    <!-- Settings Dropdown -->
                    <div x-show="settingsOpen" class="absolute right-0 mt-2 w-56 bg-white rounded-lg border border-border shadow-lg z-50" x-transition>
                        <div class="p-4 border-b border-border bg-slate-50">
                            <p class="text-[13px] font-semibold text-navy">System Settings</p>
                        </div>

                        <div class="p-2 space-y-1">
                            <button @click="openPasswordModal()" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-sliders text-slate-400 w-4"></i>
                                <span>System Configuration</span>
                            </button>
                            <button @click="openPasswordModal()" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-users text-slate-400 w-4"></i>
                                <span>User Management</span>
                            </button>
                            <button @click="openPasswordModal()" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-clock-rotate-left text-slate-400 w-4"></i>
                                <span>Audit Logs</span>
                            </button>
                            <button @click="openPasswordModal()" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-heartbeat text-slate-400 w-4"></i>
                                <span>System Health</span>
                            </button>
                            <button @click="openPasswordModal()" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded transition-colors">
                                <i class="fa-solid fa-circle-question text-slate-400 w-4"></i>
                                <span>Help & Documentation</span>
                            </button>
                        </div>
                    </div>

                    <!-- Password Verification Modal -->
                    <div x-show="passwordModalOpen" class="fixed inset-0 bg-black/50 flex items-center justify-center z-60" x-transition>
                        <div class="bg-white rounded-lg border border-border shadow-lg max-w-sm w-full mx-4" @click.stop>
                            <div class="p-6 border-b border-border">
                                <p class="text-[15px] font-semibold text-navy">Verify Your Password</p>
                                <p class="text-[12px] text-slate-500 mt-1">Enter your password to access system settings</p>
                            </div>

                            <div class="p-6 space-y-4">
                                <div>
                                    <label class="block text-[13px] font-semibold text-navy mb-2">Password</label>
                                    <input 
                                        type="password" 
                                        x-model="password"
                                        @keydown.enter="verifyPassword()"
                                        placeholder="Enter your password"
                                        class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent"
                                    >
                                    <div x-show="passwordError" class="text-[12px] text-red-600 mt-2" x-text="passwordError"></div>
                                </div>
                            </div>

                            <div class="p-6 border-t border-border flex gap-3 justify-end">
                                <button @click="closePasswordModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                    Cancel
                                </button>
                                <button @click="verifyPassword()" :disabled="isVerifying" class="px-4 py-2 text-sm font-medium text-white bg-brand hover:bg-brand-dark rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="!isVerifying">Verify</span>
                                    <span x-show="isVerifying" class="flex items-center gap-2">
                                        <i class="fa-solid fa-spinner fa-spin text-xs"></i>
                                        Verifying...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative" x-data="{ notificationsOpen: false }">
                    <button @click="notificationsOpen = !notificationsOpen" class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 transition-colors relative">
                        <i class="fa-solid fa-bell text-sm"></i>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadNotificationsCount > 0): ?>
                            <span class="absolute top-1.5 right-1.5 w-5 h-5 bg-red-500 rounded-full ring-2 ring-white flex items-center justify-center text-white text-[10px] font-bold">
                                <?php echo e($unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount); ?>

                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>

                    <!-- Backdrop -->
                    <div x-show="notificationsOpen" @click="notificationsOpen = false" class="fixed inset-0 z-40"></div>

                    <!-- Notifications Dropdown -->
                    <div x-show="notificationsOpen" class="absolute right-0 mt-2 w-80 bg-white rounded-lg border border-border shadow-lg z-50 max-h-96 overflow-hidden flex flex-col" x-transition>
                        <div class="p-4 border-b border-border bg-slate-50 flex items-center justify-between">
                            <h3 class="text-[14px] font-semibold text-navy">Notifications</h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadNotificationsCount > 0): ?>
                                <span class="text-[11px] font-bold bg-red-100 text-red-600 px-2 py-1 rounded-full"><?php echo e($unreadNotificationsCount); ?> New</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="overflow-y-auto flex-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="p-4 border-b border-border hover:bg-slate-50 transition-colors <?php if(is_null($notification->read_at)): ?> bg-blue-50 <?php endif; ?>">
                                    <div class="flex gap-3">
                                        <div class="w-2 h-2 rounded-full <?php if(is_null($notification->read_at)): ?> bg-blue-500 <?php else: ?> bg-slate-300 <?php endif; ?> mt-2 flex-shrink-0"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-[13px] font-semibold text-navy"><?php echo e($notification->data['title'] ?? 'Notification'); ?></p>
                                            <p class="text-[12px] text-slate-600 mt-1"><?php echo e($notification->data['message'] ?? ''); ?></p>
                                            <p class="text-[11px] text-slate-400 mt-2"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <div class="p-8 text-center">
                                    <i class="fa-solid fa-bell-slash text-slate-300 text-3xl mb-2 block"></i>
                                    <p class="text-sm text-slate-500">No notifications</p>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->count() > 0): ?>
                            <div class="p-3 border-t border-border bg-slate-50 text-center">
                                <a href="#" class="text-[12px] font-semibold text-brand hover:underline">View all notifications</a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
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
                        <h1 class="text-[15px] font-bold text-navy tracking-wide">NATIONAL DASHBOARD</h1>
                        <p class="text-[12px] text-slate-400 mt-0.25">REAL-TIME OVERVIEW OF KEY METRICS</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-3.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-sm"><i class="fa-regular fa-calendar text-slate-400"></i>Last 30 days<i class="fa-solid fa-chevron-down text-slate-400 ml-1 text-xs"></i></button>
                        <button class="flex items-center gap-2 px-3.5 py-1.5 bg-[#0d7a3d] text-white rounded-lg text-xs font-medium hover:bg-[#0a5f30] transition-colors shadow-sm"><i class="fa-solid fa-file-export text-xs"></i>Export Report</button>
                    </div>
                </div>

                <div class="h-px w-full bg-border"></div>

                <!-- Row 1: 5-col key metrics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-hospital text-[#0d7a3d]"></i><span class="text-[13px] font-medium">Total Facilities</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e(number_format($totalFacilities)); ?></p>
                        <p class="text-[12px] font-semibold text-[#0d7a3d] mt-2 flex items-center gap-1"><i class="fa-solid fa-circle-check text-xs"></i><?php echo e(number_format($activeFacilities)); ?> Active</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-triangle-exclamation text-amber-500"></i><span class="text-[13px] font-medium">Total Incidents</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e(number_format($totalIncidents)); ?></p>
                        <p class="text-[12px] font-semibold text-amber-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up text-xs"></i><?php echo e(number_format($recentIncidents)); ?> This Month</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-file-lines text-[#0d7a3d]"></i><span class="text-[13px] font-medium">Total Claims</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e(number_format($totalClaims)); ?></p>
                        <p class="text-[12px] font-semibold text-pink-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-clock text-xs"></i><?php echo e(number_format($pendingClaims)); ?> Pending</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-users text-blue-500"></i><span class="text-[13px] font-medium">Total Users</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e(number_format($totalEmployees)); ?></p>
                        <p class="text-[12px] font-semibold mt-2"><span class="text-emerald-600">Active <?php echo e(number_format($activeEmployees)); ?></span> | <span class="text-amber-600">Pending <?php echo e(number_format($pendingEmployees)); ?></span></p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-default">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-magnifying-glass text-indigo-500"></i><span class="text-[13px] font-medium">Investigations</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight"><?php echo e(number_format($totalInvestigations)); ?></p>
                        <p class="text-[12px] font-semibold text-indigo-600 mt-2 flex items-center gap-1"><i class="fa-solid fa-spinner text-xs"></i><?php echo e(number_format($ongoingInvestigations)); ?> Ongoing</p>
                    </div>
                </div>


                <!-- Analytics & trends -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">ANALYTICS & TRENDS</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Incident type breakdown -->
                    <div class="lg:col-span-2 bg-white rounded-xl border border-border shadow-sm p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-[15px] font-semibold text-navy">Incident Type Breakdown</h3>
                                <p class="text-[12px] text-slate-400 mt-0.5">Share of reported incidents by category</p>
                            </div>
                            <button class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-ellipsis text-sm"></i></button>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5"><span class="font-medium text-slate-700">Exposure Incidents</span><span class="font-semibold text-navy"><?php echo e($exposureIncidentsCount); ?></span></div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-brand rounded-full" style="width:<?php echo e($exposureIncidentsPercent); ?>%"></div></div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5"><span class="font-medium text-slate-700">Injury Cases</span><span class="font-semibold text-navy"><?php echo e($injuryCasesCount); ?></span></div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-brand-light rounded-full" style="width:<?php echo e($injuryCasesPercent); ?>%"></div></div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5"><span class="font-medium text-slate-700">Occupational Disease</span><span class="font-semibold text-navy"><?php echo e($occupationalDiseaseCount); ?></span></div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden"><div class="h-full bg-teal-400 rounded-full" style="width:<?php echo e($occupationalDiseasePercent); ?>%"></div></div>
                            </div>
                        </div>
                    </div>
                    <!-- Provincial breakdown with Incident Statistics -->
                    <div class="bg-white rounded-xl border border-border shadow-sm p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-[15px] font-semibold text-navy">Incident Statistics</h3>
                            <button class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-ellipsis text-sm"></i></button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-lg bg-rose-50 border border-rose-100 p-4 relative overflow-hidden flex flex-col justify-between h-24">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-rose-500"></div>
                                <p class="text-[11px] text-rose-600 font-semibold tracking-wide uppercase pl-2">Pending</p>
                                <p class="text-3xl font-bold text-rose-600 tracking-tight pl-2"><?php echo e(number_format($pendingIncidents)); ?></p>
                            </div>
                            <div class="rounded-lg bg-amber-50 border border-amber-100 p-4 relative overflow-hidden flex flex-col justify-between h-24">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500"></div>
                                <p class="text-[11px] text-amber-600 font-semibold tracking-wide uppercase pl-2">Under Investigation</p>
                                <p class="text-3xl font-bold text-amber-600 tracking-tight pl-2"><?php echo e(number_format($underInvestigation)); ?></p>
                            </div>
                            <div class="rounded-lg bg-emerald-50 border border-emerald-100 p-4 relative overflow-hidden flex flex-col justify-between h-24">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand"></div>
                                <p class="text-[11px] text-brand font-semibold tracking-wide uppercase pl-2">Resolved</p>
                                <p class="text-3xl font-bold text-brand tracking-tight pl-2"><?php echo e(number_format($resolvedIncidents)); ?></p>
                            </div>
                            <div class="rounded-lg bg-indigo-50 border border-indigo-100 p-4 relative overflow-hidden flex flex-col justify-between h-24">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-indigo-500"></div>
                                <p class="text-[11px] text-indigo-600 font-semibold tracking-wide uppercase pl-2">Investigation Rate</p>
                                <p class="text-3xl font-bold text-indigo-600 tracking-tight pl-2"><?php echo e($investigationRate); ?><span class="text-lg">%</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top facilities + activity -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">ACTIVE PROFILES</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-1 gap-6">
                    <div class="lg:col-span-2 bg-white rounded-xl border border-border shadow-sm overflow-hidden">
                        <div class="p-6 pb-4 flex items-center justify-between">
                            <h3 class="text-[15px] font-semibold text-navy">Active Users in System</h3>
                            <span class="text-[12px] font-bold bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full"><?php echo e($totalActiveUsers); ?> Active</span>
                        </div>
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[12px] font-semibold text-slate-400 uppercase tracking-wide border-y border-border bg-slate-50/60">
                                    <th class="py-3 px-6">Full Name</th>
                                    <th class="py-3 px-6">Facility</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-6">Session Duration</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activeUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-6 font-medium text-navy"><?php echo e($user->first_name); ?> <?php echo e($user->last_name); ?></td>
                                        <td class="py-3.5 px-6 text-slate-600"><?php echo e($user->facility?->name ?? 'N/A'); ?></td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-brand">
                                                <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                                                <?php echo e(ucfirst($user->status)); ?>

                                            </span>
                                        </td>
                                        <td class="py-3.5 px-6 text-slate-600 text-[12px]">
                                            <div class="font-mono"><?php echo e($user->session_duration); ?></div>
                                            <div class="text-[11px] text-slate-400"><?php echo e($user->login_time_human); ?></div>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <tr>
                                        <td colspan="4" class="py-4 px-6 text-center text-slate-500">No active users</td>
                                    </tr>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bottom metrics cluster -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">CLAIMS SUMMARY</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white rounded-xl border border-border shadow-sm p-6">
                        <h3 class="text-[15px] font-semibold text-navy mb-4">Claims by Status</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <?php
                                $approved = $claimsByStatus['approved'] ?? null;
                                $pending = $claimsByStatus['submitted'] ?? $claimsByStatus['pending'] ?? null;
                                $rejected = $claimsByStatus['rejected'] ?? null;
                            ?>
                            <div class="rounded-lg bg-emerald-50/60 border border-emerald-100 p-4 relative overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand"></div>
                                <p class="text-[11px] text-brand font-semibold tracking-wide uppercase pl-2">Approved</p>
                                <p class="text-3xl font-bold text-navy tracking-tight mt-1 pl-2"><?php echo e(number_format($approved ? $approved->total : 0)); ?></p>
                            </div>
                            <div class="rounded-lg bg-amber-50/60 border border-amber-100 p-4 relative overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500"></div>
                                <p class="text-[11px] text-amber-600 font-semibold tracking-wide uppercase pl-2">Pending</p>
                                <p class="text-3xl font-bold text-navy tracking-tight mt-1 pl-2"><?php echo e(number_format($pending ? $pending->total : 0)); ?></p>
                            </div>
                            <div class="rounded-lg bg-rose-50/60 border border-rose-100 p-4 relative overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-rose-500"></div>
                                <p class="text-[11px] text-rose-600 font-semibold tracking-wide uppercase pl-2">Rejected</p>
                                <p class="text-3xl font-bold text-navy tracking-tight mt-1 pl-2"><?php echo e(number_format($rejected ? $rejected->total : 0)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System health -->
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-1 h-5 bg-[#0d7a3d] rounded-full"></span>
                    <h2 class="text-[13px] font-bold text-navy tracking-wide">SYSTEM HEALTH & PERFORMANCE</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-gauge-high text-[#0d7a3d]"></i><span class="text-[13px] font-medium">API Response Time</span></div>
                        <p class="text-3xl font-bold text-navy tracking-tight"><?php echo e($systemHealth['api_response_time']); ?></p>
                        <p class="text-[12px] font-semibold text-[#0d7a3d] mt-2">Average response time</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-database text-[#0d7a3d]"></i><span class="text-[13px] font-medium">Database Status</span></div>
                        <p class="text-3xl font-bold text-[#0d7a3d] tracking-tight flex items-center gap-2"><i class="fa-solid fa-circle-check text-2xl"></i><?php echo e(ucfirst($systemHealth['database_status'])); ?></p>
                        <p class="text-[12px] font-medium text-slate-400 mt-2">All systems operational</p>
                    </div>
                    <div class="bg-white rounded-xl border border-border p-5 shadow-sm">
                        <div class="flex items-center gap-2 text-slate-500 mb-3"><i class="fa-solid fa-cloud-arrow-up text-[#0d7a3d]"></i><span class="text-[13px] font-medium">Data Backup</span></div>
                        <p class="text-3xl font-bold text-navy tracking-tight"><?php echo e($systemHealth['last_backup']); ?></p>
                        <p class="text-[12px] font-semibold text-[#0d7a3d] mt-2">Last successful backup</p>
                    </div>
                </div>

                <footer id="footer" class="pt-6 pb-4 text-center border-t border-border mt-2">
                    <p class="text-[12px] text-slate-400 font-medium">© 2026 Health Service Commission of Zimbabwe. All rights reserved.</p>
                </footer>
            </div>
        </main>
    </div>
</body>
</html><?php /**PATH D:\hsc-ohsew-system\resources\views/dashboards/national.blade.php ENDPATH**/ ?>