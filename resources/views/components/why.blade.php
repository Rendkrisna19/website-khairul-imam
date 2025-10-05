<section id="why" class="relative overflow-hidden">
  {{-- BG hijau lembut + motif diagonal tipis --}}
  <div class="absolute inset-0 bg-brand-green/95"></div>
  <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
       style="background-image: repeating-linear-gradient(135deg, #fff, #fff 2px, transparent 2px, transparent 16px)">
  </div>

  <div class="relative max-w-7xl mx-auto px-4 py-16 md:py-20">
    <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">

      {{-- KIRI: Judul + alasan --}}
      <div class="text-white" data-aos="fade-right" data-aos-duration="1000">
        <p class="text-sm uppercase tracking-widest font-semibold text-brand-yellow">
          Mengapa Memilih Kami?
        </p>
        <h2 class="mt-2 text-3xl md:text-5xl font-extrabold leading-tight">
          Khairul Imam Islamic School
        </h2>

        <ul class="mt-8 space-y-6">
          {{-- item --}}
          <li class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="100">
            <span class="shrink-0 grid place-items-center w-8 h-8 rounded-full
                         bg-brand-black ring-2 ring-white/10">
              {{-- check icon kuning --}}
              <svg class="w-5 h-5 text-brand-yellow" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 16.2l-3.5-3.5L4 14.2 9 19l11-11-1.5-1.5z"/>
              </svg>
            </span>
            <div>
              <h3 class="font-bold text-lg">8 Program Unggulan</h3>
              <p class="text-white/85 leading-relaxed">
                Program Al-Qur’an, bahasa asing, sains, seni, olahraga, kepemimpinan, sosial,
                dan penguatan karakter—dirancang holistik untuk potensi siswa.
              </p>
            </div>
          </li>

          <li class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="250">
            <span class="shrink-0 grid place-items-center w-8 h-8 rounded-full
                         bg-brand-black ring-2 ring-white/10">
              <svg class="w-5 h-5 text-brand-yellow" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 16.2l-3.5-3.5L4 14.2 9 19l11-11-1.5-1.5z"/>
              </svg>
            </span>
            <div>
              <h3 class="font-bold text-lg">Fasilitas Lengkap & Nyaman</h3>
              <p class="text-white/85 leading-relaxed">
                Kelas full AC, lab sains & komputer, perpustakaan, lapangan, ruang seni,
                musholla, CCTV—mendukung proses belajar yang kondusif.
              </p>
            </div>
          </li>

          <li class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="400">
            <span class="shrink-0 grid place-items-center w-8 h-8 rounded-full
                         bg-brand-black ring-2 ring-white/10">
              <svg class="w-5 h-5 text-brand-yellow" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9 16.2l-3.5-3.5L4 14.2 9 19l11-11-1.5-1.5z"/>
              </svg>
            </span>
            <div>
              <h3 class="font-bold text-lg">Guru Profesional & Berpengalaman</h3>
              <p class="text-white/85 leading-relaxed">
                Pendidik tersertifikasi dengan kompetensi tinggi, membimbing akademik sekaligus
                pembinaan akhlak & karakter.
              </p>
            </div>
          </li>
        </ul>

        <div class="mt-8" data-aos="fade-up" data-aos-delay="550">
          <a href="{{ url('/pmb/info') }}"
             class="inline-flex items-center gap-2 bg-brand-black text-white px-6 py-3 rounded-full
                    font-semibold shadow hover:opacity-95 focus:outline-none">
            Lihat Info PMB
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5-5 5M6 12h12"/>
            </svg>
          </a>
        </div>
      </div>

      {{-- KANAN: gambar brosur --}}
      <div class="relative" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="300">
        <div class="bg-white/90 rounded-xl shadow-2xl ring-1 ring-black/5 p-3 md:p-4">
          <img
            src="{{ asset('images/bowsur.png') }}"  {{-- ganti sesuai file brosurmu --}}
            alt="Brosur Penerimaan Murid Baru"
            class="w-full h-auto rounded-lg object-contain">
        </div>

        {{-- aksen pita kuning di pojok kanan-atas --}}
        <div class="hidden md:block absolute -top-3 -right-3" data-aos="fade-down" data-aos-delay="600">
          <span class="inline-block bg-brand-yellow text-brand-black text-xs font-bold px-3 py-1
                        rounded-full shadow">Admission</span>
        </div>
      </div>
    </div>
  </div>
</section>
