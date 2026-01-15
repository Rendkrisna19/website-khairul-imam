@extends('layouts.app')

@php
    $title = 'Program Sekolah TK IT - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24 md:py-32" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-green-900/90"></div>
        <div class="relative max-w-6xl mx-auto px-6 text-center text-white">
            <span class="inline-block py-2 px-4 rounded-full bg-yellow-400 text-green-900 font-bold text-sm mb-6 tracking-widest uppercase shadow-md animate-bounce" data-aos="fade-down">
                TK Islam Terpadu
            </span>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight" data-aos="fade-up">
                Program Sekolah <br>
                <span class="text-yellow-300">Cerdas & Berakhlak</span>
            </h1>
            <p class="text-green-50 max-w-2xl mx-auto text-lg md:text-xl" data-aos="fade-up" data-aos-delay="100">
                Membangun fondasi iman, ilmu, dan karakter anak usia dini melalui pembiasaan positif dan pembelajaran yang menyenangkan.
            </p>
        </div>
    </section>

    {{-- PROGRAM GRID --}}
    <section class="py-20 bg-green-50/50 relative">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-green-900 mb-4">6 Program Unggulan TK</h2>
                <div class="h-1 w-24 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- 1. PEMBIASAAN IBADAH --}}
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-b-8 border-green-600 group" data-aos="fade-up">
                    <div class="p-8">
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-green-600 transition duration-300">
                            <i data-lucide="sun" class="w-7 h-7 text-green-700 group-hover:text-white transition"></i>
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">1. Pembiasaan Ibadah</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Menanamkan kebiasaan baik setiap pagi untuk membentuk spiritualitas anak.
                        </p>
                        <ul class="space-y-2 text-sm font-medium text-green-800 bg-green-50 p-4 rounded-xl">
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-yellow-500"></i> Membaca Asmaul Husna</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-yellow-500"></i> Shalat Dhuha (As-Syam & Ad-Dhuha)</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-yellow-500"></i> Wudhu & Dzikir Pagi</li>
                        </ul>
                    </div>
                </div>

                {{-- 2. PEMBELAJARAN TEMATIK --}}
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-b-8 border-yellow-400 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-8">
                        <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition duration-300">
                            <i data-lucide="blocks" class="w-7 h-7 text-yellow-700 group-hover:text-white transition"></i>
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">2. Tematik Islami</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Belajar sambil bermain dengan tema sesuai usia. Fokus pada <strong>6 Aspek Perkembangan</strong>.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600">Kognitif</span>
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600">Bahasa</span>
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600">Fisik</span>
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600">Seni</span>
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600">Sosial-Emosional</span>
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600 font-bold">Nilai Agama</span>
                            <span class="px-3 py-1 bg-gray-100 rounded-full text-xs text-gray-600 font-bold">Manasik Haji</span>
                        </div>
                    </div>
                </div>

                {{-- 3. TAHSIN & TAHFIDZ --}}
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-b-8 border-green-600 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-8">
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-green-600 transition duration-300">
                            <i data-lucide="book-open" class="w-7 h-7 text-green-700 group-hover:text-white transition"></i>
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">3. Tahsin & Tahfidz</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Menanamkan kecintaan Al-Qur’an sejak dini dengan metode yang menyenangkan.
                        </p>
                        <div class="bg-green-50 p-4 rounded-xl text-center border border-green-100">
                            <h4 class="text-green-900 font-bold text-sm mb-1">Target Utama</h4>
                            <p class="text-yellow-600 font-extrabold text-2xl">Juz 30</p>
                            <p class="text-xs text-gray-500 mt-1">& Penguasaan Hijaiyah</p>
                        </div>
                    </div>
                </div>

                {{-- 4. KREATIVITAS & LIFE SKILL (MODIFIED - BUTTON STYLE) --}}
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-b-8 border-yellow-400 group flex flex-col justify-between" data-aos="fade-up">
                    <div class="p-8">
                        <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition duration-300">
                            <i data-lucide="palette" class="w-7 h-7 text-yellow-700 group-hover:text-white transition"></i>
                        </div>
                        
                        <h3 class="text-xl font-bold text-green-900 mb-3">4. Kreativitas & Life Skill</h3>
                        
                        <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                            Mengembangkan motorik dan keterampilan praktis melalui kegiatan seru:
                        </p>

                        <ul class="space-y-3 mb-6">
                            {{-- Cooking Class --}}
                            <li class="flex items-center gap-3 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <div class="bg-white p-1.5 rounded-lg shadow-sm">
                                    <i data-lucide="chef-hat" class="w-4 h-4 text-yellow-500"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-medium">Cooking Class</span>
                            </li>
                            
                            {{-- Market Day --}}
                            <li class="flex items-center gap-3 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <div class="bg-white p-1.5 rounded-lg shadow-sm">
                                    <i data-lucide="shopping-basket" class="w-4 h-4 text-yellow-500"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-medium">Market Day</span>
                            </li>

                            {{-- Outing Class & Seni --}}
                            <li class="flex items-center gap-3 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <div class="bg-white p-1.5 rounded-lg shadow-sm">
                                    <i data-lucide="bus" class="w-4 h-4 text-yellow-500"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-medium">Outing Class & Seni</span>
                            </li>

                             {{-- Pensi --}}
                             <li class="flex items-center gap-3 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <div class="bg-white p-1.5 rounded-lg shadow-sm">
                                    <i data-lucide="mic-2" class="w-4 h-4 text-yellow-500"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-medium">Pensi (Pentas Seni)</span>
                            </li>

                            {{-- Manasik Haji (BARU) --}}
                            <li class="flex items-center gap-3 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                                <div class="bg-white p-1.5 rounded-lg shadow-sm">
                                    <i data-lucide="landmark" class="w-4 h-4 text-yellow-500"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-medium">Manasik Haji</span>
                            </li>
                        </ul>

                        {{-- LINK BUTTON TRIGGER MODAL --}}
                        <button onclick="toggleVideoModal()" class="w-full flex items-center justify-center gap-2 bg-green-100 hover:bg-green-600 text-green-700 hover:text-white font-bold py-3 px-4 rounded-xl transition duration-300 group-btn">
                            <i data-lucide="play-circle" class="w-5 h-5"></i>
                            Lihat Galeri Video
                        </button>
                    </div>
                </div>

                {{-- 5. PARENTING --}}
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-b-8 border-green-600 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-8">
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-green-600 transition duration-300">
                            <i data-lucide="users" class="w-7 h-7 text-green-700 group-hover:text-white transition"></i>
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">5. Kolaborasi Orang Tua</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Membangun sinergi harmonis antara sekolah dan rumah untuk tumbuh kembang anak.
                        </p>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-sm border-b border-gray-100 pb-2">
                                <span class="text-gray-600">Parenting Class</span>
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-green-500"></i>
                            </div>
                            <div class="flex items-center justify-between text-sm border-b border-gray-100 pb-2">
                                <span class="text-gray-600">School Project</span>
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-green-500"></i>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">Seminar Pendidikan</span>
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-green-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 6. KARAKTER --}}
                <div class="bg-white rounded-3xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-b-8 border-yellow-400 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-8">
                        <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-6 group-hover:bg-yellow-400 transition duration-300">
                            <i data-lucide="heart" class="w-7 h-7 text-yellow-700 group-hover:text-white transition"></i>
                        </div>
                        <h3 class="text-xl font-bold text-green-900 mb-3">6. Karakter & Akhlak</h3>
                        <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                            Fondasi utama pendidikan kami adalah menanamkan nilai-nilai Islami mulia.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2 py-1 bg-green-50 text-green-800 border border-green-200 rounded text-xs font-bold">Disiplin</span>
                            <span class="px-2 py-1 bg-green-50 text-green-800 border border-green-200 rounded text-xs font-bold">Jujur</span>
                            <span class="px-2 py-1 bg-green-50 text-green-800 border border-green-200 rounded text-xs font-bold">Tanggung Jawab</span>
                            <span class="px-2 py-1 bg-green-50 text-green-800 border border-green-200 rounded text-xs font-bold">Sopan Santun</span>
                            <span class="px-2 py-1 bg-green-50 text-green-800 border border-green-200 rounded text-xs font-bold">Peduli</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CALL TO ACTION --}}
    <section class="py-16 bg-green-900 text-white text-center">
        <div class="max-w-4xl mx-auto px-6" data-aos="zoom-in">
            <h2 class="text-3xl font-bold mb-4">Ayah Bunda, Mari Bergabung!</h2>
            <p class="text-green-100 mb-8 text-lg">
                Berikan pendidikan terbaik di usia emas buah hati Anda bersama TK Islam Terpadu Khairul Imam.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="/ppdb-tk" class="inline-flex items-center justify-center gap-2 bg-yellow-400 text-green-900 px-8 py-3 rounded-full font-bold hover:bg-yellow-500 transition shadow-lg transform hover:scale-105">
                    Daftar TK Sekarang
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- MODAL VIDEO (Hidden by default) --}}
   {{-- MODAL VIDEO (KHUSUS YOUTUBE SHORTS - VERTICAL 9:16) --}}
    <div id="videoModal" class="fixed inset-0 z-[9999] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        {{-- Background backdrop --}}
        <div class="fixed inset-0 bg-gray-900 bg-opacity-90 transition-opacity backdrop-blur-sm" onclick="toggleVideoModal()"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-6xl">
                    
                    {{-- Header Modal --}}
                    <div class="bg-green-50 px-4 py-4 sm:px-6 flex justify-between items-center border-b border-green-100">
                        <h3 class="text-lg font-bold leading-6 text-green-900 flex items-center gap-2" id="modal-title">
                            <i data-lucide="smartphone" class="w-5 h-5 text-green-600"></i>
                            Galeri Video Shorts
                        </h3>
                        <button type="button" onclick="toggleVideoModal()" class="text-gray-400 hover:text-red-500 transition">
                            <i data-lucide="x-circle" class="w-8 h-8"></i>
                        </button>
                    </div>

                    {{-- Body Modal (Grid Video Shorts) --}}
                    <div class="px-4 py-6 sm:px-6 bg-gray-50">
                        {{-- Gunakan grid-cols-2 di HP dan grid-cols-4 di Desktop agar rasio pas --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            
                            {{-- 1. COOKING CLASS --}}
                       {{-- 3. OUTING CLASS (ID: ceWnsOAlIi8) --}}
                         {{-- 3. OUTING CLASS (SOLUSI LINK THUMBNAIL) --}}
                            <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-100 group hover:ring-2 hover:ring-purple-400 transition">
                                
                                {{-- GANTI IFRAME DENGAN LINK GAMBAR --}}
                                <a href="https://www.youtube.com/shorts/ceWnsOAlIi8" target="_blank" class="block relative aspect-[9/16] w-full rounded-lg overflow-hidden bg-black group-image">
                                    
                                    {{-- Ambil Thumbnail Asli dari YouTube --}}
                                    <img src="https://img.youtube.com/vi/ceWnsOAlIi8/hqdefault.jpg" alt="Outing Class" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                                    
                                    {{-- Icon Play Overlay --}}
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                            <i data-lucide="play" class="w-6 h-6 text-white fill-current ml-1"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded">
                                        Tonton di YouTube
                                    </div>
                                </a>

                                <div class="mt-3 text-center">
                                    <div class="inline-flex items-center gap-1 bg-purple-100 px-2 py-1 rounded-full mb-1">
                                        <i data-lucide="bus" class="w-3 h-3 text-purple-600"></i>
                                        <span class="text-[10px] font-bold text-purple-600 uppercase tracking-wide">Outing</span>
                                    </div>
                                    <h4 class="text-green-900 font-bold text-sm leading-tight">Serunya Belajar di Luar</h4>
                                </div>
                            </div>
                            {{-- 2. MARKET DAY (ID: oNg1R2OAiVM) --}}
                            <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-100 group hover:ring-2 hover:ring-blue-400 transition">
                                
                                {{-- Link ke YouTube (Metode Thumbnail Anti-Error) --}}
                                <a href="https://youtu.be/oNg1R2OAiVM" target="_blank" class="block relative aspect-[9/16] w-full rounded-lg overflow-hidden bg-black group-image">
                                    
                                    {{-- Thumbnail Gambar --}}
                                    <img src="https://img.youtube.com/vi/oNg1R2OAiVM/hqdefault.jpg" alt="Market Day" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                                    
                                    {{-- Icon Play Overlay --}}
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                            <i data-lucide="play" class="w-6 h-6 text-white fill-current ml-1"></i>
                                        </div>
                                    </div>
                                    
                                    {{-- Label Durasi/Tonton --}}
                                    <div class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded">
                                        Tonton Video (30 Menit)
                                    </div>
                                </a>

                                <div class="mt-3 text-center">
                                    <div class="inline-flex items-center gap-1 bg-blue-100 px-2 py-1 rounded-full mb-1">
                                        <i data-lucide="shopping-basket" class="w-3 h-3 text-blue-600"></i>
                                        <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wide">Market Day</span>
                                    </div>
                                    <h4 class="text-green-900 font-bold text-sm leading-tight">Kegiatan Market Day Seru</h4>
                                </div>
                            </div>

                             {{-- 1. COOKING CLASS (ID: 9sLdle5xLvE) --}}
                            <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-100 group hover:ring-2 hover:ring-yellow-400 transition">
                                
                                {{-- Link ke YouTube Shorts --}}
                                <a href="https://youtube.com/shorts/9sLdle5xLvE" target="_blank" class="block relative aspect-[9/16] w-full rounded-lg overflow-hidden bg-black group-image">
                                    
                                    {{-- Thumbnail --}}
                                    <img src="https://img.youtube.com/vi/9sLdle5xLvE/hqdefault.jpg" alt="Cooking Class" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                                    
                                    {{-- Icon Play --}}
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                            <i data-lucide="play" class="w-6 h-6 text-white fill-current ml-1"></i>
                                        </div>
                                    </div>

                                    <div class="absolute bottom-2 right-2 bg-black/60 text-white text-[10px] px-2 py-0.5 rounded">
                                        Tonton di YouTube
                                    </div>
                                </a>

                                <div class="mt-3 text-center">
                                    <div class="inline-flex items-center gap-1 bg-yellow-100 px-2 py-1 rounded-full mb-1">
                                        <i data-lucide="chef-hat" class="w-3 h-3 text-yellow-600"></i>
                                        <span class="text-[10px] font-bold text-yellow-600 uppercase tracking-wide">Cooking</span>
                                    </div>
                                    <h4 class="text-green-900 font-bold text-sm leading-tight">Cooking Class di The Harvest</h4>
                                </div>
                            </div>

                             {{-- 4. PENSI (PENTAS SENI) --}}
                           
                             <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-100 group hover:ring-2 hover:ring-blue-400 transition">
                                
                                {{-- Link ke YouTube (Metode Thumbnail Anti-Error) --}}
                                <a href="https://youtu.be/Cd37Q4GP4x8" target="_blank" class="block relative aspect-[9/16] w-full rounded-lg overflow-hidden bg-black group-image">
                                    
                                    {{-- Thumbnail Gambar --}}
                                    <img src="https://img.youtube.com/vi/Cd37Q4GP4x8/hqdefault.jpg" alt="Market Day" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                                    
                                    {{-- Icon Play Overlay --}}
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                            <i data-lucide="play" class="w-6 h-6 text-white fill-current ml-1"></i>
                                        </div>
                                    </div>
                                    
                                   
                                </a>

                                <div class="mt-3 text-center">
                                    <div class="inline-flex items-center gap-1 bg-blue-100 px-2 py-1 rounded-full mb-1">
                                        <i data-lucide="shopping-basket" class="w-3 h-3 text-blue-600"></i>
                                        <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wide">Pensi </span>
                                    </div>
                                    <h4 class="text-green-900 font-bold text-sm leading-tight">Kegiatan Pentas Seni</h4>
                                </div>
                            </div>
                             <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-100 group hover:ring-2 hover:ring-blue-400 transition">
                                
                                {{-- Link ke YouTube (Metode Thumbnail Anti-Error) --}}
                                <a href="https://youtu.be/XMmyCbhmi1k" target="_blank" class="block relative aspect-[9/16] w-full rounded-lg overflow-hidden bg-black group-image">
                                    
                                    {{-- Thumbnail Gambar --}}
                                    <img src="https://img.youtube.com/vi/XMmyCbhmi1k/hqdefault.jpg" alt="Market Day" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition">
                                    
                                    {{-- Icon Play Overlay --}}
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                            <i data-lucide="play" class="w-6 h-6 text-white fill-current ml-1"></i>
                                        </div>
                                    </div>
                                    
                                   
                                </a>

                                <div class="mt-3 text-center">
                                    <div class="inline-flex items-center gap-1 bg-blue-100 px-2 py-1 rounded-full mb-1">
                                        <i data-lucide="shopping-basket" class="w-3 h-3 text-blue-600"></i>
                                        <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wide">Pensi </span>
                                    </div>
                                    <h4 class="text-green-900 font-bold text-sm leading-tight">Kegiatan Pentas Seni Di hairos</h4>
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    {{-- Footer Modal --}}
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 rounded-b-2xl">
                        <button type="button" onclick="toggleVideoModal()" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Tutup</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT SEDERHANA UNTUK MODAL --}}
    <script>
        function toggleVideoModal() {
            const modal = document.getElementById('videoModal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                // Matikan scroll body saat modal buka
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.add('hidden');
                // Hidupkan scroll body saat modal tutup
                document.body.style.overflow = 'auto';
            }
        }
    </script>

    @include('components.footer')

@endsection