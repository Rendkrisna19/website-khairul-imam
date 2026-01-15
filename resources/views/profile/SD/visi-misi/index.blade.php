@extends('layouts.app')

@php
    $title = 'Visi, Misi & Tujuan - SD Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi, Misi & Tujuan (SD)
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > SD > Visi Misi
            </p>
        </div>
    </section>

    {{-- 1. Bagian Visi (Full-width, centered) --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 md:px-10 text-center" data-aos="fade-up">
            <div class="flex justify-center items-center gap-3 mb-5">
                <i data-lucide="eye" class="w-10 h-10 text-brand-green"></i>
                <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Visi</h2>
            </div>
            {{-- Visi --}}
            <blockquote class="text-2xl md:text-3xl font-medium text-gray-700 italic leading-relaxed">
                "Mewujudkan Generasi Qur'ani yang Berpikir Kritis, Berakhlak Mulia, Berwawasan Global, dan Unggul dalam Akademik Berlandaskan Nilai-nilai Islam."
            </blockquote>
            <p class="text-brand-green font-semibold mt-4">
                SD ISLAM TERPADU KHAIRUL IMAM TAHUN PELAJARAN 2025/2026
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
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Misi</h2>
                </div>
            </div>

            @php
                // Data Misi dari teks Anda
                $misi = [
                    ['title' => 'Menginternalisasi Nilai-nilai Islam dan Karakter', 'desc' => 'Menyelenggarakan program pendidikan agama yang terstruktur, termasuk Tahsin dan Tahfidz Al-Qur\'an, untuk membentuk akhlak mulia dan menginternalisasi nilai-nilai Islami dalam kehidupan sehari-hari siswa.'],
                    ['title' => 'Menerapkan Pembelajaran Berbasis Pemahaman Konseptual', 'desc' => 'Mengutamakan pemahaman mendalam tentang konsep-konsep kunci daripada sekadar cakupan materi yang luas, memastikan siswa menguasai esensi setiap mata pelajaran.'],
                    ['title' => 'Mengembangkan Keterampilan Berpikir Kritis dan Pemecahan Masalah', 'desc' => 'Melaksanakan metode pembelajaran aktif seperti problem-based learning (PBL) dan inquiry-based learning untuk melatih siswa menganalisis, mensintesis, dan mengevaluasi informasi secara mendalam.'],
                    ['title' => 'Mendorong Kreativitas dan Penerapan Pengetahuan', 'desc' => 'Menciptakan lingkungan belajar yang menantang siswa untuk mengaplikasikan pengetahuan mereka dalam proyek dunia nyata, mendorong inovasi, dan menghasilkan solusi kreatif.'],
                    ['title' => 'Membangun Ekosistem Kolaboratif dan Reflektif', 'desc' => 'Memperkuat kemitraan antara sekolah, orang tua, dan masyarakat, serta membiasakan budaya refleksi bagi guru dan siswa untuk terus memperbaiki proses pembelajaran secara berkelanjutan.']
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
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Tujuan</h2>
                </div>
            </div>

            @php
                // Data Tujuan dari teks Anda
                $tujuan = [
                    ['title' => 'Peningkatan Kemampuan Analisis', 'desc' => 'Siswa lulus dengan kemampuan tinggi dalam bernalar kritis, mampu menganalisis informasi kompleks, dan memecahkan masalah secara efektif.'],
                    ['title' => 'Terbentuknya Karakter Holistik', 'desc' => 'Setiap lulusan menunjukkan sikap disiplin, jujur, bertanggung jawab, dan mengamalkan ajaran Islam secara konsisten sebagai hasil dari internalisasi nilai yang mendalam.'],
                    ['title' => 'Kemandirian dan Inisiatif Siswa', 'desc' => 'Siswa menunjukkan kemandirian dan inisiatif tinggi dalam pembelajaran mereka, mampu belajar secara mandiri, dan berani mengambil risiko yang terukur.'],
                    ['title' => 'Penggunaan Teknologi untuk Pembelajaran Mendalam', 'desc' => 'Terintegrasinya teknologi dalam proses pembelajaran untuk mendukung riset, kolaborasi, dan presentasi hasil pemahaman siswa yang mendalam.'],
                    ['title' => 'Dampak Positif pada Masyarakat', 'desc' => 'Adanya kontribusi nyata dari siswa dan sekolah dalam memecahkan masalah lokal atau sosial melalui proyek berbasis masyarakat, mencerminkan misi non-profit yayasan.']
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