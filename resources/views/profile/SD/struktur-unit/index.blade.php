@extends('layouts.app')

@php
    $title = 'Struktur Organisasi - SD Islam Terpadu Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/90 to-teal-700/80"></div>
        
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4" data-aos="fade-up">
                Struktur Organisasi
            </h1>
            <p class="text-lg md:text-xl mb-2" data-aos="fade-up" data-aos-delay="100">
                SD Islam Terpadu Khairul Imam
            </p>
            <p class="text-sm uppercase tracking-widest text-yellow-300 font-semibold" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > SD > Struktur Unit
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: BAGAN ORGANISASI --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Header Bagan --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-8 py-4 rounded-2xl shadow-xl">
                    <h2 class="text-2xl md:text-3xl font-bold uppercase">
                        Struktur Sekolah
                    </h2>
                    <p class="text-lg md:text-xl font-medium mt-1">
                        SD Islam Terpadu Khairul Imam
                    </p>
                </div>
            </div>

            {{-- Level 1: Dinas & Yayasan --}}
            <div class="flex flex-col md:flex-row justify-center items-center gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-gradient-to-br from-green-400 to-green-600 text-white p-5 rounded-2xl shadow-xl border-4 border-white w-64">
                    <div class="text-center">
                        <p class="text-sm font-bold uppercase mb-2">Dinas Pendidikan</p>
                        <p class="text-lg font-bold">Kota Medan</p>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-green-400 to-green-600 text-white p-5 rounded-2xl shadow-xl border-4 border-white w-64">
                    <div class="text-center">
                        <p class="text-sm font-bold uppercase mb-2">Yayasan Pendidikan</p>
                        <p class="text-lg font-bold">Khairul Imam</p>
                    </div>
                </div>
            </div>

            {{-- Garis ke bawah --}}
            <div class="flex justify-center mb-8">
                <div class="w-1 h-12 bg-gradient-to-b from-green-500 to-emerald-500"></div>
            </div>

            {{-- Level 2: Kepala Sekolah --}}
            <div class="flex justify-center mb-8" data-aos="fade-up" data-aos-delay="200">
                <div class="relative">
                    <div class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-6 rounded-2xl shadow-2xl border-4 border-white max-w-sm">
                        <div class="text-center">
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2 mb-3">
                                <p class="text-xs font-bold uppercase tracking-wider">Kepala Sekolah</p>
                            </div>
                            <p class="text-xl font-bold">Data Kepala Sekolah</p>
                        </div>
                    </div>
                    {{-- Garis ke bawah bercabang --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1 h-12 bg-gradient-to-b from-teal-600 to-transparent"></div>
                </div>
            </div>

            {{-- Level 3: Wakil & Bidang --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto mb-8" data-aos="fade-up" data-aos-delay="300">
                
                {{-- Bidang Kurikulum --}}
                <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-5 rounded-2xl shadow-xl border-2 border-green-200">
                    <div class="text-center">
                        <p class="text-sm font-bold uppercase mb-2">Bidang</p>
                        <p class="text-lg font-bold">Kurikulum</p>
                    </div>
                </div>

                {{-- Wakil Kepala & Bidang Kesiswaan --}}
                <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-5 rounded-2xl shadow-xl border-2 border-green-200">
                    <div class="text-center">
                        <p class="text-xs font-bold uppercase mb-1">Wakil Kepala</p>
                        <p class="text-sm font-bold uppercase mb-2">Bidang</p>
                        <p class="text-lg font-bold">Kesiswaan</p>
                    </div>
                </div>

                {{-- Wakil Kepala Bidang Sarana & Prasarana --}}
                <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-5 rounded-2xl shadow-xl border-2 border-green-200">
                    <div class="text-center">
                        <p class="text-xs font-bold uppercase mb-1">Wakil Kepala</p>
                        <p class="text-sm font-bold uppercase mb-2">Bidang</p>
                        <p class="text-lg font-bold">Sarana & Prasarana</p>
                    </div>
                </div>
            </div>

            {{-- Level 4: Koordinator --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto mb-8" data-aos="fade-up" data-aos-delay="400">
                
                {{-- Koord Mapel --}}
                <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-4 rounded-xl shadow-lg">
                    <div class="text-center">
                        <p class="text-sm font-bold uppercase">Koord. Mapel</p>
                    </div>
                </div>

                {{-- Koord Penilai --}}
                <div class="bg-gradient-to-br from-green-500 to-green-700 text-white p-4 rounded-xl shadow-lg">
                    <div class="text-center">
                        <p class="text-sm font-bold uppercase">Koord. Penilai</p>
                    </div>
                </div>

                {{-- Koord Disiplin & Humas --}}
                <div class="bg-gradient-to-br from-teal-500 to-teal-700 text-white p-4 rounded-xl shadow-lg">
                    <div class="text-center">
                        <p class="text-sm font-bold uppercase">Koord. Disiplin & Humas</p>
                    </div>
                </div>
            </div>

            {{-- Garis Horizontal Penghubung --}}
            <div class="relative h-12 mb-8" data-aos="fade-up" data-aos-delay="500">
                <div class="absolute top-0 left-0 right-0 flex justify-center">
                    <div class="w-full max-w-6xl h-1 bg-gradient-to-r from-transparent via-emerald-500 to-transparent"></div>
                </div>
            </div>

            {{-- Level 5: Guru & Tenaga Pendidikan --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">

                {{-- BAGIAN KIRI: GURU KELAS --}}
                <div class="space-y-6" data-aos="fade-right" data-aos-delay="600">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-emerald-200 hover:shadow-2xl transition-shadow">
                        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-6 py-4">
                            <p class="font-bold text-center text-xl uppercase tracking-wide">GURU KELAS</p>
                        </div>
                        <div class="p-6">
                            <p class="text-center text-gray-600 italic">Data guru kelas akan ditampilkan di sini</p>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN KANAN: GURU BIDANG STUDI & TENAGA PENDIDIKAN --}}
                <div class="space-y-6" data-aos="fade-left" data-aos-delay="700">
                    
                    {{-- GURU BIDANG STUDI --}}
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-green-200 hover:shadow-2xl transition-shadow">
                        <div class="bg-gradient-to-r from-green-500 to-amber-600 text-white px-6 py-4">
                            <p class="font-bold text-center text-xl uppercase tracking-wide">GURU BIDANG STUDI</p>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">1. Pendidikan Agama Islam (PAI)</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">2. Pendidikan Pancasila</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">3. Matematika</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">4. IPAS</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">5. TIK</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">6. P-JOK</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">7. Bahasa Inggris</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                    <p class="font-semibold text-green-900 text-sm mb-2">8. Bahasa Arab</p>
                                </div>
                                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500 col-span-2">
                                    <p class="font-semibold text-green-900 text-sm mb-2">9. Tahfidzul Qur'an dan</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TENAGA KEPENDIDIKAN --}}
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-green-200 hover:shadow-2xl transition-shadow">
                        <div class="bg-gradient-to-r from-green-600 to-green-800 text-white px-6 py-4">
                            <p class="font-bold text-center text-lg uppercase tracking-wide">Tenaga Kependidikan</p>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center space-x-3 bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                <div class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></div>
                                <p class="text-gray-800 font-semibold">Tata Usaha</p>
                            </div>
                            <div class="flex items-center space-x-3 bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                <div class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></div>
                                <p class="text-gray-800 font-semibold">Perpustakaan</p>
                            </div>
                            <div class="flex items-center space-x-3 bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                <div class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></div>
                                <p class="text-gray-800 font-semibold">Kebersihan</p>
                            </div>
                            <div class="flex items-center space-x-3 bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                                <div class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></div>
                                <p class="text-gray-800 font-semibold">Keamanan, Satpam</p>
                            </div>
                        </div>
                    </div>

                    {{-- LAIN-LAIN --}}
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-gray-200 hover:shadow-2xl transition-shadow">
                        <div class="bg-gradient-to-r from-gray-600 to-gray-800 text-white px-6 py-4">
                            <p class="font-bold text-center text-lg uppercase tracking-wide">Lain-Lain</p>
                        </div>
                        <div class="p-6">
                            <p class="text-center text-gray-600 italic">Data tambahan akan ditampilkan di sini</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection