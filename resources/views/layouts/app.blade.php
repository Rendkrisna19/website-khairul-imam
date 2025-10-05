<!DOCTYPE html>
<html lang="id" x-data="{ mobileOpen:false, openBrosur:false }"> {{-- state global disini --}}
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Khairul Imam' }}</title>

  {{-- Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  {{-- AlpineJS (sekali saja) --}}
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  {{-- Favicon --}}
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

  {{-- Lucide Icons --}}
  <script src="https://unpkg.com/lucide@latest"></script>

  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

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
    body { font-family: 'Poppins', sans-serif; }
    .fade { transition: opacity 1.5s ease-in-out, transform 10s ease-in-out; }
    [x-cloak] { display: none !important; } /* cegah modal villager saat load */
  </style>
</head>
<body class="text-brand-black bg-white">

  {{-- Navbar (punya akses ke openBrosur karena state di <html>) --}}
  @include('partials.navbar')

  {{-- Floating Action Button / WhatsApp --}}
  @include('components.fab')

  <main>
    @yield('content')
  </main>

  {{-- Modal Brosur: pindahkan ke BODY dan satu scope dengan navbar --}}
  <div
  x-cloak
  x-show="openBrosur"
  x-transition.opacity
  class="fixed inset-0 bg-black/80 flex items-center justify-center z-[999]"
>
  <div class="relative max-w-5xl w-full mx-4 bg-white/10 rounded-lg overflow-hidden">
    
    {{-- Tombol tutup --}}
    <button
      @click="openBrosur = false"
      class="absolute top-3 right-3 bg-white rounded-full p-2 shadow hover:bg-gray-100"
      aria-label="Tutup modal"
    >
      <i data-lucide="x" class="w-5 h-5 text-brand-dark"></i>
    </button>

    {{-- Gambar brosur --}}
    <img
      src="{{ asset('images/bowsur.png') }}"
      alt="Brosur Khairul Imam"
      class="rounded-lg shadow-2xl w-full"
    />

    {{-- Tombol download --}}
    <div class="absolute bottom-4 right-4">
      <a
        href="{{ asset('images/bowsur.png') }}"
        download="Brosur-Khairul-Imam"
        class="flex items-center gap-2 bg-brand-green text-white px-4 py-2 rounded-lg shadow-md hover:bg-brand-dark transition"
      >
        <i data-lucide="download" class="w-5 h-5"></i>
        <span>Download Brosur</span>
      </a>
    </div>
  </div>
</div>

  <script>
    lucide.createIcons();
  </script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,            // animasi muncul sekali
    duration: 700,
    offset: 100,
    easing: 'ease-out-cubic'
  });
</script>
</body>
</html>
