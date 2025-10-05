{{-- TOPBAR --}}
<div class="w-full bg-brand-dark text-white text-xs sm:text-sm">
  <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
      <span class="inline-flex items-center gap-1.5">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a8 8 0 018 8c0 5.25-8 12-8 12S4 15.25 4 10a8 8 0 018-8zm0 10a2 2 0 100-4 2 2 0 000 4z"/></svg>
        Jl. Contoh Alamat Sekolah No. 36, Jakarta Selatan
      </span>
      <a href="tel:02178836327" class="inline-flex items-center gap-1.5 hover:underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6.6 10.8a15.9 15.9 0 006.6 6.6l2.2-2.2c.3-.3.8-.4 1.2-.3l3.5 1.2c.5.2.9.7.9 1.2V20a2 2 0 01-2 2C9.4 22 2 14.6 2 5a2 2 0 012-2h2.7c.6 0 1.1.4 1.2.9l1.2 3.5c.1.4 0 .9-.3 1.2l-2.2 2.2z"/></svg>
        021-78836327
      </a>
      <a href="mailto:info@sekolah.sch.id" class="inline-flex items-center gap-1.5 hover:underline">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 00-2 2v1l10 6 10-6V6a2 2 0 00-2-2zm0 6.7l-8 4.8-8-4.8V18a2 2 0 002 2h12a2 2 0 002-2v-7.3z"/></svg>
        info@sekolah.sch.id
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
            <a href="{{ route('kepala-sekolah.index') }}" class="{{ $dropItem }}">Sambutan Kepala Sekolah</a>
            <a href="{{ route('visi-misi-dan-skl.index') }}" class="{{ $dropItem }}">Visi Misi dan Standar Kompetensi</a>
            <a href="{{ route('fasilitas') }}" class="{{ $dropItem }}">Fasilitas</a>
            <a href="{{ route('mengapa') }}" class="{{ $dropItem }}">Mengapa Memilih Khairul Imam</a>
            <a href="{{ route('kontak') }}" class="{{ $dropItem }}">Kontak Admin</a>
          </div>  
        </div>

        {{-- Profil --}}
        <div x-data="{open:false}" class="relative">
          <button @mouseenter="open=true" @mouseleave="open=false" @click="open=!open" class="{{ $linkBase }} inline-flex items-center gap-1">
            Profil
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </button>
          <div x-show="open" x-transition.origin.top.left @mouseenter="open=true" @mouseleave="open=false" class="{{ $dropWrap }}">
            <a href="{{ route('penasihat.sekolah') }}" class="{{ $dropItem }}">Penasehat Sekolah</a>
            <a href="{{ route('sambutan-ketua-yayasan') }}" class="{{ $dropItem }}">Sambutan ketua yayasan</a>
            <a href="{{ route('visi-misi-tujuan') }}" class="{{ $dropItem }}">Visi, Misi dan Tujuan</a>
            <a href="/404" class="{{ $dropItem }}">Penjelasan Identitas Logo</a>
            <a href="/404" class="{{ $dropItem }}">Struktur Organisasi</a>
            <a href="{{ route('fasilitas') }}" class="{{ $dropItem }}">Fasilitas</a>
            <a href="/404" class="{{ $dropItem }}">Virtual Tour</a>
          </div>
        </div>

        {{-- Akademik --}}
        <div x-data="{open:false}" class="relative">
          <button @mouseenter="open=true" @mouseleave="open=false" @click="open=!open" class="{{ $linkBase }} inline-flex items-center gap-1">
            Akademik
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </button>
          <div x-show="open" x-transition.origin.top.left @mouseenter="open=true" @mouseleave="open=false" class="{{ $dropWrap }}">
            <a href="/404" class="{{ $dropItem }}">Kalender Akademik</a>
            <a href="{{ route('kurikulum-sekolah') }}" class="{{ $dropItem }}">Kurikulum Sekolah</a>
            <a href="{{ route('program-sekolah') }}" class="{{ $dropItem }}">Program Sekolah</a>
            <a href="{{ route('ekstrakulikuler') }}" class="{{ $dropItem }}">Ekstrakulikuler</a>
            <a href="{{ route('tenaga-pendidik') }}" class="{{ $dropItem }}">Tenaga Pendidik</a>
          </div>
        </div>

        {{-- PMB --}}
        <div x-data="{open:false}" class="relative">
          <button @mouseenter="open=true" @mouseleave="open=false" @click="open=!open" class="{{ $linkBase }} inline-flex items-center gap-1">
            PMB
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
          </button>
          <div x-show="open" x-transition.origin.top.left @mouseenter="open=true" @mouseleave="open=false" class="{{ $dropWrap }}">
            <div class="pl-4 pt-1 pb-2 space-y-1">
          <a class="{{ $dropItem }}" href="{{ route('alur-pendaftaran') }}">Alur Pendaftaran</a>
          <a class="{{ $dropItem }}" href="{{ route('syarat-pendaftaran') }}">Syarat Pendaftaran</a>
          <a class="{{ $dropItem }}" href="{{ route('materi-seleksi') }}">Materi Tes Seleksi</a>
          <a href="javascript:void(0)" class="{{ $dropItem }}" @click="openBrosur = true">
               Download Brosur
          </a>
          <a class="{{ $dropItem }}" href="/404">PBM Online</a>
          <a class="{{ $dropItem }}" href="{{ route('faq') }}">FAQ</a>
        </div>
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

  {{-- ========= MOBILE MENU (ini yang belum ada) ========= --}}
  <div x-show="mobileOpen" x-transition.origin.top class="lg:hidden border-t border-green-100 bg-white">
    <div class="px-4 py-3 space-y-1">
      {{-- Beranda (dropdown mobile) --}}
      <details class="px-1" @toggle.stop>
        <summary class="cursor-pointer px-2 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green">
          Beranda
        </summary>
        <div class="pl-4 pt-1 pb-2 space-y-1">
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('kepala-sekolah.index') }}">Sambutan Kepala Sekolah</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('visi-misi-dan-skl.index') }}">Visi Misi dan Standar Kompetensi</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('fasilitas') }}">Fasilitas</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('mengapa') }}">Mengapa Memilih Khairul Imam</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('kontak') }}">Kontak Admin</a>
        </div>
      </details>

      {{-- Profil --}}
      <details class="px-1" @toggle.stop>
        <summary class="cursor-pointer px-2 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green">
          Profil
        </summary>
        <div class="pl-4 pt-1 pb-2 space-y-1">
          <a href="{{ route('penasihat.sekolah') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Penasehat Sekolah</a>
            <a href="{{ route('sambutan-ketua-yayasan') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Sambutan ketua yayasan</a>
            <a href="{{ route('visi-misi-tujuan') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Visi, Misi dan Tujuan</a>
            <a href="/404" class="block px-3 py-1.5 rounded hover:bg-green-50">Penjelasan Identitas Logo</a>
            <a href="/404" class="block px-3 py-1.5 rounded hover:bg-green-50">Struktur Organisasi</a>
            <a href="{{ route('fasilitas') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Fasilitas</a>
            <a href="/404" class="block px-3 py-1.5 rounded hover:bg-green-50">Virtual Tour</a>
        </div>
      </details>

      {{-- Akademik --}}
      <details class="px-1" @toggle.stop>
        <summary class="cursor-pointer px-2 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green">
          Akademik
        </summary>
        <div class="pl-4 pt-1 pb-2 space-y-1">
         <a href="/404" class="block px-3 py-1.5 rounded hover:bg-green-50">Kalender Akademik</a>
            <a href="{{ route('kurikulum-sekolah') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Kurikulum Sekolah</a>
            <a href="{{ route('program-sekolah') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Program Sekolah</a>
            <a href="{{ route('ekstrakulikuler') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Ekstrakulikuler</a>
            <a href="{{ route('tenaga-pendidik') }}" class="block px-3 py-1.5 rounded hover:bg-green-50">Tenaga Pendidik</a>
        </div>
      </details>

      {{-- PMB --}}
      <details class="px-1" @toggle.stop>
        <summary class="cursor-pointer px-2 py-2 rounded-md hover:bg-green-50 font-medium text-brand-green">
          PMB
        </summary>
        <div class="pl-4 pt-1 pb-2 space-y-1">
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('alur-pendaftaran') }}">Alur Pendaftaran</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('syarat-pendaftaran') }}">Syarat Pendaftaran</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('materi-seleksi') }}">Materi Tes Seleksi</a>
          <a href="javascript:void(0)" class="block px-3 py-1.5 rounded hover:bg-green-50" @click="openBrosur = true">
               Download Brosur
          </a>          
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="/404">PBM Online</a>
          <a class="block px-3 py-1.5 rounded hover:bg-green-50" href="{{ route('faq') }}">FAQ</a>
        </div>
      </details>

      <a class="block px-3 py-2 rounded-md hover:bg-green-50" href="{{ route('galery') }}">Galeri</a>
      <a class="block px-3 py-2 rounded-md hover:bg-green-50" href="{{ route('berita') }}">Berita</a>
      <a class="block px-3 py-2 rounded-md hover:bg-green-50" href="{{ route('kontak') }}">Kontak</a>

      <a href="#" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-green px-4 py-2.5 text-white font-semibold shadow hover:bg-brand-dark">
        PENDAFTARAN
      </a>
    </div>
  </div>
</header>
