@extends('layouts.app')

@section('content')

{{-- HEADER SECTION --}}
 <section class="relative h-72 bg-cover bg-center flex items-center justify-center"
           style="background-image: url('{{ asset('images/images2.png') }}');">
    <div class="absolute inset-0 bg-[#064E2E]/80"></div>
    <div class="relative text-center text-white">
      <h1 class="text-3xl md:text-4xl font-extrabold">
        Fasilitas
      </h1>
      <p class="text-brand-yellow text-xs md:text-sm mt-2 tracking-widest font-semibold">
        BERANDA > FASILITAS
      </p>
    </div>
  </section>

{{-- MAIN CONTENT --}}
<section class="max-w-7xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-12 items-start">
  <div>
    <h2 class="text-2xl font-bold mb-6 text-brand-dark">Fasilitas Sekolah</h2>
    <ol class="list-decimal list-inside space-y-2 text-gray-700 leading-relaxed">
      <li>Gedung sekolah 6 lantai milik sendiri</li>
      <li>Masjid dan musholla (khusus putri)</li>
      <li>Ruang kelas Full AC dan multimedia</li>
      <li>Laboratorium MIPA, Tata Boga, Bahasa, Komputer</li>
      <li>Perpustakaan</li>
      <li>Lapangan Olahraga</li>
      <li>Kantin</li>
      <li>Toilet setiap lantai</li>
      <li>Ruang UKS, BK dan OSIS</li>
      <li>Koneksi internet setiap lantai</li>
      <li>CCTV di seluruh gedung</li>
      <li>Lift dan tangga penghubung setiap lantai</li>
      <li>Digitalisasi sistem informasi sekolah terpadu</li>
    </ol>
  </div>

  <div>
    <img src="{{ asset('images/images2.png') }}" alt="Fasilitas Sekolah" class="rounded-lg shadow-lg w-full object-cover">
  </div>
</section>

@include('components.footer')
@endsection
