@extends('layouts.app')

{{-- Set judul halaman (opsional, tapi bagus untuk SEO) --}}
@php
    $title = 'Sejarah Yayasan - Khairul Imam';
@endphp

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4" data-aos="fade-up">
                Sejarah Yayasan
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Sejarah
            </p>
        </div>
    </section>

    {{-- Konten Sejarah (TANPA GAMBAR, TANPA VISI MISI) --}}
    <section class="py-20 bg-white">
        {{-- Wrapper utama dengan padding --}}
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Sejarah Berdirinya Yayasan Khairul Imam
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Mengenal lebih dekat perjalanan dan dedikasi kami dalam membangun generasi.
                </p>
            </div>

            {{-- Layout Teks Sejarah (Satu Kolom, Terpusat, Mudah Dibaca) --}}
            <div class="max-w-4xl mx-auto">
                
                {{-- Blok Teks dengan Animasi --}}
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-2xl font-semibold text-brand-dark mb-5">
                        Perjalanan dan Dedikasi
                    </h3>
                    
                    {{-- Paragraf Sejarah (dari teks Anda) --}}
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-5">
                        <p>
                            Yayasan Khairul Imam didirikan oleh <strong>Drs. H. Hasrul Azwar, MM</strong> dan <strong>Hj. Nani Muliani</strong> pada tanggal <strong>12 Juni 2006</strong> yang sangat peduli terhadap dunia pendidikan khususnya bagi generasi muda Islam. Dalam perencanaan proses pendidikan Yayasan Pendidikan Islam Khairul Imam menyelenggarakan sekolah Islam terpadu tingakt RA/TPA-MDTA – TK – SD – SMP – SMA yang menggunakan sistem pembelajaran terpadu antara ilmu pengetahuan umum dan teknologi (IPTEK) serta memadukan dengan pendidikan Agama Islam (IMTAQ) serta komprehensif dan terstruktur.
                        </p>
                        <p>
                            Drs. H. Hasrul Azwar, MM selaku pembina Yayasan Pendidikan Khairul Imam berharap dapat turut berkontribusi kepada masyarakat dalam dunia pendidikan yang berazaskan agama. Yayasan Khairul Imam bermula dari mendirikan sekolah Raudhatul Atfhal (RA) untuk kaum dhuafa (masyarakat kurang mampu) tanpa di pungut biaya apapun, siswa tidak dibebankan apapun kecuali ikhlas belajar.
                        </p>
                        <p>
                            Setelah berjalan 5 tahun, melihat antusias warga yang peduli dengan pendidikan, Yayasan Khairul Imam mendirikan sekolah tingkat TK, SD, SMP dan SMA yang semuanya berbasis islam sehingga diberi nama TK Islam Terpadu Khairul Imam, SD Islam Terpadu Khairul Imam, SMP Islam Terpadu Khairul Imam, dan SMA Islam Terpadu Khairul Imam.
                        </p>
                        <p>
                            Sekolah-sekolah ini didirikan dengan tujuan <strong>"No Oriented Bisnis"</strong>, Yayasan Khairul Imam mendirikan sekolah ini untuk jalan kebaikan dan hanya mengharapkan keridhoan ilahi sebagai usaha untuk menciptakan generasi-generasi islami yang berkarakter cerdas dan cerdas berkarakter.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Bagian Visi & Misi dan HR (Dihapus sesuai permintaan) --}}

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')
@endsection