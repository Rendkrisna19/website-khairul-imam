{{-- TOPBAR --}}
<div class="w-full bg-brand-dark text-white text-xs sm:text-sm">
  <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
      <span class="inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a8 8 0 018 8c0 5.25-8 12-8 12S4 15.25 4 10a8 8 0 018-8zm0 10a2 2 0 100-4 2 2 0 000 4z"/></svg>
       Jl. STM Ujung/Suka Teguh No.01 Medan Johor, Kota Medan, Sumatera Utara,
      </span>
      <a href="tel:02178836327" class="inline-flex items-center gap-1.5 hover:underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15.9 15.9 0 006.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3l3.5 1.2c.5.2.9.7.9 1.2V20a2 2 0 01-2 2C9.4 22 2 14.6 2 5a2 2 0 012-2h2.7c.6 0 1.1.4 1.2.9l1.2 3.5c.1.4 0 .9-.3 1.2l-2.2 2.2z"/></svg>
        0617873038
      </a>
      <a href="mailto:info@sekolah.sch.id" class="inline-flex items-center gap-1.5 hover:underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 00-2 2v1l10 6 10-6V6a2 2 0 00-2-2zm0 6.7l-8 4.8-8-4.8V18a2 2 0 002 2h12a2 2 0 002-2v-7.3z"/></svg>
        yayasankhairulimam1@gmail.com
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
{{-- PENTING: x-data dimodifikasi di sini untuk handle mobileOpen DAN openBrosur --}}
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-green-100" x-data="{ mobileOpen: false, openBrosur: false }">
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
                
                {{-- 1. Loop untuk Sekolah (RA-SMA) --}}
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

                {{-- 2. Menu Khusus Pegawai --}}
                <div x-data="{ subOpen: false }" class="relative">
                    <div @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropItem }} flex justify-between items-center cursor-pointer">
                        <span>Pegawai</span> 
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <div x-show="subOpen" x-transition.origin.top.left @mouseenter="subOpen = true" @mouseleave="subOpen = false" class="{{ $dropWrap }} !absolute !left-full !top-0 !mt-0 ml-1" style="display: none;">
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
            {{-- TOMBOL DOWNLOAD BROSUR DESKTOP --}}
            <a href="javascript:void(0)" class="{{ $dropItem }}" @click="openBrosur = true">Download Brosur</a>
            <a class="{{ $dropItem }}" href="/404">PBM Online</a>
            <a class="{{ $dropItem }}" href="{{ route('faq') }}">FAQ</a>
          </div>
        </div>

        <a href="{{ route('galery') }}" class="{{ $linkBase }}">Galeri</a>
        <a href="{{ route('berita') }}" class="{{ $linkBase }}">Berita</a>
        <a href="{{ route('kontak') }}" class="{{ $linkBase }}">Kontak</a>

        {{-- <a href="#" class="ml-2 inline-flex items-center gap-2 rounded-lg bg-brand-green px-4 py-2 text-white font-semibold shadow hover:bg-brand-dark">
          PENDAFTARAN
          <span class="inline-flex h-2.5 w-2.5 rounded-full bg-brand-yellow ring-2 ring-yellow-300/60"></span>
        </a> --}}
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

  {{-- ========= MOBILE MENU ========= --}}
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

            <div x-data="{ subOpen: false }" class="border-l-2 border-green-100 ml-2">
                <button @click="subOpen = !subOpen" class="w-full flex justify-between items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-brand-green text-left">
                   <span>Pegawai</span>
                   <svg :class="{'rotate-180': subOpen}" class="w-3 h-3 transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="subOpen" class="pl-3 pb-1">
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
            {{-- TOMBOL DOWNLOAD BROSUR MOBILE --}}
            <a href="javascript:void(0)" class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" @click="openBrosur = true">Download Brosur</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="/404">PBM Online</a>
            <a class="block px-3 py-2 text-sm rounded hover:bg-green-50 text-gray-600" href="{{ route('faq') }}">FAQ</a>
        </div>
      </div>

      <a class="block px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green" href="{{ route('galery') }}">Galeri</a>
      <a class="block px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green" href="{{ route('berita') }}">Berita</a>
      <a class="block px-3 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green" href="{{ route('kontak') }}">Kontak</a>

      <div class="pt-2">
          <a href="#" class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-green px-4 py-3 text-white font-semibold shadow hover:bg-brand-dark transition">
            PENDAFTARAN ONLINE
          </a>
      </div>
    </div>
  </div>

  {{-- ==================== MODAL BROSUR (SLIDER 2 HALAMAN) ==================== --}}
  <div
    x-cloak
    x-show="openBrosur"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-black/95 backdrop-blur-sm flex items-center justify-center z-[9999] p-4 sm:p-6"
    @keydown.escape.window="openBrosur = false"
  >
    <div 
      class="relative w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden"
      x-data="{ activeSlide: 1 }"
      @click.away="openBrosur = false"
    >
      
      {{-- HEADER MODAL --}}
      <div class="bg-gradient-to-r from-brand-green to-brand-dark p-4 sm:p-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="bg-white/20 p-2 rounded-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl sm:text-2xl font-bold text-white">Brosur Pendaftaran</h3>
            <p class="text-sm text-white/80 mt-0.5">Khairul Imam Islamic School</p>
          </div>
        </div>
        
        {{-- TOMBOL CLOSE --}}
        <button
          @click="openBrosur = false"
          class="group bg-white/10 hover:bg-red-500 text-white rounded-xl p-2.5 sm:p-3 transition-all duration-300 hover:scale-110 active:scale-95"
          aria-label="Tutup modal"
        >
          <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      {{-- KONTEN SLIDER --}}
      <div class="relative bg-gradient-to-br from-gray-50 to-gray-100">
        
        {{-- SLIDE 1 --}}
        <div 
          x-show="activeSlide === 1" 
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0 translate-x-8"
          x-transition:enter-end="opacity-100 translate-x-0"
          x-transition:leave="transition ease-in duration-200"
          x-transition:leave-start="opacity-100 translate-x-0"
          x-transition:leave-end="opacity-0 -translate-x-8"
          class="p-6 sm:p-8 lg:p-12"
        >
          <div class="flex flex-col items-center gap-6">
            {{-- GAMBAR --}}
            <div class="w-full max-w-4xl bg-white rounded-xl shadow-xl overflow-hidden border-4 border-brand-green/20">
              <img 
                src="{{ asset('images/browsur1.jpeg') }}" 
                alt="Brosur Halaman 1" 
                class="w-full h-auto object-contain"
              >
            </div>
            
            {{-- TOMBOL DOWNLOAD --}}
            <a 
              href="{{ asset('images/browsur1.jpeg') }}" 
              download="Brosur-Khairul-Imam-Halaman-1.jpeg"
              class="group inline-flex items-center gap-3 bg-gradient-to-r from-brand-green to-brand-dark text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95 font-semibold text-base sm:text-lg"
            >
              <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span>Download Halaman Depan</span>
            </a>
          </div>
        </div>

        {{-- SLIDE 2 --}}
        <div 
          x-show="activeSlide === 2" 
          x-transition:enter="transition ease-out duration-300"
          x-transition:enter-start="opacity-0 translate-x-8"
          x-transition:enter-end="opacity-100 translate-x-0"
          x-transition:leave="transition ease-in duration-200"
          x-transition:leave-start="opacity-100 translate-x-0"
          x-transition:leave-end="opacity-0 -translate-x-8"
          style="display: none;"
          class="p-6 sm:p-8 lg:p-12"
        >
          <div class="flex flex-col items-center gap-6">
            {{-- GAMBAR --}}
            <div class="w-full max-w-4xl bg-white rounded-xl shadow-xl overflow-hidden border-4 border-brand-green/20">
              <img 
                src="{{ asset('images/browsur2.jpeg') }}" 
                alt="Brosur Halaman 2" 
                class="w-full h-auto object-contain"
              >
            </div>
            
            {{-- TOMBOL DOWNLOAD --}}
            <a 
              href="{{ asset('images/browsur2.jpeg') }}" 
              download="Brosur-Khairul-Imam-Halaman-2.jpeg"
              class="group inline-flex items-center gap-3 bg-gradient-to-r from-brand-green to-brand-dark text-white px-8 py-4 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95 font-semibold text-base sm:text-lg"
            >
              <svg class="w-5 h-5 sm:w-6 sm:h-6 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span>Download Halaman Belakang</span>
            </a>
          </div>
        </div>

        {{-- NAVIGASI PANAH KIRI --}}
        <button 
          @click="activeSlide = activeSlide === 1 ? 2 : 1" 
          class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-brand-green text-gray-700 hover:text-white p-2 sm:p-3 rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95 backdrop-blur-sm z-10"
          aria-label="Slide sebelumnya"
        >
          <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        {{-- NAVIGASI PANAH KANAN --}}
        <button 
          @click="activeSlide = activeSlide === 1 ? 2 : 1" 
          class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-brand-green text-gray-700 hover:text-white p-2 sm:p-3 rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95 backdrop-blur-sm z-10"
          aria-label="Slide selanjutnya"
        >
          <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      {{-- FOOTER MODAL - INDIKATOR & INFO --}}
      <div class="bg-white border-t border-gray-200 p-4 sm:p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        
        {{-- INDIKATOR DOTS --}}
        <div class="flex items-center gap-3">
          <button 
            @click="activeSlide = 1" 
            :class="activeSlide === 1 ? 'bg-brand-green w-12' : 'bg-gray-300 w-3 hover:bg-gray-400'" 
            class="h-3 rounded-full transition-all duration-300"
            aria-label="Halaman 1"
          ></button>
          <button 
            @click="activeSlide = 2" 
            :class="activeSlide === 2 ? 'bg-brand-green w-12' : 'bg-gray-300 w-3 hover:bg-gray-400'" 
            class="h-3 rounded-full transition-all duration-300"
            aria-label="Halaman 2"
          ></button>
        </div>

        {{-- INFO HALAMAN --}}
        <div class="flex items-center gap-2 text-sm text-gray-600">
          <svg class="w-5 h-5 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="font-medium">
            Halaman <span x-text="activeSlide"></span> dari 2
          </span>
        </div>

        {{-- DOWNLOAD SEMUA --}}
        <div class="flex gap-2">
          <a 
            href="{{ asset('images/browsur1.jpeg') }}" 
            download
            class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-all duration-300 text-sm font-medium"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Depan
          </a>
          <a 
            href="{{ asset('images/browsur2.jpeg') }}" 
            download
            class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-all duration-300 text-sm font-medium"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Belakang
          </a>
        </div>
      </div>

    </div>
  </div>

</header>