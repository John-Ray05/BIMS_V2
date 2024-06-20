<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 fixed top-0 w-full z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl">
        <div class="flex justify-between h-20 space-x-96">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo container="flex" titlefluid="grid" logo="w-12 mx-2"
                            title="font-bold text-base" subtitle="text-xs leading-tight" />
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="flex-end hidden sm-custom:flex sm-custom:items-center">
            <div class="hidden sm-custom:flex sm-custom:items-center">
                <div class="shrink-0 items-center">
                    Today is {{ date('l - F j, Y') }}
                </div>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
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
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="mr-5 flex items-center sm-custom:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden sm-custom:hidden">
        <div class="overflow-y-auto h-screen">
            @if(auth()->user()->hasRole('new'))
                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('newUser')" :active="request()->routeIs('newUser')">
                        {{ __('Welcome') }}
                    </x-responsive-nav-link>
                </div>
            @else
                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                </div>

                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('demographics.view')" :active="request()->routeIs('demographics.view')">
                        {{ __('Demographics') }}
                    </x-responsive-nav-link>
                </div>

                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('maps.index')" :active="request()->routeIs('maps.index')">
                        {{ __('Geomapping') }}
                    </x-responsive-nav-link>
                </div>
                @if(auth()->user()->hasRole('admin', 'viewer'))
                                <div class="pt-2 pb-3 space-y-1">
                                    <x-responsive-nav-link :href="route('requests.list')" :active="request()->routeIs('requests.list')">
                                        {{ __('Requests') }}
                                    </x-responsive-nav-link>
                                </div>

                                {{-- Certificates --}}
                                <div>
                                    @if(auth()->user()->hasRole('admin'))

                                        <div class="pt-2 pb-3 space-y-1">
                                            <x-responsive-nav-link :href="route('certificates.list')" :active="request()->routeIs('certificates.list')">
                                                {{ __('Certificates') }}
                                            </x-responsive-nav-link>
                                        </div>

                                        <div class="pt-2 pb-3 space-y-1">
                                            <x-responsive-nav-link :href="route('clearance.list')" :active="request()->routeIs('clearance.list')">
                                                {{ __('Clearances') }}
                                            </x-responsive-nav-link>
                                        </div>

                                        <div class="pt-2 pb-3 space-y-1">
                                            <x-responsive-nav-link :href="route('permit.list')" :active="request()->routeIs('permit.list')">
                                                {{ __('Permits') }}
                                            </x-responsive-nav-link>
                                        </div>
                                    @endif
                                </div>


                                <div class="pt-2 pb-3 space-y-1">
                                    <x-responsive-nav-link :href="route('complaints.list')" :active="request()->routeIs('complaints.list')">
                                        {{ __('Complaints') }}
                                    </x-responsive-nav-link>
                                </div>
                                <div class="pt-2 pb-3 space-y-1">
                                    <x-responsive-nav-link :href="route('projects.list')" :active="request()->routeIs('projects.list')">
                                        {{ __('Projects') }}
                                    </x-responsive-nav-link>
                                </div>
                @endif
                
                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('residents.list')" :active="request()->routeIs('residents.list')">
                        {{ __('Residents') }}
                    </x-responsive-nav-link>
                </div>
                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('households.list')" :active="request()->routeIs('households.list')">
                        {{ __('Households') }}
                    </x-responsive-nav-link>
                </div>

                @if(auth()->user()->hasRole('admin'))
                    <div class="pt-2 pb-3 space-y-1">
                        <x-responsive-nav-link :href="route('users.list')" :active="request()->routeIs('users.list')">
                            {{ __('Users') }}
                        </x-responsive-nav-link>
                    </div>
                @endif    

                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('staffs.list')" :active="request()->routeIs('staffs.list')">
                        {{ __('Barangay Staff') }}
                    </x-responsive-nav-link>
                </div>

                @if(auth()->user()->hasRole('admin', 'viewer'))
                    <div class="pt-2 pb-3 space-y-1">
                        <x-responsive-nav-link :href="route('occupations.list')" :active="request()->routeIs('occupations.list')">
                            {{ __('Occupations') }}
                        </x-responsive-nav-link>
                    </div>
                @endif 
            @endif

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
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
    </div>
</nav>
