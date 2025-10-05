<section id="academic" class="py-20 bg-gradient-to-b from-white to-green-50">
  <div class="max-w-7xl mx-auto px-4">
    {{-- Judul --}}
    <div class="text-center mb-12">
      <p class="text-sm uppercase font-semibold text-brand-green tracking-wide">AKADEMIK</p>
      <h2 class="text-3xl md:text-4xl font-bold text-brand-black mt-2">
        Khairul Imam Islamic School
      </h2>
    </div>

    {{-- Grid Cards --}}
    <div class="grid md:grid-cols-3 gap-8">
      @php
        $cards = [
          ['title' => 'Kalender Akademik',        'img' => 'images/images2.png'],
          ['title' => 'Kurikulum Sekolah',        'img' => 'images/images2.png'],
          ['title' => 'Program Sekolah',          'img' => 'images/images2.png'],
          ['title' => 'Prestasi Siswa',           'img' => 'images/images2.png'],
          ['title' => 'Kegiatan Ekstrakurikuler', 'img' => 'images/images2.png'],
          ['title' => 'Guru dan Staff',           'img' => 'images/images2.png'],
        ];
      @endphp

      @foreach ($cards as $card)
      <article
        class="relative overflow-hidden shadow-lg group cursor-pointer transition-all duration-500 bg-black/90">
        {{-- Gambar --}}
        <img
          src="{{ asset($card['img']) }}"
          alt="{{ $card['title'] }}"
          class="w-full h-64 object-cover group-hover:brightness-110 transition-all duration-700">

        {{-- Overlay hitam --}}
        <div
          class="absolute inset-0 bg-black/60 group-hover:bg-black/40 transition-all duration-500"></div>

        {{-- Aksen lingkaran pojok kanan atas --}}
        <div
          class="pointer-events-none absolute -top-10 -right-10 w-[320px] h-[320px] rounded-full
                 bg-brand-green/80 group-hover:bg-black/70 transition-colors duration-500">
        </div>

        {{-- Konten teks --}}
        <div class="absolute inset-0 p-6 flex flex-col justify-end">
          <div class="relative z-10">
            <h3 class="text-white font-bold text-lg md:text-xl mb-1">
              {{ $card['title'] }}
            </h3>
            <a href="#"
               class="inline-flex items-center gap-1 text-white/90 group-hover:text-white
                      font-medium text-sm transition-transform duration-300 group-hover:translate-x-1">
              SELENGKAPNYA
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                   viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>
      </article>
      @endforeach
    </div>
  </div>
</section>
