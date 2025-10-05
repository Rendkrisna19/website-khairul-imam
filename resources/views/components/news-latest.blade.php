<section id="news" class="py-16 bg-white" data-aos="fade-up" data-aos-duration="1000">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center justify-between gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
      <div>
        <p class="text-sm uppercase tracking-wide text-brand-black/80">Blog & Artikel</p>
        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-black">Artikel Terbaru</h2>
      </div>

      <a href="#"
         class="hidden sm:inline-flex items-center gap-2 bg-brand-black text-white font-semibold px-5 py-3 rounded-full hover:opacity-95"
         data-aos="fade-left" data-aos-delay="200">
        Lihat Semua Berita
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
      </a>
    </div>

    @php
      // ganti datanya sesuai kebutuhanmu
      $posts = [
        [
          'title' => 'Kajian Parenting SMP Khairul Imam',
          'excerpt' => 'Membentuk anak tangguh dengan cinta dan syariat.',
          'img' => 'images/images2.png',
          'url' => '#',
          'badge' => 'BERITA',
        ],
        [
          'title' => 'Penerimaan Murid Baru Tahun Ajaran 2026/2027',
          'excerpt' => 'Info dan ketentuan pendaftaran peserta didik baru.',
          'img' => 'images/images2.png',
          'url' => '#',
          'badge' => 'BERITA',
        ],
        [
          'title' => "Qur’anic Monthly Camp – Merajut Cinta Al-Qur’an",
          'excerpt' => 'Kegiatan QMC pertama berlangsung hangat dan bermakna.',
          'img' => 'images/images2.png',
          'url' => '#',
          'badge' => 'BERITA',
        ],
      ];
    @endphp

    <div class="grid md:grid-cols-3 gap-8">
      @foreach ($posts as $index => $p)
        <a href="{{ $p['url'] }}"
           class="group block border border-green-100 hover:border-green-200 rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-all"
           data-aos="fade-up" data-aos-delay="{{ 150 * $index }}">
          <div class="relative">
            <img src="{{ asset($p['img']) }}" alt="{{ $p['title'] }}"
                 class="w-full h-64 object-cover group-hover:brightness-105 transition">
            {{-- badge --}}
            @if(!empty($p['badge']))
              <span class="absolute top-3 right-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                           bg-brand-green text-white shadow">
                {{ $p['badge'] }}
              </span>
            @endif
          </div>

          <div class="p-5">
            <h3 class="text-lg md:text-xl font-extrabold text-brand-black group-hover:text-brand-green transition">
              {{ $p['title'] }}
            </h3>
            <p class="mt-2 text-sm text-gray-600">
              {{ $p['excerpt'] }}
            </p>

            <div class="mt-4 inline-flex items-center gap-1 text-brand-black font-semibold group-hover:text-brand-green">
              SELENGKAPNYA
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
            </div>
          </div>
        </a>
      @endforeach
    </div>

    {{-- tombol lihat semua di mobile --}}
    <div class="sm:hidden text-center mt-8" data-aos="fade-up" data-aos-delay="300">
      <a href="#" class="inline-flex items-center gap-2 bg-brand-black text-white font-semibold px-5 py-3 rounded-full hover:opacity-95 transition">
        Lihat Semua Berita
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
      </a>
    </div>
  </div>
</section>
