<header class="sticky top-0 z-30 flex items-center justify-between w-full h-20 px-6 bg-white border-b border-gray-200 shadow-sm">
    
    {{-- Kiri: Hamburger Menu & Judul --}}
    <div class="flex items-center gap-4">
        {{-- Tombol Toggle Sidebar (Mobile) --}}
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-gray-500 bg-gray-100 rounded-lg lg:hidden hover:text-gray-700 focus:outline-none">
            <i class="fas fa-bars text-xl"></i>
        </button>

        {{-- Breadcrumb / Judul Halaman --}}
        <h2 class="text-xl font-bold text-gray-800 hidden sm:block">
            {{ $header_title ?? 'Dashboard Overview' }}
        </h2>
    </div>

    {{-- Kanan: User Profile Dropdown --}}
    <div class="flex items-center gap-4" x-data="{ openProfile: false }">
        
        {{-- Nama User & Role --}}
        <div class="hidden md:flex flex-col items-end mr-2">
            <span class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</span>
            <span class="text-xs text-green-600 bg-green-100 px-2 py-0.5 rounded-full uppercase tracking-wider font-semibold">Administrator</span>
        </div>

        {{-- Avatar & Dropdown --}}
        <div class="relative">
            <button @click="openProfile = !openProfile" class="flex items-center gap-2 focus:outline-none">
                <img class="w-10 h-10 rounded-full object-cover border-2 border-green-500 p-0.5 shadow-sm" 
                     src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0B7A42&color=fff" 
                     alt="User Avatar">
                <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200" :class="openProfile ? 'rotate-180' : ''"></i>
            </button>

            {{-- Dropdown Menu --}}
            <div x-show="openProfile" 
                 @click.away="openProfile = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 w-48 mt-2 origin-top-right bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50" x-cloak>
                
                <div class="py-1">
                    <div class="px-4 py-2 border-b border-gray-100 md:hidden">
                        <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-green-600">Administrator</p>
                    </div>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-green-700">
                        <i class="fas fa-user-cog mr-2"></i> Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>