<section id="contact" class="relative py-20" data-aos="fade-up" data-aos-duration="900">
  {{-- Background gambar + overlay hitam --}}
  <div class="absolute inset-0" aria-hidden="true">
    <img src="{{ asset('images/images2.png') }}" 
         alt="Background Kontak" 
         class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/80"></div>
  </div>

  {{-- Konten utama --}}
  <div class="relative max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-center">
    
    {{-- Kiri: Form --}}
    <div class="bg-brand-green rounded-2xl p-8 md:p-10 text-white shadow-2xl"
         data-aos="zoom-in" data-aos-delay="120" data-aos-duration="800">
      <h3 class="text-2xl font-bold mb-6" data-aos="fade-right" data-aos-delay="200">Kontak Form</h3>

      <form action="#" method="POST" class="space-y-4" data-aos="fade-up" data-aos-delay="240" data-aos-duration="700">
        @csrf
        <div class="grid md:grid-cols-2 gap-4" data-aos="fade-up" data-aos-delay="280">
          <input type="text" name="nama" placeholder="Nama Lengkap" 
                 class="w-full rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-brand-yellow outline-none" required>
          <input type="email" name="email" placeholder="Alamat Email" 
                 class="w-full rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-brand-yellow outline-none" required>
        </div>

        <div class="grid md:grid-cols-2 gap-4" data-aos="fade-up" data-aos-delay="320">
          <input type="text" name="judul" placeholder="Judul" 
                 class="w-full rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-brand-yellow outline-none" required>
          <input type="text" name="telepon" placeholder="No. Telepon / Whatsapp" 
                 class="w-full rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-brand-yellow outline-none" required>
        </div>

        <textarea name="pesan" rows="5" placeholder="Tulis Pesan" 
                  class="w-full rounded-lg px-4 py-3 text-gray-900 focus:ring-2 focus:ring-brand-yellow outline-none resize-none" required
                  data-aos="fade-up" data-aos-delay="360"></textarea>

        <button type="submit"
                class="w-full bg-brand-black text-white font-semibold py-3 rounded-lg hover:bg-brand-yellow hover:text-brand-black transition-all duration-300"
                data-aos="fade-up" data-aos-delay="420">
          KIRIM
        </button>
      </form>
    </div>

    {{-- Kanan: Info --}}
    <div class="text-white md:pl-8" data-aos="fade-left" data-aos-delay="160" data-aos-duration="900">
      <p class="text-brand-yellow font-semibold uppercase tracking-wide mb-2">Hubungi Kami</p>
      <h2 class="text-4xl font-extrabold leading-tight mb-4">Punya Pertanyaan?</h2>
      <p class="text-gray-200 text-base leading-relaxed mb-6">
        Jika Anda memiliki pertanyaan untuk kami, silakan hubungi kami melalui 
        form di samping atau informasi kontak yang tersedia. 
        Tim kami akan membalas pertanyaan Anda secepatnya.
      </p>

      <ul class="space-y-3 text-gray-200" data-aos="fade-up" data-aos-delay="240">
        <li class="flex items-center gap-2">
          <i data-lucide="map-pin" class="text-brand-yellow w-5 h-5"></i>
         Jl. Stm Ujung/suka Teguh Medan, Kota Medan
        </li>
        <li class="flex items-center gap-2">
          <i data-lucide="phone" class="text-brand-yellow w-5 h-5"></i>
          0617873038
        </li>
        <li class="flex items-center gap-2">
          <i data-lucide="mail" class="text-brand-yellow w-5 h-5"></i>
          smasit.khairulimam2011@gmail.com
        </li>
      </ul>
    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>
</section>
