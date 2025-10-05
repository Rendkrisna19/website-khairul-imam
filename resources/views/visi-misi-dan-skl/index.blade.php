@extends('layouts.app')

@section('content')
  {{-- HERO SECTION --}}
  <section class="relative h-72 bg-cover bg-center flex items-center justify-center"
           style="background-image: url('{{ asset('images/images2.png') }}');">
    <div class="absolute inset-0  bg-[#064E2E]/80"></div>
    <div class="relative text-center text-white">
      <h1 class="text-3xl md:text-4xl font-extrabold">Visi Misi Dan SKL</h1>
      <p class="text-yellow-400 text-sm mt-2">BERANDA > VISI MISI DAN SKL</p>
    </div>
  </section>

  {{-- MAIN CONTENT --}}
  <section class="max-w-7xl mx-auto px-6 py-16">
    <div class="grid md:grid-cols-2 gap-10">
      {{-- Kolom Visi & Misi --}}
      <div>
        <h2 class="text-3xl font-bold text-brand-dark mb-4">Visi</h2>
        <p class="text-gray-700 leading-relaxed mb-8">
          Menjadi Sekolah Islam Bermutu yang Melahirkan Generasi Berakidah Lurus,
          Berakhlak Mulia, Berprestasi dan Mandiri.
        </p>

        <h2 class="text-3xl font-bold text-brand-dark mb-4">Misi</h2>
        <ol class="list-decimal list-inside text-gray-700 space-y-2">
          <li>Menyelenggarakan lembaga pendidikan Islam bermutu</li>
          <li>Menanamkan Akidah Ahlus Sunnah wal Jama’ah pada diri peserta didik</li>
          <li>Membiasakan peserta didik beribadah sesuai tuntunan Rasulullah shallallahu ‘alaihi wasallam</li>
          <li>Menjadikan akhlak mulia bagian yang tidak terpisahkan dari kehidupan peserta didik</li>
          <li>Menumbuhkan semangat dan motivasi untuk berprestasi</li>
        </ol>
      </div>

      {{-- Kolom SKL --}}
      <div>
        <h2 class="text-3xl font-bold text-brand-dark mb-4">
          SKL (Standar Kompetensi Lulusan)
        </h2>
        <ol class="list-decimal list-inside text-gray-700 space-y-2">
          <li>Paham Aqidah Ahlus Sunnah wal Jama’ah</li>
          <li>Mampu melaksanakan ibadah dengan disiplin dan benar</li>
          <li>Memiliki akhlak dan adab Islami</li>
          <li>Mampu menghafal Al-Qur’an 3 juz mutqin</li>
          <li>Memiliki hafalan doa dan dzikir harian</li>
          <li>Memiliki hafalan hadits Arbain Nawawiyah</li>
          <li>Memiliki kemampuan dasar Bahasa Arab dan Inggris secara lisan dan tulisan</li>
          <li>Memiliki kemampuan menggunakan teknologi informatika dan etika digital</li>
          <li>Menguasai pengetahuan yang menunjang pendidikan peserta didik di jenjang yang lebih tinggi</li>
        </ol>
      </div>
    </div>
  </section>

  {{-- WhatsApp + Scroll to Top --}}
  <button id="scrollTopBtn"
          class="fixed bottom-6 right-6 bg-green-700 hover:bg-green-800 text-white p-3 rounded-full shadow-lg hidden transition">
    <i data-lucide="arrow-up" class="w-5 h-5"></i>
  </button>

  <a href="https://wa.me/628123456789" target="_blank"
     class="fixed bottom-6 left-6 bg-green-500 hover:bg-green-600 text-white p-3 rounded-full shadow-lg transition">
    <i data-lucide="whatsapp" class="w-6 h-6"></i>
  </a>

  <script>
    lucide.createIcons();

    // Smooth Scroll to Top
    const scrollTopBtn = document.getElementById("scrollTopBtn");
    window.addEventListener("scroll", () => {
      if (window.scrollY > 400) scrollTopBtn.classList.remove("hidden");
      else scrollTopBtn.classList.add("hidden");
    });
    scrollTopBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  </script>
  @include('components.footer')
@endsection
