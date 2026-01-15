@extends('layouts.app')

@php
    $title = 'Sambutan Kepala Sekolah - TK Khairul Imam';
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
                Beranda > Profil > TK > Sambutan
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
                    Assalamu’alaikum Warahmatullahi Wabarakatuh.
                </h2>
                <p class="text-lg text-gray-600">
                    Pesan hangat dari Kepala Sekolah TK IT Khairul Imam.
                </p>
            </div>

            {{-- 
              Isi Teks Sambutan 
              Diisi dengan konten final yang Anda berikan.
            --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-5 text-justify text-justify" data-aos="fade-up" data-aos-delay="100">
                <p>
                    Puji syukur ke hadirat Allah SWT atas rahmat dan karunia-Nya. Shalawat serta salam semoga senantiasa tercurah kepada Nabi Muhammad SAW, suri teladan bagi seluruh umat manusia.
                </p>
                <p>
                    Selamat datang di website resmi TK IT Khairul Imam.
                </p>
                <p>
                    Melalui media ini kami ingin berbagi informasi tentang kegiatan belajar, perkembangan anak, serta berbagai aktivitas yang mencerminkan nilai-nilai Islam di lingkungan sekolah kami.
                </p>
                <p>
                    TK IT Khairul Imam berkomitmen mencetak generasi yang cerdas, berakhlak mulia, mandiri, dan cinta Al-Qur’an.
                </p>
                <p>
                    Kami percaya bahwa pendidikan anak usia dini adalah pondasi penting bagi terbentuknya karakter dan kepribadian anak di masa depan.
                </p>
                <p>
                    Semoga website ini menjadi sarana komunikasi yang baik antara sekolah, orang tua, dan masyarakat.
                </p>
                <p>
                    Terima kasih atas dukungan dan kepercayaan yang diberikan kepada kami.
                </p>
                <p>
                    Wassalamu’alaikum Warahmatullahi Wabarakatuh.
                </p>
            </div>
            
            {{-- Penutup/Nama Kepala Sekolah (Placeholder) --}}
            <div class="mt-12 pt-8 border-t border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <p class="font-semibold text-brand-green text-lg">Hormat Kami,</p>
                <p class="text-gray-600">Kepala Sekolah TK IT Khairul Imam</p>
                {{-- Teks Anda tidak menyertakan nama, jadi saya tambahkan placeholder --}}
                <p class="text-brand-dark font-bold text-xl mt-1">Heny Hanifah, S.Pd.I</p>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection