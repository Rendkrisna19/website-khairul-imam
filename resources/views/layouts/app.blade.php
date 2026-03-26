<!DOCTYPE html>
<html lang="id" x-data="{ mobileOpen:false, openBrosur:false }" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  {{-- Meta Viewport: Kunci agar skala tidak aneh-aneh di HP --}}
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>{{ $title ?? 'Khairul Imam' }}</title>

  {{-- Fonts: KEMBALI KE ASAL (400, 600, 700) --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  {{-- AlpineJS --}}
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  {{-- Favicon --}}
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

  {{-- Lucide Icons --}}
  <script src="https://unpkg.com/lucide@latest"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  {{-- AOS Animation --}}
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

  {{-- Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { poppins: ['Poppins', 'sans-serif'] },
          colors: {
            brand: {
              green: '#0B7A42',
              dark:  '#064E2E',
              yellow:'#FACC15',
              black: '#0B0F0E',
            }
          }
        }
      }
    }
  </script>

  <style>
    /* Font Family dipaksa ke Body sesuai kode asli */
    body { font-family: 'Poppins', sans-serif; }

    /* FIX UTAMA: Mencegah Scroll Samping di HP */
    html, body {
      overflow-x: hidden;
      width: 100%;
      position: relative;
    }
    
    .fade { transition: opacity 1.5s ease-in-out, transform 10s ease-in-out; }
    [x-cloak] { display: none !important; }
  </style>
</head>

<body class="text-brand-black bg-white w-full overflow-x-hidden">

  {{-- Navbar --}}
  @include('partials.navbar')

  {{-- FAB --}}
  @include('components.fab')

  {{-- Konten Utama --}}
  <main class="w-full overflow-x-hidden">
    @yield('content')
  </main>
  
  @stack('scripts')

  {{-- MODAL BROSUR (RESPONSIF FIX) --}}
  <div
    x-cloak
    x-show="openBrosur"
    x-transition.opacity
    class="fixed inset-0 bg-black/90 flex items-center justify-center z-[9999] p-4"
  >
    <div class="relative w-full max-w-4xl bg-white rounded-xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]"
         @click.outside="openBrosur = false">
      
      {{-- Tombol Tutup --}}
      <div class="absolute top-3 right-3 z-20">
        <button
          @click="openBrosur = false"
          class="bg-white rounded-full p-2 shadow hover:bg-gray-100 transition"
        >
          <i data-lucide="x" class="w-6 h-6 text-brand-dark"></i>
        </button>
      </div>

      {{-- Gambar Scrollable --}}
      <div class="overflow-y-auto p-1 bg-gray-100 flex justify-center">
        <img
          src="{{ asset('images/bowsur.png') }}"
          alt="Brosur Khairul Imam"
          class="w-full h-auto object-contain"
        />
      </div>

      {{-- Footer Download --}}
      <div class="bg-white p-4 border-t flex justify-center z-10">
         <a
          href="{{ asset('images/bowsur.png') }}"
          download="Brosur-Khairul-Imam"
          class="flex items-center gap-2 bg-brand-green text-white px-6 py-2.5 rounded-lg shadow hover:bg-brand-dark transition"
        >
          <i data-lucide="download" class="w-5 h-5"></i>
          <span class="font-semibold">Download Brosur</span>
        </a>
      </div>
    </div>
  </div>

  <script>
    lucide.createIcons();
  </script>

  <script>
    AOS.init({
      once: true,           
      duration: 700,
      offset: 50, 
      easing: 'ease-out-cubic',
    });
  </script>
</body>
</html>