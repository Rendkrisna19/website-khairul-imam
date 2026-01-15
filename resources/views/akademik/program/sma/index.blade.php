@extends('layouts.app')

@php
    $title = 'Program Unggulan SMA IT - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24 md:py-32" style="background-image: url('{{ asset('images/hero/hero-sma.jpg') }}');">
        {{-- Overlay Hijau Gelap --}}
        <div class="absolute inset-0 bg-green-900/90"></div>
        <div class="relative max-w-6xl mx-auto px-6 text-center text-white">
            <span class="inline-block py-1 px-3 rounded-full bg-yellow-500 text-green-900 font-bold text-xs mb-4 tracking-widest uppercase" data-aos="fade-down">
                SMA Islam Terpadu
            </span>
            <h1 class="text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up">
                Program Unggulan & Karakter
            </h1>
            <p class="text-gray-200 max-w-3xl mx-auto text-lg leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                Mempersiapkan generasi pemimpin masa depan yang Hafizh Qur'an, berwawasan global, dan siap menembus Perguruan Tinggi Negeri & Kedinasan.
            </p>
        </div>
    </section>

    {{-- INTRO SECTION --}}
    <section class="py-16 bg-white text-center">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-green-900 mb-4">Mengapa Memilih Program SMA IT?</h2>
            <div class="h-1 w-24 bg-yellow-400 mx-auto rounded-full mb-8"></div>
            <p class="text-gray-600 leading-relaxed">
                Program kami dirancang untuk menyeimbangkan kecerdasan intelektual (akademik) dengan kecerdasan spiritual (Al-Qur'an) serta pengembangan soft-skill (Kepemimpinan & Bahasa).
            </p>
        </div>
    </section>

    {{-- PROGRAM GRID --}}
    <section class="py-20 bg-green-50/50">
        <div class="max-w-7xl mx-auto px-6">
            
            {{-- Grid Layout --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- 1. TAHFIDZ AL-QUR'AN --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">1. Tahfidz Al-Qur’an</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="book-open" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Target: 2 Juz Per Tahun & Akhlakul Karimah</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Setoran hafalan setiap jam pelajaran Tahfidz.</li>
                            <li><strong>Kartu Kontrol</strong> wajib ditandatangani Orang Tua.</li>
                            <li>Muroja’ah rutin sebelum Sholat Dhuha, Zuhur, & Ashar.</li>
                            <li>Syarat mengikuti Ujian Umum (UTS/UAS).</li>
                        </ul>
                    </div>
                </div>

                {{-- 2. KEPEMIMPINAN (LEADERSHIP) --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">2. Kepemimpinan</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="flag" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Organisasi & Tanggung Jawab</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Aktif dalam kepengurusan <strong>OSIS</strong> (Ketua s/d Sekbid).</li>
                            <li>Kepanitiaan siswa (Hari Guru, MPLS, dll).</li>
                            <li>Melatih manajemen organisasi dan regenerasi periode.</li>
                        </ul>
                    </div>
                </div>

                {{-- 3. PUBLIC SPEAKING --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">3. Public Speaking</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="mic-2" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Bilingual (Indonesia & Inggris)</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li><strong>Rabu Pagi:</strong> Bahasa Inggris (07.15 - 07.50).</li>
                            <li><strong>Kamis Pagi:</strong> Bahasa Indonesia (07.15 - 07.50).</li>
                            <li>Tampil di depan seluruh siswa (X, XI, XII).</li>
                            <li>Dibimbing guru dengan instrumen penilaian.</li>
                        </ul>
                    </div>
                </div>

                {{-- 4. MUFRADAT & VOCABULARY --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">4. Mufradat & Vocab</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="languages" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Penguasaan Kosa Kata Asing</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li><strong>Selasa Pagi:</strong> 07.15 - 07.50 WIB.</li>
                            <li>Mengolah daya ingat Bahasa Arab & Inggris.</li>
                            <li>Fondasi dasar untuk Public Speaking.</li>
                        </ul>
                    </div>
                </div>

                {{-- 5. BIMBINGAN BELAJAR (BIMBEL) --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-yellow-400 group relative" data-aos="fade-up" data-aos-delay="100">
                    {{-- Badge Spesial untuk Kelas 12 --}}
                    <div class="absolute top-0 right-0 bg-yellow-400 text-green-900 text-xs font-bold px-3 py-1 rounded-bl-lg">
                        Fokus Kelas XII
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">5. Bimbel PTN & Kedinasan</h3>
                            <div class="p-2 bg-yellow-100 rounded-lg text-yellow-600">
                                <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-green-700 mb-4">Persiapan SNBT & Kuliah Luar Negeri</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li><strong>Jumat:</strong> 14.00 – 17.45 WIB.</li>
                            <li>Dibimbing 3 Tentor Profesional (Mitra Resmi).</li>
                            <li>Try Out persiapan TKA & SNBT berkala.</li>
                            <li>Target tembus PTN Dalam & Luar Negeri.</li>
                        </ul>
                    </div>
                </div>

                {{-- 6. EKSTRAKURIKULER --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">6. Minat & Bakat</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="palette" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Jumat, 14.00 – 17.00 WIB</p>
                        <p class="text-sm text-gray-600 mb-4">Pemilihan ekskul wajib diketahui orang tua.</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2 py-1 bg-green-50 border border-green-100 rounded text-xs font-bold text-green-800">Tahfidz</span>
                            <span class="px-2 py-1 bg-green-50 border border-green-100 rounded text-xs font-bold text-green-800">Tahsin</span>
                            <span class="px-2 py-1 bg-green-50 border border-green-100 rounded text-xs font-bold text-green-800">Seni Tari</span>
                            <span class="px-2 py-1 bg-green-50 border border-green-100 rounded text-xs font-bold text-green-800">Melukis</span>
                            <span class="px-2 py-1 bg-green-50 border border-green-100 rounded text-xs font-bold text-green-800">Futsal</span>
                        </div>
                    </div>
                </div>

                {{-- 7. FIELD TRIP EDUCATION --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">7. Field Trip Education</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="bus" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Pembelajaran Alam & Karakter</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Dilaksanakan <strong>2 kali</strong> setahun.</li>
                            <li>Menumbuhkan rasa saling menghargai.</li>
                            <li>Belajar langsung dari alam dan lingkungan.</li>
                        </ul>
                    </div>
                </div>

                {{-- 8. KEPUTRIAN (FIQIH WANITA) --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 border-t-4 border-green-600 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-xl text-green-900">8. Keputrian</h3>
                            <div class="p-2 bg-green-100 rounded-lg text-green-700">
                                <i data-lucide="flower" class="w-6 h-6"></i>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-yellow-600 mb-4">Wadah Khusus Siswi</p>
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li><strong>Jumat:</strong> 12.00 – 13.30 WIB.</li>
                            <li>Materi Fiqih Wanita & Sesi Curhat Islami.</li>
                            <li>Didampingi khusus oleh Guru Wanita.</li>
                            <li>Membangun karakter muslimah yang kuat.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA / FOOTER CALL --}}
    <section class="py-16 bg-green-900 text-white text-center">
        <div class="max-w-4xl mx-auto px-6" data-aos="zoom-in">
            <h2 class="text-3xl font-bold mb-4">Siap Menjadi Pemimpin Masa Depan?</h2>
            <p class="text-gray-300 mb-8 text-lg">
                Bergabunglah bersama SMA IT Khairul Imam. Raih prestasi akademik dan kemuliaan akhlak dalam satu atap pendidikan.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="/ppdb" class="inline-flex items-center justify-center gap-2 bg-yellow-400 text-green-900 px-8 py-3 rounded-full font-bold hover:bg-yellow-500 transition shadow-lg">
                    Daftar PPDB SMA
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </section>

    @include('components.footer')

@endsection