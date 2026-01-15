@extends('layouts.app')

@php
    // =====================================================================
    // 🗂️ DATA EKSTRAKURIKULER
    // =====================================================================
    // Atur semua konten ekskul di sini agar lebih rapi dan mudah diedit.
    // Pastikan path gambar ('img') sesuai dengan folder project Anda.
    // =====================================================================

    $ekskul_data = [
        'ra' => [
            [
                'title' => '🎵 Seni Tari',
                'desc'  => 'Melatih motorik dan kelenturan tubuh anak sejak dini.',
                // Pastikan gambar ini ada. Contoh: public/images/ekskul/ra-tari.jpg
                'img'   => 'images/ekskul/TARI.jpg'
            ],
             // Tambahkan ekskul RA lainnya di sini...
        ],
        'tk' => [
            ['title' => '🎨 Mewarnai', 'desc' => '', 'img' => 'images/gallery/tk-1.jpg'],
            ['title' => '🇬🇧 English Club', 'desc' => '', 'img' => 'images/gallery/tk-6.jpg'],
            ['title' => '🎵 Menari', 'desc' => '', 'img' => 'images/gallery/tk-4.jpg'],
        ],
        'sd' => [
             // Kosongkan array jika masih "coming soon"
        ],
        'smp' => [
            ['title' => '🏀 Basket', 'desc' => 'Melatih ketangkasan dan kerjasama tim.', 'img' => 'images/gallery/smp-1.jpg'],
            ['title' => '⚽ Futsal', 'desc' => 'Olahraga favorit untuk menjaga kebugaran.', 'img' => 'images/gallery/smp-2.jpg'],
            ['title' => '🖌️ Lukis', 'desc' => 'Mengekspresikan kreativitas melalui kanvas.', 'img' => 'images/gallery/smp-3.jpg'],
            ['title' => '📖 Tahfidz', 'desc' => 'Program unggulan menghafal Al-Qur\'an.', 'img' => 'images/gallery/smp-4.jpg'],
            ['title' => '🎤 Tahsin', 'desc' => 'Memperbaiki bacaan Al-Qur\'an sesuai tajwid.', 'img' => 'images/gallery/smp-5.jpg'],
            ['title' => '💃 Tari', 'desc' => 'Melestarikan seni budaya tradisional.', 'img' => 'images/gallery/smp-6.jpg'],
        ],
        'sma' => [
            ['title' => '⚽ Futsal', 'desc' => '', 'img' => 'images/gallery/sma-1.JPG'],
            ['title' => '📖 Tahfidz', 'desc' => '', 'img' => 'images/gallery/sma-2.JPG'],
            ['title' => '🎤 Tahsin', 'desc' => '', 'img' => 'images/gallery/sma-3.JPG'],
            ['title' => '💃 Tari', 'desc' => '', 'img' => 'images/gallery/sma-4.jpg'],
            ['title' => '🖌️ Lukis', 'desc' => '', 'img' => 'images/gallery/sma-5.jpg'],
        ],
    ];
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24 md:py-32" style="background-image: url('{{ asset('images/gallery/smp-6.jpg') }}');">
        <div class="absolute inset-0 bg-green-950/80"></div> {{-- Overlay lebih gelap agar teks terbaca --}}
        <div class="relative max-w-6xl mx-auto px-6 text-center text-white">
            {{-- Hiasan kecil --}}
            <span class="inline-block mb-4 text-yellow-400 bg-yellow-400/20 px-4 py-1 rounded-full text-sm font-semibold tracking-wider uppercase">
                Bakat & Minat
            </span>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Ekstrakurikuler <br class="hidden md:block">
                <span class="text-yellow-400">Khairul Imam</span>
            </h1>
            <p class="text-green-100 text-lg max-w-2xl mx-auto">
                Wadah eksplorasi potensi untuk membentuk karakter unggul, kreatif, dan berprestasi di luar akademik.
            </p>
        </div>
    </section>

    {{-- NAVIGASI TABS (Sticky & Rapi) --}}
    <section class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-start md:justify-center gap-3 py-4 overflow-x-auto px-2 no-scrollbar">
                @foreach(array_keys($ekskul_data) as $level)
                    <button onclick="openTab('{{ $level }}')" id="tab-{{ $level }}"
                        class="tab-btn uppercase font-bold text-sm px-6 py-2.5 rounded-full transition-all duration-300 border-2 whitespace-nowrap {{ $level === 'smp' ? 'bg-green-800 text-white border-green-800 shadow-md' : 'text-gray-600 border-gray-100 hover:border-green-200 hover:bg-green-50' }}">
                        {{ strtoupper($level) }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AREA KONTEN UTAMA --}}
    <section class="py-16 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            {{-- LOOPING KONTEN BERDASARKAN DATA PHP --}}
            @foreach($ekskul_data as $level => $items)

                <div id="content-{{ $level }}" class="tab-content {{ $level === 'smp' ? '' : 'hidden' }}">

                    {{-- Judul Per Jenjang --}}
                    <div class="text-center mb-12">
                        <h2 class="text-3xl font-bold text-green-900 uppercase inline-block relative">
                            Ekskul {{ strtoupper($level) }}
                            {{-- Garis bawah hiasan --}}
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-1/2 h-1 bg-yellow-400 rounded-full"></div>
                        </h2>
                    </div>

                    {{-- Cek jika data kosong (Coming Soon) --}}
                    @if(empty($items))
                        <div class="flex flex-col items-center justify-center py-20 bg-white rounded-3xl shadow-sm border-2 border-dashed border-gray-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xl font-bold text-green-800">Coming Soon</p>
                            <p class="text-gray-500">Data ekstrakurikuler untuk jenjang ini sedang disiapkan.</p>
                        </div>
                    @else
                        {{-- GRID KARTU EKSKUL (PERSEGI & ZOOMABLE) --}}
                        {{-- Menggunakan grid-cols-2 di HP, 3 di Tablet, 4 di Desktop --}}
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 lg:gap-8">
                            @foreach($items as $item)
                                @php $imgSrc = asset($item['img']); @endphp

                                {{-- ITEM KARTU --}}
                                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden cursor-pointer h-full flex flex-col"
                                     onclick="showModal('{{ $imgSrc }}', '{{ $item['title'] }}')">

                                    {{-- KONTAINER GAMBAR (ASPECT-SQUARE = PERSEGI) --}}
                                    <div class="relative aspect-square bg-gray-100 overflow-hidden">
                                        <img src="{{ $imgSrc }}"
                                             alt="{{ $item['title'] }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out">

                                        {{-- OVERLAY HOVER DENGAN IKON ZOOM --}}
                                        <div class="absolute inset-0 bg-green-900/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center backdrop-blur-[2px]">
                                             <div class="bg-white/20 text-white p-3 rounded-full backdrop-blur-md border border-white/30 transform scale-75 group-hover:scale-100 transition duration-300">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                                             </div>
                                        </div>
                                    </div>

                                    {{-- KONTEN TEKS --}}
                                    <div class="p-5 text-center flex-grow flex flex-col justify-start relative">
                                        {{-- Aksen garis hijau di atas teks --}}
                                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-10 h-1 bg-green-500 rounded-b-full"></div>

                                        <h3 class="font-bold text-green-900 text-lg md:text-xl mt-2 mb-2 leading-tight group-hover:text-green-700 transition">
                                            {{ $item['title'] }}
                                        </h3>

                                        @if(!empty($item['desc']))
                                            <p class="text-sm text-gray-500 line-clamp-3 leading-relaxed">
                                                {{ $item['desc'] }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            @endforeach

        </div>
    </section>

    {{-- MODAL LIGHTBOX (POP-UP ZOOM) --}}
    {{-- Sama persis dengan halaman prestasi --}}
    <div id="imageModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/95 transition-opacity opacity-0 backdrop-blur-sm" id="modalBackdrop" onclick="closeModal()"></div>
        <div class="relative z-10 max-w-5xl w-full max-h-[90vh] p-4 flex flex-col items-center pointer-events-none">
            <div class="relative w-auto pointer-events-auto transform scale-95 opacity-0 transition-all duration-300" id="modalContent">
                 {{-- Tombol Close --}}
                <button onclick="closeModal()" class="absolute -top-12 right-0 md:-right-12 text-white hover:text-yellow-400 transition focus:outline-none p-2 group">
                    <span class="block transform group-hover:rotate-90 transition duration-300">
                         <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </span>
                </button>
                {{-- Gambar Full --}}
                <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[80vh] rounded-xl shadow-2xl object-contain border-2 border-white/10 bg-black">
                {{-- Caption di Modal --}}
                <h3 id="modalTitle" class="text-white text-center text-xl font-bold mt-4 tracking-wide"></h3>
            </div>
        </div>
    </div>

    @include('components.footer')

    {{-- JAVASCRIPT LOGIC --}}
    @push('scripts')
    <style>
        /* Utility untuk menghilangkan scrollbar di navigasi mobile */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Animasi halus saat pindah tab */
        .tab-content { animation: fadeInUp 0.5s ease-out forwards; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
        // 1. LOGIC NAVIGASI TAB
        function openTab(tabName) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(c => {
                c.classList.add('hidden');
                 // Reset animasi agar diputar ulang saat tab dibuka kembali
                c.style.animation = 'none';
                c.offsetHeight; /* trigger reflow */
                c.style.animation = null;
            });

            // Reset button styles
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-green-800', 'text-white', 'shadow-md', 'border-green-800');
                btn.classList.add('text-gray-600', 'border-gray-100', 'hover:border-green-200', 'hover:bg-green-50');
            });

            // Show selected content
            document.getElementById('content-' + tabName).classList.remove('hidden');

            // Highlight active button
            const activeBtn = document.getElementById('tab-' + tabName);
            activeBtn.classList.add('bg-green-800', 'text-white', 'shadow-md', 'border-green-800');
            activeBtn.classList.remove('text-gray-600', 'border-gray-100', 'hover:border-green-200', 'hover:bg-green-50');
        }

        // 2. LOGIC MODAL LIGHTBOX (ZOOM GAMBAR)
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const modalBackdrop = document.getElementById('modalBackdrop');
        const modalContent = document.getElementById('modalContent');

        function showModal(src, title) {
            modalImg.src = src;
            modalTitle.textContent = title;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalBackdrop.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
            document.body.style.overflow = 'hidden'; // Disable scroll body
        }

        function closeModal() {
            modalBackdrop.classList.add('opacity-0');
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modalImg.src = '';
                document.body.style.overflow = 'auto'; // Enable scroll body
            }, 300);
        }

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === "Escape" && !modal.classList.contains('hidden')) closeModal();
        });

        // Initialize Default Tab (SMP)
        document.addEventListener('DOMContentLoaded', () => openTab('smp'));
    </script>
    @endpush

@endsection