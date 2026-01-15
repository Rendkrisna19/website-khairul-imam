@extends('layouts.app')

@php
    $title = 'Kalender Akademik RA - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Kalender Akademi RA
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Tahun Pelajaran 2025/2026
            </p>
        </div>
    </section>

    {{-- KONTEN KALENDER --}}
    <section class="py-20 bg-green-50/30">
        <div class="max-w-6xl mx-auto px-6 md:px-10">
            
            {{-- Intro --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-green-800 mb-4" data-aos="fade-up">
                    Agenda Kegiatan RA
                </h2>
                <p class="text-lg text-gray-600" data-aos="fade-up" data-aos-delay="100">
                    Jadwal kegiatan, majelis taklim, dan evaluasi RA Khairul Imam.
                </p>
            </div>

            {{-- SEMESTER GANJIL --}}
            <div class="mb-16">
                <div class="flex items-center gap-4 mb-8" data-aos="fade-right">
                    <div class="h-10 w-2 bg-green-600 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-green-900">Semester Ganjil (Juli - Desember 2025)</h3>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    
                    {{-- Juli --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-400 hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-yellow-200 pb-2">Juli 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">14</span>
                                <span>Mulai Pembelajaran Aktif </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">30</span>
                                <span>PPDB / Administrasi </span>
                            </li>
                        </ul>
                    </div>

                    {{-- Agustus --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Agustus 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">15</span>
                                <span>Pembagian Seragam </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                {{-- Menggunakan text-yellow-600 (Amber) agar terbaca sebagai "Kuning Gelap" pengganti merah --}}
                                <span class="font-bold text-yellow-600 min-w-[60px]">17</span>
                                <span>HUT Kemerdekaan RI </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">20</span>
                                <span>Kunjungan PUSKESMAS </span>
                            </li>
                        </ul>
                    </div>

                    {{-- September --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">September 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">06</span>
                                <span>Majelis Taklim I (RA & MDTA) </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">16</span>
                                <span>Maulid Nabi Muhammad SAW </span>
                            </li>
                        </ul>
                    </div>

                    {{-- Oktober --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Oktober 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">04</span>
                                <span>Kegiatan Fun Juicing </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">17</span>
                                <span>Rapat FKDT Medan Johor </span>
                            </li>
                        </ul>
                    </div>

                    {{-- November --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">November 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">11</span>
                                <span>Majelis Taklim II </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">22</span>
                                <span>Puncak Tema RA (Museum/Mesjid) </span>
                            </li>
                        </ul>
                    </div>

                    {{-- Desember --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-400 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-yellow-200 pb-2">Desember 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">02-07</span>
                                <span>Ujian Semester Ganjil </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">20</span>
                                <span>Pembagian Rapor </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">25</span>
                                <span>Hari Raya Natal </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- SEMESTER GENAP --}}
            <div>
                <div class="flex items-center gap-4 mb-8" data-aos="fade-right">
                    <div class="h-10 w-2 bg-yellow-500 rounded-full"></div>
                    <h3 class="text-2xl font-bold text-green-900">Semester Genap (Januari - Juni 2026)</h3>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    
                    {{-- Januari --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Januari 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">01</span>
                                <span>Tahun Baru Masehi </span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">05</span>
                                <span>Awal Masuk Semester Genap </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">30</span>
                                <span>MILAD Khairul Imam </span>
                            </li>
                        </ul>
                    </div>

                    {{-- Februari --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Februari 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">15</span>
                                <span>Majelis Taklim </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">17</span>
                                <span>Tahun Baru Imlek </span>
                            </li>
                        </ul>
                    </div>

                    {{-- Maret --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Maret 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">14</span>
                                <span>Kegiatan Parenting </span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">19</span>
                                <span>Hari Raya Nyepi </span>
                            </li>
                        </ul>
                    </div>

                    {{-- April --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">April 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">03</span>
                                <span>Wafat Isa Almasih </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">-</span>
                                <span>Kegiatan Rutin RA</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Mei --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-green-200 pb-2">Mei 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">14</span>
                                <span>Kenaikan Isa Almasih </span>
                            </li>
                        </ul>
                    </div>

                    {{-- Juni --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-yellow-400 hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-green-800 mb-4 border-b border-yellow-200 pb-2">Juni 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-yellow-600 min-w-[60px]">01</span>
                                <span>Hari Lahir Pancasila </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">02</span>
                                <span>Evaluasi Akhir Tahun </span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-green-600 min-w-[60px]">18</span>
                                <span>Rekreasi Tema Keluarga </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Tombol Download --}}
            <div class="text-center mt-16" data-aos="fade-up">
                <a href="{{ asset('pdf/kalender.ra.pdf') }}" 
                   download="Kalender-Akademik-RA-2025-2026" 
                   class="inline-flex items-center gap-2 bg-green-800 text-white px-6 py-3 rounded-lg shadow hover:bg-yellow-500 hover:text-green-900 transition">
                    <i data-lucide="download" class="w-5 h-5"></i>
                    <span>Download Kalender RA (PDF)</span>
                </a>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection