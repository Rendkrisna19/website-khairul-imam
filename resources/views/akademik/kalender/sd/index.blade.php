@extends('layouts.app')

@php
    $title = 'Kalender Akademik SD - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Kalender Akademik SD
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Tahun Pelajaran 2025/2026
            </p>
        </div>
    </section>

    {{-- KONTEN KALENDER --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 md:px-10">
            
            {{-- Intro --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Agenda Kegiatan Sekolah
                </h2>
                <p class="text-lg text-gray-600" data-aos="fade-up" data-aos-delay="100">
                    Jadwal lengkap kegiatan akademik, asesmen sumatif, dan hari libur SD Islam Terpadu Khairul Imam.
                </p>
            </div>

            {{-- DATA SEMESTER GANJIL --}}
            <div class="mb-16">
                <div class="flex items-center gap-4 mb-8" data-aos="fade-right">
                    <div class="h-10 w-2 bg-brand-green rounded-full"></div>
                    <h3 class="text-2xl font-bold text-brand-dark">Semester Ganjil (Juli - Desember 2025)</h3>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {{-- Juli --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-yellow hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Juli 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">1-12</span>
                                <span>Libur Kenaikan Kelas</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">14-16</span>
                                <span>Masa Pengenalan Lingkungan Sekolah (MPLS) Kelas 1</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">14</span>
                                <span>Hari Pertama Masuk Sekolah (Kelas 2-6)</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Agustus --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Agustus 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">17</span>
                                <span>HUT Kemerdekaan RI Ke-80</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">18-23</span>
                                <span>Pekan Lomba Kemerdekaan</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">25-30</span>
                                <span>Simulasi ANBK (Kelas 5)</span>
                            </li>
                        </ul>
                    </div>

                    {{-- September --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">September 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">5</span>
                                <span>Maulid Nabi Muhammad SAW</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">22-29</span>
                                <span>Penilaian Tengah Semester (PTS) / STS Ganjil</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Oktober --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Oktober 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">20-23</span>
                                <span>Pelaksanaan ANBK Utama (Kelas 5)</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">-</span>
                                <span>Kegiatan Outing Class / Kunjungan Edukatif</span>
                            </li>
                        </ul>
                    </div>

                    {{-- November --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">November 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">25</span>
                                <span>Hari Guru Nasional & Market Day</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Desember --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-yellow hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Desember 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">2-9</span>
                                <span>Asesmen Sumatif Akhir Semester (SAS/PAS)</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">15-18</span>
                                <span>Remedial & Class Meeting</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">19</span>
                                <span>Pembagian Rapor Semester Ganjil</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">22-31</span>
                                <span>Libur Semester Ganjil</span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">25</span>
                                <span>Hari Raya Natal</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- DATA SEMESTER GENAP --}}
            <div>
                <div class="flex items-center gap-4 mb-8" data-aos="fade-right">
                    <div class="h-10 w-2 bg-brand-green rounded-full"></div>
                    <h3 class="text-2xl font-bold text-brand-dark">Semester Genap (Januari - Juni 2026)</h3>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {{-- Januari --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Januari 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">1</span>
                                <span>Tahun Baru 2026</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">5</span>
                                <span>Hari Pertama Masuk Semester Genap</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">16</span>
                                <span>Isra Mikraj Nabi Muhammad SAW</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Februari --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Februari 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">17</span>
                                <span>Tahun Baru Imlek</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">18-20</span>
                                <span>Tarhib Ramadhan & Libur Awal Puasa</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Maret --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Maret 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">9-13</span>
                                <span>PTS/STS Genap (Kelas 1-5) & Ujian Praktik (Kelas 6)</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">19</span>
                                <span>Hari Raya Nyepi</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">20-27</span>
                                <span>Libur Hari Raya Idul Fitri</span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">14</span>
                                <span>Pesantren Kilat / Sanlat</span>
                            </li>
                        </ul>
                    </div>

                    {{-- April --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">April 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">3</span>
                                <span>Wafat Isa Almasih</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">13-18</span>
                                <span>Ujian Sekolah (Asesmen Sumatif) Kelas 6</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Mei --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Mei 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">1</span>
                                <span>Hari Buruh Nasional</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">2</span>
                                <span>Hari Pendidikan Nasional</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">14</span>
                                <span>Kenaikan Isa Almasih</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">27</span>
                                <span>Hari Raya Idul Adha 1447 H</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">-</span>
                                <span>Wisuda / Pelepasan Siswa Kelas 6</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Juni --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-yellow hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Juni 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">1</span>
                                <span>Hari Lahir Pancasila</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">3-10</span>
                                <span>Asesmen Sumatif Akhir Tahun (Kenaikan Kelas)</span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">16</span>
                                <span>Tahun Baru Hijriyah 1448 H</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">20</span>
                                <span>Pembagian Rapor Kenaikan Kelas</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">22-30</span>
                                <span>Libur Semester Genap</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Tombol Download --}}
            <div class="text-center mt-16" data-aos="fade-up">
                <a href="{{ asset('pdf/kalender.smp.pdf') }}" 
                   download="Kalender-Akademik-SD-2025-2026" 
                   class="inline-flex items-center gap-2 bg-brand-dark text-white px-6 py-3 rounded-lg shadow hover:bg-brand-green transition">
                    <i data-lucide="download" class="w-5 h-5"></i>
                    <span>Download Kalender Akademik SD (PDF)</span>
                </a>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection