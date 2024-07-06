<!-- Sidebar Navigation -->
<nav id="sidebar" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700 h-screen fixed top-20 shadow-lg overflow-y-auto sm-custom:block hidden pb-64">
    <button id="toggleButton" class="focus:outline-none">
        <svg id="burgerIcon" class="h-8 w-8 m-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg id="closeIcon" class="h-8 w-8 m-1 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
    <div class="grid grid-cols-1 text-center bg-white dark:bg-gray-800">
        <div class="hidden" id="sidebarContent">
            <!-- Sidebar links -->
            @if(auth()->user()->hasRole('new'))
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('newUser')" :active="request()->routeIs('newUser') || strpos(url()->current(), 'newUser') !== false">
                        <i class="fas fa-user-plus mr-2"></i>{{ __('Welcome') }}
                    </x-nav-link>
                </div>
            @else
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <i class="fas fa-tachometer-alt mr-2"></i>{{ __('Dashboard') }}
                    </x-nav-link>
                </div>
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('demographics.view')" :active="request()->routeIs('demographics.view') || strpos(url()->current(), 'demographics.view') !== false">
                        <i class="fas fa-chart-pie mr-2"></i>{{ __('Demographics') }}
                    </x-nav-link>
                </div>
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('maps.index')" :active="request()->routeIs('maps') || strpos(url()->current(), 'maps') !== false">
                        <i class="fas fa-map-marked-alt mr-2"></i>{{ __('Geomapping') }}
                    </x-nav-link>
                </div>
                <div style="padding: 5px;">
                    <hr />
                </div>
                @if(auth()->user()->hasRole('admin'))
                    <div>
                        <x-nav-link class="w-64 flex items-center" :href="route('requests.list')" :active="request()->routeIs('requests') || strpos(url()->current(), 'requests') !== false">
                            <i class="fas fa-envelope-open-text mr-2"></i>{{ __('Requests') }}
                        </x-nav-link>

                                {{-- Certificates --}}
                        <div>
                            @if(auth()->user()->hasRole('admin'))
                                <div>
                                    <x-nav-link class="w-64 flex items-center" :href="route('cedula.list')" :active="request()->routeIs('cedula') || strpos(url()->current(), 'cedula') !== false">
                                        <i class="fas fa-certificate mr-2"></i>{{ __('Cedula') }}
                                    </x-nav-link>
                                </div>
                                <div>
                                    <x-nav-link class="w-64 flex items-center" :href="route('certificates.list')" :active="request()->routeIs('certificates') || strpos(url()->current(), 'certificates') !== false">
                                        <i class="fas fa-certificate mr-2"></i>{{ __('Certificates') }}
                                    </x-nav-link>
                                </div>
                                <div>
                                    <x-nav-link class="w-64 flex items-center" :href="route('clearance.list')" :active="request()->routeIs('clearance') || strpos(url()->current(), 'clearance') !== false">
                                        <i class="fas fa-clipboard-check mr-2"></i>{{ __('Clearances') }}
                                    </x-nav-link>
                                </div>
                                <div>
                                    <x-nav-link class="w-64 flex items-center" :href="route('permit.list')" :active="request()->routeIs('permit') || strpos(url()->current(), 'permit') !== false">
                                        <i class="fas fa-id-card-alt mr-2"></i>{{ __('Permits') }}
                                    </x-nav-link>
                                </div>
                            @endif
                        </div>
                        <x-nav-link class="w-64 flex items-center" :href="route('complaints.list')" :active="request()->routeIs('complaints') || strpos(url()->current(), 'complaints') !== false">
                            <i class="fas fa-exclamation-triangle mr-2"></i>{{ __('Complaints') }}
                        </x-nav-link>
                        </div>
                @endif
                        @if(auth()->user()->hasRole('admin', 'viewer'))    
                        <div>
                            <x-nav-link class="w-64 flex items-center" :href="route('projects.list')" :active="request()->routeIs('projects') || strpos(url()->current(), 'projects') !== false">
                                <i class="fas fa-project-diagram mr-2"></i>{{ __('Projects') }}
                            </x-nav-link>
                        </div>
             <div style="padding: 5px;">
                        <hr />
                    </div>
                         @endif
                    
                @if(auth()->user()->hasRole('admin', 'bhw')) 
                    <div>
                        <x-nav-link class="w-64 flex items-center" :href="route('residents.list')" :active="request()->routeIs('residents') || strpos(url()->current(), 'residents') !== false">
                            <i class="fas fa-users mr-2"></i>{{ __('Resident\'s Profile') }}
                        </x-nav-link>
                    </div>
                    <div>
                        <x-nav-link class="w-64 flex items-center" :href="route('households.list')" :active="request()->routeIs('households') || strpos(url()->current(), 'households') !== false">
                            <i class="fas fa-home mr-2"></i>{{ __('Households') }}
                        </x-nav-link>
                    </div>
                    <div style="padding: 5px;">
                        <hr />
                    </div>
                @endif
                @if(auth()->user()->hasRole('admin'))
                    <div>
                        <x-nav-link class="w-64 flex items-center" :href="route('users.list')" :active="request()->routeIs('users') || strpos(url()->current(), 'users') !== false">
                            <i class="fas fa-user-shield mr-2"></i>{{ __('Users') }}
                        </x-nav-link>
                    </div>
                @endif
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('staffs.list')" :active="request()->routeIs('staffs') || strpos(url()->current(), 'staffs') !== false">
                        <i class="fas fa-user-tie mr-2"></i>{{ __('Barangay Staff') }}
                    </x-nav-link>
                </div>
                @if(auth()->user()->hasRole('admin', 'bhw'))
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('occupations.list')" :active="request()->routeIs('occupations') || strpos(url()->current(), 'occupations') !== false">
                        <i class="fas fa-briefcase mr-2"></i>{{ __('Occupations') }}
                    </x-nav-link>
                </div>
                @endif
                @if(auth()->user()->hasRole('admin'))
                <div>
                    <x-nav-link class="w-64 flex items-center" :href="route('logs.list')" :active="request()->routeIs('logs') || strpos(url()->current(), 'logs') !== false">
                        <i class="fas fa-briefcase mr-2"></i>{{ __('Logs') }}
                    </x-nav-link>
                </div>
                @endif
            @endif
        </div>
    </div>
</nav>

<!-- Include Font Awesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
    document.getElementById('toggleButton').addEventListener('click', function() {
        document.getElementById('sidebarContent').classList.toggle('hidden');
        document.getElementById('burgerIcon').classList.toggle('hidden');
        document.getElementById('closeIcon').classList.toggle('hidden');
    });
</script>
