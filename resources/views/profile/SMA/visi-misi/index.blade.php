@extends('layouts.app')

@php
    $title = 'Visi & Misi - SMA Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi & Misi (SMA)
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > SMA > Visi Misi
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
                “Mewujudkan generasi Muda Islam Yang Berkarakter Cerdas dan Cerdas Berkarakter”
            </blockquote>
        </div>
    </section>

    {{-- 2. Bagian Misi (Layout List Detail dengan Representasi) --}}
    <section class="py-20 bg-gray-50"> {{-- Latar abu-abu --}}
        <div class="max-w-5xl mx-auto px-6 md:px-10">
            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <div class="flex justify-center items-center gap-3 mb-5" data-aos="fade-up">
                    <i data-lucide="target" class="w-10 h-10 text-brand-green"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Misi</h2>
                </div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Misi SMA Swasta Islam Terpadu Khairul Imam ditetapkan sebagai representasi dari elemen visi dan elemen Profil Pelajar Pancasila.
                </p>
            </div>

            @php
                // Data Misi dari teks Anda (untuk Visi & Profil, saya gunakan array agar bisa di-loop)
                $misiData = [
                    [
                        'number' => '1',
                        'text' => 'Meningkatkan pembinaan pengamalan nilai-nilai keimanan dan ketaqwaan terhadap Tuhan Yang Maha Esa dengan membangun kebiasaan tertib beribadah, kajian keagamaan rutin dan 5S (Senyum, Sapa, Salam, Santun dan Sopan) pada pelajar.',
                        'repr_visi' => '“teguh dalam iman dan taqwa” dan “berbudi pekerti luhur”',
                        'repr_profil' => ['Beriman, bertakwa kepada Tuhan yang Maha Esa, berakhlak mulia']
                    ],
                    [
                        'number' => '2',
                        'text' => 'Mengembangkan rasa kepedulian, nasionalisme, patriotisme, dan bangga atas budaya lokal melalui aktivitas sosial, lingkungan, kebangsaan dan eksplorasi.',
                        'repr_visi' => '“Menyelenggarakan pendidikan Terpadu dalam bidang IMTAQ Dan IPTEK Sebagai sekolah magnet (magnet school) bagi lembaga pendidikan lainnya”',
                        'repr_profil' => ['Beriman, bertakwa kepada Tuhan yang Maha Esa, berakhlak mulia', 'Bergotong royong']
                    ],
                    [
                        'number' => '3',
                        'text' => 'Membekali pelajar dengan pengalaman lintas budaya baik nasional maupun internasional.',
                        'repr_visi' => '“Melaksanakan Jaminan Pelayanan prima kepada peserta didik untuk mendukung proses pembelajaran”',
                        'repr_profil' => ['Berkebinekaan global']
                    ],
                    [
                        'number' => '4',
                        'text' => 'Mengidentifikasi, mengembangkan, dan memfasilitasi pencapaian prestasi minat dan bakat pelajar.',
                        'repr_visi' => '“memberdayakan tenaga pendidik dan pembelajaran yang profesional”',
                        'repr_profil' => ['Mandiri']
                    ],
                    [
                        'number' => '5',
                        'text' => 'Mengembangkan dan menerapkan pembelajaran berbasis HOTS dan membangun 6 kemampuan literasi dasar (literasi baca dan tulis, literasi numerasi, literasi sains, literasi digital, literasi budaya kewarganegaraan dan literasi finansial) dengan berlandaskan prinsip kejujuran dan kemandirian dengan memperhatikan bakat dan minat pelajar.',
                        'repr_visi' => '“ cerdas, berintegritas, berjiwa wirausaha” dan “berbudaya”',
                        'repr_profil' => ['Mandiri', 'Kreatif', 'Bernalar kritis']
                    ],
                    [
                        'number' => '6',
                        'text' => 'Memfasilitasi terlampauinya capaian kompetensi minimal tingkat SMA oleh peserta pelajar melalui matrikulasi, pemantauan perkembangan belajar, identifikasi permasalahan belajar, perbaikan, pendampingan, pengembangan dan kerjasama dengan orang tua.',
                        'repr_visi' => '“Cerdas” dan “Berjiwa wirausaha”',
                        'repr_profil' => ['Mandiri']
                    ],
                    [
                        'number' => '7',
                        'text' => 'Membimbing pelajar menghasilkan suatu karya yang orisinil, dapat dipertanggung jawabkan dan tepat guna.',
                        'repr_visi' => '“Cerdas” dan “Berjiwa wirausaha”',
                        'repr_profil' => ['Kreatif', 'Bernalar kritis']
                    ]
                ];
            @endphp

            {{-- Wrapper List Misi --}}
            <div class="space-y-8">
                @foreach ($misiData as $misi)
                    {{-- Kartu Misi --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100" 
                         data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        
                        {{-- Bagian Atas: Nomor dan Teks Misi --}}
                        <div class="flex flex-col sm:flex-row gap-5">
                            <div class="flex-shrink-0 w-12 h-12 bg-brand-green/10 rounded-full flex items-center justify-center text-brand-green font-bold text-2xl">
                                {{ $misi['number'] }}
                            </div>
                            <p class="text-gray-700 leading-relaxed text-lg">
                                {{ $misi['text'] }}
                            </p>
                        </div>
                        
                        {{-- Garis Pemisah --}}
                        <hr class="my-4 border-gray-100">
                        
                        {{-- Bagian Bawah: Representasi (Digeser ke kanan agar rapi) --}}
                        {{-- pl-0 sm:pl-16 -> Tidak digeser di HP, digeser di layar besar --}}
                        <div class="pl-0 sm:pl-[68px]"> 
                            <h4 class="text-sm font-semibold text-gray-500 uppercase mb-3">Representasi dari:</h4>
                            
                            {{-- Representasi Visi --}}
                            <div class="flex items-start gap-3 mb-3">
                                <i data-lucide="chevrons-right" class="w-4 h-4 text-brand-dark flex-shrink-0 mt-1"></i>
                                <div>
                                    <span class="text-brand-dark font-semibold">Visi:</span>
                                    <span class="text-gray-600 italic">"{{ $misi['repr_visi'] }}"</span>
                                </div>
                            </div>
                            
                            {{-- Representasi Profil (Menggunakan loop & tag "keren") --}}
                            <div class="flex items-start gap-3">
                                <i data-lucide="chevrons-right" class="w-4 h-4 text-brand-dark flex-shrink-0 mt-1"></i>
                                <div>
                                    <span class="text-brand-dark font-semibold">Profil Pelajar Pancasila:</span>
                                    <div class="flex flex-wrap gap-2 mt-1">
                                        @foreach ($misi['repr_profil'] as $profil)
                                            <span class="text-xs font-medium bg-brand-yellow/30 text-yellow-900 px-3 py-1 rounded-full">
                                                {{ $profil }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 
      Bagian Tujuan (dihilangkan karena tidak ada di data Anda) 
      Jika Anda punya datanya, kita bisa menambahkannya di sini.
    --}}

    {{-- Footer --}}
    @include('components.footer')

@endsection