@extends('layouts.app')

@php
    $title = 'Struktur Organisasi - SMP Islam Terpadu Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section (FULL GAMBAR & OVERLAY HIJAU) --}}
    <section class="relative w-full min-h-[500px] flex items-center justify-center bg-cover bg-center bg-no-repeat" 
             style="background-image: url('{{ asset('images/profil-foto/bg-smp.jpg') }}');">
        
        {{-- Overlay Hijau Gelap Transparan (Perbaikan Disini) --}}
        <div class="absolute inset-0 bg-gradient-to-br from-green-900/90 via-emerald-800/80 to-green-900/90"></div>
        
        <div class="relative z-10 max-w-5xl mx-auto px-6 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg" data-aos="fade-up">
                Struktur Organisasi
            </h1>
            <p class="text-lg md:text-2xl mb-4 font-light drop-shadow-md" data-aos="fade-up" data-aos-delay="100">
                SMP Islam Terpadu Khairul Imam
            </p>
            <div class="inline-block bg-yellow-500 text-black font-bold text-xs uppercase tracking-widest px-4 py-1.5 rounded-full" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > SMP > Struktur Unit
            </div>
        </div>
    </section>

    {{-- KONTEN UTAMA: BAGAN ORGANISASI --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Header Bagan --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-green-700 to-emerald-600 text-white px-10 py-5 rounded-3xl shadow-xl transform hover:scale-105 transition-transform duration-300">
                    <h2 class="text-2xl md:text-3xl font-bold uppercase tracking-wide">
                        Struktur Organisasi
                    </h2>
                    <p class="text-lg md:text-xl font-medium mt-1">
                        SMP Islam Terpadu Khairul Imam
                    </p>
                    <div class="mt-2 h-1 w-24 bg-yellow-400 mx-auto rounded-full"></div>
                    <p class="text-sm mt-2 opacity-90 font-mono">Tahun Ajaran 2025 - 2026</p>
                </div>
            </div>

            {{-- Level 1: Ketua Yayasan --}}
            <div class="flex justify-center mb-16" data-aos="fade-up" data-aos-delay="100">
                <div class="relative z-20">
                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-700 text-white p-8 rounded-3xl shadow-2xl border-4 border-white max-w-lg transform transition hover:-translate-y-2 duration-300">
                        <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-8">
                            
                            {{-- FOTO YAYASAN (BESAR) --}}
                            <div class="relative group flex-shrink-0">
                                <div class="absolute -inset-1 bg-white/40 rounded-full blur opacity-50 group-hover:opacity-100 transition duration-500"></div>
                                <img src="{{ asset('images/profil-foto/khairul.jpg') }}" 
                                     alt="H. Khairul Imam" 
                                     onclick="openModal(this.src, 'H. Khairul Imam', 'Ketua Yayasan')"
                                     class="relative w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg object-cover bg-gray-200 cursor-pointer hover:scale-105 transition-transform duration-300">
                            </div>

                            <div class="text-center md:text-left">
                                <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-1 mb-3 inline-block shadow-inner">
                                    <p class="text-xs font-bold uppercase tracking-widest">Ketua Yayasan</p>
                                </div>
                                <h3 class="text-2xl font-bold leading-tight">H. Khairul Imam</h3>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1.5 h-16 bg-gradient-to-b from-yellow-600 to-green-600 -z-10 -bottom-16"></div>
                </div>
            </div>

            {{-- Level 2: Kepala Sekolah dan Pengawas Umum --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-5xl mx-auto mb-16 relative z-10" data-aos="fade-up" data-aos-delay="200">
                
                {{-- Konektor Horizontal Level 2 --}}
                <div class="hidden md:block absolute top-1/2 left-[25%] right-[25%] h-1 bg-green-600 -z-10 -translate-y-1/2"></div>

                {{-- Kepala Sekolah --}}
                <div class="flex justify-center">
                    <div class="bg-gradient-to-br from-green-600 to-emerald-800 text-white p-6 rounded-2xl shadow-xl border-4 border-white w-full max-w-md hover:shadow-2xl transition-all duration-300">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/saipul.jpg') }}" 
                                 onclick="openModal(this.src, 'Saipul Bahri Dalimunthe, S.Pd., Gr', 'Kepala Sekolah')"
                                 class="w-28 h-28 rounded-full border-4 border-white/30 object-cover bg-gray-200 cursor-pointer hover:scale-110 transition-transform shadow-md">
                            <div>
                                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 mb-2 inline-block">
                                    <p class="text-[10px] font-bold uppercase tracking-wider">Kepala Sekolah</p>
                                </div>
                                <p class="text-lg font-bold leading-tight">Saipul Bahri D., S.Pd., Gr</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pengawas Umum --}}
                <div class="flex justify-center">
                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-6 rounded-2xl shadow-xl border-4 border-white w-full max-w-md hover:shadow-2xl transition-all duration-300">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/miftah.jpg') }}" 
                                 onclick="openModal(this.src, 'Miftah', 'Pengawas Umum')"
                                 class="w-28 h-28 rounded-full border-4 border-white/30 object-cover bg-gray-200 cursor-pointer hover:scale-110 transition-transform shadow-md">
                            <div>
                                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 mb-2 inline-block">
                                    <p class="text-[10px] font-bold uppercase tracking-wider">Pengawas Umum</p>
                                </div>
                                <p class="text-lg font-bold leading-tight">Miftah</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Garis Pemisah --}}
            <div class="relative h-12 mb-12">
                <div class="absolute left-1/2 -translate-x-1/2 w-1 h-full bg-gray-300"></div>
            </div>

            {{-- Level 3: Wakil Kepala (3 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-16" data-aos="fade-up" data-aos-delay="300">
                
                {{-- Waka Kesiswaan --}}
                <div class="bg-white p-5 rounded-2xl shadow-lg border-t-4 border-green-600 hover:shadow-xl transition-all duration-300 group">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('images/profil-foto/meita.jpg') }}" 
                             onclick="openModal(this.src, 'Meita Asritirriani, S.Si., Gr', 'Waka Kesiswaan')"
                             class="w-24 h-24 rounded-full border-4 border-green-100 object-cover bg-gray-200 mb-4 cursor-pointer hover:scale-110 transition-transform shadow-sm">
                        <div class="bg-green-100 text-green-800 rounded-full px-3 py-1 mb-2">
                            <p class="text-[10px] font-bold uppercase">Waka Kesiswaan</p>
                        </div>
                        <p class="text-base font-bold text-gray-800 leading-tight">Meita Asritirriani, S.Si., Gr</p>
                        <p class="text-xs text-gray-500 mt-1">(Wali Kelas 8)</p>
                    </div>
                </div>

                {{-- Waka Kurikulum --}}
                <div class="bg-white p-5 rounded-2xl shadow-lg border-t-4 border-emerald-600 hover:shadow-xl transition-all duration-300 group transform md:-translate-y-4">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('images/profil-foto/heri.jpg') }}" 
                             onclick="openModal(this.src, 'Heri Syahputra A.P, S.Pd., Gr', 'Waka Kurikulum')"
                             class="w-24 h-24 rounded-full border-4 border-emerald-100 object-cover bg-gray-200 mb-4 cursor-pointer hover:scale-110 transition-transform shadow-sm">
                        <div class="bg-emerald-100 text-emerald-800 rounded-full px-3 py-1 mb-2">
                            <p class="text-[10px] font-bold uppercase">Waka Kurikulum</p>
                        </div>
                        <p class="text-base font-bold text-gray-800 leading-tight">Heri Syahputra A.P, S.Pd., Gr</p>
                        <p class="text-xs text-gray-500 mt-1">(Wali Kelas 9)</p>
                    </div>
                </div>

                {{-- Waka Sarana Prasarana --}}
                <div class="bg-white p-5 rounded-2xl shadow-lg border-t-4 border-teal-600 hover:shadow-xl transition-all duration-300 group">
                    <div class="flex flex-col items-center text-center">
                        <img src="{{ asset('images/profil-foto/adi.jpg') }}" 
                             onclick="openModal(this.src, 'Adi Guna Pangestu A.A, S.Pd.I., Gr', 'Waka Sarpras')"
                             class="w-24 h-24 rounded-full border-4 border-teal-100 object-cover bg-gray-200 mb-4 cursor-pointer hover:scale-110 transition-transform shadow-sm">
                        <div class="bg-teal-100 text-teal-800 rounded-full px-3 py-1 mb-2">
                            <p class="text-[10px] font-bold uppercase">Waka Sarpras</p>
                        </div>
                        <p class="text-base font-bold text-gray-800 leading-tight">Adi Guna Pangestu, S.Pd.I., Gr</p>
                        <p class="text-xs text-gray-500 mt-1">(Wali Kelas 7)</p>
                    </div>
                </div>
            </div>

            {{-- Level 4: Wali Kelas (4 Kolom) --}}
            <div class="mb-16" data-aos="fade-up" data-aos-delay="400">
                <h3 class="text-xl font-bold text-gray-800 border-l-4 border-green-600 pl-4 mb-6 uppercase tracking-wide">Wali Kelas & Guru Mapel</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    {{-- Wali Kelas 7 --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/febri.jpg') }}" 
                                 onclick="openModal(this.src, 'Febri Ramadhan Hasibuan, S.S., Gr', 'Wali Kelas 7')"
                                 class="w-20 h-20 rounded-full border-2 border-green-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded inline-block mb-1">Kelas 7</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Febri Ramadhan H, S.S., Gr</p>
                                <p class="text-xs text-gray-500 mt-0.5">GMP B. Arab</p>
                            </div>
                        </div>
                    </div>

                    {{-- Wali Kelas 8 --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/mei.jpg') }}" 
                                 onclick="openModal(this.src, 'Mei Defi Chairunisah, S.Pd., Gr', 'Wali Kelas 8')"
                                 class="w-20 h-20 rounded-full border-2 border-green-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded inline-block mb-1">Kelas 8</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Mei Defi C, S.Pd., Gr</p>
                                <p class="text-xs text-gray-500 mt-0.5">GMP B. Indo</p>
                            </div>
                        </div>
                    </div>

                    {{-- Wali Kelas 9 PAI --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/jamal.jpg') }}" 
                                 onclick="openModal(this.src, 'Jamaluddin Hasibuan, S.H.I', 'Wali Kelas 9')"
                                 class="w-20 h-20 rounded-full border-2 border-green-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded inline-block mb-1">Kelas 9</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Jamaluddin H, S.H.I</p>
                                <p class="text-xs text-gray-500 mt-0.5">GMP PAI</p>
                            </div>
                        </div>
                    </div>

                    {{-- Wali Kelas 9 MTK --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/nurin.jpg') }}" 
                                 onclick="openModal(this.src, 'Nurin Natiqoh Lubis, M.Pd', 'Wali Kelas 9')"
                                 class="w-20 h-20 rounded-full border-2 border-green-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-green-600 bg-green-50 px-2 py-0.5 rounded inline-block mb-1">Kelas 9</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Nurin Natiqoh L, M.Pd</p>
                                <p class="text-xs text-gray-500 mt-0.5">GMP MTK</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Level 5: Guru Mata Pelajaran Lain --}}
            <div class="mb-16" data-aos="fade-up" data-aos-delay="500">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    {{-- GMP Bahasa Indonesia --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/eka.jpg') }}" 
                                 onclick="openModal(this.src, 'Eka Purnama Sari, S.Pd., Gr', 'GMP Bahasa Indonesia')"
                                 class="w-20 h-20 rounded-full border-2 border-emerald-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded inline-block mb-1">Bhs. Indonesia</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Eka Purnama S, S.Pd., Gr</p>
                            </div>
                        </div>
                    </div>

                    {{-- GMP Seni Budaya --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/suci.jpg') }}" 
                                 onclick="openModal(this.src, 'Suci Aprillia, S.Pd., Gr', 'GMP Seni Budaya')"
                                 class="w-20 h-20 rounded-full border-2 border-emerald-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded inline-block mb-1">Seni Budaya</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Suci Aprillia, S.Pd., Gr</p>
                            </div>
                        </div>
                    </div>

                    {{-- GMP Seni Budaya 2 --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/esty.jpg') }}" 
                                 onclick="openModal(this.src, 'Esty Karisma Putri, S.Pd, Gr', 'GMP Seni Budaya')"
                                 class="w-20 h-20 rounded-full border-2 border-emerald-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded inline-block mb-1">Seni Budaya</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Esty Karisma P, S.Pd, Gr</p>
                            </div>
                        </div>
                    </div>

                    {{-- GMP PKN --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/tety.jpg') }}" 
                                 onclick="openModal(this.src, 'Tety Mariana Waruwu, S.Pd., Gr', 'GMP PKN')"
                                 class="w-20 h-20 rounded-full border-2 border-emerald-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded inline-block mb-1">PKN</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Tety Mariana W, S.Pd., Gr</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/fitra.jpg') }}" 
                                 onclick="openModal(this.src, 'Fitra Ramadhana M, S.Pd., Gr', 'GMP PJOK')"
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">GMP PJOK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Fitra Ramadhana, S.Pd., Gr</p>
                            </div>
                        </div>
                    </div>
                      <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/diajeng.jpg') }}" 
                                 onclick="openModal(this.src, 'Diajeng Tri Utami, S.Pd., Gr', 'Guru BK')"
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Guru BK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Diajeng Tri Utami, S.Pd</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Level 6: Tenaga Kependidikan --}}
            <div data-aos="fade-up" data-aos-delay="600">
                <h3 class="text-xl font-bold text-gray-800 border-l-4 border-teal-600 pl-4 mb-6 uppercase tracking-wide">Tenaga Kependidikan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
                    
                    {{-- TU Unit SMP --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/vira.jpg') }}" 
                                 onclick="openModal(this.src, 'Vira Anjani, S.Kom', 'TU Unit SMP')"
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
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
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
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
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">Operator / GMP TIK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Afrizal, S.Kom., Gr</p>
                            </div>
                        </div>
                    </div>

                    {{-- Bimbingan Konseling --}}
                  

                    {{-- GMP PJOK --}}
                    {{-- <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/fitra.jpg') }}" 
                                 onclick="openModal(this.src, 'Fitra Ramadhana M, S.Pd., Gr', 'GMP PJOK')"
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-teal-600 bg-teal-50 px-2 py-0.5 rounded inline-block mb-1">GMP PJOK</p>
                                <p class="text-sm font-bold text-gray-800 leading-tight">Fitra Ramadhana, S.Pd</p>
                            </div>
                        </div>
                    </div> --}}

                    {{-- Satpam --}}
                    <div class="bg-white p-4 rounded-xl shadow border border-gray-100 hover:shadow-lg transition-all group hover:-translate-y-1">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/profil-foto/rizky.jpg') }}" 
                                 onclick="openModal(this.src, 'Muhammad Rizky', 'Satpam')"
                                 class="w-16 h-16 rounded-full border-2 border-teal-100 object-cover bg-gray-100 cursor-pointer hover:scale-110 transition-transform">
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