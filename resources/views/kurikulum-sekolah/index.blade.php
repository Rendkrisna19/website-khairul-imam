@extends('layouts.app')

@section('title', 'Kurikulum Sekolah')

@section('content')
<section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Kurikulum Sekolah</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > KURIKULUM SEKOLAH
            </p>
        </div>
    </section>

<section class="bg-gray-50 py-16">
  <div class="max-w-6xl mx-auto px-6 space-y-12">
    {{-- Kurikulum Merdeka --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border-l-8 border-[#0B7A42]">
      <h2 class="text-2xl font-bold text-[#0B0F0E] mb-4">Kurikulum Merdeka</h2>
      <ul class="list-disc ml-6 space-y-2 text-gray-700">
        <li>Pembelajaran dilakukan melalui kegiatan intrakurikuler dan Proyek Penguatan Profil Pelajar Pancasila (P5).</li>
        <li>Menumbuhkan karakter religius, gotong royong, mandiri, dan bernalar kritis.</li>
        <li>Kegiatan Ekstrakurikuler sesuai minat dan bakat siswa.</li>
        <li>Proyek berkelanjutan untuk melatih keterampilan abad 21 (critical thinking, creativity, collaboration, communication).</li>
      </ul>
    </div>

    {{-- Kurikulum Khas --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border-l-8 border-yellow-400">
      <h2 class="text-2xl font-bold text-[#0B0F0E] mb-4">Kurikulum Khas Khairul Imam Islamic School</h2>

      <h3 class="text-xl font-semibold text-[#064E2E] mb-2">Kurikulum Tahfizh</h3>
      <p class="text-gray-700 mb-4">
        Pembelajaran Al-Qur’an intensif (Tahsin dan Tahfizh) dengan target 3 juz selama masa sekolah.
      </p>

      <h3 class="text-xl font-semibold text-[#064E2E] mb-2">Kurikulum Diniyah</h3>
      <ul class="list-disc ml-6 space-y-2 text-gray-700">
        <li>Pelajaran Aqidah, Fiqih, Akhlak, Sirah, dan Hadits dengan pengantar Bahasa Arab sederhana.</li>
        <li>Pelatihan kitabah (menulis Arab) dan percakapan dasar Bahasa Arab.</li>
        <li>Penanaman adab Islami dalam keseharian peserta didik.</li>
      </ul>
    </div>

    {{-- Struktur Kurikulum --}}
    <div class="grid md:grid-cols-2 gap-8">
      <div class="bg-white rounded-2xl shadow-md p-6 border-t-4 border-[#0B7A42]">
        <h3 class="text-xl font-bold mb-4 text-[#0B0F0E]">Struktur Kurikulum SMP Khairul Imam Islamic School</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-gray-700 border-collapse">
            <thead class="bg-[#0B7A42] text-white">
              <tr>
                <th class="p-2 border">No</th>
                <th class="p-2 border">Mata Pelajaran</th>
                <th class="p-2 border">Kelas 7</th>
                <th class="p-2 border">Kelas 8</th>
                <th class="p-2 border">Kelas 9</th>
              </tr>
            </thead>
            <tbody>
              <tr class="border">
                <td class="p-2 text-center">1</td>
                <td class="p-2">PAI / Aqidah</td>
                <td class="p-2 text-center">3</td>
                <td class="p-2 text-center">3</td>
                <td class="p-2 text-center">2</td>
              </tr>
              <tr class="border bg-gray-50">
                <td class="p-2 text-center">2</td>
                <td class="p-2">Bahasa Arab</td>
                <td class="p-2 text-center">4</td>
                <td class="p-2 text-center">4</td>
                <td class="p-2 text-center">4</td>
              </tr>
              <tr class="border">
                <td class="p-2 text-center">3</td>
                <td class="p-2">Matematika</td>
                <td class="p-2 text-center">4</td>
                <td class="p-2 text-center">4</td>
                <td class="p-2 text-center">4</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-md p-6 border-t-4 border-yellow-400">
        <h3 class="text-xl font-bold mb-4 text-[#0B0F0E]">Persentase Kelompok Mata Pelajaran</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-gray-700 border-collapse">
            <thead class="bg-[#FACC15] text-[#0B0F0E]">
              <tr>
                <th class="p-2 border">Kelompok</th>
                <th class="p-2 border">Jumlah JP</th>
                <th class="p-2 border">%</th>
              </tr>
            </thead>
            <tbody>
              <tr class="border">
                <td class="p-2">A. Diniyah</td>
                <td class="p-2 text-center">10</td>
                <td class="p-2 text-center">23.81%</td>
              </tr>
              <tr class="border bg-gray-50">
                <td class="p-2">B. Umum</td>
                <td class="p-2 text-center">12</td>
                <td class="p-2 text-center">28.57%</td>
              </tr>
              <tr class="border">
                <td class="p-2">C. Bahasa</td>
                <td class="p-2 text-center">10</td>
                <td class="p-2 text-center">23.81%</td>
              </tr>
              <tr class="border bg-gray-50">
                <td class="p-2">D. Hafalan</td>
                <td class="p-2 text-center">10</td>
                <td class="p-2 text-center">23.81%</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@include('components.footer')
@endsection
