@extends('layouts.app')

@section('content')
  {{-- NAVBAR (pakai partial kamu) --}}

  {{-- HERO / HEADER --}}
  <section class="relative h-72 bg-cover bg-center flex items-center justify-center"
           style="background-image: url('{{ asset('images/images2.png') }}');">
    <div class="absolute inset-0  bg-[#064E2E]/80"></div>
    <div class="relative text-center text-white">
      <h1 class="text-3xl md:text-4xl font-extrabold">
        Mengapa Memilih Khairul Imam Islamic School
      </h1>
      <p class="text-brand-yellow text-xs md:text-sm mt-2 tracking-widest font-semibold">
        BERANDA > MENGAPA MEMILIH KHIAIRUL IMAM ISLAMIC SCHOOL
      </p>
    </div>
  </section>

  {{-- MAIN CONTENT --}}
  <section class="max-w-7xl mx-auto px-6 md:px-8 py-16">
    {{-- A. 8 Program Unggulan (list kiri, gambar kanan) --}}
    <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-start mb-12">
      <div>
        <h2 class="text-2xl md:text-3xl font-extrabold text-brand-black mb-4">
          A. 8 Program Unggulan
        </h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 leading-relaxed">
          <li>Tahsin dan Tahfizh Al-Qur’an minimal 3 juz selama 3 tahun secara mutqin.</li>
          <li>Menghafal buku hadits “Al-Arba’in An-Nawawiyah”.</li>
          <li>Program bahasa asing (Arab dan Inggris).</li>
          <li>Pembelajaran ilmu sains dan ilmu syar’i yang terintegrasi.</li>
          <li>Klinik Mata Pelajaran (KMP) dan Bina Prestasi (OSN).</li>
          <li>Penanaman dan penerapan adab, akhlak serta karakter yang Islami melalui aktivitas sehari-hari.</li>
          <li>Mastery Learning dalam KBM.</li>
          <li>Program Keputrian.</li>
        </ol>
      </div>
      <div>
        <img src="{{ asset('images/images2.png') }}" alt="Koridor Sekolah"
             class="w-full rounded-xl shadow-md object-cover">
      </div>
    </div>

    {{-- Gambar kiri, list kanan --}}
    <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-start mb-14">
      <div class="order-2 md:order-1">
        <img src="{{ asset('images/images2.png') }}" alt="Ruang Kelas"
             class="w-full rounded-xl shadow-md object-cover">
      </div>
      <div class="order-1 md:order-2">
        <h2 class="text-2xl md:text-3xl font-extrabold text-brand-black mb-4">
          B. Fasilitas Yang Lengkap Dan <br class="hidden md:block"/>
          Menunjang Proses Pembelajaran <br class="hidden md:block"/>
          Dengan Baik
        </h2>
        <ol class="list-decimal list-inside space-y-2 text-gray-700 leading-relaxed">
          <li>Ruang Kelas yang dilengkapi dengan Multimedia + CCTV.</li>
          <li>Laboratorium yang lengkap (Bahasa, IPA dan Komputer).</li>
          <li>Perpustakaan yang lengkap dan nyaman untuk menunjang minat baca peserta didik.</li>
          <li>Kantin yang bersih dan terintegrasi digitalisasi pembayaran melalui E-Money.</li>
          <li>Toilet setiap lantai yang bersih dan nyaman.</li>
          <li>Digitalisasi sistem informasi sekolah.</li>
          <li>Dilengkapi dengan CCTV setiap lantai dan ruangan.</li>
          <li>Penggunaan Lift untuk mempermudah akses mobilitas.</li>
        </ol>
      </div>
    </div>

    {{-- Tiga kartu poin (C, D, E) --}}
    <div class="grid md:grid-cols-3 gap-6">
      {{-- C --}}
      <div class="rounded-2xl border border-green-100 bg-white shadow-sm p-5 md:p-6">
        <h3 class="font-extrabold text-brand-black text-lg md:text-xl">
          C. Tenaga Pengajar Yang Profesional, Memiliki Skill Yang Baik
          Dan Berpengalaman Di Bidangnya
        </h3>
      </div>

      {{-- D --}}
      <div class="rounded-2xl border border-green-100 bg-white shadow-sm p-5 md:p-6">
        <h3 class="font-extrabold text-brand-black text-lg md:text-xl">
          D. Sekolah Yang Berbasis Pada Pendidikan Karakter Islami
        </h3>
      </div>

      {{-- E --}}
      <div class="rounded-2xl border border-green-100 bg-white shadow-sm p-5 md:p-6">
        <h3 class="font-extrabold text-brand-black text-lg md:text-xl">
          E. Lokasi Sekolah Yang Mudah Di Akses Karena Terletak Di Pinggir
          Jalan Raya Lenteng Agung
        </h3>
      </div>
    </div>
  </section>

  {{-- FOOTER --}}
  @include('components.footer')

  <script>try{lucide.createIcons();}catch(e){}</script>
@endsection
