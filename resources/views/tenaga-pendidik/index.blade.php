@extends('layouts.app')

@section('title', 'Tenaga Pendidik')

@section('content')
  {{-- HERO --}}
<section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Tenaga Pendidik</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > TENAGA PENDIDIK
            </p>
        </div>
    </section>

  {{-- DATA GRID --}}
  <section class="py-14 bg-gradient-to-b from-gray-50 to-[#FFF8F0]">
    <div class="max-w-7xl mx-auto px-4">
      {{-- Subjudul --}}
      <div class="text-center mb-10">
        <p class="text-xs font-semibold text-[#0B7A42] uppercase tracking-wider">Guru & Staf</p>
        <h2 class="text-2xl md:text-3xl font-bold text-[#0B0F0E] mt-2">Sumber Daya Pendidik yang Profesional</h2>
        <p class="text-gray-600 mt-2">Guru-guru terbaik yang siap membimbing akademik, adab, dan karakter Islami.</p>
      </div>

      @php
        // Ganti foto dengan asetmu di /public/images/guru/
        $teachers = [
          ['name' => 'Sigit Ari Wibowo, S.Pd.', 'role' => 'Kepala Sekolah',                'img' => asset('images/images2.png')],
          ['name' => 'Tedy Bastian, S.E.',       'role' => 'Kabag. TU',                    'img' => asset('images/guru/g2.jpg')],
          ['name' => 'Muhammad Rafi Eka Putra, BA.', 'role' => 'Guru Diniyah dan Tahfizh','img' => asset('images/guru/g3.jpg')],
          ['name' => 'Miftah Khoerudin, S.Pd.',  'role' => 'Guru Bahasa Arab dan Tahfizh', 'img' => asset('images/guru/g4.jpg')],
          ['name' => 'Moh. Dandi Sulaiman, S.S.', 'role' => 'Guru Bahasa Indonesia & Inggris', 'img' => asset('images/guru/g5.jpg')],
          ['name' => 'Muhammad Romdhon Baehaqi, M.Pd.', 'role' => 'Guru Matematika & IPA', 'img' => asset('images/guru/g6.jpg')],
          ['name' => 'Ahmad Fulan',              'role' => 'Guru PPKn',                     'img' => asset('images/guru/g7.jpg')],
          ['name' => 'Budi Pratama',             'role' => 'Guru PJOK',                     'img' => asset('images/guru/g8.jpg')],
          ['name' => 'Ridho Saputra',            'role' => 'Pembina Ekstrakurikuler',       'img' => asset('images/guru/g9.jpg')],
        ];
      @endphp

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($teachers as $t)
          <div class="bg-white rounded-2xl shadow-sm ring-1 ring-black/5 hover:shadow-md transition
                      p-6 md:p-8 text-center relative overflow-hidden">
            {{-- Accent Top Left --}}
            <span class="absolute -left-10 -top-10 h-24 w-24 rounded-full bg-[#FACC15]/30"></span>
            <span class="absolute -right-10 -bottom-10 h-24 w-24 rounded-full bg-[#0B7A42]/10"></span>

            <div class="relative">
              <img src="{{ $t['img'] }}" alt="{{ $t['name'] }}"
                   class="h-28 w-28 md:h-32 md:w-32 rounded-full object-cover mx-auto ring-4 ring-white shadow">
              <h3 class="mt-4 text-base md:text-lg font-extrabold text-[#0B0F0E]">{{ $t['name'] }}</h3>
              <p class="text-xs md:text-sm text-gray-500 mt-1">{{ $t['role'] }}</p>

              {{-- Divider --}}
              <div class="mx-auto my-4 h-0.5 w-12 rounded-full bg-gradient-to-r from-[#0B7A42] via-[#FACC15] to-[#064E2E]"></div>

              {{-- Optional action area --}}
              <div class="flex items-center justify-center gap-3">
                <a href="#" class="text-[#0B7A42] hover:text-[#064E2E] text-sm font-medium">Profil</a>
                <span class="text-gray-300">|</span>
                <a href="#" class="text-[#0B7A42] hover:text-[#064E2E] text-sm font-medium">Kontak</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Catatan --}}
      <p class="text-center text-gray-500 text-sm mt-10">
        *Foto dan jabatan dapat berubah sesuai pembaruan data sekolah.
      </p>
    </div>
  </section>
  @include('components.footer')
@endsection
