@extends('layouts.app')

@php
    $title = 'Struktur Organisasi - TK Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section (TIDAK BERUBAH) --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/profil-foto/bg-tk.jpg') }}');">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/90 to-teal-700/80"></div>
        
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4" data-aos="fade-up">
                Struktur Organisasi TK
            </h1>
            <p class="text-lg md:text-xl mb-2" data-aos="fade-up" data-aos-delay="100">
                TK Khairul Imam
            </p>
            <p class="text-sm uppercase tracking-widest text-yellow-300 font-semibold" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > TK > Struktur Unit
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: STRUKTUR ORGANISASI TK --}}
    <section class="py-20 bg-gradient-to-b from-gray-50 to-white relative">
        <div class="max-w-7xl mx-auto px-6 md:px-10">

            {{-- Header Bagan --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-10 py-4 rounded-2xl shadow-xl">
                    <h2 class="text-2xl md:text-3xl font-bold uppercase tracking-wide">
                        Struktur Organisasi TK
                    </h2>
                </div>
            </div>

            {{-- Level 1: Kepala Sekolah --}}
            <div class="flex justify-center mb-12" data-aos="fade-up" data-aos-delay="100">
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-emerald-600 to-teal-800 text-white p-8 rounded-3xl shadow-2xl border-4 border-white max-w-lg transform transition hover:-translate-y-1 duration-300">
                        <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-8">
                            
                            {{-- FOTO KEPALA SEKOLAH (DIPERBESAR) --}}
                            <div class="relative group flex-shrink-0">
                                <div class="absolute -inset-1 bg-white/30 rounded-full blur opacity-50 group-hover:opacity-100 transition duration-500"></div>
                                <img src="{{ asset('images/profil-foto/heny.jpg') }}" 
                                     alt="Heny Hanifah" 
                                     onclick="openModal(this.src, 'Heny Hanifah, S.Pd.I', 'Kepala Sekolah')"
                                     class="relative w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg object-cover cursor-pointer hover:scale-105 transition-transform duration-300">
                                <div class="absolute bottom-1 right-1 bg-yellow-400 text-emerald-900 p-1.5 rounded-full shadow pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </div>
                            </div>

                            <div class="text-center md:text-left">
                                <div class="bg-white/20 backdrop-blur-sm rounded-full px-4 py-1 mb-3 inline-block shadow-inner">
                                    <p class="text-xs font-bold uppercase tracking-widest">Kepala Sekolah</p>
                                </div>
                                <h3 class="text-2xl font-bold leading-tight">Heny Hanifah, S.Pd.I</h3>
                                <p class="text-sm opacity-90 mt-2 font-mono bg-black/20 inline-block px-2 py-0.5 rounded">NUPTK: 1860770671220002</p>
                            </div>
                        </div>
                    </div>
                    {{-- Garis ke bawah --}}
                    <div class="absolute left-1/2 -translate-x-1/2 w-1.5 h-12 bg-gradient-to-b from-teal-700 to-emerald-500 -z-10 -bottom-12"></div>
                </div>
            </div>

            {{-- Garis Horizontal Penghubung --}}
            <div class="relative h-10 mb-10" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute top-0 left-0 right-0 flex justify-center">
                    <div class="w-full max-w-6xl h-1 bg-emerald-300 rounded-full"></div>
                </div>
                {{-- Konektor ke bawah --}}
                <div class="absolute top-0 left-[16%] w-1 h-8 bg-emerald-300"></div> {{-- Kiri --}}
                <div class="absolute top-0 left-[50%] -translate-x-1/2 w-1 h-8 bg-emerald-300"></div> {{-- Tengah --}}
                <div class="absolute top-0 right-[16%] w-1 h-8 bg-emerald-300"></div> {{-- Kanan --}}
            </div>

            {{-- Grid Guru dan Staff --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto" data-aos="fade-up" data-aos-delay="300">

                {{-- KOLOM KIRI: Guru Kelas B --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-emerald-800 uppercase border-b-2 border-emerald-200 pb-2 mb-4">Guru Kelas B</h3>

                    {{-- Card 1: Lia Paramita --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-emerald-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/lia.jpg') }}" 
                                 onclick="openModal(this.src, 'Lia Faramita, S.Pd', 'Guru Kelas B')"
                                 class="w-20 h-20 rounded-full border-4 border-emerald-50 object-cover cursor-pointer hover:scale-110 hover:border-emerald-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Kelas B</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Lia Faramita, S.Pd</p>
                                <p class="text-sm text-emerald-600 font-medium mt-1">S1 - PAI</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 2: Sri Rahayu --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-emerald-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/sri.jpg') }}" 
                                 onclick="openModal(this.src, 'Sri Rahayu, S.Pd.,Gr', 'Guru Kelas B')"
                                 class="w-20 h-20 rounded-full border-4 border-emerald-50 object-cover cursor-pointer hover:scale-110 hover:border-emerald-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Kelas B</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Sri Rahayu, S.Pd.,Gr</p>
                                <p class="text-[10px] text-gray-400 font-mono mt-0.5">NUPTK: 2043770671130133</p>
                                <p class="text-sm text-emerald-600 font-medium mt-1">S1 - PG PAUD</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 3: Trisna Maya Nindita --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-emerald-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/trisna.jpg') }}" 
                                 onclick="openModal(this.src, 'Trisna Maya Nindita, S.Pd', 'Guru Kelas B')"
                                 class="w-20 h-20 rounded-full border-4 border-emerald-50 object-cover cursor-pointer hover:scale-110 hover:border-emerald-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Kelas B</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Trisna Maya Nindita, S.Pd</p>
                                <p class="text-sm text-emerald-600 font-medium mt-1">S1 - PAI</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM TENGAH: Guru Kelas A & Ekstrakurikuler --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-teal-800 uppercase border-b-2 border-teal-200 pb-2 mb-4">Guru Kelas A & Ekskul</h3>

                    {{-- Card 4: Devi Herna Ningsih --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-teal-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/devi.jpg') }}" 
                                 onclick="openModal(this.src, 'Devi Herna Ningsih, S.Pd', 'Guru Kelas A')"
                                 class="w-20 h-20 rounded-full border-4 border-teal-50 object-cover cursor-pointer hover:scale-110 hover:border-teal-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Kelas A</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Devi Herna Ningsih, S.Pd</p>
                                <p class="text-sm text-teal-600 font-medium mt-1">S1 - Bhs. Indonesia</p>
                                <span class="text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded mt-1 inline-block">Ekskul Mewarnai</span>
                            </div>
                        </div>
                    </div>

                    {{-- Card 5: Anggita Azzahra --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-teal-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/anggita.jpg') }}" 
                                 onclick="openModal(this.src, 'Anggita Azzahra S, S.IP', 'Guru Kelas A')"
                                 class="w-20 h-20 rounded-full border-4 border-teal-50 object-cover cursor-pointer hover:scale-110 hover:border-teal-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-teal-100 text-teal-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Kelas A</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Anggita Azzahra S, S.IP</p>
                                <p class="text-sm text-teal-600 font-medium mt-1">S1 - Ilmu Perpustakaan</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 8: Fitriani --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-cyan-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/fitriani.jpg') }}" 
                                 onclick="openModal(this.src, 'Fitriani, S.Pd', 'Guru Ekstrakurikuler')"
                                 class="w-20 h-20 rounded-full border-4 border-cyan-50 object-cover cursor-pointer hover:scale-110 hover:border-cyan-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-cyan-100 text-cyan-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Guru Ekskul</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Fitriani, S.Pd</p>
                                <p class="text-sm text-cyan-600 font-medium mt-1">S1 - MPI</p>
                                <span class="text-[10px] bg-cyan-50 text-cyan-800 px-2 py-0.5 rounded mt-1 inline-block">Ekskul Tahfidz</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: Guru Bhs Inggris, Tari & Staff --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-bold text-blue-800 uppercase border-b-2 border-blue-200 pb-2 mb-4">Guru Mapel & Staff</h3>

                    {{-- Card 7: Lara Mauriza --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-blue-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/lara.jpg') }}" 
                                 onclick="openModal(this.src, 'Lara Mauriza, S.Pd', 'Guru Bahasa Inggris')"
                                 class="w-20 h-20 rounded-full border-4 border-blue-50 object-cover cursor-pointer hover:scale-110 hover:border-blue-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Bhs. Inggris</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Lara Mauriza, S.Pd</p>
                                <p class="text-sm text-blue-600 font-medium mt-1">S1 - Bhs. Inggris</p>
                                <span class="text-[10px] bg-blue-50 text-blue-800 px-2 py-0.5 rounded mt-1 inline-block">Ekskul English</span>
                            </div>
                        </div>
                    </div>

                    {{-- Card 13: Suci Aprillia --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-violet-100 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/suci.jpg') }}" 
                                 onclick="openModal(this.src, 'Suci Aprillia, S.Pd', 'Guru Ekstrakurikuler')"
                                 class="w-20 h-20 rounded-full border-4 border-violet-50 object-cover cursor-pointer hover:scale-110 hover:border-violet-200 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-violet-100 text-violet-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Guru Ekskul</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Suci Aprillia, S.Pd</p>
                                <p class="text-sm text-violet-600 font-medium mt-1">S1 - Seni Pertunjukan</p>
                                <span class="text-[10px] bg-violet-50 text-violet-800 px-2 py-0.5 rounded mt-1 inline-block">Ekskul Tari</span>
                            </div>
                        </div>
                    </div>

                    {{-- Card 11: Afrizal --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/afrizal.jpg') }}" 
                                 onclick="openModal(this.src, 'Afrizal, S. Kom', 'Operator')"
                                 class="w-20 h-20 rounded-full border-4 border-gray-100 object-cover cursor-pointer hover:scale-110 hover:border-gray-300 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-gray-100 text-gray-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Operator</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Afrizal, S. Kom</p>
                                <p class="text-sm text-gray-600 font-medium mt-1">S1 - Komputer</p>
                            </div>
                        </div>
                    </div>

                    {{-- Card 16: Mutia Dewi --}}
                    <div class="bg-white p-5 rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <img src="{{ asset('images/profil-foto/mutia.jpg') }}" 
                                 onclick="openModal(this.src, 'Mutia Dewi, S.Kom', 'Tata Usaha')"
                                 class="w-20 h-20 rounded-full border-4 border-gray-100 object-cover cursor-pointer hover:scale-110 hover:border-gray-300 transition-all duration-300 shadow-sm">
                            <div>
                                <div class="bg-gray-100 text-gray-800 text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block">Tata Usaha</div>
                                <p class="text-lg font-bold text-gray-800 leading-tight">Mutia Dewi, S.Kom</p>
                                <p class="text-sm text-gray-600 font-medium mt-1">S1 - Komputer</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- MODAL (POPUP GAMBAR) --}}
    <div id="photoModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        {{-- Overlay Gelap Blur --}}
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

            {{-- Trik untuk centering --}}
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            {{-- Konten Modal --}}
            <div class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                
                {{-- Tombol Close --}}
                <div class="absolute top-3 right-3 z-10">
                    <button type="button" onclick="closeModal()" class="bg-black/50 text-white rounded-full p-2 hover:bg-black/70 transition focus:outline-none shadow-lg">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Gambar Besar --}}
                <div class="bg-gray-100 flex justify-center p-8">
                    <img id="modalImage" src="" alt="Foto Profil" class="w-64 h-64 rounded-full object-cover border-4 border-white shadow-xl ring-4 ring-emerald-500/20">
                </div>

                {{-- Informasi Teks --}}
                <div class="bg-white px-6 pt-5 pb-8 sm:p-8 text-center">
                    <h3 class="text-2xl leading-tight font-bold text-gray-900 mb-2" id="modalName">Nama Guru</h3>
                    <p class="text-sm font-bold text-emerald-600 uppercase tracking-widest bg-emerald-50 inline-block px-4 py-1 rounded-full border border-emerald-100" id="modalTitle">Jabatan</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer (TIDAK BERUBAH) --}}
    @include('components.footer')

    {{-- SCRIPT SEDERHANA UNTUK MODAL --}}
    <script>
        function openModal(imageSrc, name, title) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalName').innerText = name;
            document.getElementById('modalTitle').innerText = title;
            
            const modal = document.getElementById('photoModal');
            modal.classList.remove('hidden');
            // Animasi masuk sederhana
            const content = modal.querySelector('div.transform');
            content.classList.add('scale-100', 'opacity-100');
            content.classList.remove('scale-95', 'opacity-0');
        }

        function closeModal() {
            const modal = document.getElementById('photoModal');
            modal.classList.add('hidden');
        }

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeModal();
            }
        });
    </script>

@endsection