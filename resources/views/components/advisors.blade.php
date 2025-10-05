<section id="advisors" class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center mb-10">
      <p class="text-sm uppercase font-semibold tracking-wide text-brand-black/80">Penasihat</p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-brand-black">Dewan Penasehat Sekolah</h2>
    </div>

    @php
      // ganti logo & data sesuai kebutuhanmu
      $advisors = [
        ['name' => 'Ustadz Khalid Basalamah',    'role' => 'Dai, Dosen, Pengusaha',                          'logo' => 'logo.png'],
        ['name' => 'Ustadz Nizar Saad Jabal',    'role' => 'Sekretaris Dewan Fatwa Perhimpunan Al-Irsyad',   'logo' => 'logo.png'],
        ['name' => 'Ustadz Abu Qatadah',         'role' => 'Pembina Yayasan',                                'logo' => 'logo.png'],
        ['name' => 'Dr. Ahmad Fauzi',            'role' => 'Akademisi & Konsultan Pendidikan',               'logo' => 'logo.png'],
        ['name' => 'Ustadzah Siti Maryam, M.Pd', 'role' => 'Praktisi Kurikulum',                             'logo' => 'logo.png'],
      ];
    @endphp

    <div class="relative">
      {{-- TRACK --}}
      <div id="advisorTrack"
           class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory px-1 py-2
                  [&::-webkit-scrollbar]:hidden [-ms-overflow-style:'none'] [scrollbar-width:'none']">
        @foreach ($advisors as $a)
          {{-- SLIDE --}}
          <div class="snap-start shrink-0 w-[88%] sm:w-[70%] md:w-[48%] lg:w-[32%]">
            <div class="h-full rounded-xl  -green-100  p-6">
              <div class="flex items-center gap-4">
                <img src="{{ asset($a['logo']) }}" alt="logo" class="w-12 h-12 object-contain" />
                <div>
                  <h3 class="text-lg md:text-xl font-extrabold text-brand-green">{{ $a['name'] }}</h3>
                  <p class="text-sm text-gray-600">{{ $a['role'] }}</p>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Controls --}}
      <button id="prevAdvisor"
              class="hidden md:flex absolute -left-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-white shadow hover:bg-green-50  -green-100">
        <i data-lucide="chevron-left" class="w-5 h-5 text-brand-green"></i>
      </button>
      <button id="nextAdvisor"
              class="hidden md:flex absolute -right-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-white shadow hover:bg-green-50  -green-100">
        <i data-lucide="chevron-right" class="w-5 h-5 text-brand-green"></i>
      </button>

      {{-- Dots --}}
      <div id="advisorDots" class="mt-6 flex items-center justify-center gap-2"></div>
    </div>
  </div>

  <script>
    // init lucide (jaga-jaga kalau belum dipanggil di layout)
    if (window.lucide) { lucide.createIcons(); }

    (function () {
      const track = document.getElementById('advisorTrack');
      const slides = Array.from(track.children);
      const prevBtn = document.getElementById('prevAdvisor');
      const nextBtn = document.getElementById('nextAdvisor');
      const dotsWrap = document.getElementById('advisorDots');

      // hitung lebar slide (berbasis slide pertama)
      const getSlideWidth = () => slides[0].getBoundingClientRect().width + 24; // gap 24 (gap-6)

      // buat dots
      slides.forEach((_, i) => {
        const b = document.createElement('button');
        b.className = 'h-2.5 w-2.5 rounded-full bg-green-200';
        b.setAttribute('data-idx', i);
        dotsWrap.appendChild(b);
      });
      const dots = Array.from(dotsWrap.children);

      let idx = 0;
      let autoplayId;

      const updateDots = () => {
        dots.forEach((d, i) => d.className = 'h-2.5 w-2.5 rounded-full ' + (i === idx ? 'bg-brand-green' : 'bg-green-200'));
      };

      const goTo = (i) => {
        idx = (i + slides.length) % slides.length;
        track.scrollTo({ left: idx * getSlideWidth(), behavior: 'smooth' });
        updateDots();
      };

      const next = () => goTo(idx + 1);
      const prev = () => goTo(idx - 1);

      // autoplay 5s
      const startAutoplay = () => {
        stopAutoplay();
        autoplayId = setInterval(next, 5000);
      };
      const stopAutoplay = () => autoplayId && clearInterval(autoplayId);

      // events
      nextBtn?.addEventListener('click', () => { next(); startAutoplay(); });
      prevBtn?.addEventListener('click', () => { prev(); startAutoplay(); });
      dots.forEach(d => d.addEventListener('click', (e) => { goTo(+e.currentTarget.dataset.idx); startAutoplay(); }));

      // drag / swipe
      let isDown = false, startX = 0, scrollLeft = 0;
      track.addEventListener('pointerdown', (e) => {
        isDown = true; startX = e.pageX; scrollLeft = track.scrollLeft;
        track.setPointerCapture(e.pointerId); stopAutoplay();
      });
      track.addEventListener('pointermove', (e) => {
        if (!isDown) return;
        const dx = e.pageX - startX;
        track.scrollLeft = scrollLeft - dx;
      });
      track.addEventListener('pointerup', (e) => {
        if (!isDown) return; isDown = false; track.releasePointerCapture(e.pointerId);
        // snap ke slide terdekat
        const w = getSlideWidth();
        const nearest = Math.round(track.scrollLeft / w);
        goTo(nearest);
        startAutoplay();
      });
      track.addEventListener('pointercancel', () => { isDown = false; startAutoplay(); });

      // update idx saat manual scroll
      track.addEventListener('scroll', () => {
        const w = getSlideWidth();
        const cur = Math.round(track.scrollLeft / w);
        if (cur !== idx) { idx = cur; updateDots(); }
      });

      // responsive change
      window.addEventListener('resize', () => goTo(idx));

      // init
      updateDots();
      startAutoplay();
    })();
  </script>
</section>
