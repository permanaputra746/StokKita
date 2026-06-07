<nav x-data="{ open: false }" class="bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20"> <div class="flex items-center">
                
                <div class="shrink-0 flex items-center mr-2 lg:mr-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group decoration-transparent">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-2.5 rounded-xl shadow-md group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold text-gray-800 tracking-wider group-hover:text-blue-600 transition-colors duration-300 hidden md:block">
                            AWAN<span class="text-blue-600">-LAUNDRY EXPRESS</span>
                        </span>
                    </a>
                </div>

                <div class="hidden sm:-my-px sm:flex sm:space-x-4 lg:space-x-6 items-center">
                    
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap hover:-translate-y-0.5 transition-transform duration-200">
                        <span class="mr-1.5 text-lg"></span> {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')" class="whitespace-nowrap hover:-translate-y-0.5 transition-transform duration-200">
                        <span class="mr-1.5 text-lg"></span> {{ __('Transaksi') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('pelanggan.index')" :active="request()->routeIs('pelanggan.*')" class="whitespace-nowrap hover:-translate-y-0.5 transition-transform duration-200">
                        <span class="mr-1.5 text-lg"></span> {{ __('Pelanggan') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('layanan.index')" :active="request()->routeIs('layanan.*')" class="whitespace-nowrap hover:-translate-y-0.5 transition-transform duration-200">
                            <span class="mr-1.5 text-lg"></span> {{ __('Layanan') }}
                        </x-nav-link>

                        <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')" class="whitespace-nowrap hover:-translate-y-0.5 transition-transform duration-200">
                            <span class="mr-1.5 text-lg"></span> {{ __('Laporan') }}
                        </x-nav-link>
                        
                        <x-nav-link :href="route('user.index')" :active="request()->routeIs('user.*')" class="whitespace-nowrap hover:-translate-y-0.5 transition-transform duration-200">
                            <span class="mr-1.5 text-lg"></span> {{ __('Kasir') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-gray-200 text-sm leading-4 font-bold rounded-full text-gray-700 bg-white hover:text-blue-600 hover:bg-blue-50 hover:border-blue-300 hover:shadow-md focus:outline-none transition-all duration-300">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full flex items-center justify-center mr-2 text-sm shadow-inner transform group-hover:rotate-12 transition-transform">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="whitespace-nowrap max-w-[150px] truncate">{{ Auth::user()->name }}</span>
                            <div class="ml-2">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-blue-50 hover:text-blue-600 transition-colors">
                            ⚙️ {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 hover:bg-red-50 transition-colors">
                                🚪 {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-mr-2 flex items-center sm:hidden shrink-0">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-md border-t border-gray-200 shadow-xl absolute w-full z-50">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"> {{ __('Dashboard') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.*')"> {{ __('Transaksi') }}</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('pelanggan.index')" :active="request()->routeIs('pelanggan.*')"> {{ __('Pelanggan') }}</x-responsive-nav-link>

            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('layanan.index')" :active="request()->routeIs('layanan.*')"> {{ __('Layanan') }}</x-responsive-nav-link>
               <x-responsive-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.*')"> {{ __('Laporan') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.index')" :active="request()->routeIs('user.*')">{{ __('Kasir') }}</x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200 bg-gray-50">
            <div class="px-4 flex items-center">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full flex items-center justify-center mr-3 font-bold shadow-inner">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">⚙️ {{ __('Profile') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                        🚪 {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>           