<!DOCTYPE html>
<html lang="id" x-data="{ mobileOpen:false }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Khairul Imam' }}</title>

  {{-- Poppins --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">


  <!-- Lucide Icons CDN -->
<script src="https://unpkg.com/lucide@latest"></script>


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
              dark: '#064E2E',
              yellow: '#FACC15',
              black: '#0B0F0E'
            }
          }
        }
      }
    }
  </script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .fade { transition: opacity 1.5s ease-in-out, transform 10s ease-in-out; }
  </style>
</head>
<body class="text-brand-black bg-white">
  @include('partials.navbar')
 @include('components.fab')
  <main>
    @yield('content')
  </main>

  <script>
  lucide.createIcons();
</script>

</body>
</html>
