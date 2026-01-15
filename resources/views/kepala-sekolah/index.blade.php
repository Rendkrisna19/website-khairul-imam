@extends('layouts.app')

{{-- Set judul halaman (opsional, tapi bagus untuk SEO) --}}
@php
    $title = 'Sambutan Pimpinan - Khairul Imam';
@endphp

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Sambutan Pimpinan Yayasan
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Sambutan Pimpinan
            </p>
        </div>
    </section>

    {{-- Konten Sambutan (Grid 2 Kolom) --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Pesan Hangat dari Pimpinan Kami
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Dedikasi dan arahan dari Ketua dan Pembina Yayasan Khairul Imam.
                </p>
            </div>

            {{-- Wrapper Grid --}}
            {{-- Responsif: 1 kolom di mobile (default), 2 kolom di layar besar (lg:) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">

                {{-- KOLOM 1: KETUA YAYASAN --}}
                <div class="flex flex-col" data-aos="fade-up" data-aos-delay="200">
                    {{-- Ganti Foto: Ganti ke foto Ketua Yayasan --}}
                    <img src="{{ asset('images/ketua-yayasan.jpg') }}" alt="Ketua Yayasan"
                         class="rounded-xl shadow-2xl w-full h-96 object-cover object-top mb-6 border-4 border-brand-yellow/50">

                    {{-- Detail Nama & Jabatan --}}
                    <h3 class="text-2xl font-bold text-brand-dark">H. KHAIRUL IMAM, S.IKOM, M.IKOM</h3>
                    <p class="text-brand-green font-semibold text-lg mb-4">Ketua Yayasan</p>

                    <hr class="border-gray-200 my-4">

                    {{-- Isi Sambutan --}}
                    <h4 class="text-xl font-bold text-brand-green mt-2 mb-3">
                        Assalamu’alaikum Warahmatullahi Wabarakatuh
                    </h4>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            Puji syukur kita panjatkan ke hadirat Allah SWT atas limpahan rahmat dan karunia-Nya sehingga
                            website Khairul Imam Islamic School ini dapat hadir sebagai media informasi dan komunikasi bagi
                            masyarakat luas.
                        </p>
                        <p>
                            Kami berharap kehadiran website ini dapat menjadi sarana transparansi dan keterbukaan informasi
                            sekolah, baik dalam bidang akademik maupun kegiatan siswa yang menunjang pengembangan karakter
                            dan prestasi.
                        </p>
                        <p>
                            Semoga Allah SWT senantiasa memberikan keberkahan dan kemudahan bagi kita semua dalam
                            melaksanakan amanah pendidikan ini. Aamiin.
                        </p>
                    </div>
                </div>

                {{-- KOLOM 2: PEMBINA YAYASAN --}}
                <div class="flex flex-col" data-aos="fade-up" data-aos-delay="300">
                    {{-- Ganti Foto: Ganti ke foto Pembina Yayasan --}}
                    <img src="{{ asset('images/pembina-yayasan.jpg') }}" alt="Pembina Yayasan"
                         class="rounded-xl shadow-2xl w-full h-96 object-cover object-top mb-6 border-4 border-brand-yellow/50">

                    {{-- Detail Nama & Jabatan --}}
                    <h3 class="text-2xl font-bold text-brand-dark">Drs. H. HASRUL AZWAR, MM</h3>
                    <p class="text-brand-green font-semibold text-lg mb-4">Pembina Yayasan</p>

                    <hr class="border-gray-200 my-4">

                    {{-- Isi Sambutan --}}
                    <h4 class="text-xl font-bold text-brand-green mt-2 mb-3">
                        Bismillahirrahmanirrahim
                    </h4>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            [GANTI TEKS INI] Dengan rasa syukur, kami menyambut Anda di rumah digital Yayasan Khairul Imam. Pendidikan adalah investasi peradaban. Kami berkomitmen penuh untuk tidak hanya mencetak generasi yang unggul secara akademis, tetapi juga kokoh dalam iman dan mulia dalam akhlak.
                        </p>
                        <p>
                            [GANTI TEKS INI] Website ini adalah wujud ikhtiar kami untuk beradaptasi dengan zaman, memberikan pelayanan informasi yang cepat dan akurat. Manfaatkanlah sebagai jendela untuk melihat dedikasi kami.
                        </p>
                        <p>
                            [GANTI TEKS INI] Mari bersama-sama kita dukung putra-putri kita menjadi insan kamil yang bermanfaat bagi umat dan bangsa. Jazakumullah Khairan Katsiran.
                        </p>
                    </div>
                </div>

            </div> {{-- Akhir dari grid --}}
        </div>
    </section>

    @include('components.footer')
@endsection