<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

<style>
  /* Navigasi Slider yang Modern */
  .custom-swiper-button {
    background-color: rgba(255, 255, 255, 0.9);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    color: #111 !important;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
  }
  .custom-swiper-button:hover {
    background-color: #FBBF24; /* Warna Kuning Brand */
    color: #000 !important;
    transform: scale(1.1);
  }
  .custom-swiper-button::after {
    font-size: 16px !important;
    font-weight: 800;
  }

  /* Tweak GLightbox agar Full Screen & Rapih */
  .gslide-image img {
    max-height: 95vh !important; /* Agar tidak kepanjangan di HP */
    object-fit: contain; /* Memastikan seluruh gambar terlihat utuh */
  }
  .glightbox-clean .gslide-description {
    background: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.8));
  }
</style>

<section id="why-brochure-full" class="relative py-16 md:py-24 bg-white overflow-hidden">

  {{-- Background Pattern Abstract --}}
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute right-0 top-0 w-1/2 h-full bg-gradient-to-l from-green-50 to-transparent opacity-60"></div>
    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-yellow-100 rounded-full blur-3xl opacity-50"></div>
  </div>

  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

      {{-- =================================== --}}
      {{-- KIRI: KONTEN TEKS (Tetap Rapih)     --}}
      {{-- =================================== --}}
      <div class="order-2 lg:order-1" data-aos="fade-right" data-aos-duration="1000">
        
        <div class="inline-block px-4 py-1.5 rounded-full bg-green-50 border border-green-100 mb-6">
          <span class="text-xs font-bold tracking-widest text-brand-green uppercase">
            ✨ Penerimaan Peserta Didik Baru
          </span>
        </div>

        <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 leading-[1.15] mb-6">
          Mewujudkan Generasi <br>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-green to-teal-600">
            Unggul & Berkarakter
          </span>
        </h2>

        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
          Bergabunglah bersama keluarga besar Khairul Imam. Kami menyediakan lingkungan pendidikan yang <strong>nyaman, modern, dan Islami</strong> untuk memaksimalkan potensi buah hati Anda.
        </p>

        {{-- List Poin --}}
        <div class="space-y-4 mb-10">
          <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-brand-green">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
              <h4 class="font-bold text-gray-900">Kurikulum Plus Tahfidz</h4>
              <p class="text-sm text-gray-500">Akademik unggul, hafalan terjaga.</p>
            </div>
          </div>
          
          <div class="flex items-center gap-4 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-700">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            </div>
            <div>
              <h4 class="font-bold text-gray-900">Ekstrakurikuler Lengkap</h4>
              <p class="text-sm text-gray-500">Mengasah bakat seni, olahraga & sains.</p>
            </div>
          </div>
        </div>

        <a href="{{ url('/ppdb') }}" class="inline-flex items-center justify-center w-full md:w-auto px-8 py-4 text-base font-bold text-white transition-all duration-200 bg-brand-black rounded-full shadow-lg hover:bg-gray-800 hover:shadow-xl hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
          Daftar Sekarang
        </a>
      </div>

      {{-- =================================== --}}
      {{-- KANAN: BROSUR INTERAKTIF (FULL)     --}}
      {{-- =================================== --}}
      <div class="order-1 lg:order-2 relative" data-aos="zoom-in" data-aos-duration="1000">
        
        {{-- Container Brosur dengan Rasio A4 (aspect-[210/297]) --}}
        <div class="relative w-full max-w-[380px] mx-auto">
          
          {{-- Frame Dekoratif --}}
          <div class="absolute inset-0 bg-brand-black rounded-2xl rotate-3 opacity-10 transform scale-105"></div>
          
          <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden ring-1 ring-black/5">
            
            {{-- SWIPER --}}
            <div class="swiper brosurSwiper aspect-[210/297]">
              <div class="swiper-wrapper">
                
                {{-- Slide 1 --}}
                <div class="swiper-slide group cursor-zoom-in">
                  {{-- Link href mengarah ke gambar full size --}}
                  <a href="{{ asset('images/browsur1.jpeg') }}" class="glightbox block h-full w-full" data-gallery="brosur-pmb" data-title="Brosur Halaman Depan" data-description="Halaman Depan: Informasi Visi Misi & Program Unggulan">
                    <img src="{{ asset('images/browsur1.jpeg') }}" alt="Brosur Depan" class="w-full h-full object-cover">
                    
                    {{-- Overlay "Klik untuk Perbesar" --}}
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                       <div class="bg-white/95 px-5 py-2.5 rounded-full shadow-lg flex items-center gap-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                          <svg class="w-5 h-5 text-brand-green" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                          <span class="font-bold text-gray-800 text-sm">Lihat Full Screen</span>
                       </div>
                    </div>
                  </a>
                </div>

                {{-- Slide 2 --}}
                <div class="swiper-slide group cursor-zoom-in">
                  <a href="{{ asset('images/browsur2.jpeg') }}" class="glightbox block h-full w-full" data-gallery="brosur-pmb" data-title="Brosur Halaman Belakang" data-description="Halaman Belakang: Rincian Biaya & Cara Pendaftaran">
                    <img src="{{ asset('images/browsur2.jpeg') }}" alt="Brosur Belakang" class="w-full h-full object-cover">
                    
                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                       <div class="bg-white/95 px-5 py-2.5 rounded-full shadow-lg flex items-center gap-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                          <svg class="w-5 h-5 text-brand-green" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                          <span class="font-bold text-gray-800 text-sm">Lihat Full Screen</span>
                       </div>
                    </div>
                  </a>
                </div>

              </div>
              
              {{-- Navigasi Tombol --}}
              <div class="swiper-button-next custom-swiper-button !right-3"></div>
              <div class="swiper-button-prev custom-swiper-button !left-3"></div>
              
              {{-- Pagination Dots --}}
              <div class="swiper-pagination !bottom-4"></div>
            </div>

          </div>

          {{-- Instruksi Swipe (Hanya muncul di HP) --}}
          <div class="md:hidden mt-4 text-center">
            <span class="inline-flex items-center gap-2 text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
              <svg class="w-4 h-4 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
              Geser untuk lihat halaman lain
            </span>
          </div>

        </div>

      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    
    // A. SWIPER (Untuk Slider Preview di Halaman)
    const swiper = new Swiper('.brosurSwiper', {
      // Efek 'Creative' agar transisi lebih smooth daripada card biasa
      effect: 'creative',
      creativeEffect: {
        prev: {
          shadow: true,
          translate: ['-20%', 0, -1],
        },
        next: {
          translate: ['100%', 0, 0],
        },
      },
      grabCursor: true,
      loop: true, // Bisa digeser terus tanpa putus
      speed: 600,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
        dynamicBullets: true,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });

    // B. GLIGHTBOX (Untuk Zoom Full Screen)
    const lightbox = GLightbox({
      selector: '.glightbox', // Menargetkan class .glightbox
      touchNavigation: true, // Bisa swipe di HP saat mode zoom
      loop: true, // Bisa muter terus
      zoomable: true, // FITUR UTAMA: Bisa di-zoom cubit
      draggable: true, // Bisa digeser saat di-zoom
      
      // KONFIGURASI AGAR FULL SCREEN & JELAS:
      width: '100vw',
      height: '100vh',
      skin: 'clean', // Tema bersih
      openEffect: 'zoom', // Efek buka membesar
      closeEffect: 'fade',
      slideEffect: 'slide', // Efek geser antar gambar di mode zoom
      
      // Memastikan gambar fit di layar dulu baru di-zoom
      descPosition: 'bottom',
    });
  });
</script>