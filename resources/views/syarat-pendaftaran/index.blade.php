{{-- resources/views/pmb/syarat.blade.php --}}
@extends('layouts.app')

@section('title', 'Syarat Pendaftaran — Khairul Imam Islamic School')

@section('content')
<section class="bg-green-50">
  {{-- Header --}}
  <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Syarat Pendaftaran</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > SYARAT PENDAFTARAN    
            </p>
        </div>
    </section>

  {{-- Konten --}}
  <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h2 class="text-2xl md:text-3xl font-bold text-[#0B0F0E] mb-4">Syarat Pendaftaran</h2>
      <p class="text-gray-700 mb-6">
        Dokumen yang harus dilengkapi sebelum melakukan pendaftaran siswa baru di Khairul Imam Islamic School:
      </p>
      <ol class="list-decimal list-inside space-y-2 text-gray-800">
        <li>Melampirkan Foto/Scan Kartu Keluarga.</li>
        <li>Melampirkan Foto/Scan Akta Kelahiran.</li>
        <li>4 lembar Pas Foto ukuran 3x4 cm.</li>
        <li>Surat Keterangan Baik dari Sekolah Asal.</li>
        <li>Surat Keterangan Sehat dari Dokter.</li>
        <li>Surat Keterangan bahwa pendaftar masih duduk di kelas 6 SD/MI Tahun Pelajaran 2024–2025.</li>
        <li>Foto/Scan Raport Kelas 4 dan 5.</li>
        <li>Foto/Scan Piagam atau Sertifikat Penghargaan (jika ada).</li>
      </ol>
      <a href="{{ url('/alur-pendaftaran') }}" class="inline-block mt-8 bg-[#064E2E] text-white px-6 py-2 rounded-lg hover:bg-[#0B7A42] transition">
        Lihat Alur Pendaftaran →
      </a>
    </div>

    {{-- Gambar --}}
    <div class="rounded-2xl overflow-hidden shadow-lg border border-[#0B7A42]/10">
      <img src="{{ asset('images/images2.png') }}" alt="Syarat Pendaftaran" class="w-full h-full object-cover">
    </div>
  </div>
</section>

@include('components.footer')
@endsection
