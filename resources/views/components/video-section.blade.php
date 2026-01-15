<section id="video" class="relative bg-[#0B7A42] overflow-hidden py-24" data-aos="fade-up" data-aos-duration="900">
  
  {{-- Background Pattern Overlay (Hiasan) --}}
  <div class="absolute inset-0 opacity-10 pointer-events-none" 
       style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
  </div>
  
  {{-- Gradient Overlay untuk kedalaman --}}
  <div class="absolute inset-0 bg-gradient-to-b from-black/10 to-transparent pointer-events-none"></div>

  <div class="relative z-10 max-w-5xl mx-auto px-6 text-center text-white">
    
    {{-- Judul --}}
    <h2 class="text-3xl md:text-5xl font-bold leading-tight mb-10 drop-shadow-lg" data-aos="fade-up" data-aos-delay="100">
      Melangkah Bersama Meluruskan Aqidah,<br class="hidden md:block" />
      <span class="text-yellow-300">Membenahi Ibadah</span> Dan Meraih Prestasi
    </h2>

    {{-- Tombol Play dengan Efek Ripple --}}
    <div class="relative inline-flex group" data-aos="zoom-in" data-aos-delay="200">
        {{-- Lingkaran Animasi Luar --}}
        <div class="absolute inset-0 bg-white/30 rounded-full animate-ping group-hover:animate-none"></div>
        <div class="absolute inset-0 bg-white/20 rounded-full animate-pulse"></div>
        
        {{-- Tombol Utama --}}
        <button id="playButton"
          class="relative z-10 w-20 h-20 md:w-24 md:h-24 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-2xl transform transition-all duration-300 group-hover:scale-110 ring-4 ring-white/50 group-hover:ring-white">
          <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-10 h-10 md:w-12 md:h-12 ml-1">
            <path d="M8 5v14l11-7z" />
          </svg>
        </button>
    </div>
    
    <p class="mt-6 text-green-100 font-medium text-sm md:text-base tracking-wide uppercase" data-aos="fade-up" data-aos-delay="300">
        Tonton Profil Video Kami
    </p>

  </div>

  {{-- MODAL VIDEO OVERLAY --}}
  <div id="videoOverlay"
       class="fixed inset-0 z-[9999] hidden bg-black/90 backdrop-blur-md flex items-center justify-center transition-opacity duration-300 p-4"
       aria-hidden="true">
    
    <div class="relative w-full max-w-5xl aspect-video bg-black rounded-2xl shadow-2xl overflow-hidden border border-white/10 transform scale-95 transition-transform duration-300" id="videoContent">
      
        {{-- Tombol Close --}}
        <button id="closeVideo"
            class="absolute top-4 right-4 z-20 bg-black/50 hover:bg-red-600 text-white w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300 backdrop-blur group border border-white/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Iframe Youtube --}}
        <iframe id="youtubeVideo" 
                class="absolute inset-0 w-full h-full"
                src="" {{-- SRC dikosongkan dulu agar ringan --}}
                title="Video Profil Sekolah"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
        </iframe>
    </div>
  </div>

  {{-- SCRIPT LOGIC --}}
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const playButton = document.getElementById('playButton');
      const overlay = document.getElementById('videoOverlay');
      const videoContent = document.getElementById('videoContent');
      const closeVideo = document.getElementById('closeVideo');
      const iframe = document.getElementById('youtubeVideo');

      // Masukkan ID Video Youtube Anda di sini (bagian setelah v= atau youtu.be/)
      // Link asli: https://youtu.be/idfdAJWu-Aw
      const videoID = "idfdAJWu-Aw"; 

      playButton.addEventListener('click', () => {
        // 1. Munculkan Overlay
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Matikan scroll body
        
        // 2. Set URL Embed dengan Autoplay
        // Format: https://www.youtube.com/embed/[ID]?autoplay=1
        iframe.src = `https://www.youtube.com/embed/${videoID}?autoplay=1&rel=0`;

        // 3. Animasi Zoom In
        setTimeout(() => {
            videoContent.classList.remove('scale-95');
            videoContent.classList.add('scale-100');
        }, 50);
      });

      // Fungsi Menutup Video
      const hideVideo = () => {
        videoContent.classList.remove('scale-100');
        videoContent.classList.add('scale-95');
        
        setTimeout(() => {
            overlay.classList.add('hidden');
            iframe.src = ""; // Stop video agar suara mati
            document.body.style.overflow = 'auto'; // Hidupkan scroll body
        }, 200);
      };

      closeVideo.addEventListener('click', hideVideo);
      
      // Tutup jika klik di area gelap (luar video)
      overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            hideVideo();
        }
      });

      // Tutup pakai tombol ESC
      document.addEventListener('keydown', (e) => {
        if (e.key === "Escape" && !overlay.classList.contains('hidden')) {
            hideVideo();
        }
      });
    });
  </script>

</section>