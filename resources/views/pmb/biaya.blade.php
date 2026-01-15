@extends('layouts.app')

@php
    $title = 'Biaya Pendaftaran - Khairul Imam';

    // ==========================================================
    // 💰 DATA BIAYA PER UNIT (EDIT HARGA DI SINI)
    // ==========================================================
    $biaya_unit = [
        'ra' => [
            'nama' => 'Raudhatul Athfal (RA)',
            'formulir' => 'Rp 100.000',
            'uang_pangkal' => 'Rp 1.500.000',
            'spp' => 'Rp 150.000',
            'seragam' => 'Rp 600.000 (4 Stel)',
            'kegiatan' => 'Rp 300.000 / Tahun',
            'fasilitas' => ['Ruang Kelas AC', 'Taman Bermain', 'Makan Siang']
        ],
        'tk' => [
            'nama' => 'Taman Kanak-Kanak (TK)',
            'formulir' => 'Rp 150.000',
            'uang_pangkal' => 'Rp 2.500.000',
            'spp' => 'Rp 250.000',
            'seragam' => 'Rp 750.000 (5 Stel)',
            'kegiatan' => 'Rp 500.000 / Tahun',
            'fasilitas' => ['Kelas Multimedia', 'Kolam Renang Mini', 'Outing Class']
        ],
        'sd' => [
            'nama' => 'Sekolah Dasar (SD)',
            'formulir' => 'Rp 200.000',
            'uang_pangkal' => 'Rp 4.000.000',
            'spp' => 'Rp 350.000',
            'seragam' => 'Rp 900.000 (5 Stel)',
            'kegiatan' => 'Rp 800.000 / Tahun',
            'fasilitas' => ['Lab Komputer', 'Ekskul Panahan', 'Tablet Pembelajaran']
        ],
        'smp' => [
            'nama' => 'Sekolah Menengah Pertama (SMP)',
            'formulir' => 'Rp 250.000',
            'uang_pangkal' => 'Rp 5.500.000',
            'spp' => 'Rp 450.000',
            'seragam' => 'Rp 1.100.000 (Putih Biru, Pramuka, Batik, Olahraga)',
            'kegiatan' => 'Rp 1.000.000 / Tahun',
            'fasilitas' => ['Lab Sains', 'Lapangan Futsal', 'Perpustakaan Digital']
        ],
        'sma' => [
            'nama' => 'Sekolah Menengah Atas (SMA)',
            'formulir' => 'Rp 300.000',
            'uang_pangkal' => 'Rp 6.500.000',
            'spp' => 'Rp 550.000',
            'seragam' => 'Rp 1.300.000 (Lengkap)',
            'kegiatan' => 'Rp 1.500.000 / Tahun',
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
                <span class="text-yellow-300">Pendidikan</span>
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
        <div class="max-w-5xl mx-auto px-6">

            @foreach($biaya_unit as $key => $data)
                
                {{-- Container Tab --}}
                <div id="content-{{ $key }}" class="tab-content {{ $key === 'ra' ? '' : 'hidden' }}">
                    
                    {{-- Judul Unit --}}
                    <div class="text-center mb-10 animate-fade-in">
                        <h2 class="text-3xl font-bold text-green-900">{{ $data['nama'] }}</h2>
                        <div class="h-1 w-24 bg-yellow-400 mx-auto rounded-full mt-2"></div>
                        <p class="text-gray-500 mt-2">Tahun Ajaran 2024/2025</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        
                        {{-- CARD 1: BIAYA AWAL (One Time) --}}
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300">
                            <div class="bg-green-800 text-white p-6 text-center">
                                <h3 class="text-xl font-bold uppercase tracking-wider">Biaya Masuk</h3>
                                <p class="text-green-200 text-sm">Dibayarkan sekali saat pendaftaran</p>
                            </div>
                            <div class="p-6">
                                <ul class="space-y-4">
                                    <li class="flex justify-between items-center border-b border-gray-100 pb-2">
                                        <span class="text-gray-600 font-medium">Formulir Pendaftaran</span>
                                        <span class="text-green-700 font-bold">{{ $data['formulir'] }}</span>
                                    </li>
                                    <li class="flex justify-between items-center border-b border-gray-100 pb-2">
                                        <span class="text-gray-600 font-medium">Uang Pangkal / Gedung</span>
                                        <span class="text-green-700 font-bold">{{ $data['uang_pangkal'] }}</span>
                                    </li>
                                    <li class="flex justify-between items-center border-b border-gray-100 pb-2">
                                        <span class="text-gray-600 font-medium">Seragam Sekolah</span>
                                        <span class="text-green-700 font-bold">{{ $data['seragam'] }}</span>
                                    </li>
                                    <li class="flex justify-between items-center border-b border-gray-100 pb-2">
                                        <span class="text-gray-600 font-medium">Kegiatan Tahunan</span>
                                        <span class="text-green-700 font-bold">{{ $data['kegiatan'] }}</span>
                                    </li>
                                </ul>
                                
                                {{-- Total Estimasi --}}
                                <div class="mt-6 bg-yellow-50 p-4 rounded-xl border border-yellow-100">
                                    <p class="text-center text-sm text-yellow-800 font-semibold mb-1">Estimasi Total Biaya Awal</p>
                                    <p class="text-center text-2xl font-bold text-yellow-600">
                                        {{-- Rumus hitungan kasar manual untuk tampilan saja --}}
                                        Hubungi Admin
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- CARD 2: BIAYA BULANAN & FASILITAS --}}
                        <div class="space-y-6">
                            
                            {{-- SPP --}}
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300">
                                <div class="bg-yellow-400 text-green-900 p-6 text-center">
                                    <h3 class="text-xl font-bold uppercase tracking-wider">SPP Bulanan</h3>
                                    <p class="text-green-800 text-sm">Biaya Pendidikan Rutin</p>
                                </div>
                                <div class="p-8 text-center">
                                    <span class="text-4xl font-extrabold text-green-900">{{ $data['spp'] }}</span>
                                    <span class="text-gray-500">/ bulan</span>
                                    <p class="text-sm text-gray-400 mt-2">*Sudah termasuk biaya makan siang (jika ada)</p>
                                </div>
                            </div>

                            {{-- Fasilitas --}}
                            <div class="bg-white rounded-2xl shadow-md border-l-4 border-green-600 p-6">
                                <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                                    Fasilitas Unggulan
                                </h4>
                                <ul class="space-y-2">
                                    @foreach($data['fasilitas'] as $fasilitas)
                                        <li class="flex items-center gap-3 text-gray-600">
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
                        <a href="https://wa.me/6281234567890" class="inline-flex items-center gap-2 mt-4 px-6 py-2 bg-green-100 text-green-700 rounded-full hover:bg-green-200 transition font-bold text-sm">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            Tanya via WhatsApp
                        </a>
                    </div>

                </div>
            @endforeach

        </div>
    </section>

    @include('components.footer')

    {{-- SCRIPT LOGIC (Sama dengan Prestasi tapi disesuaikan default-nya) --}}
    @push('scripts')
    <script>
        // ==========================
        // LOGIC TAB
        // ==========================
        function openTab(tabName) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            
            // Reset buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
                btn.classList.add('text-gray-600', 'border-transparent', 'hover:bg-green-50');
            });

            // Show selected content
            const content = document.getElementById('content-' + tabName);
            content.classList.remove('hidden');

            // Active Button
            const activeBtn = document.getElementById('tab-' + tabName);
            activeBtn.classList.remove('text-gray-600', 'border-transparent', 'hover:bg-green-50');
            activeBtn.classList.add('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
        }

        // Default Tab Load (Start from RA)
        document.addEventListener('DOMContentLoaded', () => {
            openTab('ra'); 
        });
    </script>

    <style>
        /* Animasi Fade In Tab */
        .tab-content { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush

@endsection