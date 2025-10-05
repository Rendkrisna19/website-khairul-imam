@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <p class="text-xs uppercase tracking-widest opacity-90 mb-2">Blog & Artikel</p>
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Baca Berita Terbaru Kami</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                Beranda > Berita
            </p>
        </div>
    </section>

    {{-- Konten Berita --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            {{-- Optional: kategori / filter sederhana --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-brand-green">Blog & Artikel</h2>
                <div class="flex items-center gap-2">
                    <button class="px-4 py-2 rounded-lg bg-brand-green text-white text-sm hover:bg-brand-dark transition">
                        Semua
                    </button>
                    <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green text-sm hover:bg-green-100 transition">
                        Berita
                    </button>
                    <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green text-sm hover:bg-green-100 transition">
                        Kegiatan
                    </button>
                </div>
            </div>

            {{-- Grid Berita --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @php
                    $posts = [
                        [
                            'title' => 'Kajian Parenting SMP Thayba',
                            'image' => 'images2.png',
                            'tag'   => 'Berita',
                            'excerpt' => 'Kajian Parenting SMP Thayba | Membentuk Anak Tangguh dengan Cinta dan Syariat...',
                            'date'  => 'September 22, 2025',
                        ],
                        [
                            'title' => 'Penerimaan Murid Baru SMP THAYBA Tahun Ajaran 2026/2027',
                            'image' => 'images3.png',
                            'tag'   => 'Berita',
                            'excerpt' => 'PEMBUKAAN PPDB SMP THAYBA untuk tahun ajaran 2026/2027 telah dibuka. Yuk daftar...',
                            'date'  => 'September 15, 2025',
                        ],
                        [
                            'title' => 'Qur’anic Monthly Camp I – Merajut Cinta Kepada Al-Qur’an',
                            'image' => 'images3.png',
                            'tag'   => 'Berita',
                            'excerpt' => 'Qur’anic Monthly Camp (QMC) perdana telah terlaksana dengan penuh makna...',
                            'date'  => 'September 15, 2025',
                        ],
                        [
                            'title' => 'MPLS 2025 – Menelusuri Jalan Aqidah & Menjelajah Ilmu',
                            'image' => 'images3.png',
                            'tag'   => 'Kegiatan',
                            'excerpt' => 'Masa Pengenalan Lingkungan Sekolah diisi dengan agenda inspiratif dan edukatif...',
                            'date'  => 'Juli 15, 2025',
                        ],
                        [
                            'title' => 'Mengenal Sekolahku, Mengenal Temanku',
                            'image' => 'images3.png',
                            'tag'   => 'Kegiatan',
                            'excerpt' => 'Aktivitas bonding, tur sekolah, dan literasi menjadi rangkaian MPLS tahun ini...',
                            'date'  => 'Juli 14, 2025',
                        ],
                        [
                            'title' => 'Parents Meeting SMP Thayba',
                            'image' => 'images3.png',
                            'tag'   => 'Berita',
                            'excerpt' => 'Pertemuan orang tua/wali bersama pihak sekolah untuk sinergi pendidikan...',
                            'date'  => 'Juli 12, 2025',
                        ],
                    ];
                @endphp

                @foreach ($posts as $post)
                    <article class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden border border-green-50">
                        <div class="relative">
                            <img
                                src="{{ asset('images/' . $post['image']) }}"
                                alt="{{ $post['title'] }}"
                                class="w-full h-56 object-cover"
                            />
                            <span class="absolute top-3 right-3 inline-block rounded-full bg-brand-green text-white text-[11px] font-semibold px-3 py-1 shadow">
                                {{ strtoupper($post['tag']) }}
                            </span>
                        </div>

                        <div class="p-5">
                            <a href="#"
                               class="block text-lg font-semibold text-brand-black hover:text-brand-green transition line-clamp-2">
                                {{ $post['title'] }}
                            </a>
                            <p class="mt-3 text-sm text-gray-600 leading-relaxed line-clamp-3">
                                {{ $post['excerpt'] }}
                            </p>

                            <div class="mt-5 flex items-center justify-between text-xs text-gray-500">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-4 h-4"></i> {{ $post['date'] }}
                                </span>
                                <a href="#"
                                   class="inline-flex items-center gap-1 text-brand-green font-medium hover:underline">
                                    Baca selengkapnya
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination dummy --}}
            <div class="mt-10 flex items-center justify-center gap-2">
                <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green hover:bg-green-100">Sebelumnya</button>
                <button class="px-4 py-2 rounded-lg bg-brand-green text-white hover:bg-brand-dark">1</button>
                <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green hover:bg-green-100">2</button>
                <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green hover:bg-green-100">Berikutnya</button>
            </div>
        </div>
    </section>

    @include('components.footer')
@endsection
