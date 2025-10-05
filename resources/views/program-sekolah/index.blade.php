@extends('layouts.app')

@section('title', 'Program Sekolah')

@section('content')
  {{-- Hero/Header --}}
  <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Program Sekolah</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > PROGRAM SEKOLAH
            </p>
        </div>
    </section>

  {{-- Daftar Program --}}
  <section class="py-14 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <div class="mb-8 text-center">
        <p class="text-xs font-semibold text-[#0B7A42] uppercase tracking-wider">Program Unggulan</p>
        <h2 class="text-2xl md:text-3xl font-bold text-[#0B0F0E] mt-2">Kegiatan Sekolah yang Kami Selenggarakan</h2>
      </div>

      @php
        // ganti gambar sesuai asetmu
        $img = asset('images/images2.png'); 
        $programs = [
          [
            'title' => 'Setor Mufrodat / Vocabulary Setiap Pagi (SeMuCasePa)',
            'desc'  => 'Program ini memastikan siswa terbiasa dengan pengayaan kosa kata (Arab & Inggris) sehingga memiliki bank kata yang kuat.',
            'img'   => $img,
          ],
          [
            'title' => 'Mastery Learning (Pembelajaran Tuntas)',
            'desc'  => 'Setiap materi dipastikan tuntas dikuasai siswa sebelum lanjut ke kompetensi berikutnya. Ada remedial dan pengayaan.',
            'img'   => $img,
          ],
          [
            'title' => 'Penerapan Adab, Akhlak dan Karakter Islami (PeDAKalam)',
            'desc'  => 'Pembiasaan adab harian, salam, senyum, sopan santun, kebersihan, ketertiban, dan tanggung jawab.',
            'img'   => $img,
          ],
          [
            'title' => 'Tahfizh Al-Qur’an 3 Juz Mutqin',
            'desc'  => 'Target hafalan bertahap dan mutqin, dengan pendampingan tahsin, muroja’ah, dan evaluasi berkala.',
            'img'   => $img,
          ],
          [
            'title' => 'Kegiatan Keputrian: Kelompok Belajar Muslimah Sholihah (KBMS)',
            'desc'  => 'Pembinaan muslimah: adab, fiqih wanita, manajemen waktu, literasi, prakarya, keterampilan hidup, dan public speaking.',
            'img'   => $img,
          ],
          [
            'title' => 'Bina Prestasi (KBP): Persiapan Olimpiade Sains Nasional',
            'desc'  => 'Program akselerasi dan pembinaan intensif menghadapi olimpiade sains & kompetisi akademik.',
            'img'   => $img,
          ],
          [
            'title' => 'Klinik Mata Pelajaran (KMP): Pengayaan & Remedial',
            'desc'  => 'Sesi khusus untuk menguatkan pemahaman mapel inti. Terstruktur, menyenangkan, dan berbasis kebutuhan siswa.',
            'img'   => $img,
          ],
        ];
      @endphp

      <div class="space-y-6">
        @foreach ($programs as $i => $p)
          @php $isEven = $i % 2 === 0; @endphp
          <article
            class="group relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-black/5 hover:shadow-md transition">
            <div class="grid md:grid-cols-2 gap-0">
              {{-- Gambar (selang-seling kiri/kanan) --}}
              <div class="{{ $isEven ? '' : 'md:order-2' }}">
                <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}"
                     class="h-56 md:h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
              </div>

              {{-- Konten --}}
              <div class="p-5 md:p-7 flex items-center {{ $isEven ? '' : 'md:order-1' }}">
                <div>
                  <div class="inline-flex items-center gap-2 mb-2">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-[#FACC15] ring-4 ring-[#FACC15]/20"></span>
                    <span class="text-xs font-semibold tracking-wider text-[#064E2E] uppercase">Program #{{ $i + 1 }}</span>
                  </div>
                  <h3 class="text-lg md:text-xl font-bold text-[#0B0F0E]">{{ $p['title'] }}</h3>
                  <p class="mt-2 text-sm md:text-base text-gray-600 leading-relaxed">
                    {{ $p['desc'] }}
                  </p>

                  {{-- CTA kecil --}}
                  <div class="mt-4">
                    <a href="#"
                       class="inline-flex items-center gap-2 text-[#0B7A42] hover:text-[#064E2E] font-semibold text-sm">
                      Selengkapnya
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5l7 7-7 7"/>
                      </svg>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            {{-- Accent bar bawah --}}
            <div class="h-1 w-full bg-gradient-to-r from-[#0B7A42] via-[#FACC15] to-[#064E2E]"></div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @include('components.footer')
@endsection
