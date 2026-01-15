@extends('layouts.app')

@php
    $title = 'Struktur Organisasi - RA Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section (TIDAK BERUBAH) --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-gradient-to-br from-brand-dark/90 to-brand-green/80"></div>
        
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4" data-aos="fade-up">
                Struktur Organisasi
            </h1>
            <p class="text-lg md:text-xl mb-2" data-aos="fade-up" data-aos-delay="100">
                RA, TPA-MDTA Khairul Imam
            </p>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > RA > Struktur Unit
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: BAGAN ORGANISASI --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Header Bagan --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-brand-green to-emerald-600 text-white px-10 py-4 rounded-2xl shadow-xl">
                    <h2 class="text-2xl md:text-3xl font-bold uppercase">
                        Struktur Organisasi Sekolah
                    </h2>
                    <p class="text-lg md:text-xl font-medium mt-1 opacity-90">
                        RA, TPA-MDTA Khairul Imam
                    </p>
                </div>
            </div>

            {{-- Level 1: Kepala Sekolah --}}
            <div class="flex justify-center mb-10" data-aos="fade-up" data-aos-delay="100">
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-brand-green to-emerald-800 text-white p-8 rounded-3xl shadow-2xl border-4 border-white max-w-md transform transition hover:-translate-y-1 duration-300">
                        <div class="text-center flex flex-col items-center">
                            <div class="bg-white/20 backdrop-blur-md rounded-full px-6 py-1.5 mb-6 inline-block shadow-inner">
                                <p class="text-sm font-bold uppercase tracking-widest">Kepala Sekolah</p>
                            </div>
                            
                            {{-- FOTO UTAMA (BESAR) --}}
                            <div class="relative group">
                                <div class="absolute -inset-1 bg-white/30 rounded-full blur opacity-75 group-hover:opacity-100 transition duration-500"></div>
                                <img src="{{ asset('images/profil-foto/nuraisah.jpg') }}" 
                                     alt="Nuraisah, S.Pd.I" 
                                     onclick="openModal(this.src, 'Nuraisah, S.Pd.I', 'Kepala Sekolah')"
                                     class="relative w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg object-cover cursor-pointer hover:scale-105 transition-transform duration-300">
                                <div class="absolute bottom-2 right-2 bg-brand-yellow text-brand-dark p-1.5 rounded-full shadow-lg pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                            </div>

                            <div class="mt-5">
                                <h3 class="text-2xl font-bold leading-tight">Nuraisah, S.Pd.I</h3>
                                <p class="text-green-100 mt-1 font-medium text-sm"></p>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1.5 h-12 bg-gradient-to-b from-emerald-800 to-green-500 -z-10 -bottom-12"></div>
                </div>
            </div>

            {{-- Level 2: Tata Usaha --}}
            <div class="flex justify-center mb-16" data-aos="fade-up" data-aos-delay="200">
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-6 rounded-2xl shadow-xl border-4 border-white max-w-sm transform transition hover:-translate-y-1 duration-300">
                        <div class="flex items-center space-x-5">
                            {{-- FOTO TATA USAHA --}}
                            <div class="relative flex-shrink-0">
                                <img src="{{ asset('images/profil-foto/restu.jpg') }}" 
                                     alt="Restu Ramizah Junardi, S.P" 
                                     onclick="openModal(this.src, 'Restu Ramizah Junardi, S.P', 'Tata Usaha')"
                                     class="w-24 h-24 rounded-full border-3 border-white shadow-md object-cover cursor-pointer hover:scale-105 transition-transform duration-300">
                            </div>
                            
                            <div class="text-left">
                                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 mb-2 inline-block">
                                    <p class="text-[10px] font-bold uppercase tracking-wider">Tata Usaha</p>
                                </div>
                                <h4 class="text-lg font-bold leading-tight">Restu Ramizah Junardi, S.P</h4>
                                <p class="text-xs text-green-100 mt-1"></p>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah bercabang --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1.5 h-16 bg-gradient-to-b from-green-600 to-transparent -z-10 -bottom-16"></div>
                </div>
            </div>

            {{-- Garis Horizontal Penghubung --}}
            <div class="relative h-8 mb-12" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute top-0 left-0 right-0 flex justify-center">
                    <div class="w-full max-w-5xl h-1 bg-gray-300 rounded-full"></div>
                </div>
                {{-- Konektor Kiri Kanan --}}
                <div class="absolute top-0 left-[10%] md:left-[25%] w-1 h-8 bg-gray-300"></div>
                <div class="absolute top-0 right-[10%] md:right-[25%] w-1 h-8 bg-gray-300"></div>
            </div>

            {{-- Level 3: Grid Bagian Utama --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 max-w-7xl mx-auto">

                {{-- BAGIAN KIRI: GURU RA --}}
                <div class="space-y-8" data-aos="fade-right" data-aos-delay="400">
                    {{-- Header Guru RA --}}
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="h-10 w-2 bg-brand-green rounded-full"></div>
                        <h3 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">Guru RA</h3>
                    </div>

                    {{-- Kelas Alif --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="bg-brand-green/10 px-5 py-3 border-b border-green-100 flex justify-between items-center">
                            <p class="font-bold text-brand-green">KELAS ALIF</p>
                            <span class="text-xs font-semibold bg-white text-green-600 px-2 py-1 rounded border border-green-200">2 Guru</span>
                        </div>
                        <div class="p-5 grid gap-4">
                            {{-- Item Guru --}}
                            <div class="flex items-center p-3 rounded-xl hover:bg-green-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/mia.jpg') }}" 
                                     alt="Mia Zarima, S.Pd.I"
                                     onclick="openModal(this.src, 'Mia Zarima, S.Pd.I', 'Guru RA - Kelas Alif')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-green-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Mia Zarima, S.Pd.I</p>
                                    <p class="text-sm text-gray-500">Wali Kelas</p>
                                </div>
                            </div>
                            <div class="w-full h-px bg-gray-100"></div>
                            <div class="flex items-center p-3 rounded-xl hover:bg-green-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/juita.jpg') }}" 
                                     alt="Juita Sri Agustina, S.Pd.I"
                                     onclick="openModal(this.src, 'Juita Sri Agustina, S.Pd.I', 'Guru RA - Kelas Alif')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-green-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Juita Sri Agustina, S.Pd.I</p>
                                    <p class="text-sm text-gray-500"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kelas BA --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="bg-brand-green/10 px-5 py-3 border-b border-green-100 flex justify-between items-center">
                            <p class="font-bold text-brand-green">KELAS BA</p>
                            <span class="text-xs font-semibold bg-white text-green-600 px-2 py-1 rounded border border-green-200">2 Guru</span>
                        </div>
                        <div class="p-5 grid gap-4">
                            <div class="flex items-center p-3 rounded-xl hover:bg-green-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/suri.jpg') }}" 
                                     alt="Suri Erika Utami, S.Pd.I"
                                     onclick="openModal(this.src, 'Suri Erika Utami, S.Pd.I', 'Guru RA - Kelas BA')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-green-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Suri Erika Utami, S.Pd.I</p>
                                    <p class="text-sm text-gray-500">Wali Kelas</p>
                                </div>
                            </div>
                            <div class="w-full h-px bg-gray-100"></div>
                            <div class="flex items-center p-3 rounded-xl hover:bg-green-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/rizka.jpg') }}" 
                                     alt="Rizka Nabilla, S.Pd"
                                     onclick="openModal(this.src, 'Rizka Nabilla, S.Pd', 'Guru RA - Kelas BA')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-green-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Rizka Nabilla, S.Pd</p>
                                    <p class="text-sm text-gray-500"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kelas TA --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="bg-brand-green/10 px-5 py-3 border-b border-green-100 flex justify-between items-center">
                            <p class="font-bold text-brand-green">KELAS TA</p>
                            <span class="text-xs font-semibold bg-white text-green-600 px-2 py-1 rounded border border-green-200">2 Guru</span>
                        </div>
                        <div class="p-5 grid gap-4">
                            <div class="flex items-center p-3 rounded-xl hover:bg-green-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/rahmayani.jpg') }}" 
                                     alt="Rahmayani, S.Pd"
                                     onclick="openModal(this.src, 'Rahmayani, S.Pd', 'Guru RA - Kelas TA')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-green-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Rahmayani, S.Pd</p>
                                    <p class="text-sm text-gray-500">Wali Kelas</p>
                                </div>
                            </div>
                            <div class="w-full h-px bg-gray-100"></div>
                            <div class="flex items-center p-3 rounded-xl hover:bg-green-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/nuraisah.jpg') }}" 
                                     alt="Nuraisah, S.Pd.I"
                                     onclick="openModal(this.src, 'Nuraisah, S.Pd.I', 'Guru RA - Kelas TA')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-green-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Nuraisah, S.Pd.I</p>
                                    <p class="text-sm text-gray-500"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN KANAN: GURU TPA & MDTA --}}
                <div class="space-y-8" data-aos="fade-left" data-aos-delay="500">
                    
                    {{-- Header Guru TPA & MDTA --}}
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="h-10 w-2 bg-teal-600 rounded-full"></div>
                        <h3 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">Guru TPA & MDTA</h3>
                    </div>

                    {{-- GURU TPA --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="bg-gradient-to-r from-teal-500 to-teal-700 text-white px-5 py-3">
                            <p class="font-bold text-center uppercase tracking-wider">UNIT TPA</p>
                        </div>
                        <div class="p-5 grid gap-4">
                            <div class="flex items-center p-3 rounded-xl hover:bg-teal-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/suri.jpg') }}" 
                                     alt="Suri Erika Utami, S.Pd.I"
                                     onclick="openModal(this.src, 'Suri Erika Utami, S.Pd.I', 'Guru TPA')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-teal-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Suri Erika Utami, S.Pd.I</p>
                                    <p class="text-sm text-teal-600 font-medium">Pengajar TPA</p>
                                </div>
                            </div>
                            <div class="w-full h-px bg-gray-100"></div>
                            <div class="flex items-center p-3 rounded-xl hover:bg-teal-50 transition-colors duration-200">
                                <img src="{{ asset('images/profil-foto/chandra.jpg') }}" 
                                     alt="Candra Irgi Setiawan, S.Pd"
                                     onclick="openModal(this.src, 'Candra Irgi Setiawan, S.Pd', 'Guru TPA')"
                                     class="w-16 h-16 rounded-full object-cover border-2 border-teal-200 shadow-sm cursor-pointer hover:scale-110 transition-transform duration-300">
                                <div class="ml-4">
                                    <p class="text-gray-800 font-bold text-lg">Candra Irgi Setiawan, S.Pd</p>
                                    <p class="text-sm text-teal-600 font-medium">Pengajar TPA</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- GURU MDTA PAGI --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="bg-teal-50 px-5 py-3 border-b border-teal-100">
                            <p class="font-bold text-teal-800 uppercase tracking-wider text-center">MDTA PAGI</p>
                        </div>
                        <div class="p-5 grid grid-cols-1 gap-4">
                            {{-- MDTA I --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/amran.jpg') }}" alt="Amran" 
                                     onclick="openModal(this.src, 'Amran Wali, S.Pd', 'MDTA I Pagi')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-teal-600 uppercase">MDTA I</p>
                                    <p class="text-gray-800 font-semibold text-sm">Amran Wali, S.Pd</p>
                                </div>
                            </div>
                            {{-- MDTA II --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/chandra.jpg') }}" alt="Candra" 
                                     onclick="openModal(this.src, 'Candra Irgi Setiawan, S.Pd', 'MDTA II Pagi')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-teal-600 uppercase">MDTA II</p>
                                    <p class="text-gray-800 font-semibold text-sm">Candra Irgi S, S.Pd</p>
                                </div>
                            </div>
                            {{-- MDTA III --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/miftahus.jpg') }}" alt="Miftahus" 
                                     onclick="openModal(this.src, 'Miftahus Sa\'diyah, S.Pd', 'MDTA III Pagi')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-teal-600 uppercase">MDTA III</p>
                                    <p class="text-gray-800 font-semibold text-sm">Miftahus Sa'diyah, S.Pd</p>
                                </div>
                            </div>
                            {{-- MDTA IV --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/amran.jpg') }}" alt="Amran" 
                                     onclick="openModal(this.src, 'Amran Wali, S.Pd.I', 'MDTA IV Pagi')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-teal-600 uppercase">MDTA IV</p>
                                    <p class="text-gray-800 font-semibold text-sm">Amran Wali, S.Pd.I</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- GURU MDTA SORE --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                        <div class="bg-green-50 px-5 py-3 border-b border-green-100">
                            <p class="font-bold text-green-800 uppercase tracking-wider text-center">MDTA SORE</p>
                        </div>
                        <div class="p-5 grid grid-cols-1 gap-4">
                            {{-- MDTA I --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/rizka.jpg') }}" alt="Rizka" 
                                     onclick="openModal(this.src, 'Rizka Nabilla, S.Pd', 'MDTA I Sore')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-green-600 uppercase">MDTA I</p>
                                    <p class="text-gray-800 font-semibold text-sm">Rizka Nabilla, S.Pd</p>
                                </div>
                            </div>
                            {{-- MDTA II --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/rizka.jpg') }}" alt="Rizka" 
                                     onclick="openModal(this.src, 'Rizka Nabilla, S.Pd', 'MDTA II Sore')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-green-600 uppercase">MDTA II</p>
                                    <p class="text-gray-800 font-semibold text-sm">Rizka Nabilla, S.Pd</p>
                                </div>
                            </div>
                            {{-- MDTA III --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/nuraisah.jpg') }}" alt="Nuraisah" 
                                     onclick="openModal(this.src, 'Nuraisah, S.Pd.I', 'MDTA III Sore')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-green-600 uppercase">MDTA III</p>
                                    <p class="text-gray-800 font-semibold text-sm">Nuraisah, S.Pd.I</p>
                                </div>
                            </div>
                            {{-- MDTA IV --}}
                            <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 transition">
                                <img src="{{ asset('images/profil-foto/chandra.jpg') }}" alt="Candra" 
                                     onclick="openModal(this.src, 'Candra Irgi Setiawan, S.Pd', 'MDTA IV Sore')"
                                     class="w-14 h-14 rounded-full border border-gray-200 object-cover cursor-pointer hover:scale-110 transition-transform">
                                <div class="ml-3">
                                    <p class="text-xs font-bold text-green-600 uppercase">MDTA IV</p>
                                    <p class="text-gray-800 font-semibold text-sm">Candra Irgi S, S.Pd</p>
                                </div>
                            </div>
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
            <div class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                
                {{-- Tombol Close --}}
                <div class="absolute top-3 right-3 z-10">
                    <button type="button" onclick="closeModal()" class="bg-black/50 text-white rounded-full p-2 hover:bg-black/70 transition focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Gambar Besar --}}
                <div class="bg-gray-100 flex justify-center p-6">
                    <img id="modalImage" src="" alt="Foto Profil" class="w-64 h-64 rounded-full object-cover border-4 border-white shadow-lg ring-4 ring-brand-green/20">
                </div>

                {{-- Informasi Teks --}}
                <div class="bg-white px-4 pt-5 pb-6 sm:p-6 text-center">
                    <h3 class="text-2xl leading-6 font-bold text-gray-900" id="modalName">Nama Guru</h3>
                    <div class="mt-2">
                        <p class="text-sm text-brand-green font-semibold uppercase tracking-wide bg-green-50 inline-block px-3 py-1 rounded-full" id="modalTitle">Jabatan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer (TIDAK BERUBAH) --}}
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
            modal.querySelector('div.transform').classList.add('scale-100', 'opacity-100');
            modal.querySelector('div.transform').classList.remove('scale-95', 'opacity-0');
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