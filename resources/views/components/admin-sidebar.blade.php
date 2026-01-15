{{-- Backdrop untuk Mobile --}}
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-cloak></div>

{{-- Sidebar Container --}}
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#064E2E] text-white transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto flex flex-col shadow-2xl">
    
    {{-- Logo Header --}}
    <div class="flex items-center justify-center h-20 bg-[#043b23] border-b border-green-800 shadow-sm">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            {{-- Ganti src dengan logo Anda --}}
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-10 h-10 bg-white rounded-full p-1">
            <div>
                <h1 class="text-lg font-bold leading-none tracking-wide text-yellow-400">ADMIN</h1>
                <span class="text-[10px] text-green-200 tracking-wider">KHAIRUL IMAM</span>
            </div>
        </a>
    </div>

    {{-- Menu Navigasi --}}
    <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-2">
        
        {{-- Label --}}
        <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider mb-2">Main Menu</p>

        {{-- 1. Dashboard --}}
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-[#064E2E] font-bold shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-home w-5 text-center"></i>
            <span>Dashboard</span>
        </a>

        {{-- 2. Artikel (CRUD) --}}
       {{-- 2. Artikel (CRUD) --}}
<a href="{{ route('admin.articles.index') }}" 
   class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.articles*') ? 'bg-yellow-400 text-[#064E2E] font-bold shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
    <i class="fas fa-newspaper w-5 text-center"></i>
    <span>Artikel / Berita</span>
</a>

        {{-- 3. Daftar Pendaftar --}}
        <a href="#" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.pendaftar*') ? 'bg-yellow-400 text-[#064E2E] font-bold shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Data Pendaftar</span>
            {{-- Badge (Contoh) --}}
            <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">New</span>
        </a>

        {{-- Label --}}
        <p class="px-4 text-xs font-semibold text-green-400 uppercase tracking-wider mt-6 mb-2">Settings</p>

        {{-- 4. Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 hover:text-red-400 transition-all duration-200">
                <i class="fas fa-sign-out-alt w-5 text-center"></i>
                <span>Keluar</span>
            </button>
        </form>

    </nav>
</aside>