{{-- resources/views/pmb/materi-seleksi.blade.php --}}
@extends('layouts.app')

@section('title', 'Materi Seleksi — Khairul Imam Islamic School')

@section('content')
<section class="bg-green-50">

  {{-- Header --}}
<section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Materi Seleksi</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > MATERI SELEKSI
            </p>
        </div>
    </section>


  {{-- Konten --}}
  <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10 items-center">

    {{-- List Materi --}}
    <div>
      <h2 class="text-3xl font-bold text-[#0B0F0E] mb-6">Materi Seleksi</h2>
      <ol class="list-decimal list-inside space-y-3 text-gray-800 leading-relaxed">
        <li>
          Tes Potensi Akademik (Matematika, IPA, Bahasa Inggris, Pengetahuan Umum,
          serta Pengetahuan Agama).
        </li>
        <li>Tes Al-Qur’an.</li>
        <li>Tes Psikotes.</li>
        <li>Wawancara Orang Tua dan Peserta Didik.</li>
      </ol>

      <a href="{{ url('/syarat-pendaftaran') }}"
         class="inline-block mt-8 bg-[#064E2E] text-white px-6 py-2 rounded-lg hover:bg-[#0B7A42] transition">
        Lihat Syarat Pendaftaran →
      </a>
    </div>

    {{-- Gambar --}}
    <div class="rounded-2xl overflow-hidden shadow-lg border border-[#0B7A42]/10">
      {{-- Ganti path gambar sesuai asetmu --}}
      <img src="{{ asset('images/images2.png') }}"
           alt="Ruang Seleksi" class="w-full h-full object-cover">
    </div>

  </div>
</section>
@include('components.footer')
@endsection
