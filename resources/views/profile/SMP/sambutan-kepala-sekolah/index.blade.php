@extends('layouts.app')

@php
    $title = 'Sambutan Kepala Sekolah - SMP Khairul Imam';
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
                Beranda > Profil > SMP > Sambutan
            </p>
        </div>
    </section>

    {{-- 1. Bagian Sambutan (Teks Pembuka) --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 md:px-10">

            {{-- Judul Sambutan --}}
            <div class="mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-brand-green mb-4">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh
                </h2>
                <p class="text-lg text-gray-600">
                    Pesan hangat dari Kepala Sekolah SMP Islam Terpadu Khairul Imam.
                </p>
            </div>

            {{-- Isi Teks Sambutan (Pembuka) --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-5 text-justify" data-aos="fade-up" data-aos-delay="100">
                <p>
                    Alhamdulillah, segala puji hanya milik Allah Subhanahu Wa Ta'ala, Tuhan semesta alam, yang telah menganugerahkan nikmat tak terhingga kepada kita, terutama nikmat iman dan kesempatan untuk bersinergi dalam mendidik generasi penerus.
                </p>
                <p>
                    Shalawat dan salam semoga senantiasa tercurah kepada Uswatun Hasanah kita, Nabi Besar Muhammad Shallallahu 'Alaihi Wasallam, keluarga, sahabat, dan umatnya yang istiqamah hingga akhir zaman.
                </p>
                <p class="font-semibold">Ayah dan Bunda Wali Murid yang dirahmati Allah,</p>
                <p>
                    Selamat datang di Rumah Kedua putra-putri kita yaitu SMP Islam Terpadu Khairul Imam. Kami menyadari sepenuhnya bahwa memilih jenjang pendidikan terbaik adalah sebuah keputusan besar, sebuah amanah suci yang ayah/bunda letakkan di pundak kami.
                </p>
                <p>
                    SMP Islam Terpadu Khairul Imam tidak hanya fokus pada kecerdasan akademik namum kami juga berfokus pada kecerdasan non akademik, dimana kami bertekad mewujudkan Visi Pembentukan Generasi Khairul Imam (Pemimpin Terbaik) yang:
                </p>
            </div>
        </div>
    </section>
    
    {{-- 2. Tiga Poin Visi Pembentukan Generasi (Kartu) --}}
    <section class="pb-20 bg-white"> {{-- Melanjutkan section di atas --}}
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                {{-- Kartu 1: Berakhlakul Karimah --}}
                <div class="bg-gray-50 border border-gray-200 p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="heart-handshake" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Berakhlakul Karimah</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Memiliki karakter Islami yang kuat, menjadikan Al-Qur'an dan As-Sunnah sebagai pedoman hidup.
                    </p>
                </div>

                {{-- Kartu 2: Hafizh/Hafizhah Cilik --}}
                <div class="bg-gray-50 border border-gray-200 p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="book-marked" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Hafizh/Hafizhah Cilik</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Mengembangkan kecintaan pada Al-Qur'an dengan target hafalan yang terukur, dibimbing oleh Ustadz dan Ustadzah yang berkompeten.
                    </p>
                </div>

                {{-- Kartu 3: Unggul dalam Ilmu Pengetahuan --}}
                <div class="bg-gray-50 border border-gray-200 p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-5">
                        <i data-lucide="atom" class="w-7 h-7 text-brand-green"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-brand-dark mb-3">Unggul dalam Ilmu Pengetahuan</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Mampu bersaing dalam prestasi akademik dan penguasaan teknologi, menjadikan ilmu sebagai jalan menuju kebahagiaan dunia dan akhirat.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- 3. Bagian Penutup (CTA & Tanda Tangan) --}}
    <section class="pb-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 md:px-10">
            {{-- Teks Penutup --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-5" data-aos="fade-up">
                <p>
                    Kami hadir dengan kurikulum terpadu yang menggabungkan pendidikan formal dengan penanaman nilai-nilai Islam secara intensif. Dengan lingkungan yang kondusif dan program unggulan seperti Tahfizhul Qur'an, Pembinaan Kepemimpinan Islami, dan Pengembangan Keterampilan Abad 21, kami menjamin putra-putri ayah/bunda akan berkembang secara utuh (kaffah).
                </p>

                {{-- Blok "Mengapa Khairul Imam?" --}}
                <div class="bg-brand-green/10 border-l-4 border-brand-green p-6 rounded-r-lg">
                    <h3 class="text-2xl font-bold text-brand-dark not-prose mb-2">Mengapa Khairul Imam adalah Pilihan Terbaik?</h3>
                    <p class="text-gray-700">
                        Kami meyakini bahwa keberhasilan pendidikan adalah kolaborasi harmonis antara Sekolah dan Orang Tua. Kami mengajak ayah/bunda untuk tidak hanya menitipkan, namun aktif menjadi mitra kami dalam pengawasan dan pembinaan anak di rumah.
                    </p>
                </div>

                <p>
                    Mari bersama-sama kita lindungi diri dan keluarga kita dari api neraka (sebagaimana firman Allah dalam QS. At-Tahrim: 6) dengan membekali mereka ilmu dan iman terbaik. Kami siap menjalankan amanah mulia ini dengan penuh keikhlasan dan profesionalitas. Jadikan SMP Islam Terpadu Khairul Imam sebagai jembatan bagi anak – anak menuju masa depan yang cerah, menggapai kesuksesan dunia dan meraih Jannah di akhirat.
                </p>
                <p>
                    Semoga Allah Subhanahu Wa Ta'ala senantiasa membimbing langkah kita semua.
                </p>
                <p>
                    Wassalamu'alaikum Warahmatullahi Wabarakatuh.
                </p>
            </div>

            {{-- Penutup/Nama Kepala Sekolah --}}
            <div class="mt-12 pt-8 border-t border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <p class="font-semibold text-brand-green text-lg">Hormat Kami,</p>
                <p class="text-gray-600">Kepala Sekolah SMP Islam Terpadu Khairul Imam</p>
                <p class="text-brand-dark font-bold text-xl mt-1">SAIPUL BAHRI DALIMUNTHE, S.Pd</p>
            </div>

        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection