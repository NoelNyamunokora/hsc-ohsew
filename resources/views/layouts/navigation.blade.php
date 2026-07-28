<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="flex justify-between h-16 items-stretch">
        <!-- Left side: Logo and Brand -->
        <div class="flex items-center px-4 sm:px-6 lg:px-8">
            <div class="shrink-0 flex items-center gap-3">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                <span class="text-lg font-semibold text-gray-800 whitespace-nowrap">Health Service Commission</span>
            </div>

            <!-- Navigation Links (desktop) -->
            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @unless(Auth::user()->hasRole('Supervisor') || Auth::user()->hasRole('Matron') || Auth::user()->hasRole('Sister-in-Charge') || Auth::user()->hasRole('Medical Practitioner') || Auth::user()->hasRole('Occupational Health Officer') || Auth::user()->hasRole('District Administrator') || Auth::user()->hasRole('HR Officer') || Auth::user()->hasRole('NSSA Claims Officer') || Auth::user()->hasRole('Provincial Administrator') || Auth::user()->hasRole('National Administrator'))
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endunless

                    {{-- Occupational Health Officer --}}
                    @if(Auth::user()->hasRole('Occupational Health Officer'))
                        <x-nav-link :href="route('oh.dashboard')" :active="request()->routeIs('oh.*')">
                            {{ __('Occupational Health') }}
                        </x-nav-link>
                    @endif

                    {{-- District Administrator: Investigations --}}
                    @if(Auth::user()->hasRole('District Administrator'))
                        <x-nav-link :href="route('provincial.dashboard')" :active="request()->routeIs('provincial.*')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endif

                    {{-- NSSA Claims Officer --}}
                    @if(Auth::user()->hasRole('NSSA Claims Officer'))
                        <x-nav-link :href="route('nssa.dashboard')" :active="request()->routeIs('nssa.*')">
                            {{ __('NSSA Claims') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Notifications Bell -->
                <x-dropdown align="right" width="80">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150 relative">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @php $unreadCount = Auth::user()->unreadNotifications->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @php $notifications = Auth::user()->notifications()->latest()->limit(5)->get(); @endphp
                        
                        @if($notifications->count() > 0)
                            <div class="max-h-96 overflow-y-auto">
                                @foreach($notifications as $notification)
                                    <div class="px-4 py-3 border-b hover:bg-gray-50">
                                        <p class="text-sm text-gray-900">{{ $notification->data['message'] ?? 'New notification' }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="px-4 py-2 border-t bg-gray-50">
                                <a href="{{ route('notifications.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                    View All Notifications
                                </a>
                            </div>
                        @else
                            <div class="px-4 py-6 text-center">
                                <p class="text-sm text-gray-500">No notifications</p>
                            </div>
                        @endif
                    </x-slot>
                </x-dropdown>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->full_name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden px-4 sm:px-6 lg:px-8">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @unless(Auth::user()->hasRole('Supervisor') || Auth::user()->hasRole('Matron') || Auth::user()->hasRole('Sister-in-Charge') || Auth::user()->hasRole('Medical Practitioner') || Auth::user()->hasRole('Occupational Health Officer') || Auth::user()->hasRole('District Administrator') || Auth::user()->hasRole('HR Officer') || Auth::user()->hasRole('NSSA Claims Officer') || Auth::user()->hasRole('Provincial Administrator') || Auth::user()->hasRole('National Administrator'))
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endunless

            @if(Auth::user()->hasRole('Supervisor') || Auth::user()->hasRole('Matron') || Auth::user()->hasRole('Sister-in-Charge'))
                <x-responsive-nav-link :href="route('supervisor.dashboard')" :active="request()->routeIs('supervisor.*')">
                    {{ __('Verification Desk') }}
                </x-responsive-nav-link>
            @endif

            {{-- Medical Practitioner (mobile) --}}
            @if(Auth::user()->hasRole('Medical Practitioner'))
                <x-responsive-nav-link :href="route('medical.dashboard')" :active="request()->routeIs('medical.*')">
                    {{ __('Medical Dashboard') }}
                </x-responsive-nav-link>
            @endif

            {{-- District Medical Officer (mobile) --}}
            @if(Auth::user()->hasRole('District Medical Officer'))
                <x-responsive-nav-link :href="route('district.dashboard')" :active="request()->routeIs('district.*')">
                    {{ __('District Dashboard') }}
                </x-responsive-nav-link>
            @endif

            {{-- Occupational Health Officer (mobile) --}}
            @if(Auth::user()->hasRole('Occupational Health Officer'))
                <x-responsive-nav-link :href="route('oh.dashboard')" :active="request()->routeIs('oh.*')">
                    {{ __('Occupational Health') }}
                </x-responsive-nav-link>
            @endif

            {{-- District Administrator: Investigations (mobile) --}}
            @if(Auth::user()->hasRole('District Administrator'))
                <x-responsive-nav-link :href="route('provincial.dashboard')" :active="request()->routeIs('provincial.*')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif

            {{-- HR Officer (mobile) --}}
            @if(Auth::user()->hasRole('HR Officer'))
                <x-responsive-nav-link :href="route('hr.dashboard')" :active="request()->routeIs('hr.*')">
                    {{ __('HR Dashboard') }}
                </x-responsive-nav-link>
            @endif

            {{-- NSSA Claims Officer (mobile) --}}
            @if(Auth::user()->hasRole('NSSA Claims Officer'))
                <x-responsive-nav-link :href="route('nssa.dashboard')" :active="request()->routeIs('nssa.*')">
                    {{ __('NSSA Claims') }}
                </x-responsive-nav-link>
            @endif

            {{-- Admin: User, Roles & Permissions Management (mobile) --}}
            @if(Auth::user()->hasRole('National Administrator') || Auth::user()->hasRole('District Administrator'))
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                    {{ __('Roles') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.permissions.index')" :active="request()->routeIs('admin.permissions.*')">
                    {{ __('Permissions') }}
                </x-responsive-nav-link>
            @endif

            {{-- Provincial Administrator (mobile) --}}
            @if(Auth::user()->hasRole('Provincial Administrator'))
                <x-responsive-nav-link :href="route('provincial.dashboard')" :active="request()->routeIs('provincial.*')">
                    {{ __('Provincial Dashboard') }}
                </x-responsive-nav-link>
            @endif

            {{-- Provincial Medical Director (mobile) --}}
            @if(Auth::user()->hasRole('Provincial Medical Director'))
                <x-responsive-nav-link :href="route('provincial.dashboard')" :active="request()->routeIs('provincial.*')">
                    {{ __('Provincial Dashboard') }}
                </x-responsive-nav-link>
            @endif

            {{-- Director of HR (mobile) --}}
            @if(Auth::user()->hasRole('Director of HR'))
                <x-responsive-nav-link :href="route('ministry-hr.dashboard')" :active="request()->routeIs('ministry-hr.*')">
                    {{ __('Ministry HR') }}
                </x-responsive-nav-link>
            @endif

        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->full_name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>