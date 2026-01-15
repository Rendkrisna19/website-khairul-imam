@extends('layouts.app')

@php
    $title = 'Visi, Misi & Tujuan - TK Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi, Misi & Tujuan (TK)
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > TK > Visi Misi
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: Visi, Misi, Tujuan dalam 3 Kartu --}}
    <section class="py-20 bg-gray-50"> {{-- Latar abu-abu agar kartu putih menonjol --}}
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Amanah & Tujuan Unit TK
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Landasan kami dalam mendidik generasi berkualitas di tingkat Taman Kanak-Kanak.
                </p>
            </div>

            {{-- Grid 3 Kolom --}}
            {{-- Responsif: 1 kolom di HP, 3 di desktop --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KARTU 1: Visi --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="eye" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Visi</h3>
                    {{-- Teks dari PDF (Sudah Dibersihkan) --}}
                    <p class="text-gray-700 leading-relaxed italic">
                        "Melahirkan Generasi Islam Yang Berkualitas dalam bidang IMTAQ (Iman dan Taqwa) dan IPTEK (Ilmu Pengetahuan dan Teknologi)"
                    </p>
                </div>

                {{-- KARTU 2: Misi --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="target" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Misi</h3>
                    {{-- Teks dari PDF (Sudah Dibersihkan) --}}
                    <ul class="list-disc list-outside pl-5 space-y-3 text-gray-700 leading-relaxed">
                        <li>Menanamkan dasar-dasar potensi intelektual anak agar mampu mengamalkan ajaran agama Islam.</li>
                        <li>Menerapkan Jaminan Pelayanan terbaik untuk Mendukung proses pembelajaran.</li>
                        <li>Menjalin kerja sama yang Harmonis antara warga sekolah dan Lingkungan.</li>
                    </ul>
                </div>

                {{-- KARTU 3: Tujuan --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 flex flex-col h-full" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="check-circle" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Tujuan Satuan Pendidikan</h3>
                    {{-- Teks dari PDF (Sudah Dibersihkan) --}}
                    <ul class="list-disc list-outside pl-5 space-y-3 text-gray-700 leading-relaxed">
                        <li>Tercapainya kemampuan peserta didik di akhir fase fondasi, dengan menunjukkan kegemarannya mempraktikan dasar-dasar nilai agama dan budi pekerti, kebanggaan terhadap jati dirinya, memiliki kemampuan dasar-dasar literasi, sains, teknologi, rekayasa, seni, dan matematika untuk membangun kesenangan belajar dan kesiapan mengikuti pendidikan dasar.</li>
                        <li>Terbentuknya profil pelajar Pancasila yaitu bernalar kritis (memperoleh dan memproses informasi, dan gagasan, menganalisis dan mengevaluasi penalaran dan prosedurnya, refleksi pemikiran dan proses berpikir).</li>
                        <li>Terwujudnya penguatan profil pelajar Pancasila yang ingin dicapai yaitu beriman, bertaqwa kepada Tuhan Yang Maha Esa, dan berakhlak mulia (akhlak beragama, akhlak pribadi, akhlak kepada manusia, akhlak kepada alam, dan akhlak bernegara).</li>
                        <li>Menciptakan generasi yang cerdas berkarakter dan berkarakter cerdas.</li>
                    </ul>
                </div>

            </div>
            
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection