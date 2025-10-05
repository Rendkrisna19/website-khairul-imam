<section id="video" class="relative bg-[#0B7A42] text-white text-center py-24" data-aos="fade-up" data-aos-duration="900">
  <div class="max-w-4xl mx-auto px-4">
    <h2 class="text-3xl md:text-4xl font-bold leading-snug mb-8" data-aos="fade-up" data-aos-delay="100">
      Melangkah Bersama Meluruskan Aqidah,<br />
      Membenahi Ibadah Dan Meraih Prestasi
    </h2>

    <!-- Tombol Play -->
    <button id="playButton"
      class="relative z-10 w-16 h-16 md:w-20 md:h-20 rounded-full bg-[#3B1B18] flex items-center justify-center
             hover:bg-[#222] transition-all duration-300 mx-auto ring-4 ring-white/30 hover:ring-[#FFD700]/80"
      data-aos="zoom-in" data-aos-delay="200">
      <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"
           class="w-8 h-8 md:w-10 md:h-10 translate-x-0.5">
        <path d="M8 5v14l11-7z" />
      </svg>
      <span class="absolute inset-0 rounded-full animate-ping bg-white/20"></span>
    </button>
  </div>

  <!-- Overlay Video -->
  <div id="videoOverlay"
       class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center"
       data-aos="fade-in" data-aos-delay="300">
    <div class="relative w-[90%] md:w-[70%] lg:w-[60%] aspect-video bg-black rounded-xl overflow-hidden shadow-lg" data-aos="zoom-in" data-aos-delay="350">
      <iframe id="youtubeVideo" class="w-full h-full"
              src="https://www.youtube.com/embed/dQw4w9WgXcQ"
              title="Video Thayba"
              allow="autoplay; encrypted-media"
              allowfullscreen></iframe>
      <button id="closeVideo"
        class="absolute top-2 right-2 bg-white/20 hover:bg-red-600 text-white p-2 rounded-full transition-colors duration-300"
        data-aos="fade-down" data-aos-delay="400">
        ✕
      </button>
    </div>
  </div>

  <!-- Script -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const playButton = document.getElementById('playButton');
      const overlay = document.getElementById('videoOverlay');
      const closeVideo = document.getElementById('closeVideo');
      const iframe = document.getElementById('youtubeVideo');

      playButton.addEventListener('click', () => {
        overlay.classList.remove('hidden');
        iframe.src = "https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1";
      });

      closeVideo.addEventListener('click', () => {
        overlay.classList.add('hidden');
        iframe.src = "";
      });

      overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
          overlay.classList.add('hidden');
          iframe.src = "";
        }
      });
    });
  </script>
</section>
