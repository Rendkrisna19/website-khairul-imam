@extends('layouts.app')

@php
    $title = 'Prestasi Siswa - Khairul Imam';

    // ==========================================================
    // ⚙️ PENGATURAN JUMLAH FOTO
    // ==========================================================
    $jumlah_foto = [
        'ra'  => 6,
        'tk'  => 6,
        'sd'  => 8,
        'smp' => 9,
        'sma' => 19,
    ];

    // ==========================================================
    // 🎥 PENGATURAN VIDEO SMA (Google Drive ID)
    // ==========================================================
    $sma_videos = [
        '1' => '1gPAwBhzKaKZpou6Rz2NQeyO88EiBK62k', 
        '2' => '1u4Ipnike9dlg1qYTG44DPMd4rRqeA-fN', 
        '3' => '16Z9U9ah0BQZR-zZcTOisBaKlpVRKldLh', 
    ];
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24 md:py-32" style="background-image: url('{{ asset('images/prestasi/smp-11.jpg') }}');">
        <div class="absolute inset-0 bg-green-900/90"></div>
        <div class="relative max-w-6xl mx-auto px-6 text-center text-white">
            <span class="inline-block py-2 px-4 rounded-full bg-yellow-400 text-green-900 font-bold text-xs mb-6 tracking-widest uppercase shadow-md" data-aos="fade-down">
                Hall of Fame
            </span>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight" data-aos="fade-up">
                Galeri Prestasi <br>
                <span class="text-yellow-300">Khairul Imam</span>
            </h1>
            <p class="text-green-50 max-w-2xl mx-auto text-lg" data-aos="fade-up" data-aos-delay="100">
                Bukti nyata dedikasi siswa dalam mengukir sejarah gemilang.
            </p>
        </div>
    </section>

    {{-- NAVIGASI TABS --}}
    <section class="sticky top-0 z-40 bg-white shadow-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex overflow-x-auto md:justify-center gap-2 md:gap-4 py-4 px-2 no-scrollbar">
                @foreach(['ra', 'tk', 'sd', 'smp', 'sma'] as $level)
                    <button onclick="openTab('{{ $level }}')" id="tab-{{ $level }}" 
                        class="tab-btn uppercase whitespace-nowrap px-6 py-3 rounded-full font-bold text-sm md:text-base transition-all duration-300 border-2 {{ $level === 'smp' ? 'bg-green-800 text-white border-green-800 shadow-lg' : 'text-gray-600 border-transparent hover:bg-green-50' }}">
                        {{ $level }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONTENT AREA --}}
    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            @foreach($jumlah_foto as $level => $count)
                
                {{-- Container Tab --}}
                <div id="content-{{ $level }}" class="tab-content gallery-section {{ $level === 'smp' ? '' : 'hidden' }}">
                    
                    {{-- Judul Utama Per Level --}}
                    <div class="text-center mb-10 animate-fade-in">
                        <h2 class="text-3xl font-bold text-green-900 uppercase">Prestasi {{ $level }}</h2>
                        <div class="h-1 w-16 bg-yellow-400 mx-auto rounded-full mt-2"></div>
                    </div>

                    {{-- ======================================================== --}}
                    {{-- 📸 BAGIAN 1: GALERI FOTO (Posisi DI ATAS) --}}
                    {{-- ======================================================== --}}
                    
                    {{-- Header Section Foto --}}
                    <div class="flex items-center gap-4 mb-6">
                        <div class="h-8 w-1.5 bg-green-600 rounded-full"></div>
                        <div>
                            <h3 class="text-xl md:text-2xl font-bold text-gray-800">Galeri Foto</h3>
                        </div>
                    </div>

                    {{-- Grid Foto --}}
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 mb-16">
                        @for($i = 1; $i <= $count; $i++)
                            @php $imgSrc = asset('images/prestasi/'.$level.'-'.$i.'.jpg'); @endphp

                            <div onclick="showModal('{{ $imgSrc }}')" 
                                 class="group relative aspect-[4/3] bg-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 cursor-pointer border border-gray-100">
                                
                                <img 
                                    @if($level === 'smp') src="{{ $imgSrc }}" @else data-src="{{ $imgSrc }}" @endif
                                    alt="Prestasi {{ strtoupper($level) }} {{ $i }}" 
                                    class="lazy-img w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out"
                                    loading="lazy"
                                >
                                
                                {{-- Overlay Hover --}}
                                <div class="absolute inset-0 bg-green-900/60 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col gap-2 items-center justify-center cursor-zoom-in">
                                    <div class="bg-white p-3 rounded-full text-green-900 transform translate-y-4 group-hover:translate-y-0 transition duration-300 shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                                    </div>
                                    <span class="text-white text-xs font-bold tracking-wider transform translate-y-4 group-hover:translate-y-0 transition duration-300 delay-75">PERBESAR</span>
                                </div>
                            </div>
                        @endfor
                    </div>

                    {{-- State Kosong Foto --}}
                    @if($count == 0)
                        <div class="text-center py-20 bg-white rounded-xl border-2 border-dashed border-gray-300 mb-10">
                            <p class="text-gray-400">Belum ada dokumentasi foto yang diunggah.</p>
                        </div>
                    @endif


                    {{-- ======================================================== --}}
                    {{-- 🎥 BAGIAN 2: VIDEO DOKUMENTASI (Posisi DI BAWAH) --}}
                    {{-- ⚠️ HANYA MUNCUL JIKA LEVEL ADALAH SMA --}}
                    {{-- ======================================================== --}}
                    
                    @if($level === 'sma')
                        <div class="mt-8 pt-10 border-t-2 border-dashed border-gray-300 animate-fade-in">
                            
                            {{-- Tagline & Judul Video --}}
                            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-1.5 bg-yellow-400 rounded-full"></div>
                                    <div>
                                        <span class="text-green-600 font-bold tracking-widest text-xs uppercase mb-1 block">Khairul Imam TV</span>
                                        <h3 class="text-2xl md:text-3xl font-bold text-gray-800">Sinema Prestasi</h3>
                                        <p class="text-gray-500 text-sm mt-1">Cuplikan visual perjalanan siswa SMA Khairul Imam.</p>
                                    </div>
                                </div>
                                <div class="hidden md:block">
                                     <span class="px-4 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full flex items-center gap-2">
                                        <span class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></span> 3 Video Terbaru
                                     </span>
                                </div>
                            </div>

                            {{-- Grid 3 Video --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                                @foreach($sma_videos as $key => $id)
                                    <div class="group bg-white rounded-2xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                                        
                                        {{-- Container Video Aspect Ratio 16:9 --}}
                                        <div class="relative aspect-video w-full bg-black">
                                            <iframe 
                                                src="https://drive.google.com/file/d/{{ $id }}/preview" 
                                                class="absolute inset-0 w-full h-full" 
                                                allow="autoplay"
                                                frameborder="0"
                                                allowfullscreen>
                                            </iframe>
                                            
                                            {{-- Overlay Tipis (Optional, agar border video terlihat smooth) --}}
                                            <div class="absolute inset-0 pointer-events-none border-inner border-white/5"></div>
                                        </div>

                                        {{-- Keterangan Video Bawah --}}
                                        <div class="p-5">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-[10px] font-bold text-white bg-red-600 px-2 py-0.5 rounded">YOUTUBE / DRIVE</span>
                                                <span class="text-gray-400 text-xs">Video 0{{ $loop->iteration }}</span>
                                            </div>
                                            <h4 class="font-bold text-gray-800 group-hover:text-green-700 transition-colors line-clamp-2">
                                                Dokumentasi Prestasi SMA Khairul Imam
                                            </h4>
                                            <div class="mt-3 flex items-center text-green-700 text-sm font-semibold group-hover:translate-x-1 transition-transform cursor-pointer">
                                                Putar Sekarang 
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach

        </div>
    </section>

    {{-- MODAL LIGHTBOX (POP-UP) --}}
    <div id="imageModal" class="fixed inset-0 z-[9999] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-black/90 transition-opacity opacity-0 backdrop-blur-sm" id="modalBackdrop" onclick="closeModal()"></div>
        <div class="relative z-10 flex items-center justify-center w-full h-full p-4 pointer-events-none">
            <div class="relative max-w-5xl w-full max-h-[90vh] flex items-center justify-center pointer-events-auto transform scale-95 opacity-0 transition-all duration-300" id="modalContent">
                <button onclick="closeModal()" class="absolute -top-12 right-0 text-white hover:text-yellow-400 transition focus:outline-none p-2 bg-black/50 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl object-contain border border-white/10">
            </div>
        </div>
    </div>

    @include('components.footer')

    {{-- SCRIPT LOGIC --}}
    @push('scripts')
    <script>
        // LOGIC TABS
        function openTab(tabName) {
            // Sembunyikan semua konten
            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            
            // Reset style tombol
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
                btn.classList.add('text-gray-600', 'border-transparent', 'hover:bg-green-50');
            });

            // Tampilkan konten yang dipilih
            const content = document.getElementById('content-' + tabName);
            content.classList.remove('hidden');

            // Lazy Load Images pada tab yang aktif
            content.querySelectorAll('img[data-src]').forEach(img => {
                img.setAttribute('src', img.getAttribute('data-src'));
                img.removeAttribute('data-src');
            });

            // Set style tombol aktif
            const activeBtn = document.getElementById('tab-' + tabName);
            activeBtn.classList.remove('text-gray-600', 'border-transparent', 'hover:bg-green-50');
            activeBtn.classList.add('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
        }

        // LOGIC MODAL POPUP
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImage');
        const modalBackdrop = document.getElementById('modalBackdrop');
        const modalContent = document.getElementById('modalContent');

        function showModal(src) {
            modalImg.src = src;
            modal.classList.remove('hidden');
            // Timeout agar transisi CSS berjalan
            setTimeout(() => {
                modalBackdrop.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modalBackdrop.classList.add('opacity-0');
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modalImg.src = '';
                document.body.style.overflow = 'auto';
            }, 300);
        }

        // Close on ESC Key
        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape" && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Default Tab Load (SMP)
        document.addEventListener('DOMContentLoaded', () => {
            openTab('smp');
        });
    </script>

    <style>
        .tab-content { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush

@endsection