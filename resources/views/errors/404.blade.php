@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
  {{-- Hero Section 404 --}}
  <section class="relative bg-[#0B7A42]/90 text-white flex items-center justify-center h-[80vh]">
    <div class="absolute inset-0 bg-cover bg-center opacity-20" 
         style="background-image: url('{{ asset('images/404.jpg') }}')"></div>

    <div class="relative z-10 text-center px-6">
      <h1 class="text-8xl font-extrabold text-yellow-400 drop-shadow-lg mb-4">404</h1>
      <h2 class="text-2xl font-semibold mb-2">Oops! Halaman Tidak Ditemukan</h2>
      <p class="text-gray-100 max-w-xl mx-auto mb-6">
        Mohon maaf Website lagi tahap pengembangan🙏🙏.
      </p>

      <div class="flex justify-center gap-4">
        <a href="{{ url('/') }}" 
           class="bg-yellow-400 text-[#0B0F0E] px-6 py-3 rounded-md font-semibold hover:bg-yellow-300 transition">
          Kembali ke Beranda
        </a>
        <a href="{{ url('/kontak') }}" 
           class="border border-yellow-400 text-yellow-400 px-6 py-3 rounded-md font-semibold hover:bg-yellow-400 hover:text-[#0B0F0E] transition">
          Hubungi Kami
        </a>
      </div>
    </div>
  </section>
@endsection
