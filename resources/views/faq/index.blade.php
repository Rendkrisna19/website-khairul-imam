@extends('layouts.app')

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">FAQ</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                BERANDA > FAQ
            </p>
        </div>
    </section>

    {{-- Content Section --}}
    <section class="py-16 bg-gradient-to-b from-white to-green-50">
        <div class="max-w-7xl mx-auto px-4">

            {{-- Grid 2 kolom desktop, 1 kolom mobile --}}
            <div class="grid md:grid-cols-2 gap-6">

                @php
                    $faqsLeft = [
                        [
                            'q' => 'SMP Khairul Imam Islamic School sekolah formal atau non formal ?',
                            'a' => 'SMP Khairul Imam Islamic School merupakan sekolah formal.'
                        ],
                        [
                            'q' => 'Apakah sudah ada izin operasionalnya ?',
                            'a' => 'Alhamdulillah, sekolah telah memiliki izin operasional resmi.'
                        ],
                        // --- PENAMBAHAN PERTANYAAN AKREDITASI ---
                        [
                            'q' => 'Bagaimana status Akreditasi SMP Khairul Imam ?',
                            'a' => 'Alhamdulillah, sekolah kami telah Terakreditasi oleh BAN-S/M (Badan Akreditasi Nasional Sekolah/Madrasah) dengan predikat yang baik, menjamin standar mutu pendidikan.'
                        ],
                        // ----------------------------------------
                        [
                            'q' => 'Sebelum izin operasional apakah siswa/i tetap masuk ke dapodik ?',
                            'a' => 'Ya, data siswa akan diintegrasikan sesuai prosedur yang berlaku.'
                        ],
                        [
                            'q' => 'Kurikulum di SMP Khairul Imam seperti apa?',
                            'a' => 'Kami menerapkan Kurikulum Merdeka yang diperkaya dengan Kurikulum Diniyah.'
                        ],
                        [
                            'q' => 'Tenaga Pengajar di SMP Khairul Imam apakah semua lulusan S1 ?',
                            'a' => 'Mayoritas pendidik kami S1 & S2, bersertifikat, dan berpengalaman.'
                        ],
                        [
                            'q' => 'Fasilitas di SMP Khairul Imam apa saja ?',
                            'a' => 'Gedung 6 lantai, AC, lab MIPA, komputer, perpustakaan, CCTV, lift, musholla, UKS, dll.'
                        ],
                    ];

                    $faqsRight = [
                        [
                            'q' => 'Berapa jumlah peserta didik setiap kelasnya ?',
                            'a' => 'Idealnya 20–28 siswa per kelas untuk pembelajaran yang efektif.'
                        ],
                        [
                            'q' => 'Berapa kuota peserta didik yang diterima ?',
                            'a' => 'Kuota tiap tahun menyesuaikan, mohon cek pengumuman PPDB terbaru.'
                        ],
                        [
                            'q' => 'Apakah ada jemputan dan catering ?',
                            'a' => 'Untuk sementara belum, tetapi kami bekerja sama dengan mitra terpercaya.'
                        ],
                        [
                            'q' => 'Jam masuk dan kepulangannya ?',
                            'a' => 'Masuk 07.00–07.30 WIB dan pulang 15.00–16.00 WIB (tergantung program).'
                        ],
                        [
                            'q' => 'Apa saja syarat pendaftaran ?',
                            'a' => 'Fotokopi KK, Akta Kelahiran, pas foto 3×4, surat sehat, rapor kelas 4–5, dll.'
                        ],
                        [
                            'q' => 'Sampai kapan pembukaan PPDB ?',
                            'a' => 'Selama kuota masih tersedia. Info terbaru selalu di-update di website PPDB.'
                        ],
                    ];
                @endphp

                {{-- Kolom kiri --}}
                <div class="space-y-4">
                    @foreach ($faqsLeft as $faq)
                        <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click="open = !open"
                            class="group rounded-xl border border-green-100 bg-white shadow-sm hover:shadow-md transition-all duration-300">
                            <div class="flex items-center gap-3 px-4 sm:px-5 py-4 cursor-pointer">
                                <div class="shrink-0">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-green/10 text-brand-green">
                                        {{-- chevron --}}
                                        <svg x-bind:class="open ? 'rotate-180' : ''"
                                            class="w-4 h-4 transition-transform duration-300" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="text-[15px] sm:text-base font-semibold text-brand-dark">{{ $faq['q'] }}
                                </h3>
                            </div>

                            {{-- Jawaban: muncul saat hover / open --}}
                            <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="px-4 sm:px-5 pb-4 text-sm leading-relaxed text-gray-700">
                                {{ $faq['a'] }}
                            </div>

                            {{-- Garis indikator hover --}}
                            <div
                                class="h-0.5 bg-gradient-to-r from-brand-green via-brand-yellow to-transparent scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300">
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Kolom kanan --}}
                <div class="space-y-4">
                    @foreach ($faqsRight as $faq)
                        <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @click="open = !open"
                            class="group rounded-xl border border-green-100 bg-white shadow-sm hover:shadow-md transition-all duration-300">
                            <div class="flex items-center gap-3 px-4 sm:px-5 py-4 cursor-pointer">
                                <div class="shrink-0">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-green/10 text-brand-green">
                                        <svg x-bind:class="open ? 'rotate-180' : ''"
                                            class="w-4 h-4 transition-transform duration-300" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="text-[15px] sm:text-base font-semibold text-brand-dark">{{ $faq['q'] }}
                                </h3>
                            </div>

                            <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="px-4 sm:px-5 pb-4 text-sm leading-relaxed text-gray-700">
                                {{ $faq['a'] }}
                            </div>

                            <div
                                class="h-0.5 bg-gradient-to-r from-brand-green via-brand-yellow to-transparent scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


        </div>
    </section>
    @include('components.footer')
@endsection