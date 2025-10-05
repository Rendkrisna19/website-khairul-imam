@extends('layouts.app')

@section('title', 'Ekstrakurikuler | Khairul Imam Islamic School')

@section('content')
  {{-- HERO SECTION --}}
<section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">EKSTRAKULIKULER</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > EKSTRAKULIKULER
            </p>
        </div>
    </section>

  {{-- MAIN CONTENT --}}
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-center">
      
      {{-- LEFT TEXT --}}
      <div>
        <h2 class="text-3xl font-extrabold text-[#0B0F0E] mb-6">Kegiatan Ekstrakurikuler</h2>
        <p class="text-gray-700 mb-4 leading-relaxed">
          Khairul Imam Islamic School tidak hanya fokus pada akademik, tetapi juga mengembangkan potensi siswa
          melalui berbagai kegiatan ekstrakurikuler yang mendukung karakter Islami, kedisiplinan, dan kreativitas.
        </p>
        <ul class="space-y-2 text-lg font-medium text-[#064E2E]">
          <li>1. Pramuka / Kepanduan</li>
          <li>2. Futsal</li>
          <li>3. Panahan</li>
          <li>4. Taekwondo</li>
          <li>5. Sains Club</li>
          <li>6. Language & Literacy Club</li>
          <li>7. Robotic & Coding</li>
          <li>8. Cooking Class</li>
        </ul>
      </div>

      {{-- RIGHT GRID IMAGES --}}
      <div class="grid grid-cols-2 gap-4">
        <img src="/images/ekstra1.jpg" class="rounded-xl shadow-lg hover:scale-105 transition" alt="Ekstrakurikuler 1">
        <img src="/images/ekstra2.jpg" class="rounded-xl shadow-lg hover:scale-105 transition" alt="Ekstrakurikuler 2">
        <img src="/images/ekstra3.jpg" class="rounded-xl shadow-lg hover:scale-105 transition" alt="Ekstrakurikuler 3">
        <img src="/images/ekstra4.jpg" class="rounded-xl shadow-lg hover:scale-105 transition" alt="Ekstrakurikuler 4">
      </div>
    </div>
  </section>

  {{-- CTA SECTION --}}
  <section class="bg-[#0B7A42] py-12 text-center text-white">
    <h2 class="text-2xl md:text-3xl font-semibold mb-4">Temukan Bakat dan Minatmu Bersama Kami!</h2>
    <p class="text-yellow-300 mb-6">Bergabunglah dalam kegiatan ekstrakurikuler yang membangun karakter Islami, kreatif, dan berprestasi.</p>
    <a href="/pmb" class="inline-block bg-[#FACC15] text-[#0B0F0E] font-semibold px-6 py-3 rounded-lg shadow hover:bg-yellow-400 transition">
      Daftar Sekarang
    </a>
  </section>
@endsection
