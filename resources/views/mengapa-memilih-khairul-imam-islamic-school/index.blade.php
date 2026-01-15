@extends('layouts.app')

{{-- Set judul halaman (opsional, tapi bagus untuk SEO) --}}
@php
    $title = 'Mengapa Memilih Kami - Khairul Imam';
@endphp

@section('content')

    {{-- HERO / HEADER --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4" data-aos="fade-up">
                Mengapa Memilih Khairul Imam?
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Mengapa Memilih Kami
            </p>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    {{-- Latar belakang abu-abu agar kartu putih lebih menonjol --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- 1. Teks Pengantar (Diambil dari teks Anda) --}}
            <div class="max-w-4xl mx-auto text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Kenapa Harus Memilih Yayasan Khairul Imam?
                </h2>
                <p class="text-lg text-gray-700 leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                    Yayasan Khairul Imam adalah sekolah Islam Terpadu di kota Medan yang Insyaallah akan mendidik dengan hati secara Islami demi menciptakan generasi islam yang berkarakter cerdas dan cerdas berkarakter.
                </p>
            </div>

            {{-- 2. Grid 6 Keunggulan (HANYA dari 6 poin Anda) --}}
            {{-- Responsif: 1 kolom di HP, 2 di tablet, 3 di desktop --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- KARTU 1: Akreditasi A & Jenjang Lengkap --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="shield-check" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Jenjang Lengkap & Akreditasi A</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Yayasan Khairul Imam merupakan yayasan yang menyediakan pendidikan untuk tingkat RA/TPA, MDTA, TK, SD, SMP dan SMA yang semua unitnya sudah memiliki Akreditasi A (Amat Baik).
                    </p>
                </div>

                {{-- KARTU 2: Pelajaran Agama Intensif --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="book-open-check" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Pelajaran Agama Intensif</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pelajaran agama yang lebih intensif dimana selain pelajaran PAI di Yayasan Khairul Imam juga mengajarkan tahsin, Tahfidz, Tajwid, Tahsin, Sholat Dhuha, Sholat Dzuhur dan Ashar, Hafalan doa, Tausiah dan kegiatan keagamaan lainnya.
                    </p>
                </div>

                {{-- KARTU 3: Ekstrakurikuler Beragam --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="sparkles" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Ekstrakurikuler Beragam</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pilihan kegiatan sangat banyak untuk mengakomodasi bakat anak dan dinilai dalam rapor (Misal: Tahfidz, Tahsin, Seni Tari, Taekwondo, Futsal, Paskibra, Basket) serta pilihan klub minat lainnya.
                    </p>
                    {{-- Catatan: Saya ringkas sedikit paragraf panjang Anda agar muat di kartu, tapi intinya tetap sama --}}
                </div>

                {{-- KARTU 4: Lulusan Terbukti --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="400">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="graduation-cap" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Lulusan Terbukti</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Lulusan dari SMA Yayasan Khairul Imam sudah terbukti lulus di Universitas dalam negeri dan luar negeri.
                    </p>
                </div>

                {{-- KARTU 5: Sekolah Berpenghargaan --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="500">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="trophy" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Sekolah Berpenghargaan</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Merupakan salah satu sekolah yang sudah mendapatkan penghargaan seperti Sekolah Ramah Anak, Sekolah Adiwiyata, Sekolah Penggerak dan Sekolah dengan Kantin Yang sehat di kota medan.
                    </p>
                </div>

                {{-- KARTU 6: Target Lulusan Qur'ani --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="600">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="book-marked" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-xl font-bold text-brand-dark mb-3">Lulusan Qur'ani</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Lulusan dari Yayasan Khairul Imam sudah mampu menghafal al-qur’an minimal 3 juz dan mampu menulis dan membaca al-qur’an dengan baik dan benar.
                    </p>
                </div>

            </div>
            
        </div>
    </section>

    {{-- FOOTER --}}
    @include('components.footer')

@endsection