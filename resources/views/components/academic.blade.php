<section id="academic" class="py-20 bg-gradient-to-b from-white to-green-50">
  <div class="max-w-7xl mx-auto px-4" data-aos="fade-up" data-aos-duration="800">
    
    {{-- Judul --}}
    <div class="text-center mb-12" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
      <p class="text-sm uppercase font-semibold text-brand-green tracking-wide">AKADEMIK</p>
      <h2 class="text-3xl md:text-4xl font-bold text-brand-black mt-2">
        Khairul Imam Islamic School
      </h2>
    </div>

    {{-- Grid Cards --}}
    <div class="grid md:grid-cols-3 gap-8">
      @php
        // Data Kartu: Judul, Gambar (dari folder Anda), dan Route Link
        $cards = [
          [
            'title' => 'Kalender Akademik',       
            'img'   => 'images/gedung 1.jpg', // Gambar Gedung
            'route' => route('akademik.kalender.sma') // Default ke SD
          ],
          [
            'title' => 'Kurikulum Sekolah',       
            'img'   => 'images/ruang lab komputer 2.jpg', // Gambar Suasana Belajar
            'route' => route('kurikulum-sekolah')
          ],
          [
            'title' => 'Program Sekolah',         
            'img'   => 'images/LOMBA 17 AGUSTUS 7.jpg', // Gambar Kegiatan
            'route' => route('akademik.program.sma') // Default ke SD
          ],
          [
            'title' => 'Prestasi Siswa',          
            'img'   => 'images/TRHOPY PERHARGAAN JUARA LOMBA.jpg', // Gambar Piala
            'route' => route('prestasi-akademik')
          ],
          [
            'title' => 'Kegiatan Ekstrakurikuler', 
            'img'   => 'images/EKSTRAKURIKULER FUTSAL (foto).jpg', // Gambar Ekskul Futsal
            'route' => route('ekstrakulikuler')
          ],
          [
            'title' => 'Guru dan Staff',          
            'img'   => 'images/images3.png', // Gambar Umum/Guru
            'route' => '#' // Pastikan route ini ada di web.php
          ],
        ];
      @endphp

      @foreach ($cards as $index => $card)
      <a href="{{ $card['route'] }}" 
         class="block" {{-- Jadikan link membungkus seluruh kartu --}}
         data-aos="zoom-in-up"
         data-aos-delay="{{ 150 * $index }}"
         data-aos-duration="700">
         
        <article class="relative overflow-hidden shadow-lg group cursor-pointer transition-all duration-500 bg-black/90 rounded-lg h-full">
          
          {{-- Gambar --}}
          <img
            src="{{ asset($card['img']) }}"
            alt="{{ $card['title'] }}"
            class="w-full h-64 object-cover group-hover:brightness-110 transition-all duration-700 rounded-t-lg transform group-hover:scale-105">

          {{-- Overlay hitam --}}
          <div class="absolute inset-0 bg-black/60 group-hover:bg-black/40 transition-all duration-500"></div>

          {{-- Aksen lingkaran pojok kanan atas --}}
          <div class="pointer-events-none absolute -top-10 -right-10 w-[320px] h-[320px] rounded-full
                     bg-brand-green/80 group-hover:bg-black/70 transition-colors duration-500">
          </div>

          {{-- Konten teks --}}
          <div class="absolute inset-0 p-6 flex flex-col justify-end">
            <div class="relative z-10">
              <h3 class="text-white font-bold text-lg md:text-xl mb-1 group-hover:text-brand-yellow transition-colors">
                {{ $card['title'] }}
              </h3>
              <span class="inline-flex items-center gap-1 text-white/90 group-hover:text-white
                           font-medium text-sm transition-transform duration-300 group-hover:translate-x-2">
                SELENGKAPNYA
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </span>
            </div>
          </div>
        </article>
      </a>
      @endforeach
    </div>
  </div>
</section>