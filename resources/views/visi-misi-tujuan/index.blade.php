@extends('layouts.app')

{{-- Set judul halaman --}}
@php
    $title = 'Visi, Misi & Tujuan - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi, Misi Yayasan Khairul Imam
            </h1>
            {{-- Menggunakan text-brand-yellow dari config Anda --}}
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Visi Misi Yayasan Khairul Imam
            </p>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    {{-- Menggunakan bg-gray-50 agar Visi/Misi/Moto terlihat lebih menonjol --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10 space-y-16">

            {{-- 1. Visi (Full-width, centered) --}}
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
                <div class="flex justify-center items-center gap-3 mb-5">
                    <i data-lucide="eye" class="w-10 h-10 text-brand-green"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark">Visi</h2>
                </div>
                {{-- Menggunakan blockquote untuk Visi agar lebih menonjol --}}
                <blockquote class="text-2xl md:text-3xl font-medium text-gray-700 italic leading-relaxed">
                    ”Terwujudnya Generasi Islami Berkarakter Cerdas dan Cerdas Berkarakter”
                </blockquote>
            </div>

            <hr class="border-gray-200" data-aos="fade-up">

            {{-- 2. Misi & Tujuan (Grid 2-kolom) --}}
            {{-- Responsif: 1 kolom di HP, 2 kolom di layar besar (lg:) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">

                {{-- Kolom Misi --}}
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-3 mb-5">
                        <i data-lucide="target" class="w-8 h-8 text-brand-green"></i>
                        <h2 class="text-3xl font-bold text-brand-dark">Misi</h2>
                    </div>
                    {{-- Menggunakan list-outside agar list lebih rapi --}}
                    <ul class="list-decimal list-outside pl-5 space-y-3 text-gray-700 leading-relaxed">
                        <li>Menyelenggarakan Pendidikan Terpadu Dalam Bidang IMTAQ Dan IPTEK Sebagai Sekolah Magnet (Magnet School) Bagi Pendidikan Lainnya.</li>
                        <li>Memberdayakan Tenaga Pendidik Dan Kependidikan Yang Profesional.</li>
                        <li>Melaksanakan Jaminan Pelayanan Prima Kepada Peserta Didik Untuk Mendukung Proses Pembelajaran.</li>
                        <li>Membangun Citra Sekolah Sebagai Mitra Terpercaya Masyarakat Dan Pemerintah.</li>
                    </ul>
                </div>

                {{-- Kolom Tujuan --}}
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center gap-3 mb-5">
                        <i data-lucide="check-circle" class="w-8 h-8 text-brand-green"></i>
                        <h2 class="text-3xl font-bold text-brand-dark">Tujuan</h2>
                    </div>
                    <ul class="list-decimal list-outside pl-5 space-y-3 text-gray-700 leading-relaxed">
                        <li>Membina siswa yang memiliki keunggulan IMTAQ dan IPTEK serta berjiwa seni yang islami.</li>
                        <li>Menghasilkan siswa yang unggul cerdas yang berjiwa islami.</li>
                        <li>Meningkatkan kepedulian kepada seluruh warga sekolah dan keluarga dalam hal mendidik.</li>
                        <li>Menjalin hubungan timbal balik secara professional dengan masyarakat sehingga menghasilkan kerja sama dan memberi informasi dalam pembinaan secara terpadu dan berkesinambungan.</li>
                    </ul>
                </div>
            </div>

            <hr class="border-gray-200" data-aos="fade-up">

            {{-- 3. Moto (Full-width, centered) --}}
            <div class="max-w-4xl mx-auto text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="flex justify-center items-center gap-3 mb-5">
                    {{-- Ikon menggunakan warna brand-yellow agar bervariasi --}}
                    <i data-lucide="heart-handshake" class="w-10 h-10 text-brand-yellow"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark">Moto</h2>
                </div>
                <blockquote class="text-2xl md:text-3xl font-medium text-gray-700 italic leading-relaxed">
                    “Berjiwa Islami, Berkarakter, Berbudaya dan Bermental Tangguh”
                </blockquote>
            </div>

        </div>
    </section>

    {{-- 
        Saya menghapus <button id="scrollTopBtn">, <a> href="https://wa.me...", dan <script>...</script> 
        dari kode Anda, karena fungsionalitas itu sudah ada di 'layouts.app' 
        (melalui @include('components.fab') dan skrip di body). 
        Menambahkannya lagi di sini akan menyebabkan duplikasi.
    --}}

    {{-- Footer --}}
    @include('components.footer')
@endsection