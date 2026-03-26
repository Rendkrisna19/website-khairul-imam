@extends('layouts.app')

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-gradient-to-r from-[#064E2E]/95 to-[#0B7A42]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 animate-fade-in-up">Alur Pendaftaran</h1>
            <p class="text-sm md:text-base uppercase tracking-widest text-brand-yellow font-semibold mb-6">
                BERANDA > ALUR PENDAFTARAN
            </p>
            <p class="max-w-2xl mx-auto text-green-100 text-lg">
                Ikuti langkah-langkah mudah berikut untuk bergabung menjadi bagian dari keluarga besar Khairul Imam.
            </p>
        </div>
        {{-- Hiasan Gelombang Bawah --}}
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none rotate-180">
            <svg class="relative block w-[calc(100%+1.3px)] h-[60px]" data-name="Layer 1"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M1200 120L0 16.48 0 0 1200 0 1200 120z" class="fill-gray-50"></path>
            </svg>
        </div>
    </section>

    {{-- KONTEN ALUR PENDAFTARAN (ROADMAP STYLE) --}}
    <section class="py-16 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- TAB SWITCHER (Online / Offline) --}}
            <div class="flex justify-center mb-16" data-aos="fade-up">
                <div class="bg-white p-1.5 rounded-full shadow-lg border border-gray-200 inline-flex relative">
                    <div class="w-full h-full absolute inset-0 flex">
                        <div id="tab-bg"
                            class="w-1/2 bg-[#0B7A42] rounded-full transition-all duration-300 ease-in-out transform translate-x-0">
                        </div>
                    </div>
                    <button onclick="switchTab('online')" id="btn-online"
                        class="relative z-10 px-8 py-3 rounded-full text-sm md:text-base font-bold transition-colors duration-300 text-white w-40 flex items-center justify-center gap-2">
                        <i class="fas fa-laptop"></i> Online
                    </button>
                    <button onclick="switchTab('offline')" id="btn-offline"
                        class="relative z-10 px-8 py-3 rounded-full text-sm md:text-base font-bold transition-colors duration-300 text-gray-600 w-40 flex items-center justify-center gap-2">
                        <i class="fas fa-building"></i> Offline
                    </button>
                </div>
            </div>

            {{-- MODE ONLINE (ROADMAP) --}}
            <div id="content-online" class="transition-opacity duration-500 opacity-100 block">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-[#064E2E] mb-2">Peta Perjalanan Pendaftaran Online</h2>
                    <p class="text-gray-600 text-lg">Praktis, cepat, dan bisa dilakukan dari mana saja.</p>
                </div>

                <div class="relative">
                      {{-- Connecting Line (Garis Jalan Berkelok) --}}
                      <div class="hidden lg:block absolute top-0 left-1/2 -translate-x-1/2 w-[80%] h-full -z-10">
                        <svg width="100%" height="100%" viewBox="0 0 800 400" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="h-full">
                            <path d="M100,50 C250,50 250,150 400,150 C550,150 550,50 700,50" stroke="#dcfce7" stroke-width="8" stroke-linecap="round" stroke-dasharray="20 20" class="roadmap-path"/>
                            <path d="M700,50 C850,50 850,250 700,250 C550,250 550,350 400,350 C250,350 250,250 100,250" stroke="#dcfce7" stroke-width="8" stroke-linecap="round" stroke-dasharray="20 20" class="roadmap-path-reverse"/>
                        </svg>
                      </div>
                      
                      {{-- Grid Langkah Online --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-y-20 relative z-10 px-4 lg:px-0">
                        
                        {{-- Step 1 --}}
                        <div class="roadmap-item flex flex-col items-center text-center group">
                            <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-green-100 rounded-[30%_70%_70%_30%/30%_30%_70%_70%] rotate-45 group-hover:rotate-90 transition-all duration-500 group-hover:bg-[#0B7A42]"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-desktop text-4xl text-[#0B7A42] group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-sm font-bold text-[#064E2E] shadow-md border-2 border-white z-20">1</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Akses Website</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-[#0B7A42] max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Buka laman <a href="https://sit-khairulimam.sch.id" class="text-blue-600 hover:underline font-medium">ppdb.khairulimam.sch.id</a> dan buat akun pendaftaran baru.
                                </p>
                            </div>
                        </div>

                        {{-- Step 2 --}}
                        <div class="roadmap-item flex flex-col items-center text-center group lg:mt-16">
                             <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-green-100 rounded-[50%_50%_40%_60%/50%_40%_60%_50%] -rotate-12 group-hover:rotate-12 transition-all duration-500 group-hover:bg-[#0B7A42]"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-money-check-alt text-4xl text-[#0B7A42] group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-sm font-bold text-[#064E2E] shadow-md border-2 border-white z-20">2</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Pembayaran</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-[#0B7A42] max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Transfer Biaya pendaftaran dan <strong>Uang Pangkal 50%</strong> via Rekening Yayasan:<br>
                                    <strong>Bank Mandiri 1050044669939</strong><br>
                                   
                                </p>
                            </div>
                        </div>

                        {{-- Step 3 --}}
                        <div class="roadmap-item flex flex-col items-center text-center group">
                            <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-green-100 rounded-[40%_60%_60%_40%/60%_50%_50%_40%] rotate-90 group-hover:rotate-180 transition-all duration-500 group-hover:bg-[#0B7A42]"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-[#0B7A42] group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-sm font-bold text-[#064E2E] shadow-md border-2 border-white z-20">3</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Lengkapi Data</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-[#0B7A42] max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Login kembali, isi biodata lengkap dan unggah persyaratan digital: <strong>Fotocopy KK, Akta, Pas Photo 3x4, NISN, & Ijazah</strong>.
                                </p>
                            </div>
                        </div>

                        {{-- Step 4 --}}
                        <div class="roadmap-item flex flex-col items-center text-center group lg:mt-16">
                            <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-green-100 rounded-[70%_30%_30%_70%/50%_50%_50%_50%] -rotate-45 group-hover:rotate-0 transition-all duration-500 group-hover:bg-[#0B7A42]"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-clipboard-list text-4xl text-[#0B7A42] group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-sm font-bold text-[#064E2E] shadow-md border-2 border-white z-20">4</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Ujian Seleksi</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-[#0B7A42] max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Cetak kartu ujian dari website dan ikuti tes (Akademik & Al-Qur'an) sesuai jadwal.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- MODE OFFLINE (ROADMAP) --}}
            <div id="content-offline" class="hidden transition-opacity duration-500 opacity-0">
                 <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-yellow-700 mb-2">Peta Perjalanan Pendaftaran Offline</h2>
                    <p class="text-gray-600 text-lg">Datang langsung dan rasakan keramahan pelayanan kami.</p>
                </div>

                <div class="relative">
                      {{-- Connecting Line (Garis Jalan Berkelok - Offline) --}}
                      <div class="hidden lg:block absolute top-0 left-1/2 -translate-x-1/2 w-[80%] h-full -z-10">
                        <svg width="100%" height="100%" viewBox="0 0 800 400" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="h-full">
                            <path d="M100,50 C250,50 250,150 400,150 C550,150 550,50 700,50" stroke="#fef3c7" stroke-width="8" stroke-linecap="round" stroke-dasharray="20 20" class="roadmap-path-yellow"/>
                            <path d="M700,50 C850,50 850,250 700,250 C550,250 550,350 400,350 C250,350 250,250 100,250" stroke="#fef3c7" stroke-width="8" stroke-linecap="round" stroke-dasharray="20 20" class="roadmap-path-yellow-reverse"/>
                        </svg>
                      </div>

                    {{-- Grid Langkah Offline --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-y-20 relative z-10 px-4 lg:px-0">
                        
                        {{-- Step 1 (Offline) --}}
                        <div class="roadmap-item flex flex-col items-center text-center group">
                            <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-yellow-100 rounded-[30%_70%_70%_30%/30%_30%_70%_70%] rotate-45 group-hover:rotate-90 transition-all duration-500 group-hover:bg-yellow-500"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-school text-4xl text-yellow-600 group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-[#0B7A42] rounded-full flex items-center justify-center text-sm font-bold text-white shadow-md border-2 border-white z-20">1</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Kunjungi Sekolah</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-yellow-500 max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Datang ke <strong>Front Office</strong> Sekolah pada jam kerja (Senin-Sabtu, 08.00 - 14.00 WIB).
                                </p>
                            </div>
                        </div>

                        {{-- Step 2 (Offline) --}}
                        <div class="roadmap-item flex flex-col items-center text-center group lg:mt-16">
                             <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-yellow-100 rounded-[50%_50%_40%_60%/50%_40%_60%_50%] -rotate-12 group-hover:rotate-12 transition-all duration-500 group-hover:bg-yellow-500"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-hand-holding-usd text-4xl text-yellow-600 group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-[#0B7A42] rounded-full flex items-center justify-center text-sm font-bold text-white shadow-md border-2 border-white z-20">2</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Registrasi</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-yellow-500 max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Lakukan pembayaran Biaya pendaftaran dan <strong>Uang Pangkal 50%</strong> secara tunai di loket pembayaran sekolah.
                                </p>
                            </div>
                        </div>

                        {{-- Step 3 (Offline) --}}
                        <div class="roadmap-item flex flex-col items-center text-center group">
                            <div class="relative w-24 h-24 mb-6">
                                <div class="absolute inset-0 bg-yellow-100 rounded-[40%_60%_60%_40%/60%_50%_50%_40%] rotate-90 group-hover:rotate-180 transition-all duration-500 group-hover:bg-yellow-500"></div>
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-file-signature text-4xl text-yellow-600 group-hover:text-white transition-colors duration-300"></i>
                                </div>
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-[#0B7A42] rounded-full flex items-center justify-center text-sm font-bold text-white shadow-md border-2 border-white z-20">3</div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Isi & Serahkan</h3>
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-yellow-500 max-w-xs">
                                <p class="text-sm text-gray-600 leading-relaxed text-left">
                                    Isi formulir manual & serahkan berkas fisik (Masing-masing 2 Lembar):<br>
                                    - Fotocopy KK, Akta, NISN<br>
                                    - Fotocopy Ijazah (Menyusul)<br>
                                    - Pas Photo 3x4<br>
                                    - Materai 10.000 (4 Lembar)
                                </p>
                            </div>
                        </div>

                        {{-- Step 4 (MODIFIED: PELUNASAN [OFFLINE]) --}}
                        <div class="roadmap-item flex flex-col items-center text-center group lg:mt-16">
                            <div class="relative w-24 h-24 mb-6">
                                {{-- Background Blob --}}
                                <div class="absolute inset-0 bg-yellow-100 rounded-[60%_40%_30%_70%/60%_30%_70%_40%] rotate-12 group-hover:-rotate-12 transition-all duration-500 group-hover:bg-yellow-500 shadow-lg group-hover:shadow-yellow-500/50"></div>
                                {{-- Icon --}}
                                <div class="absolute inset-0 flex items-center justify-center z-10">
                                    <i class="fas fa-file-invoice-dollar text-4xl text-yellow-600 group-hover:text-white transition-colors duration-300 transform group-hover:scale-110"></i>
                                </div>
                                {{-- Number Badge --}}
                                <div class="absolute -top-2 -right-2 w-8 h-8 bg-[#0B7A42] rounded-full flex items-center justify-center text-sm font-bold text-white shadow-md border-2 border-white z-20">4</div>
                            </div>
                            
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Pelunasan</h3>
                            
                            <div class="bg-white p-4 rounded-2xl shadow-md border-b-4 border-yellow-500 max-w-xs transition-transform duration-300 group-hover:-translate-y-1">
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Lakukan <strong>pelunasan sisa pembayaran</strong> (Uang Pangkal & SPP Bulan Juli) secara tunai atau transfer sesuai arahan panitia.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- TAHAP AKHIR (Tes Kemampuan & Baju) --}}
            <div class="mt-24" data-aos="fade-up">
                 {{-- Panah Penghubung --}}
                 <div class="flex justify-center mb-8">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg border-4 border-green-100 z-20 animate-bounce">
                        <i class="fas fa-chevron-down text-3xl text-[#0B7A42]"></i>
                    </div>
                 </div>

                 {{-- Kotak Akhir --}}
                <div class="max-w-4xl mx-auto text-center relative z-10">
                    <div class="bg-gradient-to-r from-[#064E2E] to-[#0B7A42] text-white p-10 rounded-[3rem] shadow-2xl relative overflow-hidden transform hover:scale-[1.02] transition-transform duration-300">
                        {{-- Pattern Overlay --}}
                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-48 h-48 bg-white opacity-10 rounded-full blur-3xl"></div>
                        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-yellow-400 opacity-10 rounded-full blur-3xl animate-pulse"></div>
                        
                        {{-- Ikon --}}
                        <div class="w-28 h-28 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-6 backdrop-blur-sm">
                            {{-- Menggunakan ikon tshirt/baju --}}
                            <i class="fas fa-tshirt text-6xl text-yellow-300"></i>
                        </div>

                        {{-- JUDUL DAN DESKRIPSI YANG DIUBAH --}}
                        <h3 class="text-3xl font-bold mb-4 tracking-wide">🎉 Tahap Akhir: Tes Kemampuan & Pengambilan Baju</h3>
                        <p class="mb-8 text-green-50 text-lg max-w-2xl mx-auto leading-relaxed">
                            Selamat! Setelah dinyatakan <strong>LULUS</strong> seleksi, langkah terakhir adalah mengikuti tes pemetaan kemampuan siswa dan pengambilan seragam sekolah.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row justify-center gap-5">
                            <a href="#" class="inline-flex items-center justify-center gap-3 bg-yellow-400 hover:bg-yellow-500 text-[#064E2E] px-8 py-4 rounded-full font-bold shadow-lg transition-all hover:-translate-y-1">
                                <i class="fas fa-file-download text-xl"></i> Unduh Brosur PPDB
                            </a>
                            <a href="https://wa.me/6282274786151" target="_blank" class="inline-flex items-center justify-center gap-3 bg-white/10 hover:bg-white/20 border-2 border-white text-white px-8 py-4 rounded-full font-bold transition-all hover:-translate-y-1 backdrop-blur-sm">
                                <i class="fab fa-whatsapp text-xl"></i> Hubungi Panitia
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('components.footer')

    {{-- Script untuk Tab Switcher dan Animasi SVG Roadmap --}}
    <script>
        function switchTab(mode) {
            const bg = document.getElementById('tab-bg');
            const btnOnline = document.getElementById('btn-online');
            const btnOffline = document.getElementById('btn-offline');
            const contentOnline = document.getElementById('content-online');
            const contentOffline = document.getElementById('content-offline');

            if (mode === 'online') {
                // Style Tab Button
                bg.classList.remove('translate-x-full');
                bg.classList.add('bg-[#0B7A42]');
                btnOnline.classList.remove('text-gray-600');
                btnOnline.classList.add('text-white');
                btnOffline.classList.remove('text-white');
                btnOffline.classList.add('text-gray-600');

                // Content Visibility
                contentOffline.classList.add('opacity-0');
                setTimeout(() => {
                    contentOffline.classList.add('hidden');
                    contentOnline.classList.remove('hidden');
                    setTimeout(() => {
                        contentOnline.classList.remove('opacity-0');
                        // Trigger animasi SVG path
                        triggerSvgAnimation('.roadmap-path');
                        triggerSvgAnimation('.roadmap-path-reverse');
                    }, 50);
                }, 300);

            } else {
                // Style Tab Button
                bg.classList.add('translate-x-full');
                 bg.classList.remove('bg-[#0B7A42]');
                 bg.classList.add('bg-yellow-500');
                btnOffline.classList.remove('text-gray-600');
                btnOffline.classList.add('text-white');
                btnOnline.classList.remove('text-white');
                btnOnline.classList.add('text-gray-600');

                // Content Visibility
                contentOnline.classList.add('opacity-0');
                setTimeout(() => {
                    contentOnline.classList.add('hidden');
                    contentOffline.classList.remove('hidden');
                    setTimeout(() => {
                        contentOffline.classList.remove('opacity-0');
                         // Trigger animasi SVG path
                         triggerSvgAnimation('.roadmap-path-yellow');
                         triggerSvgAnimation('.roadmap-path-yellow-reverse');
                    }, 50);
                }, 300);
            }
        }

        // Fungsi sederhana untuk menganimasikan SVG Path (efek menggambar)
        function triggerSvgAnimation(selector) {
            const paths = document.querySelectorAll(selector);
            paths.forEach(path => {
                const length = path.getTotalLength();
                path.style.transition = 'none';
                path.style.strokeDasharray = length + ' ' + length;
                path.style.strokeDashoffset = length;
                path.getBoundingClientRect(); // Trigger layout
                path.style.transition = 'stroke-dashoffset 2s ease-in-out';
                path.style.strokeDashoffset = '0';
            });
        }

        // Trigger animasi saat halaman pertama kali dimuat (untuk tab default: Online)
        document.addEventListener('DOMContentLoaded', () => {
             setTimeout(() => {
                triggerSvgAnimation('.roadmap-path');
                triggerSvgAnimation('.roadmap-path-reverse');
            }, 500);
        });
    </script>

    {{-- Styles Tambahan untuk Bentuk Organik & Animasi --}}
    <style>
        /* Bentuk-bentuk organik untuk background ikon */
        .rounded-[30%_70%_70%_30%/30%_30%_70%_70%] { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        .rounded-[50%_50%_40%_60%/50%_40%_60%_50%] { border-radius: 50% 50% 40% 60% / 50% 40% 60% 50%; }
        .rounded-[40%_60%_60%_40%/60%_50%_50%_40%] { border-radius: 40% 60% 60% 40% / 60% 50% 50% 40%; }
        .rounded-[70%_30%_30%_70%/50%_50%_50%_50%] { border-radius: 70% 30% 30% 70% / 50% 50% 50% 50%; }
        .rounded-[60%_40%_30%_70%/60%_30%_70%_40%] { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
    </style>
@endsection