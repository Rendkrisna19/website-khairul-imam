@extends('layouts.app')

@section('content')
{{-- Header Section --}}
  <section class="relative h-72 bg-cover bg-center flex items-center justify-center"
           style="background-image: url('{{ asset('images/images2.png') }}');">
    <div class="absolute inset-0  bg-[#064E2E]/80"></div>
    <div class="relative text-center text-white">
      <h1 class="text-3xl md:text-4xl font-extrabold">
        Penasihat Sekolah
      </h1>
      <p class="text-brand-yellow text-xs md:text-sm mt-2 tracking-widest font-semibold">
        BERANDA > PENASIHAT SEKOLAH
      </p>
    </div>
  </section>
{{-- List Ustadz --}}
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid md:grid-cols-3 gap-8 text-center">
      {{-- Card 1 --}}
      <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-4">
        <img src="{{ asset('images/images2.png') }}" 
             class="w-full h-64 object-cover rounded-md" alt="Ustadz 1">
        <h3 class="mt-4 text-lg font-semibold text-[#0B0F0E]">Ustadz Abu Qatadah</h3>
        <p class="text-gray-600 text-sm">Dai dan Pengasuh Kajian Sunnah</p>
      </div>

      {{-- Card 2 --}}
      <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-4">
        <img src="{{ asset('images/images2.png') }}" 
             class="w-full h-64 object-cover rounded-md" alt="Ustadz 2">
        <h3 class="mt-4 text-lg font-semibold text-[#0B0F0E]">Ustadz Khalid Basalamah</h3>
        <p class="text-gray-600 text-sm">Dai, Dosen, dan Penasihat Yayasan</p>
      </div>

      {{-- Card 3 --}}
      <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition p-4">
        <img src="{{ asset('images/images2.png') }}" 
             class="w-full h-64 object-cover rounded-md" alt="Ustadz 3">
        <h3 class="mt-4 text-lg font-semibold text-[#0B0F0E]">Ustadz Nizar Saad Jabal</h3>
        <p class="text-gray-600 text-sm">Sekretaris Dewan Fatwa Al-Irsyad</p>
      </div>
    </div>
  </div>
</section>

{{-- Video Section --}}
<section class="py-16 bg-[#0B7A42]/10">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <h2 class="text-2xl font-bold text-[#0B0F0E] mb-8">Rekomendasi dan Testimoni</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <iframe class="rounded-xl w-full h-64"
        src="https://www.youtube.com/embed/6Dh-RL__uN4" 
        title="YouTube video 1" frameborder="0" allowfullscreen></iframe>

      <iframe class="rounded-xl w-full h-64"
        src="https://www.youtube.com/embed/VYOjWnS4cMY" 
        title="YouTube video 2" frameborder="0" allowfullscreen></iframe>

      <iframe class="rounded-xl w-full h-64"
        src="https://www.youtube.com/embed/aqz-KE-bpKQ" 
        title="YouTube video 3" frameborder="0" allowfullscreen></iframe>
    </div>
  </div>
</section>
@endsection
