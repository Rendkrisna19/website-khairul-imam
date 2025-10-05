@extends('layouts.app')

@section('content')

<section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Alur Pendaftaran</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > ALUR PENDAFTARAN
            </p>
        </div>
    </section>

<section class="py-16 bg-gray-50">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 px-6 items-center">
    <!-- Alur -->
    <div>
      <ol class="space-y-4 text-gray-700">
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">1</div>
          <p class="leading-relaxed">
            Mendaftar secara langsung atau online melalui website 
            <a href="https://ppdb.khairulimam.sch.id" class="text-[#0B7A42] font-semibold hover:underline">ppdb.khairulimam.sch.id</a>
          </p>
        </li>
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">2</div>
          <p>Membayar biaya pendaftaran Rp 550.000 melalui Virtual Account Bank Muamalat Indonesia.</p>
        </li>
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">3</div>
          <p>Melengkapi dan mengunggah dokumen yang diperlukan melalui website.</p>
        </li>
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">4</div>
          <p>Mengisi Data Calon Peserta Didik secara lengkap.</p>
        </li>
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">5</div>
          <p>Hadiri tes sesuai jadwal yang telah ditentukan oleh panitia.</p>
        </li>
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">6</div>
          <p>Menandatangani akad orang tua dan sekolah setelah diterima.</p>
        </li>
        <li class="flex gap-3">
          <div class="bg-[#0B7A42] text-white w-8 h-8 flex items-center justify-center rounded-full font-bold">7</div>
          <p>Daftar ulang dan melakukan pembayaran biaya pendidikan.</p>
        </li>
      </ol>

      <div class="mt-8">
        <a href="#" class="inline-block bg-[#0B7A42] hover:bg-[#064E2E] text-white px-6 py-3 rounded-lg font-semibold shadow transition-all">
          📘 Unduh Brosur PMB TA 2026/2027
        </a>
      </div>
    </div>

    <!-- Gambar -->
    <div class="relative group overflow-hidden rounded-xl shadow-lg">
      <img src="{{ asset('images/images2.png') }}" alt="Pendaftaran" class="w-full h-[420px] object-cover transform group-hover:scale-110 transition duration-500">
      <div class="absolute inset-0 bg-[#0B7A42]/50 group-hover:bg-[#064E2E]/60 transition"></div>
      <div class="absolute bottom-5 left-5 text-white">
        <h3 class="text-xl font-bold">Khairul Imam Islamic School</h3>
        <p class="text-sm text-yellow-300">PPDB 2026/2027 Telah Dibuka!</p>
      </div>
    </div>
  </div>
</section>

@include('components.footer')
@endsection
