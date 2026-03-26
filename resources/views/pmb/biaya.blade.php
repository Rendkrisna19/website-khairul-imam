@extends('layouts.app')

@php
    $title = 'Biaya Pendaftaran - Khairul Imam';

    // ==========================================================
    // 💰 DATA BIAYA
    // ==========================================================
    $biaya_unit = [
        // === RAUDHATUL ATHFAL (RA) ===
        'ra' => [
            'nama' => 'Raudhatul Athfal (RA)',
            'tahun' => '2026/2027',
            'pdf' => false, // RA belum ada PDF
            'biaya_masuk' => [
                'Uang Pendaftaran' => 'GRATIS', 
                // Biaya lain dikosongkan sesuai permintaan
            ],
            'spp' => 'Hubungi Admin', 
            'fasilitas' => ['Ruang Kelas AC', 'Taman Bermain', 'Makan Siang']
        ],
        
        // === TAMAN KANAK-KANAK (TK) ===
        'tk' => [
            'nama' => 'Taman Kanak-Kanak (TK)',
            'tahun' => '2026/2027',
            'pdf' => 'biaya-tk.pdf',
            'biaya_masuk' => [
                'Uang Pendaftaran' => 'Rp. 300.000',
                'Uang Pangkal' => 'Rp. 5.000.000',
                'Uang Ekskul' => 'Rp. 1.500.000',
                'Uang Buku' => 'Rp. 550.000',
                'Uang Baju Seragam' => 'Rp. 950.000',
                'Uang Perpisahan' => 'Rp. 800.000',
            ],
            'spp' => 'Rp. 500.000',
            'fasilitas' => ['Kelas Multimedia', 'Kolam Renang Mini', 'Outing Class']
        ],

        // === SEKOLAH DASAR (SD) ===
        'sd' => [
            'nama' => 'Sekolah Dasar (SD)',
            'tahun' => '2026/2027',
            'pdf' => 'biaya-sd.pdf',
            'biaya_masuk' => [
                'Uang Pendaftaran' => 'Rp. 300.000',
                'Uang Pangkal' => 'Rp. 11.500.000',
                'Uang Ekskul' => 'Rp. 1.000.000',
                'Uang Buku' => 'Rp. 1.500.000',
                'Uang Baju Seragam' => 'Rp. 950.000',
                'Uang Khatam Qur\'an' => 'Rp. 100.000',
            ],
            'spp' => 'Rp. 550.000',
            'fasilitas' => ['Lab Komputer', 'Ekskul Panahan', 'Tablet Pembelajaran']
        ],

        // === SEKOLAH MENENGAH PERTAMA (SMP) ===
        'smp' => [
            'nama' => 'Sekolah Menengah Pertama (SMP)',
            'tahun' => '2026/2027',
            'pdf' => 'biaya-smp.pdf',
            'biaya_masuk' => [
                'Uang Pendaftaran' => 'Rp. 300.000',
                'Uang Pangkal' => 'Rp. 11.500.000',
                'Uang Ekskul' => 'Rp. 1.200.000',
                'Uang Buku' => 'Rp. 1.500.000',
                'Uang Praktikum' => 'Rp. 750.000',
                'Uang Baju Seragam' => 'Rp. 1.200.000',
                'Uang Khatam Qur\'an' => 'Rp. 100.000',
            ],
            'spp' => 'Rp. 550.000',
            'fasilitas' => ['Lab Sains', 'Lapangan Futsal', 'Perpustakaan Digital']
        ],

        // === SEKOLAH MENENGAH ATAS (SMA) ===
        'sma' => [
            'nama' => 'Sekolah Menengah Atas (SMA)',
            'tahun' => '2026/2027',
            'pdf' => 'biaya-sma.pdf',
            'biaya_masuk' => [
                'Uang Pendaftaran' => 'Rp. 300.000',
                'Uang Pangkal' => 'Rp. 12.000.000',
                'Uang Ekskul' => 'Rp. 1.300.000',
                'Uang Buku' => 'Rp. 1.600.000',
                'Uang Praktikum' => 'Rp. 800.000',
                'Uang Baju Seragam' => 'Rp. 1.200.000',
                'Uang Khatam Qur\'an' => 'Rp. 100.000',
            ],
            'spp' => 'Rp. 600.000',
            'fasilitas' => ['Lab Bahasa', 'Studio Musik', 'Bimbingan UTBK']
        ],
    ];
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24 md:py-32" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-green-900/90"></div>
        <div class="relative max-w-6xl mx-auto px-6 text-center text-white">
            <span class="inline-block py-2 px-4 rounded-full bg-yellow-400 text-green-900 font-bold text-xs mb-6 tracking-widest uppercase shadow-md" data-aos="fade-down">
                Penerimaan Peserta Didik Baru
            </span>
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight" data-aos="fade-up">
                Informasi Biaya <br>
                <span class="text-yellow-300">Pendaftaran</span>
            </h1>
            <p class="text-green-50 max-w-2xl mx-auto text-lg" data-aos="fade-up" data-aos-delay="100">
                Transparansi biaya pendidikan untuk investasi masa depan putra-putri Anda.
            </p>
        </div>
    </section>

    {{-- NAVIGASI TABS (Sticky) --}}
    <section class="sticky top-0 z-40 bg-white shadow-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex overflow-x-auto md:justify-center gap-2 md:gap-4 py-4 px-2 no-scrollbar">
                @foreach($biaya_unit as $key => $data)
                    <button onclick="openTab('{{ $key }}')" id="tab-{{ $key }}" 
                        class="tab-btn uppercase whitespace-nowrap px-6 py-3 rounded-full font-bold text-sm md:text-base transition-all duration-300 border-2 {{ $key === 'ra' ? 'bg-green-800 text-white border-green-800 shadow-lg' : 'text-gray-600 border-transparent hover:bg-green-50' }}">
                        {{ $key }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONTENT AREA --}}
    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-6">

            @foreach($biaya_unit as $key => $data)
                
                {{-- Container Tab --}}
                <div id="content-{{ $key }}" class="tab-content {{ $key === 'ra' ? '' : 'hidden' }}">
                    
                    {{-- Judul Unit & Tahun --}}
                    <div class="text-center mb-10 animate-fade-in">
                        <h2 class="text-3xl font-bold text-green-900">{{ $data['nama'] }}</h2>
                        <div class="h-1 w-24 bg-yellow-400 mx-auto rounded-full mt-2"></div>
                        <p class="text-gray-500 mt-2 font-medium">Tahun Ajaran {{ $data['tahun'] }}</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8 items-start">
                        
                        {{-- CARD 1: BIAYA MASUK (List Rincian & PDF) --}}
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300 h-full flex flex-col">
                            <div class="bg-[#1B5E20] text-white p-5 text-center">
                                <h3 class="text-lg font-bold uppercase tracking-wider">BIAYA MASUK</h3>
                                <p class="text-green-200 text-xs">Dibayarkan sekali saat pendaftaran</p>
                            </div>
                            
                            <div class="p-6 flex-grow">
                                <ul class="space-y-3">
                                    {{-- Loop Biaya --}}
                                    @foreach($data['biaya_masuk'] as $item => $harga)
                                        <li class="flex justify-between items-center border-b border-gray-100 pb-2 last:border-0">
                                            <span class="text-gray-700 font-medium text-sm md:text-base">{{ $item }}</span>
                                            
                                            {{-- Logika Tampilan Harga --}}
                                            @if($harga === 'GRATIS')
                                                <span class="text-red-500 font-extrabold text-lg animate-pulse">{{ $harga }}</span>
                                            @else
                                                <span class="text-gray-900 font-bold text-sm md:text-base">{{ $harga }}</span>
                                            @endif
                                        </li>
                                    @endforeach

                                    {{-- Jika RA (Biaya Kosong), Tampilkan Pesan --}}
                                    @if($key === 'ra')
                                        <li class="text-center py-8 text-gray-400 italic text-sm">
                                            Rincian biaya lainnya belum tersedia.
                                        </li>
                                    @endif
                                </ul>

                                {{-- TOMBOL DOWNLOAD PDF (Muncul jika file PDF didefinisikan di data) --}}
                                @if($data['pdf'])
                                    <div class="mt-6 pt-4 border-t border-dashed border-gray-200">
                                        <a href="{{ asset('downloads/' . $data['pdf']) }}" target="_blank" class="block w-full py-3 px-4 bg-green-700 hover:bg-green-800 text-white rounded-lg font-bold transition shadow-md text-center flex items-center justify-center gap-2">
                                            <i class="fas fa-file-pdf"></i> Download Brosur {{ strtoupper($key) }}
                                        </a>
                                        <p class="text-xs text-center text-gray-400 mt-2">Unduh rincian lengkap dalam format PDF</p>
                                    </div>
                                @endif
                            </div>
                            
                            {{-- Footer Card (Hubungi Admin) --}}
                            <div class="bg-yellow-50 p-4 text-center border-t border-yellow-100">
                                <a href="https://wa.me/6282274786151" class="text-yellow-700 font-bold hover:text-yellow-800 flex items-center justify-center gap-2">
                                    <i class="fab fa-whatsapp text-lg"></i> Hubungi Admin
                                </a>
                            </div>
                        </div>

                        {{-- CARD 2: SPP & FASILITAS --}}
                        <div class="space-y-6">
                            
                            {{-- SPP Bulanan --}}
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300">
                                <div class="bg-[#FBC02D] text-gray-900 p-5 text-center">
                                    <h3 class="text-lg font-bold uppercase tracking-wider">SPP BULANAN</h3>
                                    <p class="text-yellow-900/80 text-xs">Biaya Pendidikan Rutin</p>
                                </div>
                                <div class="p-8 text-center bg-white">
                                    <div class="border-2 border-gray-300 rounded-lg py-4 px-6 inline-block mb-2">
                                        <span class="text-3xl md:text-4xl font-bold text-gray-800">{{ $data['spp'] }}</span>
                                    </div>
                                    <span class="text-gray-500 block">/ bulan</span>
                                    
                                    {{-- Tambahan info --}}
                                    <p class="text-xs text-gray-400 mt-4">*Sudah termasuk biaya makan siang (jika ada)</p>
                                </div>
                            </div>

                            {{-- Fasilitas Unggulan --}}
                            <div class="bg-white rounded-2xl shadow-md border-l-4 border-green-600 p-6">
                                <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                    <i class="fas fa-check-circle text-green-600"></i>
                                    Fasilitas Unggulan
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($data['fasilitas'] as $fasilitas)
                                        <li class="flex items-center gap-3 text-gray-600 text-sm">
                                            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                            {{ $fasilitas }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>

                    {{-- Disclaimer --}}
                    <div class="mt-8 text-center">
                        <p class="text-xs text-gray-400 italic">
                            * Biaya dapat berubah sewaktu-waktu sesuai kebijakan yayasan. Silakan hubungi panitia PPDB untuk informasi terupdate.
                        </p>
                    </div>

                </div>
            @endforeach

        </div>
    </section>

    @include('components.footer')

    @push('scripts')
    <script>
        function openTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
                btn.classList.add('text-gray-600', 'border-transparent', 'hover:bg-green-50');
            });
            const content = document.getElementById('content-' + tabName);
            content.classList.remove('hidden');
            const activeBtn = document.getElementById('tab-' + tabName);
            activeBtn.classList.remove('text-gray-600', 'border-transparent', 'hover:bg-green-50');
            activeBtn.classList.add('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
        }

        document.addEventListener('DOMContentLoaded', () => {
            openTab('ra'); 
        });
    </script>

    <style>
        .tab-content { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    @endpush

@endsection