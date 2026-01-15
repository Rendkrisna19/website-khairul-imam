@extends('layouts.app')

@php
    $title = 'Struktur Organisasi - SMA Swasta Islam Terpadu Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative w-full min-h-[500px] flex items-center justify-center bg-cover bg-center bg-no-repeat" 
             style="background-image: url('{{ asset('images/profil-foto/bg-smp.jpg') }}');"> {{-- Menggunakan gambar yg sama dgn SMP sesuai request atau ganti ke bg-sma.jpg jika file ada --}}
        
        <div class="absolute inset-0 bg-gradient-to-br from-green-900/90 to-emerald-800/85"></div>
        
        <div class="relative z-10 max-w-5xl mx-auto px-6 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4" data-aos="fade-up">
                Struktur Organisasi
            </h1>
            <p class="text-lg md:text-xl mb-2" data-aos="fade-up" data-aos-delay="100">
                SMA Swasta Islam Terpadu Khairul Imam
            </p>
            <p class="text-sm uppercase tracking-widest text-yellow-300 font-semibold" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > SMA > Struktur Unit
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: BAGAN ORGANISASI --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Header Bagan --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-green-700 to-emerald-600 text-white px-8 py-4 rounded-2xl shadow-xl">
                    <h2 class="text-2xl md:text-3xl font-bold uppercase">
                        Struktur Organisasi
                    </h2>
                    <p class="text-lg md:text-xl font-medium mt-1">
                        SMA Swasta Islam Terpadu Khairul Imam
                    </p>
                </div>
            </div>

            {{-- Level 1: Kepala Sekolah (Yayasan di code asli Anda ada di sini, saya perbesar) --}}
            <div class="flex justify-center mb-10" data-aos="fade-up" data-aos-delay="100">
                <div class="relative w-full max-w-lg"> {{-- max-w diperlebar dikit --}}
                    <div class="bg-gradient-to-br from-yellow-400 to-yellow-600 text-white p-6 rounded-2xl shadow-2xl border-4 border-white">
                        <div class="flex items-center space-x-6">
                            {{-- FOTO YAYASAN (DIPERBESAR) --}}
                            <div class="relative flex-shrink-0">
                                <img src="{{ asset('images/smp/khairul.jpg') }}" 
                                     alt="H. Khairul Imam" 
                                     onclick="openModal(this.src, 'H. Khairul Imam', 'Ketua Yayasan')"
                                     class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white/40 shadow-lg object-cover bg-gray-200 cursor-pointer hover:scale-105 transition-transform">
                            </div>
                            <div class="text-left">
                                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 mb-2 inline-block">
                                    <p class="text-xs font-bold uppercase tracking-wider">Ketua Yayasan</p>
                                </div>
                                <p class="text-2xl font-bold leading-tight">H. Khairul Imam</p>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1 h-12 bg-gradient-to-b from-yellow-500 to-transparent"></div>
                </div>
            </div>

            {{-- Level 2: Kepala Sekolah dan Pengawas Umum --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto mb-10" data-aos="fade-up" data-aos-delay="200">
                
                {{-- Kepala Sekolah --}}
                <div class="bg-gradient-to-br from-green-600 to-emerald-700 text-white p-5 rounded-2xl shadow-2xl border-4 border-white">
                    <div class="flex items-center space-x-5">
                        {{-- FOTO KEPSEK (DIPERBESAR) --}}
                        <img src="{{ asset('images/profil-foto/winda.jpg') }}" 
                             onclick="openModal(this.src, 'Winda Sari Gultom, M.Pd., Gr', 'Kepala Sekolah')"
                             class="w-28 h-28 rounded-full border-4 border-white/30 object-cover bg-gray-200 cursor-pointer hover:scale-105 transition-transform">
                        <div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 mb-2 inline-block">
                                <p class="text-xs font-bold uppercase tracking-wider">Kepala Sekolah</p>
                            </div>
                            <p class="text-lg md:text-xl font-bold leading-tight">Winda Sari Gultom, M.Pd., Gr</p>
                        </div>
                    </div>
                </div>

                {{-- Pengawas Umum --}}
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-5 rounded-2xl shadow-2xl border-4 border-white">
                    <div class="flex items-center space-x-5">
                        {{-- FOTO PENGAWAS (DIPERBESAR) --}}
                        <img src="{{ asset('images/profil-foto/miftah.jpg') }}" 
                             onclick="openModal(this.src, 'Miftah', 'Pengawas Umum')"
                             class="w-28 h-28 rounded-full border-4 border-white/30 object-cover bg-gray-200 cursor-pointer hover:scale-105 transition-transform">
                        <div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 mb-2 inline-block">
                                <p class="text-xs font-bold uppercase tracking-wider">Pengawas Umum</p>
                            </div>
                            <p class="text-lg md:text-xl font-bold leading-tight">Miftah</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Level 3: Wakil Kepala (3 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto mb-10" data-aos="fade-up" data-aos-delay="300">
                
                {{-- Waka Kurikulum --}}
                <div class="bg-white p-4 rounded-xl shadow-lg border-t-4 border-green-600 hover:shadow-xl transition-all">
                    <div class="flex items-center space-x-4">
                        {{-- FOTO WAKA (DIPERBESAR) --}}
                        <img src="{{ asset('images/profil-foto/esty.jpg') }}" 
                             onclick="openModal(this.src, 'Esty Karisma Putri, S.Pd., Gr', 'Waka Kurikulum')"
                             class="w-24 h-24 rounded-full border-2 border-green-200 object-cover bg-gray-100 cursor-pointer hover:scale-105 transition-transform">
                        <div>
                            <p class="text-xs font-bold text-green-600 uppercase mb-0.5">Waka Kurikulum</p>
                            <p class="text-sm font-bold text-gray-800 leading-tight">Esty Karisma Putri, S.Pd., Gr</p>
                        </div>
                    </div>
                </div>

                {{-- Waka Kesiswaan --}}
                <div class="bg-white p-4 rounded-xl shadow-lg border-t-4 border-emerald-600 hover:shadow-xl transition-all">
                    <div class="flex items-center space-x-4">
                        {{-- FOTO WAKA (DIPERBESAR) --}}
                        <img src="{{ asset('images/profil-foto/gumriadi.jpg') }}" 
                             onclick="openModal(this.src, 'Gumriadi Tambunan, S.Sos., S.Pd', 'Waka Kesiswaan')"
                             class="w-24 h-24 rounded-full border-2 border-emerald-200 object-cover bg-gray-100 cursor-pointer hover:scale-105 transition-transform">
                        <div>
                            <p class="text-xs font-bold text-emerald-600 uppercase mb-0.5">Waka Kesiswaan</p>
                            <p class="text-sm font-bold text-gray-800 leading-tight">Gumriadi Tambunan, S.Sos., S.Pd</p>
                        </div>
                    </div>
                </div>

                {{-- Waka Sarpras --}}
                <div class="bg-white p-4 rounded-xl shadow-lg border-t-4 border-teal-600 hover:shadow-xl transition-all">
                    <div class="flex items-center space-x-4">
                        {{-- FOTO WAKA (DIPERBESAR) --}}
                        <img src="{{ asset('images/profil-foto/rasyid.jpg') }}" 
                             onclick="openModal(this.src, 'M. Rasyid Pulungan, S.Pd', 'Waka Sarpras')"
                             class="w-24 h-24 rounded-full border-2 border-teal-200 object-cover bg-gray-100 cursor-pointer hover:scale-105 transition-transform">
                        <div>
                            <p class="text-xs font-bold text-teal-600 uppercase mb-0.5">Waka Sarpras</p>
                            <p class="text-sm font-bold text-gray-800 leading-tight">M. Rasyid Pulungan, S.Pd</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Level 3: Staff Pendukung (4 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 max-w-7xl mx-auto mb-12" data-aos="fade-up" data-aos-delay="300">
                
                {{-- Bendahara Unit --}}
                <div class="bg-white p-3 rounded-lg shadow-md border border-gray-100 flex items-center space-x-3 hover:bg-gray-50">
                    <img src="{{ asset('images/profil-foto/heri.jpg') }}" 
                         onclick="openModal(this.src, 'Heri Syahputra A.P, S.Pd., Gr', 'Bendahara Unit')"
                         class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                    <div>
                        <p class="text-[10px] font-bold text-green-700 uppercase">Bendahara Unit</p>
                        <p class="text-xs font-semibold text-gray-800 leading-tight">Heri Syahputra A.P, S.Pd., Gr</p>
                    </div>
                </div>

                {{-- Perpustakaan --}}
                <div class="bg-white p-3 rounded-lg shadow-md border border-gray-100 flex items-center space-x-3 hover:bg-gray-50">
                    <img src="{{ asset('images/profil-foto/adha.jpg') }}" 
                         onclick="openModal(this.src, 'Adha Rahimi, S.IP', 'Perpustakaan')"
                         class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                    <div>
                        <p class="text-[10px] font-bold text-green-700 uppercase">Perpustakaan</p>
                        <p class="text-xs font-semibold text-gray-800 leading-tight">Adha Rahimi, S.IP</p>
                    </div>
                </div>

                {{-- Operator --}}
                <div class="bg-white p-3 rounded-lg shadow-md border border-gray-100 flex items-center space-x-3 hover:bg-gray-50">
                    <img src="{{ asset('images/profil-foto/afrizal.jpg') }}" 
                         onclick="openModal(this.src, 'Afrizal, S.Kom., Gr', 'Operator')"
                         class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                    <div>
                        <p class="text-[10px] font-bold text-green-700 uppercase">Operator</p>
                        <p class="text-xs font-semibold text-gray-800 leading-tight">Afrizal, S.Kom., Gr</p>
                    </div>
                </div>

                {{-- Tata Usaha --}}
                <div class="bg-white p-3 rounded-lg shadow-md border border-gray-100 flex items-center space-x-3 hover:bg-gray-50">
                    <img src="{{ asset('images/profil-foto/mutia.jpg') }}" 
                         onclick="openModal(this.src, 'Mutia Dewi, S.Kom', 'Tata Usaha')"
                         class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                    <div>
                        <p class="text-[10px] font-bold text-green-700 uppercase">Tata Usaha</p>
                        <p class="text-xs font-semibold text-gray-800 leading-tight">Mutia Dewi, S.Kom</p>
                    </div>
                </div>
            </div>

            {{-- Garis Horizontal Penghubung --}}
            <div class="relative h-12 mb-10" data-aos="fade-up" data-aos-delay="400">
                <div class="absolute top-0 left-0 right-0 flex justify-center">
                    <div class="w-full max-w-6xl h-1 bg-gradient-to-r from-transparent via-green-500 to-transparent"></div>
                </div>
            </div>

            {{-- Section: Wali Kelas & Guru Mapel --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-7xl mx-auto">

                {{-- BAGIAN KIRI: WALI KELAS --}}
                <div class="space-y-6" data-aos="fade-right" data-aos-delay="500">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-green-200">
                        <div class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-4 flex items-center justify-center space-x-2">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <p class="font-bold text-xl uppercase tracking-wide">Wali Kelas</p>
                        </div>
                        <div class="p-6 space-y-4">
                            
                            {{-- Wali Kelas X --}}
                            <div class="bg-white p-3 rounded-xl border border-green-100 shadow-sm flex items-center space-x-4 hover:shadow-md transition-shadow">
                                <img src="{{ asset('images/profil-foto/fitra.jpg') }}" 
                                     onclick="openModal(this.src, 'Fitra Ramadhana M, S.Pd., Gr', 'Wali Kelas X Al-Jazari')"
                                     class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                <div>
                                    <p class="text-xs font-bold text-green-700 uppercase mb-0.5">Wali Kelas X Al-Jazari</p>
                                    <p class="text-sm font-bold text-gray-800">Fitra Ramadhana M, S.Pd., Gr</p>
                                </div>
                            </div>

                            {{-- Wali Kelas XI --}}
                            <div class="bg-white p-3 rounded-xl border border-green-100 shadow-sm flex items-center space-x-4 hover:shadow-md transition-shadow">
                                <img src="{{ asset('images/profil-foto/esty.jpg') }}" 
                                     onclick="openModal(this.src, 'Esty Karisma Putri, S.Pd., Gr', 'Wali Kelas XI Al-Haitsam')"
                                     class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                <div>
                                    <p class="text-xs font-bold text-green-700 uppercase mb-0.5">Wali Kelas XI Al-Haitsam</p>
                                    <p class="text-sm font-bold text-gray-800">Esty Karisma Putri, S.Pd., Gr</p>
                                </div>
                            </div>

                            {{-- Wali Kelas XII Al-Baithar --}}
                            <div class="bg-white p-3 rounded-xl border border-green-100 shadow-sm flex items-center space-x-4 hover:shadow-md transition-shadow">
                                <img src="{{ asset('images/profil-foto/gumriadi.jpg') }}" 
                                     onclick="openModal(this.src, 'Gumriadi Tambunan, S.Sos., S.Pd', 'Wali Kelas XII Al-Baithar')"
                                     class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                <div>
                                    <p class="text-xs font-bold text-green-700 uppercase mb-0.5">Wali Kelas XII Al-Baithar</p>
                                    <p class="text-sm font-bold text-gray-800">Gumriadi Tambunan, S.Sos., S.Pd</p>
                                </div>
                            </div>

                            {{-- Wali Kelas XII Al-Battani --}}
                            <div class="bg-white p-3 rounded-xl border border-green-100 shadow-sm flex items-center space-x-4 hover:shadow-md transition-shadow">
                                <img src="{{ asset('images/profil-foto/rasyid.jpg') }}" 
                                     onclick="openModal(this.src, 'M. Rasyid Pulungan, S.Pd', 'Wali Kelas XII Al-Battani')"
                                     class="w-20 h-20 rounded-full object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                <div>
                                    <p class="text-xs font-bold text-green-700 uppercase mb-0.5">Wali Kelas XII Al-Battani</p>
                                    <p class="text-sm font-bold text-gray-800">M. Rasyid Pulungan, S.Pd</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- BAGIAN KANAN: GURU MAPEL --}}
                <div class="space-y-6" data-aos="fade-left" data-aos-delay="600">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-emerald-200">
                        <div class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-6 py-4 flex items-center justify-center space-x-2">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <p class="font-bold text-xl uppercase tracking-wide">Guru Mata Pelajaran</p>
                        </div>
                        <div class="p-6">
                            {{-- Grid untuk Guru Mapel --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                
                                {{-- Kimia --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/supran.jpg') }}" 
                                         onclick="openModal(this.src, 'Supran Hidayat, M.Si', 'Guru Kimia')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Kimia</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Supran Hidayat, M.Si</p>
                                    </div>
                                </div>

                                {{-- Biologi --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/winda.jpg') }}" 
                                         onclick="openModal(this.src, 'Windah Sari Gultom, M.Pd., Gr', 'Guru Biologi')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Biologi</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Windah Sari Gultom, M.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Matematika --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/farah.jpg') }}" 
                                         onclick="openModal(this.src, 'Farah Diba, S.Pd., Gr', 'Guru Matematika')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Matematika</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Farah Diba, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Fisika --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/heri.jpg') }}" 
                                         onclick="openModal(this.src, 'Heri Syahputra A.P, S.Pd., Gr', 'Guru Fisika')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Fisika</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Heri Syahputra A.P, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Bahasa Indonesia --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/mei.jpg') }}" 
                                         onclick="openModal(this.src, 'Mei Defi Chairunisah, S.Pd., Gr', 'Guru Bahasa Indonesia')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Bahasa Indonesia</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Mei Defi Chairunisah, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Matematika Peminatan --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/sri rahayu.jpg') }}" 
                                         onclick="openModal(this.src, 'Sri Rahayu Marpaung, S.Pd', 'Guru Matematika Peminatan')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Matematika Peminatan</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Sri Rahayu Marpaung, S.Pd</p>
                                    </div>
                                </div>

                                {{-- Bahasa Inggris Lanjutan --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/rasyid.jpg') }}" 
                                         onclick="openModal(this.src, 'M. Rasyid Pulungan, S.Pd', 'Guru Bahasa Inggris Lanjutan')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Bahasa Inggris Lanjutan</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">M. Rasyid Pulungan, S.Pd</p>
                                    </div>
                                </div>

                                {{-- Sosiologi --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/tety.jpg') }}" 
                                         onclick="openModal(this.src, 'Tety Mariana Maruwu, S.Pd., Gr', 'Guru Sosiologi')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Sosiologi</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Tety Mariana Maruwu, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Sejarah --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/sri rahayu.jpg') }}" 
                                         onclick="openModal(this.src, 'Sri Rahayu, S.Pd', 'Guru Sejarah')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Sejarah</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Sri Rahayu, S.Pd</p>
                                    </div>
                                </div>

                                {{-- Bahasa Inggris --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/rasyid.jpg') }}" 
                                         onclick="openModal(this.src, 'M. Rasyid Pulungan, S.Pd', 'Guru Bahasa Inggris')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Bahasa Inggris</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">M. Rasyid Pulungan, S.Pd</p>
                                    </div>
                                </div>

                                {{-- Ekonomi --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/esty.jpg') }}" 
                                         onclick="openModal(this.src, 'Esty Karisma Putri, S.Pd., Gr', 'Guru Ekonomi')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Ekonomi</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Esty Karisma Putri, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Geografi --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/winda.jpg') }}" 
                                         onclick="openModal(this.src, 'Windah Sari Gultom, M.Pd., Gr', 'Guru Geografi')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Geografi</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Windah Sari Gultom, M.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- PPKn --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/esty.jpg') }}" 
                                         onclick="openModal(this.src, 'Esty Karisma Putri, S.Pd., Gr', 'Guru PPKn')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">PPKn</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Esty Karisma Putri, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- C & AI --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/heri.jpg') }}" 
                                         onclick="openModal(this.src, 'Heri Syahputra A.P, S.Pd., Gr', 'Guru C & AI')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">C & AI</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Heri Syahputra A.P, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- SBD --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/esty.jpg') }}" 
                                         onclick="openModal(this.src, 'Esty Karisma Putri, S.Pd., Gr', 'Guru SBD')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">SBD</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Esty Karisma Putri, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- Bahasa Arab --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/gumriadi.jpg') }}" 
                                         onclick="openModal(this.src, 'Gumriadi Tambunan, S.Sos., S.Pd', 'Guru Bahasa Arab')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Bahasa Arab</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Gumriadi Tambunan, S.Sos., S.Pd</p>
                                    </div>
                                </div>

                                {{-- TIK --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/heri.jpg') }}" 
                                         onclick="openModal(this.src, 'Heri Syahputra A.P, S.Pd., Gr', 'Guru TIK')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">TIK</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Heri Syahputra A.P, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- PJOK --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/fitra.jpg') }}" 
                                         onclick="openModal(this.src, 'Fitra Ramadhana M, S.Pd., Gr', 'Guru PJOK')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">PJOK</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Fitra Ramadhana M, S.Pd., Gr</p>
                                    </div>
                                </div>

                                {{-- PAI --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/gumriadi.jpg') }}" 
                                         onclick="openModal(this.src, 'Gumriadi Tambunan, S.Sos., S.Pd', 'Guru PAI')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Pendidikan Agama Islam</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Gumriadi Tambunan, S.Sos., S.Pd</p>
                                    </div>
                                </div>

                                {{-- Tahfidz --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/gumriadi.jpg') }}" 
                                         onclick="openModal(this.src, 'Gumriadi Tambunan, S.Sos., S.Pd', 'Guru Tahfidz')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Tahfidz</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Gumriadi Tambunan, S.Sos., S.Pd</p>
                                    </div>
                                </div>

                                {{-- BK --}}
                                <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-emerald-50 transition-colors border border-transparent hover:border-emerald-100">
                                    <img src="{{ asset('images/profil-foto/diajeng.jpg') }}" 
                                         onclick="openModal(this.src, 'Diajeng Tri Utami, S.Pd., Gr', 'Guru BK')"
                                         class="w-16 h-16 rounded-full flex-shrink-0 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                                    <div class="overflow-hidden">
                                        <p class="text-[10px] font-bold text-emerald-600 uppercase truncate">Bimbingan & Konseling</p>
                                        <p class="text-xs font-bold text-gray-800 truncate">Diajeng Tri Utami, S.Pd., Gr</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Level 6: Tenaga Kependidikan --}}
            <div data-aos="fade-up" data-aos-delay="600" class="mt-12">
                <h3 class="text-xl font-bold text-gray-800 border-l-4 border-teal-600 pl-4 mb-6 uppercase tracking-wide">Tenaga Kependidikan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                    
                    {{-- TU Unit SMP --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/vira.jpg') }}" 
                                 onclick="openModal(this.src, 'Vira Anjani, S.Kom', 'TU Unit SMP')"
                                 class="w-20 h-20 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Tata Usaha</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Vira Anjani, S.Kom</p>
                            </div>
                        </div>
                    </div>

                    {{-- Kep. Perpustakaan --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/adha.jpg') }}" 
                                 onclick="openModal(this.src, 'Adha Rahimi, S.IP', 'Kepala Perpustakaan')"
                                 class="w-20 h-20 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Pustakawan</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Adha Rahimi, S.IP</p>
                            </div>
                        </div>
                    </div>

                    {{-- Ops. Dapodik --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/afrizal.jpg') }}" 
                                 onclick="openModal(this.src, 'Afrizal, S.Kom., Gr', 'Operator Dapodik')"
                                 class="w-20 h-20 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Operator / GMP TIK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Afrizal, S.Kom., Gr</p>
                            </div>
                        </div>
                    </div>

                    {{-- Bimbingan Konseling --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/diajeng.jpg') }}" 
                                 onclick="openModal(this.src, 'Diajeng Tri Utami, S.Pd., Gr', 'Guru BK')"
                                 class="w-20 h-20 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Guru BK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Diajeng Tri Utami, S.Pd</p>
                            </div>
                        </div>
                    </div>

                    {{-- GMP PJOK --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/fitra.jpg') }}" 
                                 onclick="openModal(this.src, 'Fitra Ramadhana M, S.Pd., Gr', 'GMP PJOK')"
                                 class="w-20 h-20 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">GMP PJOK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Fitra Ramadhana, S.Pd</p>
                            </div>
                        </div>
                    </div>

                    {{-- Satpam --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/rizky.jpg') }}" 
                                 onclick="openModal(this.src, 'Muhammad Rizky', 'Satpam')"
                                 class="w-20 h-20 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Keamanan</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Muhammad Rizky</p>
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
                    <h3 class="text-2xl leading-tight font-bold text-gray-900 mb-2" id="modalName">Nama Guru</h3>
                    <p class="text-sm font-bold text-green-600 uppercase tracking-widest bg-green-50 inline-block px-4 py-1 rounded-full border border-green-100" id="modalTitle">Jabatan</p>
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