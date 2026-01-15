@extends('layouts.app')

{{-- Set judul halaman (sesuai permintaan) --}}
@php
    $title = 'Fasilitas Sarana dan Prasarana - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION (Judul di-update) --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Fasilitas Sarana dan Prasarana
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Fasilitas Sarana dan Prasarana
            </p>
        </div>
    </section>

    {{-- MAIN CONTENT (Desain Kartu Grid) --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-green mb-4" data-aos="fade-up">
                    Sarana & Prasarana Lengkap
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Menyediakan lingkungan belajar yang nyaman, modern, dan lengkap untuk mendukung seluruh aktivitas akademik dan non-akademik siswa.
                </p>
            </div>

            {{-- PHP Array untuk menampung data dari list Anda --}}
            @php
                // Data ini diambil dari list mentah Anda, lalu dikelompokkan
                $fasilitas = [
                    // KBM & Gedung
                    ['icon' => 'building', 'title' => 'Gedung Sekolah (Gedung 1-4)'],
                    ['icon' => 'monitor-play', 'title' => 'Ruang Kelas Full AC & Infokus'],
                    ['icon' => 'terminal', 'title' => 'Laboratorium Komputer'],
                    ['icon' => 'library', 'title' => 'Perpustakaan & Pojok Literasi'],
                    ['icon' => 'elevator', 'title' => 'Akses Lift'],
                    ['icon' => 'concierge-bell', 'title' => 'Lobi & Ruang Tunggu'],
                    ['icon' => 'presentation', 'title' => 'Aula Serbaguna'],
                    ['icon' => 'heart-handshake', 'title' => 'Ruang Bimbingan Konseling (BK)'],
                    
                    // Olahraga & Ekskul
                    ['icon' => 'footprints', 'title' => 'Lapangan Futsal'],
                    ['icon' => 'basketball', 'title' => 'Lapangan Basket'],
                    ['icon' => 'music', 'title' => 'Alat Marching Band'],
                    ['icon' => 'flower-2', 'title' => 'Greenhouse'],

                    // Penunjang Lainnya
                    ['icon' => 'soup', 'title' => 'Kantin Sehat'],
                    ['icon' => 'bath', 'title' => 'Toilet Bersih Setiap Lantai'],
                    ['icon' => 'blocks', 'title' => 'Rak Sepatu Teratur'],
                    ['icon' => 'recycle', 'title' => 'Fasilitas Kebersihan (Organik & Anorganik)'],
                ];
            @endphp

            {{-- Grid Fasilitas (Responsif) --}}
            {{-- 1 kolom di HP, 2 di tablet, 4 di desktop --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach ($fasilitas as $index => $item)
                    
                    {{-- 
                        INI BAGIAN YANG DIPERBAIKI: 
                        Typo 'class->=' sudah dihapus dan diganti menjadi 'class='
                    --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 flex flex-col items-center text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-1"
                         data-aos="fade-up" 
                         data-aos-delay="{{ ($index % 4) * 100 + 100 }}"> {{-- Animasi delay bertahap --}}
                        
                        {{-- Ikon --}}
                        <div class="flex-shrink-0 flex items-center justify-center w-14 h-14 bg-brand-green/10 rounded-full mb-4">
                            <i data-lucide="{{ $item['icon'] }}" class="w-7 h-7 text-brand-green"></i>
                        </div>
                        
                        {{-- Judul Fasilitas --}}
                        <h3 class="text-lg font-bold text-brand-dark">
                            {{ $item['title'] }}
                        </h3>
                    </div>
                @endforeach

            </div> {{-- Akhir Grid --}}
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')
@endsection