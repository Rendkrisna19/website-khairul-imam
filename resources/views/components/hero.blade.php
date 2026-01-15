{{-- ====== HERO dengan AOS ====== --}}
<section id="hero" class="relative w-full h-[85vh] overflow-hidden">
  {{-- Slideshow background --}}
  <div class="absolute inset-0">
    <img src="{{ asset('images/gedung 4.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover fade"
         id="slide1" alt="Slide 1">
    <img src="{{ asset('images/gedung 1.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover fade opacity-0"
         id="slide2" alt="Slide 2">
    <img src="{{ asset('images/gedung 2.jpg') }}"
         class="absolute inset-0 w-full h-full object-cover fade opacity-0"
         id="slide3" alt="Slide 3">
  </div>

  {{-- Overlay --}}
  <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/50 to-black/70"></div>

  {{-- Content --}}
  <div class="relative z-10 flex flex-col justify-center h-full px-6 md:px-16 text-white">
    <p class="bg-brand-yellow text-brand-black font-semibold px-3 py-1 rounded-md w-max"
       data-aos="fade-down" data-aos-delay="50">
      Selamat Datang di
    </p>

    <h1 class="text-4xl md:text-6xl font-bold mt-3 leading-tight"
        data-aos="zoom-in" data-aos-delay="200">
      Khairul Imam<br>Islamic School
    </h1>

    <div class="mt-6 flex gap-4" data-aos="fade-up" data-aos-delay="380">
      <a href="#"
         class="bg-brand-green hover:bg-brand-dark text-white px-6 py-3 rounded-md font-semibold shadow-lg shadow-black/10 transition">
        DAFTAR PMB
      </a>
      <a href="#"
         class="border-2 border-white/80 hover:bg-white hover:text-brand-black px-6 py-3 rounded-md font-semibold transition">
        VISI, MISI SEKOLAH →
      </a>
    </div>
  </div>
</section>

{{-- AOS CSS --}}
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

<style>
  /* Crossfade + subtle zoom untuk slideshow */
  #hero .fade {
    will-change: opacity, transform;
    transition-property: opacity, transform;
    transition-duration: 1200ms, 8000ms;
    transition-timing-function: ease, ease;
    transform: scale(1.02);           /* sedikit zoom agar halus saat crossfade */
  }

  /* Lebih ramah untuk user yang disable animasi */
  @media (prefers-reduced-motion: reduce) {
    #hero .fade {
      transition: none !important;
      transform: none !important;
    }
  }
</style>

{{-- Slideshow + AOS Init --}}
<script>
  // Slideshow sederhana
  const slides = [
    document.getElementById('slide1'),
    document.getElementById('slide2'),
    document.getElementById('slide3')
  ];
  let current = 0;

  setInterval(() => {
    slides[current].classList.add('opacity-0', 'scale-105'); // crossfade + zoom-out very subtle
    current = (current + 1) % slides.length;
    slides[current].classList.remove('opacity-0', 'scale-105');
  }, 5000);
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,              // animasi jalan sekali saat muncul
    duration: 800,           // durasi default
    easing: 'ease-out-cubic' // easing halus
  });
</script>
