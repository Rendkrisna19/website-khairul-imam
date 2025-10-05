<section id="hero" class="relative w-full h-[85vh] overflow-hidden">
  {{-- Slideshow background --}}
  <div class="absolute inset-0">
    <img src="{{ asset('images/images2.png') }}" class="absolute inset-0 w-full h-full object-cover fade" id="slide1">
    <img src="{{ asset('images/images2.png') }}" class="absolute inset-0 w-full h-full object-cover fade opacity-0" id="slide2">
    <img src="{{ asset('images/images3.png') }}" class="absolute inset-0 w-full h-full object-cover fade opacity-0" id="slide3">
  </div>

  {{-- Overlay --}}
  <div class="absolute inset-0 bg-black/50"></div>

  {{-- Content --}}
  <div class="relative z-10 flex flex-col justify-center h-full px-6 md:px-16 text-white">
    <p class="bg-brand-yellow text-brand-black font-semibold px-3 py-1 rounded-md w-max">Selamat Datang di</p>
    <h1 class="text-4xl md:text-6xl font-bold mt-3">Khairul Imam<br>Islamic School</h1>
    <div class="mt-6 flex gap-4">
      <a href="#" class="bg-brand-green hover:bg-brand-dark text-white px-6 py-3 rounded-md font-semibold">DAFTAR PMB</a>
      <a href="#" class="border-2 border-white hover:bg-white hover:text-brand-black px-6 py-3 rounded-md font-semibold">VISI, MISI SEKOLAH →</a>
    </div>
  </div>
</section>

<script>
  const slides = [
    document.getElementById('slide1'),
    document.getElementById('slide2'),
    document.getElementById('slide3')
  ];
  let current = 0;
  setInterval(() => {
    slides[current].classList.add('opacity-0','scale-105');
    current = (current + 1) % slides.length;
    slides[current].classList.remove('opacity-0','scale-105');
  }, 5000);
</script>
