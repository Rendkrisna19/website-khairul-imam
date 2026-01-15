{{-- TOPBAR --}}
<div class="w-full bg-brand-dark text-white text-xs sm:text-sm">
  <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
      <span class="inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a8 8 0 018 8c0 5.25-8 12-8 12S4 15.25 4 10a8 8 0 018-8zm0 10a2 2 0 100-4 2 2 0 000 4z"/></svg>
        Jl. Stm Ujung/suka Teguh Medan, Kota Medan
      </span>
      <a href="tel:02178836327" class="inline-flex items-center gap-1.5 hover:underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15.9 15.9 0 006.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3l3.5 1.2c.5.2.9.7.9 1.2V20a2 2 0 01-2 2C9.4 22 2 14.6 2 5a2 2 0 012-2h2.7c.6 0 1.1.4 1.2.9l1.2 3.5c.1.4 0 .9-.3 1.2l-2.2 2.2z"/></svg>
        0617873038
      </a>
      <a href="mailto:info@sekolah.sch.id" class="inline-flex items-center gap-1.5 hover:underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 00-2 2v1l10 6 10-6V6a2 2 0 00-2-2zm0 6.7l-8 4.8-8-4.8V18a2 2 0 002 2h12a2 2 0 002-2v-7.3z"/></svg>
        smasit.khairulimam2011@gmail.com
      </a>
    </div>
    <div class="hidden sm:flex items-center gap-2">
      <a href="#" class="p-1.5 rounded bg-brand-yellow text-brand-black hover:opacity-90" aria-label="Facebook">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12.06A10 10 0 1010.94 22v-7H8v-3h3v-2.3c0-3 1.8-4.7 4.5-4.7 1.3 0 2.6.24 2.6.24v3h-1.5c-1.5 0-2 .93-2 1.9V12h3.4l-.54 3h-2.86v7A10 10 0 0022 12.06z"/></svg>
      </a>
      <a href="#" class="p-1.5 rounded bg-brand-yellow text-brand-black hover:opacity-90" aria-label="Instagram">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 5a5 5 0 100 10 5 5 0 000-10zm6-1a1 1 0 100 2 1 1 0 000-2z"/></svg>
      </a>
      <a href="#" class="p-1.5 rounded bg-brand-yellow text-brand-black hover:opacity-90" aria-label="YouTube">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 7.2a4 4 0 00-2.8-2.9C18.6 3.6 12 3.6 12 3.6s-6.6 0-8.7.7A4 4 0 00.5 7.2 41.7 41.7 0 000 12a41.7 41.7 0 00.5 4.8 4 4 0 002.8 2.9c2.1.7 8.7.7 8.7.7s6.6 0 8.7-.7a4 4 0 002.8-2.9A41.7 41.7 0 0024 12a41.7 41.7 0 00-.5-4.8zM9.6 15.2V8.8L15.8 12l-6.2 3.2z"/></svg>
      </a>
    </div>
  </div>
</div>

{{-- NAVBAR --}}
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-green-100" x-data="{ mobileOpen:false }">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center justify-between h-16">
      {{-- Logo --}}
      <a href="{{ url('/') }}" class="flex items-center gap-3">
        <img src="{{ asset('logo.png') }}" class="h-10 w-10 object-contain" alt="Logo">
        <div class="leading-tight">
          <p class="text-sm font-semibold text-brand-dark">KHAIRUL IMAM</p>
          <p class="text-[11px] -mt-0.5 text-brand-green/90">Islamic School</p>
        </div>
      </a>

      {{-- Desktop menu --}}
      <nav class="hidden lg:flex items-center gap-1">
        @php
          $linkBase = 'px-3.5 py-2 rounded-md text-[15px] font-medium text-brand-green hover:bg-green-50 hover:text-brand-dark transition';
          $dropWrap = 'absolute left-0 mt-2 w-56 rounded-lg border border-green-100 bg-white shadow-lg';
          $dropItem = 'block px-4 py-2.5 text-sm hover:bg-green-50 hover:text-brand-dark';
        @endphp

        {{-- Beranda (dropdown) --}}
        <div x-data="{open:false}" class="relative">
          <button @mouseenter="open=true" @mouseleave="open=false" @click="open=!open"
                  class="{{ $linkBase }} inline-flex items-center gap-1">
            Beranda
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </button>
          <div x-show="open" x-transition.origin.top.left @mouseenter="open=true" @mouseleave="open=false" class="{{ $dropWrap }}">
            <a href="{{ route('kepala-sekolah.index') }}" class="{{ $dropItem }}">Sambutan</a>
            <a href="{{ route('visi-misi-dan-skl.index') }}" class="{{ $dropItem }}">Visi Misi Yayasan Khairul Imam</a>
            <a href="{{ route('fasilitas') }}" class="{{ $dropItem }}">Fasilitas</a>
            <a href="{{ route('mengapa') }}" class="{{ $dropItem }}">Mengapa Memilih Khairul Imam</a>
            <a href="{{ route('sejarah') }}" class="{{ $dropItem }}">Sejarah</a>
            <a href="/404" class="{{ $dropItem }}">Struktur Yayasan</a>
          </div>  
        </div>

        {{-- Profil --}}
        <div x-data="{ open: false }" class="relative">
            <button @mouseenter="open = true" @mouseleave="open = false" @click="open = !open" class="{{ $linkBase }} inline-flex items-center gap-1">
                Profil
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-transition.origin.top.left @mouseenter="open = true" @mouseleave="open = false" class="{{ $dropWrap }}" style="display: none;">
                
                {{-- 1. Loop untuk Sekolah (RA-SMA) - Tetap 3 Menu --}}
                @foreach(['RA-TPA-MDTA' => 'ra', 'TK' => 'tk', 'SD' => 'sd', 'SMP' => 'smp', 'SMA' => 'sma'] as $label => $slug)
                <div x-data="{ subOpen: false }" class="relative">
                    <div @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropItem }} flex justify-between items-center cursor-pointer">
                        <span>{{ $label }}</span> 
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <div x-show="subOpen" x-transition.origin.top.left @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropWrap }} !absolute !left-full !top-0 !mt-0 ml-1" style="display: none;">
                        <a href="{{ route('profile.'.$slug.'.sambutan') }}" class="{{ $dropItem }}">Sambutan Kepala Sekolah</a>
                        <a href="{{ route('profile.'.$slug.'.struktur') }}" class="{{ $dropItem }}">Struktur Unit</a>
                        <a href="{{ route('profile.'.$slug.'.visi-misi') }}" class="{{ $dropItem }}">Visi Misi</a>
                    </div>
                </div>
                @endforeach

                {{-- 2. Menu Khusus Pegawai - Hanya 2 Menu --}}
                <div x-data="{ subOpen: false }" class="relative">
                    <div @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropItem }} flex justify-between items-center cursor-pointer">
                        <span>Pegawai</span> 
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <div x-show="subOpen" x-transition.origin.top.left @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropWrap }} !absolute !left-full !top-0 !mt-0 ml-1" style="display: none;">
                        {{-- HANYA 2 MENU DI SINI --}}
                        <a href="{{ route('profile.pegawai.struktur') }}" class="{{ $dropItem }}">Struktur Unit</a>
                        <a href="{{ route('profile.pegawai.visi-misi') }}" class="{{ $dropItem }}">Visi Misi Pegawai</a>
                    </div>
                </div>

            </div>
        </div>

        {{-- Akademik --}}
        <div x-data="{ open: false }" class="relative">
            <button @mouseenter="open = true" @mouseleave="open = false" @click="open = !open" class="{{ $linkBase }} inline-flex items-center gap-1">
                Akademik
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-transition.origin.top.left @mouseenter="open = true" @mouseleave="open = false" class="{{ $dropWrap }}" style="display: none;">
                
                {{-- Kalender Akademik --}}
                <div x-data="{ subOpen: false }" class="relative">
                    <div @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropItem }} flex justify-between items-center cursor-pointer">
                        <span>Kalender Akademik</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <div x-show="subOpen" x-transition.origin.top.left @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropWrap }} !absolute !left-full !top-0 !mt-0 ml-1" style="display: none;">
                        @foreach(['ra', 'tk', 'sd', 'smp', 'sma'] as $slug)
                            <a href="{{ route('akademik.kalender.'.$slug) }}" class="{{ $dropItem }} uppercase">{{ $slug }}</a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('kurikulum-sekolah') }}" class="{{ $dropItem }}">Kurikulum Sekolah</a>

                {{-- Program Sekolah --}}
                <div x-data="{ subOpen: false }" class="relative">
                    <div @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropItem }} flex justify-between items-center cursor-pointer">
                        <span>Program Sekolah</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <div x-show="subOpen" x-transition.origin.top.left @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropWrap }} !absolute !left-full !top-0 !mt-0 ml-1" style="display: none;">
                        @foreach(['ra', 'tk', 'sd', 'smp', 'sma'] as $slug)
                            <a href="{{ route('akademik.program.'.$slug) }}" class="{{ $dropItem }} uppercase">{{ $slug }}</a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('ekstrakulikuler') }}" class="{{ $dropItem }}">Ekstrakulikuler</a>
                <a href="{{ route('prestasi-akademik') }}" class="{{ $dropItem }}">Prestasi Akademik</a>
            </div>
        </div>

        {{-- PMB --}}
        <div x-data="{open:false}" class="relative">
          <button @mouseenter="open=true" @mouseleave="open=false" @click="open=!open" class="{{ $linkBase }} inline-flex items-center gap-1">
            PMB
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </button>
          <div x-show="open" x-transition.origin.top.left @mouseenter="open=true" @mouseleave="open=false" class="{{ $dropWrap }}">
            <a class="{{ $dropItem }}" href="{{ route('alur-pendaftaran') }}">Alur Pendaftaran</a>
            <a class="{{ $dropItem }}" href="{{ route('syarat-pendaftaran') }}">Syarat Pendaftaran</a>
            <a class="{{ $dropItem }}" href="{{ route('materi-seleksi') }}">Materi Tes Seleksi</a>
            <a href="{{ route('pmb.biaya') }}" class="{{ $dropItem }}">
            Biaya Pendaftaran
        </a>
            <a href="javascript:void(0)" class="{{ $dropItem }}" @click="openBrosur = true">Download Brosur</a>
            <a class="{{ $dropItem }}" href="/404">PBM Online</a>
            <a class="{{ $dropItem }}" href="{{ route('faq') }}">FAQ</a>
          </div>
        </div>

        <a href="{{ route('galery') }}" class="{{ $linkBase }}">Galeri</a>
        <a href="{{ route('berita') }}" class="{{ $linkBase }}">Berita</a>
        <a href="{{ route('kontak') }}" class="{{ $linkBase }}">Kontak</a>

        <a href="#" class="ml-2 inline-flex items-center gap-2 rounded-lg bg-brand-green px-4 py-2 text-white font-semibold shadow hover:bg-brand-dark">
          PENDAFTARAN
          <span class="inline-flex h-2.5 w-2.5 rounded-full bg-brand-yellow ring-2 ring-yellow-300/60"></span>
        </a>
      </nav>

      {{-- Mobile toggle --}}
      <button class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-brand-green hover:bg-green-50"
              @click="mobileOpen = !mobileOpen" aria-label="Toggle menu">
        <svg x-show="!mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>  
      </button>
    </div>
  </div>

  {{-- ========= MOBILE MENU (FULL FIX) ========= --}}
  <div x-show="mobileOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0 -translate-y-2"
       x-transition:enter-end="opacity-100 translate-y-0"
       class="lg:hidden border-t border-green-100 bg-white shadow-lg max-h-[80vh] overflow-y-auto">
    
    <div class="px-4 py-3 space-y-1">
      
      {{-- 1. Beranda --}}
      <div x-data="{ open: false }">
        <button @click="open = !open" class="w-full flex justify-between items-center px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green text-left">
          Beranda
          <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="open" class="pl-4 space-y-1 bg-gray-50/50 rounded-b-md pb-2">
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('kepala-sekolah.index') }}">Sambutan</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('visi-misi-dan-skl.index') }}">Visi Misi Yayasan</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('fasilitas') }}">Fasilitas</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('mengapa') }}">Mengapa Memilih Kami</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('sejarah') }}">Sejarah</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="/404">Struktur Yayasan</a>
        </div>
      </div>

      {{-- 2. Profil (Nested Menu) --}}
      <div x-data="{ open: false }">
        <button @click="open = !open" class="w-full flex justify-between items-center px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green text-left">
          Profil
          <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        
        <div x-show="open" class="pl-4 space-y-1 bg-gray-50/50 rounded-b-md pb-2">
            
            {{-- Loop untuk Sekolah (RA-SMA) --}}
            @foreach(['RA-TPA-MDTA' => 'ra', 'TK' => 'tk', 'SD' => 'sd', 'SMP' => 'smp', 'SMA' => 'sma'] as $label => $slug)
            <div x-data="{ subOpen: false }" class="border-l-2 border-green-100 ml-2">
                <button @click="subOpen = !subOpen" class="w-full flex justify-between items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-green text-left">
                   <span>{{ $label }}</span>
                   <svg :class="{'rotate-180': subOpen}" class="w-3 h-3 transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="subOpen" class="pl-3 pb-1">
                    <a href="{{ route('profile.'.$slug.'.sambutan') }}" class="block px-3 py-1.5 text-sm text-gray-500 hover:text-brand-green">Sambutan</a>
                    <a href="{{ route('profile.'.$slug.'.struktur') }}" class="block px-3 py-1.5 text-sm text-gray-500 hover:text-brand-green">Struktur</a>
                    <a href="{{ route('profile.'.$slug.'.visi-misi') }}" class="block px-3 py-1.5 text-sm text-gray-500 hover:text-brand-green">Visi Misi</a>
                </div>
            </div>
            @endforeach

            {{-- Menu Khusus Pegawai (Manual Add) --}}
            <div x-data="{ subOpen: false }" class="border-l-2 border-green-100 ml-2">
                <button @click="subOpen = !subOpen" class="w-full flex justify-between items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-green text-left">
                   <span>Pegawai</span>
                   <svg :class="{'rotate-180': subOpen}" class="w-3 h-3 transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="subOpen" class="pl-3 pb-1">
                    {{-- HANYA 2 MENU DI SINI --}}
                    <a href="{{ route('profile.pegawai.struktur') }}" class="block px-3 py-1.5 text-sm text-gray-500 hover:text-brand-green">Struktur Unit</a>
                    <a href="{{ route('profile.pegawai.visi-misi') }}" class="block px-3 py-1.5 text-sm text-gray-500 hover:text-brand-green">Visi Misi Pegawai</a>
                </div>
            </div>

        </div>
      </div>

      {{-- 3. Akademik (Nested Menu) --}}
      <div x-data="{ open: false }">
        <button @click="open = !open" class="w-full flex justify-between items-center px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green text-left">
          Akademik
          <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>

        <div x-show="open" class="pl-4 space-y-1 bg-gray-50/50 rounded-b-md pb-2">
            
            {{-- Kalender --}}
            <div x-data="{ subOpen: false }" class="border-l-2 border-green-100 ml-2">
                <button @click="subOpen = !subOpen" class="w-full flex justify-between items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-green text-left">
                   <span>Kalender Akademik</span>
                   <svg :class="{'rotate-180': subOpen}" class="w-3 h-3 transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="subOpen" class="pl-3 pb-1 grid grid-cols-2 gap-1">
                    @foreach(['ra', 'tk', 'sd', 'smp', 'sma'] as $slug)
                    <a href="{{ route('akademik.kalender.'.$slug) }}" class="block px-2 py-1.5 text-sm text-gray-500 hover:text-brand-green uppercase text-center bg-white rounded border border-gray-100">{{ $slug }}</a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('kurikulum-sekolah') }}" class="block px-5 py-2 text-sm font-medium text-gray-700 hover:text-brand-green">Kurikulum Sekolah</a>

            {{-- Program --}}
            <div x-data="{ subOpen: false }" class="border-l-2 border-green-100 ml-2">
                <button @click="subOpen = !subOpen" class="w-full flex justify-between items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-green text-left">
                   <span>Program Sekolah</span>
                   <svg :class="{'rotate-180': subOpen}" class="w-3 h-3 transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="subOpen" class="pl-3 pb-1 grid grid-cols-2 gap-1">
                    @foreach(['ra', 'tk', 'sd', 'smp', 'sma'] as $slug)
                    <a href="{{ route('akademik.program.'.$slug) }}" class="block px-2 py-1.5 text-sm text-gray-500 hover:text-brand-green uppercase text-center bg-white rounded border border-gray-100">{{ $slug }}</a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('ekstrakulikuler') }}" class="block px-5 py-2 text-sm font-medium text-gray-700 hover:text-brand-green">Ekstrakulikuler</a>
            <a href="{{ route('prestasi-akademik') }}" class="block px-5 py-2 text-sm font-medium text-gray-700 hover:text-brand-green">Prestasi Akademik</a>
        </div>
      </div>

      {{-- 4. PMB --}}
      <div x-data="{ open: false }">
        <button @click="open = !open" class="w-full flex justify-between items-center px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green text-left">
          PMB
          <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="open" class="pl-4 space-y-1 bg-gray-50/50 rounded-b-md pb-2">
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('alur-pendaftaran') }}">Alur Pendaftaran</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('syarat-pendaftaran') }}">Syarat Pendaftaran</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('materi-seleksi') }}">Materi Tes Seleksi</a>
            <a href="{{ route('pmb.biaya') }}" class="block px-4 py-2 hover:bg-green-50 font-semibold text-green-700">
            Biaya Pendaftaran
        </a>
            <a href="javascript:void(0)" class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" @click="openBrosur = true">Download Brosur</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="/404">PBM Online</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('faq') }}">FAQ</a>
        </div>
      </div>

      {{-- Static Links --}}
      <a class="block px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green" href="{{ route('galery') }}">Galeri</a>
      <a class="block px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green" href="{{ route('berita') }}">Berita</a>
      <a class="block px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green" href="{{ route('kontak') }}">Kontak</a>

      {{-- CTA Button --}}
      <div class="pt-2">
          <a href="#" class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-green px-4 py-3 text-white font-semibold shadow hover:bg-brand-dark transition">
            PENDAFTARAN ONLINE
          </a>
      </div>
    </div>
  </div>
</header>