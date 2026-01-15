@extends('layouts.app')

@php
    $title = 'Sambutan Kepala Sekolah - SMA Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Sambutan Kepala Sekolah
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > SMA > Sambutan
            </p>
        </div>
    </section>

    {{-- Konten Sambutan (Layout Teks, TANPA GAMBAR) --}}
    <section class="py-20 bg-white">
        {{-- Wrapper agar teks terpusat dan mudah dibaca --}}
        <div class="max-w-4xl mx-auto px-6 md:px-10">

            {{-- Judul Sambutan --}}
            <div class="mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-brand-green mb-4">
                    Assalamu’alaikum Warahmatullahi Wabarakatuh,
                </h2>
                <p class="text-lg text-gray-600">
                    Pesan hangat dari Kepala Sekolah SMA Swasta Islam Terpadu Khairul Imam.
                </p>
            </div>

            {{-- 
              Isi Teks Sambutan 
              Diisi dengan konten final yang Anda berikan.
            --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-5 text-justify " data-aos="fade-up" data-aos-delay="100">
                <p>
                    Selamat datang di website resmi Sekolah Islam Terpadu Khairul Imam.
                </p>
                <p>
                    Sebagai Kepala Sekolah SMA Swasta Islam Terpadu Khairul Imam <strong>Winda Sari Gultom, M.Pd</strong>, saya sangat bersyukur dan bangga dapat menjadi bagian dari lembaga pendidikan berbasis Islam Terpadu yang mengedepankan akhlak mulia, ilmu pengetahuan, dan pengembangan karakter generasi muda.
                </p>
                <p>
                    Di Sekolah SMA Swasta Islam Terpadu Khairul Imam, kami berkomitmen untuk menciptakan lingkungan belajar yang harmonis antara ilmu dunia dan nilai-nilai Islam. Kami yakin bahwa pendidikan tidak hanya soal transfer ilmu, tetapi juga pembentukan kepribadian yang kuat, beriman, dan bertakwa kepada Allah Subhanahu wa Ta’ala.
                </p>
                <p>
                    Kami menghadirkan kurikulum terpadu yang menyeimbangkan pendidikan agama dan sains, sehingga lulusan kami tidak hanya cerdas secara intelektual tetapi juga berakhlak mulia dan siap menghadapi tantangan global dengan landasan spiritual yang kokoh.
                </p>
                <p>
                    Kami mengajak seluruh civitas akademika, siswa, orang tua, dan masyarakat untuk bersama-sama membangun generasi yang berakhlak, berilmu, dan berkontribusi positif untuk bangsa dan umat.
                </p>
                <p>
                    Semoga Allah Subhanahu wa Ta’ala senantiasa memberikan keberkahan dalam setiap langkah kita. Terima kasih atas kepercayaan kepada Sekolah SMA Swasta Islam Terpadu Khairul Imam.
                </p>
                <p>
                    Wassalamu’alaikum Warahmatullahi Wabarakatuh.
                </p>
            </div>
            
            {{-- Penutup/Nama Kepala Sekolah --}}
            <div class="mt-12 pt-8 border-t border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <p class="font-semibold text-brand-green text-lg">Hormat Kami,</p>
                <p class="text-gray-600">Kepala Sekolah SMA Swasta Islam Terpadu Khairul Imam</p>
                <p class="text-brand-dark font-bold text-xl mt-1">Winda Sari Gultom, M.Pd</p>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection