@extends('layouts.app')

@php
    $title = 'Visi, Misi & Tujuan - RA Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi, Misi & Tujuan (RA/TPA/MDTA)
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > RA > Visi Misi
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: Visi, Misi, Tujuan dalam 3 Kartu --}}
    <section class="py-20 bg-gray-50"> {{-- Latar abu-abu agar kartu putih menonjol --}}
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Amanah & Tujuan Unit RA/TPA/MDTA
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Landasan kami dalam mendidik generasi Qur'ani di tingkat Raudhatul Athfal.
                </p>
            </div>

            {{-- Grid 3 Kolom --}}
            {{-- Responsif: 1 kolom di HP, 3 di desktop --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- KARTU 1: Visi --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="eye" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Visi</h3>
                    {{-- Data ini diambil dari teks sambutan RA Anda --}}
                    <p class="text-gray-700 leading-relaxed italic">
                        “Menjadi lembaga pendidikan yang unggul berkarakter dan mendidik generasi yang cinta Al-Quran.”
                    </p>
                </div>

                {{-- KARTU 2: Misi --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="target" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Misi</h3>
                    {{-- Data ini diambil dari teks sambutan RA Anda --}}
                    <p class="text-gray-700 leading-relaxed">
                        “Memberikan pendidikan yang berkualitas dan berkarakter bagi anak-anak.”
                    </p>
                </div>

                {{-- KARTU 3: Tujuan --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="check-circle" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Tujuan</h3>
                    {{-- Data ini diambil dari teks sambutan RA Anda --}}
                    <p class="text-gray-700 leading-relaxed">
                        Mengembangkan potensi anak secara optimal (akademis, sosial, spiritual), menciptakan generasi yang takut kepada Allah dan cinta Al-Quran, serta lingkungan belajar yang kondusif dan menyenangkan.
                    </p>
                </div>

            </div>
            
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection