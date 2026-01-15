@extends('layouts.app')

@section('content')

  {{-- HERO / HEADER --}}
 <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                Beranda > Kontak
            </p>
        </div>
    </section>

  {{-- INFO STRIP (3 KARTU) --}}
  <section class="max-w-7xl mx-auto px-6 md:px-8 -mt-10 relative z-10">
    <div class="grid md:grid-cols-3 gap-5">
      {{-- lokasi --}}
      <div class="rounded-xl bg-white shadow p-6 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full"
             style="background:#FACC15; color:white">
          <i data-lucide="map-pin" class="w-6 h-6"></i>
        </div>
        <h4 class="font-semibold text-[#0B0F0E]">Lokasi Sekolah</h4>
        <p class="text-sm mt-1 text-gray-600">
         Jl. Stm Ujung/suka Teguh Medan,<br> Kota Medan
        </p>
      </div>

      {{-- email --}}
      <div class="rounded-xl bg-white shadow p-6 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full"
             style="background:#FACC15; color:white">
          <i data-lucide="mail" class="w-6 h-6"></i>
        </div>
        <h4 class="font-semibold text-[#0B0F0E]">Alamat Email</h4>
        <a href="mailto:khairulimamschool@gmail.com" class="text-sm mt-1 text-[#064E2E] hover:underline">
          smasit.khairulimam2011@gmail.com
        </a>
      </div>

      {{-- telepon --}}
      <div class="rounded-xl bg-white shadow p-6 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full"
             style="background:#FACC15; color:white">
          <i data-lucide="phone" class="w-6 h-6"></i>
        </div>
        <h4 class="font-semibold text-[#0B0F0E]">No. Telepon</h4>
        <a href="tel: 0617873038" class="text-sm mt-1 text-[#064E2E] hover:underline">
          0617873038
        </a>
      </div>
    </div>
  </section>

  {{-- FORM + COPY --}}
  <section class="max-w-7xl mx-auto px-6 md:px-8 py-12">
    <div class="grid md:grid-cols-2 gap-10 items-start">
      {{-- FORM --}}
      <div class="rounded-2xl shadow-lg p-6 md:p-8"
           style="background:#0B7A42; color:white">
        <h3 class="text-xl md:text-2xl font-bold mb-6">Kontak Form</h3>

        <form action="#" method="POST" class="space-y-3">
          @csrf
          <div class="grid md:grid-cols-2 gap-3">
            <input type="text" placeholder="Nama Lengkap"
                   class="w-full rounded-md px-4 py-3 text-[#0B0F0E] placeholder-gray-500 outline-none"
                   />
            <input type="email" placeholder="Email"
                   class="w-full rounded-md px-4 py-3 text-[#0B0F0E] placeholder-gray-500 outline-none"
                   />
          </div>

          <div class="grid md:grid-cols-2 gap-3">
            <input type="text" placeholder="Judul"
                   class="w-full rounded-md px-4 py-3 text-[#0B0F0E] placeholder-gray-500 outline-none"
                   />
            <input type="text" placeholder="No. Telepon / Whatsapp"
                   class="w-full rounded-md px-4 py-3 text-[#0B0F0E] placeholder-gray-500 outline-none"
                   />
          </div>

          <textarea rows="5" placeholder="Pesan Anda"
                    class="w-full rounded-md px-4 py-3 text-[#0B0F0E] placeholder-gray-500 outline-none"></textarea>

          <button type="submit"
                  class="w-full rounded-md px-6 py-3 font-semibold text-white transition"
                  style="background:#0B0F0E"
                  onmouseover="this.style.backgroundColor='#064E2E'"
                  onmouseout="this.style.backgroundColor='#0B0F0E'">
            KIRIM
          </button>
        </form>
      </div>

      {{-- COPY & SOSMED --}}
      <div>
        <p class="uppercase text-sm font-semibold" style="color:#064E2E">Hubungi Kami</p>
        <h2 class="text-2xl md:text-3xl font-extrabold text-[#0B0F0E] mt-1">
          Punya Pertanyaan?
        </h2>
        <p class="text-gray-700 mt-3 leading-relaxed">
          Jika Anda memiliki pertanyaan untuk kami silahkan hubungi kami melalui
          informasi kontak atau kontak form yang ada di halaman ini. Tim kami akan
          membalas pertanyaan Anda secepatnya.
        </p>

        <div class="flex items-center gap-3 mt-5">
          <a href="#" class="inline-flex h-9 w-9 items-center justify-center rounded-md text-white"
             style="background:#0B0F0E"><i data-lucide="facebook" class="w-4 h-4"></i></a>
          <a href="#" class="inline-flex h-9 w-9 items-center justify-center rounded-md text-white"
             style="background:#0B0F0E"><i data-lucide="instagram" class="w-4 h-4"></i></a>
          <a href="#" class="inline-flex h-9 w-9 items-center justify-center rounded-md text-white"
             style="background:#0B0F0E"><i data-lucide="youtube" class="w-4 h-4"></i></a>
        </div>
      </div>
    </div>
  </section>

  {{-- MAPS FULL WIDTH --}}
  <section class="w-full">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.234351036509!2d98.68753874496119!3d3.5332809415442097!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30313a9b30c421cb%3A0xb8d2c03484c45e9!2sSekolah%20Islam%20Terpadu%20Khairul%20Imam!5e0!3m2!1sid!2sid!4v1763720695724!5m2!1sid!2sid"
        width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy">
    </iframe>
  </section>


  @include('components.footer')

  <script>
    try{ lucide.createIcons(); }catch(e){}
  </script>
@endsection
