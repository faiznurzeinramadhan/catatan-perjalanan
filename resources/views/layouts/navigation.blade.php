<nav x-data="{ open: false }" class="bg-gray-900/95 backdrop-blur-md border-b border-gray-700/50 shadow-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group">
                        <div class="flex items-center space-x-3">
                            <!-- Enhanced Logo with glow effect -->
                            <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-cyan-500/50 transition-all duration-300 group-hover:scale-105">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                            </div>
                            <div class="hidden sm:block">
                                <span class="text-xl font-bold bg-gradient-to-r from-cyan-400 to-purple-500 bg-clip-text text-transparent">
                                    Travel Log
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Enhanced Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-300 ease-in-out focus:outline-none
                               {{ request()->routeIs('dashboard') 
                                   ? 'border-cyan-400 text-cyan-400 bg-cyan-400/10 rounded-t-lg' 
                                   : 'border-transparent text-gray-300 hover:text-white hover:border-cyan-400/50 hover:bg-gray-800/50 rounded-lg' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v2"></path>
                        </svg>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.catatan.index')" :active="request()->routeIs('admin.catatan.index')"
                            class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-300 ease-in-out focus:outline-none
                                   {{ request()->routeIs('admin.catatan.index') 
                                       ? 'border-emerald-400 text-emerald-400 bg-emerald-400/10 rounded-t-lg' 
                                       : 'border-transparent text-gray-300 hover:text-white hover:border-emerald-400/50 hover:bg-gray-800/50 rounded-lg' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            {{ __('Kelola Catatan') }}
                        </x-nav-link>
                        
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.index')"
                            class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-300 ease-in-out focus:outline-none
                                   {{ request()->routeIs('admin.users.index') 
                                       ? 'border-purple-400 text-purple-400 bg-purple-400/10 rounded-t-lg' 
                                       : 'border-transparent text-gray-300 hover:text-white hover:border-purple-400/50 hover:bg-gray-800/50 rounded-lg' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            {{ __('Kelola Pengguna') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role === 'user')
                        <x-nav-link :href="route('catatan.index')" :active="request()->routeIs('catatan.index')"
                            class="inline-flex items-center px-4 py-2 border-b-2 text-sm font-medium leading-5 transition duration-300 ease-in-out focus:outline-none
                                   {{ request()->routeIs('catatan.index') 
                                       ? 'border-orange-400 text-orange-400 bg-orange-400/10 rounded-t-lg' 
                                       : 'border-transparent text-gray-300 hover:text-white hover:border-orange-400/50 hover:bg-gray-800/50 rounded-lg' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ __('Catatan Perjalanan') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Enhanced User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Notification Bell (Optional) -->
                <div class="mr-4">
                    <button class="relative p-2 text-gray-400 hover:text-white transition-colors duration-200 hover:bg-gray-800/50 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <!-- Notification Dot -->
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-gray-600/50 text-sm leading-4 font-medium rounded-xl text-gray-300 bg-gray-800/50 hover:text-white hover:bg-gray-700/50 focus:outline-none transition ease-in-out duration-200 hover:border-cyan-500/50 group">
                            <!-- User Avatar -->
                            <div class="w-7 h-7 bg-gradient-to-br from-cyan-500 to-purple-600 rounded-full flex items-center justify-center mr-3 group-hover:scale-105 transition-transform">
                                <span class="text-white text-sm font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                            </div>
                            
                            <div class="flex flex-col items-start">
                                <span class="text-sm">{{ Auth::user()->name }}</span>
                                <span class="text-xs text-gray-400 capitalize">{{ Auth::user()->role }}</span>
                            </div>

                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 transition-transform group-hover:rotate-180" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="flex space-x-2"> 
                            {{-- Link Profil --}}
                            <x-dropdown-link :href="route('profile.edit')" 
                                class="flex items-center px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                    </path>
                                </svg>
                                {{ __('Profil') }}
                            </x-dropdown-link>

                            {{-- Tombol Logout --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" 
                                    class="flex items-center px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                        </path>
                                    </svg>
                                    {{ __('Keluar') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Enhanced Mobile menu button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800/50 focus:outline-none focus:bg-gray-800 focus:text-white transition duration-200 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Enhanced Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-800/95 backdrop-blur-md border-t border-gray-700/50">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="flex items-center w-full pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-200 ease-in-out
                       {{ request()->routeIs('dashboard') 
                           ? 'border-cyan-400 text-cyan-400 bg-cyan-400/10' 
                           : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-700/50 hover:border-cyan-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v2"></path>
                </svg>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.catatan.index')" :active="request()->routeIs('admin.catatan.index')"
                    class="flex items-center w-full pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-200 ease-in-out
                           {{ request()->routeIs('admin.catatan.index') 
                               ? 'border-emerald-400 text-emerald-400 bg-emerald-400/10' 
                               : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-700/50 hover:border-emerald-400' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    {{ __('Kelola Catatan') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.index')"
                    class="flex items-center w-full pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-200 ease-in-out
                           {{ request()->routeIs('admin.users.index') 
                               ? 'border-purple-400 text-purple-400 bg-purple-400/10' 
                               : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-700/50 hover:border-purple-400' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    {{ __('Kelola Pengguna') }}
                </x-responsive-nav-link>
            @endif
            
            @if(Auth::user()->role === 'user')
                <x-responsive-nav-link :href="route('catatan.index')" :active="request()->routeIs('catatan.index')"
                    class="flex items-center w-full pl-3 pr-4 py-2 border-l-4 text-base font-medium transition duration-200 ease-in-out
                           {{ request()->routeIs('catatan.index') 
                               ? 'border-orange-400 text-orange-400 bg-orange-400/10' 
                               : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-700/50 hover:border-orange-400' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ __('Catatan Perjalanan') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Enhanced Mobile User Section -->
        <div class="pt-4 pb-1 border-t border-gray-700/50 bg-gray-800/50">
            <div class="px-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-purple-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </span>
                </div>
                <div>
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
                    <div class="text-xs text-cyan-400 capitalize">{{ Auth::user()->role }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-4">
                <x-responsive-nav-link :href="route('profile.edit')" 
                    class="flex items-center w-full pl-3 pr-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 transition duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {{ __('Profil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" 
                        class="flex items-center w-full pl-3 pr-4 py-2 text-base font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 transition duration-200"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>