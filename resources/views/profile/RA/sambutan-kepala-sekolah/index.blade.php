@extends('layouts.app')

@php
    $title = 'Sambutan Kepala Sekolah - RA/TPA-MDTA Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Sambutan Kepala Sekolah
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > RA/TPA-MDTA > Sambutan
            </p>
        </div>
    </section>

    {{-- 1. Bagian Sambutan (Teks) --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 md:px-10">

            {{-- Judul Sambutan --}}
            <div class="mb-12" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-brand-green mb-4">
                    Assalamualaikum Warahmatullahi Wabarakatuh,
                </h2>
                <p class="text-lg text-gray-600">
                    Pesan hangat dari Kepala Sekolah RA/TPA-MDTA Khairul Imam.
                </p>
            </div>

            {{-- Isi Teks Sambutan --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-5 text-justify" data-aos="fade-up" data-aos-delay="100">
                <p>
                    Alhamdulillah, segala puji hanya milik Allah Subhanahu Wa Ta'ala, Tuhan semesta alam, yang telah menganugerahkan nikmat tak terhingga kepada kita, terutama nikmat iman dan kesempatan untuk bersinergi dalam mendidik generasi penerus.
                </p>
                <p>
                    Shalawat dan salam semoga senantiasa tercurah kepada Uswatun Hasanah kita, Nabi Besar Muhammad Shallallahu 'Alaihi Wasallam, keluarga, sahabat, dan umatnya yang istiqamah hingga akhir zaman.
                </p>
                
                <p class="font-semibold">Ayah dan Bunda Wali Murid yang dirahmati Allah,</p>

                <p>
                    Selamat datang di Sekolah RA, TPA-MDTA Khairul Imam, Saya <strong>Nuraisah, S.Pd.I</strong> dengan bangga memperkenalkan lembaga pendidikan yang kami cintai ini. Sekolah RA Khairul Imam telah berdiri sejak tahun 2005 dan telah menjadi pilihan Bagi Banyak Keluarga Yang Kurang Mampu mencari sekolah yang berkualitas bagi anak-anak mereka.
                </p>
                <p>
                    Sekolah TPA-MDTA Khairul Imam berdiri sejak tahun 2009 yang menjadi pilihan orang tua untuk menjadikan anak yang cinta Al-Quran dan Berakhlakul Karimah. Sekolah RA, TPA-MDTA Khairul Imam didirikan dengan tujuan untuk memberikan pendidikan yang berkualitas dan cerdas berkarakter bagi generasi islam yang cinta Al-Quran. Kami percaya bahwa pendidikan yang baik adalah pondasi bagi masa depan yang cerah.
                </p>
                <p>
                    Disekolah RA,TPA-MDTA Khairul Imam, kami menawarkan program pendidikan yang komprehensif dan berorientasi pada kebutuhan anak. Kami memiliki tim pengajar yang professional dan berdedikasi untuk memberikan pendidikan yang berkualitas bagi anak-anak.
                </p>
                <p>
                    Kami berharap Ayah/Bunda dapat menemukan informasi yang bermanfaat di website ini dan memahami lebih lanjut tentang sekolah RA,TPA-MDTA Khairul Imam. Kami juga berharap dapat menyambut ananda di sekolah kami dan menjadi bagian dari keluarga besar sekolah RA, TPA-MDTA Khairul imam.
                </p>
                <p>“Terima kasih atas kunjungannya”</p>
                <p>Wassalamualaikum Warahmatullahi Wabarakatuh</p>
            </div>
            
            {{-- Penutup/Nama Kepala Sekolah --}}
            <div class="mt-12 pt-8 border-t border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <p class="font-semibold text-brand-green text-lg">Hormat Kami,</p>
                <p class="text-gray-600">Kepala Sekolah RA,TPA-MDTA Khairul Imam</p>
                <p class="text-brand-dark font-bold text-xl mt-1">NURAISAH, S.Pd.I</p>
            </div>
        </div>
    </section>

    {{-- 2. Bagian Visi, Misi & Tujuan Unit --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green" data-aos="fade-up">
                    Visi, Misi & Tujuan Unit RA
                </h2>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Visi --}}
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-3 mb-3">
                        <i data-lucide="eye" class="w-8 h-8 text-brand-green"></i>
                        <h3 class="text-2xl font-bold text-brand-dark">Visi</h3>
                    </div>
                    <p class="text-gray-700 leading-relaxed italic">
                        “Menjadi lembaga pendidikan yang unggul berkarakter dan mendidik generasi yang cinta Al-Quran.”
                    </p>
                </div>
                {{-- Misi --}}
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center gap-3 mb-3">
                        <i data-lucide="target" class="w-8 h-8 text-brand-green"></i>
                        <h3 class="text-2xl font-bold text-brand-dark">Misi</h3>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        “Memberikan pendidikan yang berkualitas dan berkarakter bagi anak-anak.”
                    </p>
                </div>
                {{-- Tujuan --}}
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center gap-3 mb-3">
                        <i data-lucide="check-circle" class="w-8 h-8 text-brand-green"></i>
                        <h3 class="text-2xl font-bold text-brand-dark">Tujuan</h3>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Mengembangkan potensi anak, menciptakan generasi yang takut kepada Allah & cinta Al-Quran, serta lingkungan belajar yang kondusif.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Bagian Program, Kegiatan & Ekstrakurikuler --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green" data-aos="fade-up">
                    Program & Aktivitas
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Program Belajar --}}
                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-2xl font-bold text-brand-dark mb-4">Program Belajar</h3>
                    <ul class="space-y-3">
                        @foreach(['Hafalan Surah Pendek dan Doa Sehari-hari', 'Sholat Dhuah dan Fardhu', 'Asmaul Husna', 'Kosakata Bahasa Inggris dan Bahasa Arab'] as $item)
                        <li class="flex items-start gap-3">
                            <i data-lucide="check" class="w-5 h-5 text-brand-green flex-shrink-0 mt-1"></i>
                            <span class="text-gray-700">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Kegiatan Sekolah --}}
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-2xl font-bold text-brand-dark mb-4">Kegiatan Sekolah</h3>
                    <ul class="space-y-3">
                        @foreach(['Outing Class', 'Cooking Class', 'Manasik Haji', 'Rekreasi Keluarga', 'Senam Pagi', 'Parenting Orang Tua (Majelis Ta’lim)'] as $item)
                        <li class="flex items-start gap-3">
                            <i data-lucide="check" class="w-5 h-5 text-brand-green flex-shrink-0 mt-1"></i>
                            <span class="text-gray-700">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Ekstrakurikuler --}}
                <div data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-2xl font-bold text-brand-dark mb-4">Ekstrakurikuler</h3>
                    <ul class="space-y-3">
                        @foreach(['Tari', 'Tahfiz', 'Mewarnai'] as $item)
                        <li class="flex items-start gap-3">
                            <i data-lucide="check" class="w-5 h-5 text-brand-green flex-shrink-0 mt-1"></i>
                            <span class="text-gray-700">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Bagian Fasilitas Unit --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green" data-aos="fade-up">
                    Fasilitas Sekolah (RA)
                </h2>
            </div>
            
            @php
                // Data fasilitas dari list Anda
                $fasilitas = [
                    ['icon' => 'building', 'title' => 'Gedung Sekolah 2 Lantai'],
                    ['icon' => 'user-cog', 'title' => 'Ruangan Kepala Sekolah dan TU'],
                    ['icon' => 'monitor-play', 'title' => 'Ruang Kelas'],
                    ['icon' => 'moon', 'title' => 'Mushollah'],
                    ['icon' => 'bath', 'title' => 'Kamar Mandi'],
                    ['icon' => 'library', 'title' => 'Perpustakaan'],
                    ['icon' => 'slide', 'title' => 'Arena Bermain Anak'],
                    ['icon' => 'soup', 'title' => 'Dapur'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                 @foreach ($fasilitas as $index => $item)
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 flex flex-col items-center text-center"
                         data-aos="fade-up" 
                         data-aos-delay="{{ ($index % 4) * 100 + 100 }}">
                        
                        <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-4">
                            <i data-lucide="{{ $item['icon'] }}" class="w-7 h-7 text-brand-green"></i>
                        </div>
                        
                        <h3 class="text-lg font-bold text-brand-dark">
                            {{ $item['title'] }}
                        </h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection