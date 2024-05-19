<nav id="sidebar" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700 h-screen fixed top-20">
    <button id="toggleButton" class="focus:outline-none">
        <svg id="burgerIcon" class="h-8 w-8 m-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg id="closeIcon" class="h-8 w-8 m-1 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
    <div class="grid grid-cols-1 text-center bg-white">
        <div class="hidden" id="sidebarContent">
            <!-- Sidebar links -->
            @if(auth()->user()->hasRole('new'))
                <div>
                    <x-nav-link class="w-64" :href="route('newUser')" :active="request()->routeIs('newUser') || strpos(url()->current(), 'newUser') !== false">
                        {{ __('Welcome') }}
                    </x-nav-link>
                </div>
            @else
                <div>
                    <x-nav-link class="w-64" :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>

                <div>
                    <x-nav-link class="w-64" :href="route('demographics.view')" :active="request()->routeIs('demographics.view') || strpos(url()->current(), 'demographics.view') !== false">
                        {{ __('Demographics') }}
                    </x-nav-link>
                </div>

                <div>
                    <x-nav-link class="w-64" :href="route('maps')" :active="request()->routeIs('maps.index') || strpos(url()->current(), 'maps.index') !== false">
                        {{ __('Geographic Maps') }}
                    </x-nav-link>
                </div>

                <div style="padding: 5px;">
                    <hr />
                </div>

                @if(auth()->user()->hasRole('admin', 'viewer'))
                <div>
                    <x-nav-link class="w-64" :href="route('requests.list')" :active="request()->routeIs('requests') || strpos(url()->current(), 'requests') !== false">
                        {{ __('Requests') }}
                    </x-nav-link>
                </div>
                    @if(auth()->user()->hasRole('admin'))
                        <div>
                            <x-nav-link class="w-64" :href="route('certificates.list')" :active="request()->routeIs('certificates') || strpos(url()->current(), 'certificates') !== false">
                                {{ __('Certificates') }}
                            </x-nav-link>
                        </div>

                        <div>
                            <x-nav-link class="w-64" :href="route('clearance.list')" :active="request()->routeIs('clearance') || strpos(url()->current(), 'clearance') !== false">
                                {{ __('Clearances') }}
                            </x-nav-link>
                        </div>

                        <div>
                            <x-nav-link class="w-64" :href="route('permit.list')" :active="request()->routeIs('permit') || strpos(url()->current(), 'permit') !== false">
                                {{ __('Permits') }}
                            </x-nav-link>
                        </div>
                    @endif

                <div>
                    <x-nav-link class="w-64" :href="route('complaints.list')" :active="request()->routeIs('complaints') || strpos(url()->current(), 'complaints') !== false">
                        {{ __('Complaints') }}
                    </x-nav-link>
                </div>

                    <div>
                        <x-nav-link class="w-64" :href="route('projects.list')" :active="request()->routeIs('projects') || strpos(url()->current(), 'projects') !== false">
                            {{ __('Projects') }}
                        </x-nav-link>
                    </div>

                <div style="padding: 5px;">
                    <hr />
                </div>
                @endif
                <div>
                    <x-nav-link class="w-64" :href="route('residents.list')" :active="request()->routeIs('residents') || strpos(url()->current(), 'residents') !== false">
                        {{ __('Resident\'s Profile') }}
                    </x-nav-link>
                </div>

                <div>
                    <x-nav-link class="w-64" :href="route('households.list')" :active="request()->routeIs('households') || strpos(url()->current(), 'households') !== false">
                        {{ __('Households') }}
                    </x-nav-link>
                </div>

                <div style="padding: 5px;">
                    <hr />
                </div>
                @if(auth()->user()->hasRole('admin'))
                    <div>
                        <x-nav-link class="w-64" :href="route('users.list')" :active="request()->routeIs('users') || strpos(url()->current(), 'users') !== false">
                            {{ __('Users') }}
                        </x-nav-link>
                    </div>
                @endif
                <div>
                    <x-nav-link class="w-64" :href="route('staffs.list')" :active="request()->routeIs('staffs') || strpos(url()->current(), 'staffs') !== false">
                        {{ __('Barangay Staff') }}
                    </x-nav-link>
                </div>
                @if(auth()->user()->hasRole('admin', 'viewer'))
                <div>
                    <x-nav-link class="w-64" :href="route('occupations.list')" :active="request()->routeIs('occupations') || strpos(url()->current(), 'occupations') !== false">
                        {{ __('Occupations') }}
                    </x-nav-link>
                </div>
                @endif
            @endif
        </div>
    </div>
</nav>