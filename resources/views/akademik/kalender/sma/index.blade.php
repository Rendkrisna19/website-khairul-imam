@extends('layouts.app')

@php
    $title = 'Kalender Akademik SMA - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Kalender Akademik SMA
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
                    Jadwal lengkap kegiatan akademik dan non-akademik SMA Islam Terpadu Khairul Imam.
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
                                <span class="font-bold text-brand-green min-w-[60px]">10-11</span>
                                <span>MPLS dan Penempatan Siswa</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">14</span>
                                <span>Hari Pertama Sekolah</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Agustus --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Agustus 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">17</span>
                                <span>HUT Kemerdekaan RI</span>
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
                                <span>Penilaian Tengah Semester (PTS)</span>
                            </li>
                        </ul>
                    </div>

                    {{-- November --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">November 2025</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">17-24</span>
                                <span>Diperkirakan Jadwal TKA</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">25</span>
                                <span>Hari Guru Nasional</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Desember --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-yellow hover:shadow-xl transition md:col-span-2 lg:col-span-2" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Desember 2025</h4>
                        <div class="grid md:grid-cols-2 gap-4">
                            <ul class="space-y-3">
                                <li class="flex gap-3 text-gray-700">
                                    <span class="font-bold text-brand-green min-w-[60px]">2-9</span>
                                    <span>Penilaian Akhir Semester Ganjil</span>
                                </li>
                                <li class="flex gap-3 text-gray-700">
                                    <span class="font-bold text-brand-green min-w-[60px]">19</span>
                                    <span>Penyerahan Rapor Semester Ganjil</span>
                                </li>
                            </ul>
                            <ul class="space-y-3">
                                <li class="flex gap-3 text-gray-700">
                                    <span class="font-bold text-red-500 min-w-[60px]">25</span>
                                    <span>Hari Raya Natal</span>
                                </li>
                                <li class="flex gap-3 text-gray-700">
                                    <span class="font-bold text-red-500 min-w-[60px]">22-31</span>
                                    <span>Libur Semester Ganjil (s.d 3 Jan)</span>
                                </li>
                            </ul>
                        </div>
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
                                <span>Hari Pertama Masuk Sekolah</span>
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
                                <span>Libur Awal Puasa Ramadhan</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Maret --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="200">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Maret 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">11-18</span>
                                <span>Penilaian Tengah Semester (PTS)</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">19</span>
                                <span>Hari Raya Nyepi</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">20-27</span>
                                <span>Libur Idul Fitri</span>
                            </li>
                        </ul>
                    </div>

                    {{-- April --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-yellow hover:shadow-xl transition" data-aos="fade-up">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">April 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">3</span>
                                <span>Wafat Yesus Kristus</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">8-15</span>
                                <span>Asesmen Sekolah</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Mei --}}
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-brand-green hover:shadow-xl transition" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="text-xl font-bold text-brand-dark mb-4 border-b pb-2">Mei 2026</h4>
                        <ul class="space-y-3">
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">1</span>
                                <span>Hari Buruh</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">14</span>
                                <span>Kenaikan Yesus Kristus</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">27</span>
                                <span>Hari Raya Idul Adha</span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">31</span>
                                <span>Hari Raya Waisak</span>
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
                                <span>Penilaian Akhir Semester Genap</span>
                            </li>
                             <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-red-500 min-w-[60px]">16</span>
                                <span>Tahun Baru Hijriyah</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">19</span>
                                <span>Pembagian Rapor</span>
                            </li>
                            <li class="flex gap-3 text-gray-700">
                                <span class="font-bold text-brand-green min-w-[60px]">22-30</span>
                                <span>Libur Semester Genap (s.d 11 Juli)</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Tombol Download (Opsional) --}}
          <div class="text-center mt-16" data-aos="fade-up">
    {{-- Link mengarah ke public/pdf/kalender.sma.pdf --}}
    <a href="{{ asset('pdf/kalender.sma.pdf') }}" 
       download="Kalender-Akademik-SMA-2025-2026" 
       class="inline-flex items-center gap-2 bg-brand-dark text-white px-6 py-3 rounded-lg shadow hover:bg-brand-green transition">
        <i data-lucide="download" class="w-5 h-5"></i>
        <span>Download Kalender Akademik (PDF)</span>
    </a>
</div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection