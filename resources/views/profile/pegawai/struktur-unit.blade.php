@extends('layouts.app')

@php
    $title = 'Struktur Organisasi Pegawai - Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative w-full min-h-[500px] flex items-center justify-center bg-cover bg-center bg-no-repeat" 
             style="background-image: url('{{ asset('images/profil-foto/bg-pegawai.jpg') }}');">
        
        <div class="absolute inset-0 bg-gradient-to-br from-green-900/90 to-teal-800/85"></div>
        
        <div class="relative z-10 max-w-5xl mx-auto px-6 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg" data-aos="fade-up">
                Struktur Organisasi Pegawai
            </h1>
            <p class="text-lg md:text-2xl mb-4 font-light drop-shadow-md" data-aos="fade-up" data-aos-delay="100">
                Yayasan Pendidikan Islam Khairul Imam
            </p>
            <div class="inline-block bg-yellow-500 text-black font-bold text-xs uppercase tracking-widest px-4 py-1.5 rounded-full" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > Pegawai > Struktur
            </div>
        </div>
    </section>

    {{-- KONTEN UTAMA: BAGAN ORGANISASI PEGAWAI --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white relative">
        <div class="max-w-[90rem] mx-auto px-4 md:px-8">

            {{-- Header Bagan --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-green-700 to-teal-600 text-white px-10 py-4 rounded-3xl shadow-xl transform hover:scale-105 transition-transform duration-300">
                    <h2 class="text-xl md:text-2xl font-bold uppercase tracking-wider">
                        Bagan Struktural Pegawai
                    </h2>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- LEVEL 1: STRUKTUR YAYASAN --}}
            {{-- ================================================= --}}
            <div class="flex justify-center mb-16" data-aos="fade-down">
                <div class="relative z-20 w-full max-w-md">
                    <div class="bg-white rounded-2xl shadow-2xl border-t-4 border-green-600 overflow-hidden transform hover:-translate-y-2 transition-all duration-300">
                        <div class="p-6 flex items-center space-x-6">
                            {{-- FOTO KIRI --}}
                            <div class="relative flex-shrink-0">
                                <img src="{{ asset('images/profil-foto/khairul.jpg') }}" 
                                     alt="H. Khairul Imam" 
                                     onclick="openModal(this.src, 'H. Khairul Imam', 'Ketua Yayasan')"
                                     class="w-28 h-28 rounded-full border-4 border-green-100 object-cover cursor-pointer hover:scale-110 transition-transform shadow-md">
                            </div>
                            {{-- TEKS KANAN --}}
                            <div class="text-left">
                                <div class="bg-green-600 text-white px-3 py-1 rounded-lg inline-block mb-2 shadow-sm">
                                    <p class="text-[10px] font-bold uppercase tracking-widest">Ketua Yayasan</p>
                                </div>
                                <h3 class="text-xl font-bold text-gray-800 leading-tight">H. Khairul Imam</h3>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1 h-16 bg-gray-300 -bottom-16 -z-10"></div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- LEVEL 2: PENGAWAS UMUM --}}
            {{-- ================================================= --}}
            <div class="flex justify-center mb-16" data-aos="fade-up">
                <div class="relative z-10 w-full max-w-md">
                    <div class="bg-white rounded-2xl shadow-xl border-t-4 border-teal-600 overflow-hidden transform hover:-translate-y-2 transition-all duration-300">
                        <div class="p-6 flex items-center space-x-6">
                            {{-- FOTO KIRI --}}
                            <div class="relative flex-shrink-0">
                                <img src="{{ asset('images/profil-foto/miftah.jpg') }}" 
                                     alt="Miftah" 
                                     onclick="openModal(this.src, 'Miftah', 'Pengawas Umum')"
                                     class="w-24 h-24 rounded-full border-4 border-teal-100 object-cover cursor-pointer hover:scale-110 transition-transform shadow-md">
                            </div>
                            {{-- TEKS KANAN --}}
                            <div class="text-left">al
                                <div class="bg-teal-600 text-white px-3 py-1 rounded-lg inline-block mb-2 shadow-sm">
                                    <p class="text-[10px] font-bold uppercase tracking-widest">Pengawas Umum</p>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 leading-tight">Miftah</h3>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1 h-16 bg-gray-300 -bottom-16 -z-10"></div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- LEVEL 3: ADMINISTRASI UMUM --}}
            {{-- ================================================= --}}
            <div class="flex justify-center mb-20" data-aos="fade-up">
                <div class="relative z-10 w-full max-w-md">
                    <div class="bg-white rounded-2xl shadow-xl border-t-4 border-emerald-600 overflow-hidden transform hover:-translate-y-2 transition-all duration-300">
                        <div class="p-6 flex items-center space-x-6">
                            {{-- FOTO KIRI --}}
                            <div class="relative flex-shrink-0">
                                <img src="{{ asset('images/profil-foto/manisyah.jpg') }}" 
                                     alt="Manisyah Riskina Lubis" 
                                     onclick="openModal(this.src, 'Manisyah Rizkina Lubis, S.Mat', 'Administrasi Umum')"
                                     class="w-24 h-24 rounded-full border-4 border-emerald-100 object-cover cursor-pointer hover:scale-110 transition-transform shadow-md">
                            </div>
                            {{-- TEKS KANAN --}}
                            <div class="text-left">
                                <div class="bg-emerald-600 text-white px-3 py-1 rounded-lg inline-block mb-2 shadow-sm">
                                    <p class="text-[10px] font-bold uppercase tracking-widest">Administrasi Umum</p>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 leading-tight">Manisyah Rizkina L, S.Mat</h3>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Garis ke bawah panjang & Titik Cabang --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1 h-20 bg-gray-300 -bottom-20 -z-10"></div>
                    <div class="absolute left-1/2 -translate-x-1/2 w-4 h-4 bg-gray-400 rounded-full border-2 border-white -bottom-[88px] z-0"></div>
                </div>
            </div>

            {{-- Garis Horizontal Penghubung Grid (Desktop Only) --}}
            <div class="hidden lg:block relative h-10 mb-10 max-w-[85rem] mx-auto">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gray-300 rounded-full"></div>
                {{-- Konektor vertikal kecil ke setiap item grid --}}
                <div class="flex justify-between px-[10%]">
                    @for($i=0; $i<5; $i++) 
                        <div class="w-1 h-10 bg-gray-300 relative top-0"></div>
                    @endfor
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- LEVEL 4: GRID STAFF & UNIT --}}
            {{-- ================================================= --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 max-w-[90rem] mx-auto pb-10">

                {{-- 1. Operator Sekolah --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/afrizal.jpg') }}" 
                             onclick="openModal(this.src, 'Afrizal, S.Kom., Gr', 'Operator Sekolah')"
                             class="w-16 h-16 rounded-full border-2 border-blue-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Operator Sekolah</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Afrizal, S.Kom., Gr</p>
                        </div>
                    </div>
                </div>

                {{-- 2. FO SD --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="150">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/mita.jpg') }}" 
                             onclick="openModal(this.src, 'Mita Febrina, S.E', 'Front Office SD')"
                             class="w-16 h-16 rounded-full border-2 border-green-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">FO SD</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Mita Febrina, S.E</p>
                        </div>
                    </div>
                </div>

                {{-- 3. FO SMP --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/vira.jpg') }}" 
                             onclick="openModal(this.src, 'Vira Anjani, S.Kom', 'Front Office SMP')"
                             class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">FO SMP</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Vira Anjani, S.Kom</p>
                        </div>
                    </div>
                </div>

                {{-- 4. FO TK dan SMA --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="250">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/mutia.jpg') }}" 
                             onclick="openModal(this.src, 'Mutya Dewi, S.Kom', 'Front Office TK & SMA')"
                             class="w-16 h-16 rounded-full border-2 border-purple-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">FO TK dan SMA</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Mutya Dewi S.Kom</p>
                        </div>
                    </div>
                </div>

                {{-- 5. Tata Usaha RA --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/restu.jpg') }}" 
                             onclick="openModal(this.src, 'Restu Ramizah Jurnardi, S.P', 'Tata Usaha RA')"
                             class="w-16 h-16 rounded-full border-2 border-pink-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Tata Usaha RA</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Restu Ramizah J, S.P</p>
                        </div>
                    </div>
                </div>

                {{-- 6. Perpustakaan Sekolah --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="350">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/adha.jpg') }}" 
                             onclick="openModal(this.src, 'Adha Rahimi S.IP', 'Perpustakaan Sekolah')"
                             class="w-16 h-16 rounded-full border-2 border-yellow-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Perpustakaan</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Adha Rahimi S.IP</p>
                        </div>
                    </div>
                </div>

                {{-- 7. Satpam Sekolah --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="400">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/rizky.jpg') }}" 
                             onclick="openModal(this.src, 'Muhammad Rizky', 'Satpam Sekolah')"
                             class="w-16 h-16 rounded-full border-2 border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Satpam Sekolah</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Muhammad Rizky</p>
                        </div>
                    </div>
                </div>

                {{-- 8. Koperasi Sekolah (2 Orang) --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 md:col-span-2 lg:col-span-1 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="450">
                    <div class="bg-gray-50 px-3 py-2 border-b border-gray-200">
                        <p class="text-[10px] font-bold text-gray-500 uppercase text-center">Koperasi Sekolah</p>
                    </div>
                    <div class="p-3 space-y-3">
                        {{-- Orang 1 --}}
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('images/profil-foto/linda.jpg') }}" 
                                 onclick="openModal(this.src, 'Linda Juniar Siregar, S.M', 'Koperasi Sekolah')"
                                 class="w-10 h-10 rounded-full border border-indigo-100 object-cover cursor-pointer">
                            <p class="font-bold text-gray-800 text-xs">Linda Juniar S, S.M</p>
                        </div>
                        {{-- Orang 2 --}}
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset('images/profil-foto/dinda.jpg') }}" 
                                 onclick="openModal(this.src, 'Dinda Arianti S.Kom', 'Koperasi Sekolah')"
                                 class="w-10 h-10 rounded-full border border-indigo-100 object-cover cursor-pointer">
                            <p class="font-bold text-gray-800 text-xs">Dinda Arianti S.Kom</p>
                        </div>
                    </div>
                </div>

                {{-- 9. Vendor --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="500">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/tim_vendor.jpg') }}" 
                             onclick="openModal(this.src, 'Tim Vendor Sekolah', 'Vendor')"
                             class="w-16 h-16 rounded-full border-2 border-orange-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">Vendor</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Tim Vendor Sekolah</p>
                        </div>
                    </div>
                </div>

                {{-- 10. CS Sekolah --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group hover:-translate-y-1" data-aos="fade-up" data-aos-delay="550">
                    <div class="p-4 flex flex-row items-center space-x-4 h-full">
                        <img src="{{ asset('images/profil-foto/tim_cs.jpg') }}" 
                             onclick="openModal(this.src, 'Tim Kebersihan', 'CS Sekolah')"
                             class="w-16 h-16 rounded-full border-2 border-cyan-100 object-cover cursor-pointer hover:scale-110 transition-transform">
                        <div class="text-left">
                            <p class="text-[10px] font-bold text-gray-500 uppercase mb-1">CS Sekolah</p>
                            <p class="font-bold text-gray-800 text-sm leading-tight">Tim Kebersihan</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- MODAL (POPUP GAMBAR) --}}
    <div id="photoModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        {{-- Overlay Gelap Blur --}}
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

            {{-- Trik untuk centering --}}
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            {{-- Konten Modal --}}
            <div class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                
                {{-- Tombol Close --}}
                <div class="absolute top-3 right-3 z-10">
                    <button type="button" onclick="closeModal()" class="bg-black/50 text-white rounded-full p-2 hover:bg-black/70 transition focus:outline-none shadow-lg">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Gambar Besar --}}
                <div class="bg-gray-100 flex justify-center p-8">
                    <img id="modalImage" src="" alt="Foto Profil" class="w-64 h-64 rounded-full object-cover border-4 border-white shadow-xl ring-4 ring-green-500/20">
                </div>

                {{-- Informasi Teks --}}
                <div class="bg-white px-6 pt-5 pb-8 sm:p-8 text-center">
                    <h3 class="text-2xl leading-tight font-bold text-gray-900 mb-2" id="modalName">Nama Pegawai</h3>
                    <p class="text-sm font-bold text-green-600 uppercase tracking-widest bg-green-50 inline-block px-4 py-1 rounded-full border border-green-100" id="modalTitle">Jabatan</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    @include('components.footer')

    {{-- SCRIPT SEDERHANA UNTUK MODAL --}}
    <script>
        function openModal(imageSrc, name, title) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalName').innerText = name;
            document.getElementById('modalTitle').innerText = title;
            
            const modal = document.getElementById('photoModal');
            modal.classList.remove('hidden');
            // Animasi masuk sederhana
            const content = modal.querySelector('div.transform');
            content.classList.add('scale-100', 'opacity-100');
            content.classList.remove('scale-95', 'opacity-0');
        }

        function closeModal() {
            const modal = document.getElementById('photoModal');
            modal.classList.add('hidden');
        }

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeModal();
            }
        });
    </script>

@endsection