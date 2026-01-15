@extends('layouts.app')

@php
    $title = 'Visi, Misi & Tujuan - Pegawai Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi, Misi & Tujuan Pegawai
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > Kepegawaian > Visi Misi
            </p>
        </div>
    </section>

    {{-- 1. Bagian Visi (Full-width, centered) --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 md:px-10 text-center" data-aos="fade-up">
            <div class="flex justify-center items-center gap-3 mb-5">
                <i data-lucide="eye" class="w-10 h-10 text-brand-green"></i>
                <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Visi Pegawai</h2>
            </div>
            {{-- Visi --}}
            <blockquote class="text-2xl md:text-3xl font-medium text-gray-700 italic leading-relaxed">
                "Menjadi Tenaga Pendidik dan Kependidikan yang Profesional, Amanah, Inovatif, dan Berdedikasi Tinggi dalam Mewujudkan Generasi Rabbani yang Unggul."
            </blockquote>
            <p class="text-brand-green font-semibold mt-4">
                YAYASAN PENDIDIKAN ISLAM KHAIRUL IMAM
            </p>
        </div>
    </section>

    {{-- 2. Bagian Misi (Layout List Detail) --}}
    <section class="py-20 bg-gray-50"> {{-- Latar abu-abu --}}
        <div class="max-w-5xl mx-auto px-6 md:px-10">
            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <div class="flex justify-center items-center gap-3 mb-5" data-aos="fade-up">
                    <i data-lucide="target" class="w-10 h-10 text-brand-green"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Misi Pegawai</h2>
                </div>
            </div>

            @php
                // Data Misi Pegawai (Disesuaikan dengan konteks pegawai)
                $misi = [
                    ['title' => 'Mengembangkan Profesionalisme Berkelanjutan', 'desc' => 'Terus meningkatkan kompetensi pedagogik, kepribadian, sosial, dan profesional melalui pelatihan, workshop, dan studi lanjut secara berkala.'],
                    ['title' => 'Menjunjung Tinggi Integritas dan Amanah', 'desc' => 'Bekerja dengan jujur, disiplin, dan transparan, serta menjaga kepercayaan yang diberikan oleh yayasan, orang tua, dan masyarakat.'],
                    ['title' => 'Menciptakan Lingkungan Kerja yang Islami', 'desc' => 'Membangun budaya kerja yang berlandaskan ukhuwah islamiyah, saling menghargai, dan tolong-menolong dalam kebaikan.'],
                    ['title' => 'Melakukan Inovasi dalam Pelayanan', 'desc' => 'Selalu mencari cara baru yang lebih efektif dan efisien dalam memberikan layanan pendidikan dan administrasi kepada seluruh stakeholder sekolah.'],
                    ['title' => 'Menjadi Teladan (Uswah Hasanah)', 'desc' => 'Menjadi contoh yang baik bagi siswa dan lingkungan sekitar dalam hal ibadah, akhlak, dan perilaku sehari-hari.']
                ];
            @endphp

            {{-- Wrapper List Misi --}}
            <div class="space-y-6">
                @foreach ($misi as $index => $item)
                    {{-- Kartu Misi --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 flex items-start gap-4" 
                         data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        
                        <i data-lucide="check-circle" class="w-7 h-7 text-brand-green flex-shrink-0 mt-1"></i>
                        <div>
                            <h3 class="text-xl font-bold text-brand-dark mb-1">{{ $item['title'] }}</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Bagian Tujuan (Layout List Detail) --}}
    <section class="py-20 bg-white"> {{-- Latar putih --}}
        <div class="max-w-5xl mx-auto px-6 md:px-10">
            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <div class="flex justify-center items-center gap-3 mb-5" data-aos="fade-up">
                    <i data-lucide="goal" class="w-10 h-10 text-brand-green"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Tujuan Pegawai</h2>
                </div>
            </div>

            @php
                // Data Tujuan Pegawai
                $tujuan = [
                    ['title' => 'Peningkatan Kualitas Pembelajaran', 'desc' => 'Tercapainya standar proses pembelajaran yang aktif, kreatif, efektif, dan menyenangkan (PAKEM) berbasis nilai-nilai Islam.'],
                    ['title' => 'Efisiensi dan Efektivitas Manajemen', 'desc' => 'Terwujudnya tata kelola administrasi sekolah yang rapi, akurat, dan berbasis teknologi informasi.'],
                    ['title' => 'Kepuasan Stakeholder', 'desc' => 'Memberikan pelayanan prima yang memenuhi harapan siswa, orang tua, dan masyarakat terhadap mutu pendidikan di Khairul Imam.'],
                    ['title' => 'Kesejahteraan dan Kebahagiaan Kerja', 'desc' => 'Menciptakan iklim kerja yang kondusif sehingga pegawai merasa dihargai, termotivasi, dan memiliki rasa memiliki (sense of belonging) yang tinggi.'],
                    ['title' => 'Kontribusi Dakwah Melalui Pendidikan', 'desc' => 'Menjadikan profesi sebagai ladang amal jariyah dengan berkontribusi aktif dalam mencetak generasi penerus yang sholeh dan sholehah.']
                ];
            @endphp

            {{-- Wrapper List Tujuan --}}
            <div class="space-y-6">
                @foreach ($tujuan as $index => $item)
                    {{-- Kartu Tujuan --}}
                    {{-- Diberi latar bg-gray-50 agar kontras dengan section bg-white --}}
                    <div class="bg-gray-50 border border-gray-200 p-6 rounded-xl flex items-start gap-4" 
                         data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        
                        <i data-lucide="check-circle" class="w-7 h-7 text-brand-yellow flex-shrink-0 mt-1"></i>
                        <div>
                            <h3 class="text-xl font-bold text-brand-dark mb-1">{{ $item['title'] }}</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection