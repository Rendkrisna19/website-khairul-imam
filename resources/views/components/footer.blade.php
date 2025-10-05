<footer class="bg-[#0B7A42] text-white">
  {{-- Konten Utama --}}
  <div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-4 gap-8">

    {{-- Logo & Sosmed --}}
    <div>
      <div class="flex items-center space-x-3 mb-4">
        <img src="{{ asset('logo.png') }}" alt="Logo Sekolah" class="w-12 h-12">
        <div>
          <h3 class="text-lg font-semibold">Khairul Imam Islamic School</h3>
        </div>
      </div>

      <div class="flex space-x-4 mt-3">
        <a href="#" class="bg-white/10 p-2 rounded-full hover:bg-yellow-400 hover:text-black transition">
          <i data-lucide="facebook" class="w-5 h-5"></i>
        </a>
        <a href="#" class="bg-white/10 p-2 rounded-full hover:bg-yellow-400 hover:text-black transition">
          <i data-lucide="instagram" class="w-5 h-5"></i>
        </a>
        <a href="#" class="bg-white/10 p-2 rounded-full hover:bg-yellow-400 hover:text-black transition">
          <i data-lucide="youtube" class="w-5 h-5"></i>
        </a>
      </div>

      <p class="mt-4 text-sm text-gray-200">
        Total Pengunjung: <span class="font-semibold text-yellow-400">11862</span>
      </p>
    </div>

    {{-- Informasi Kontak --}}
    <div>
      <h3 class="text-xl font-bold mb-3 text-yellow-400">Informasi Kontak</h3>
      <ul class="space-y-3 text-sm text-gray-100">
        <li class="flex items-start gap-2">
          <i data-lucide="map-pin" class="w-5 h-5 text-yellow-400"></i>
          <span>Jl. Lenteng Agung Raya No. 36, Jagakarsa, Jakarta Selatan</span>
        </li>
        <li class="flex items-center gap-2">
          <i data-lucide="phone" class="w-5 h-5 text-yellow-400"></i>
          <a href="tel:08123456789" class="hover:text-yellow-400">0812-3456-789</a>
        </li>
        <li class="flex items-center gap-2">
          <i data-lucide="mail" class="w-5 h-5 text-yellow-400"></i>
          <a href="mailto:khairulimamschool@gmail.com" class="hover:text-yellow-400">
            khairulimamschool@gmail.com
          </a>
        </li>
      </ul>
    </div>

    {{-- Menu --}}
    <div>
      <h3 class="text-xl font-bold mb-3 text-yellow-400">Menu</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="#" class="hover:text-yellow-400 transition">PMB Online</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Penasihat Sekolah</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Fasilitas</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Galeri</a></li>
        <li><a href="#" class="hover:text-yellow-400 transition">Berita</a></li>
      </ul>
    </div>

    {{-- Google Maps --}}
    <div>
      <h3 class="text-xl font-bold mb-3 text-yellow-400">Lokasi Kami</h3>
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.3262437742684!2d106.83028017499115!3d-6.219448360928842!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f179b1e8b8ad%3A0x8a777b3a312d5d58!2sThayba%20Islamic%20School!5e0!3m2!1sen!2sid!4v1700000000000"
        width="100%"
        height="180"
        style="border:0; border-radius:8px;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>
  </div>

  {{-- Copyright Full Hitam --}}
  <div class="w-full bg-black text-center py-4 text-sm text-gray-300">
    <p>
      Copyright © {{ date('Y') }}
      <span class="text-yellow-400 font-semibold">Khairul Imam Islamic School</span> —
      All Rights Reserved.
    </p>
  </div>
</footer>

{{-- Icon --}}
<script>
  lucide.createIcons();
</script>
