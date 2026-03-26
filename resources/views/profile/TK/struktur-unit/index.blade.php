@extends('layouts.app')

@php
    $title = 'Struktur Organisasi - TK Swasta Islam Terpadu Khairul Imam';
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
                TK Swasta Islam Terpadu Khairul Imam
            </p>
            <p class="text-sm uppercase tracking-widest text-yellow-300 font-semibold" data-aos="fade-up" data-aos-delay="200">
                Beranda > Profil > TK > Struktur Unit
            </p>
        </div>
    </section>

    {{-- KONTEN UTAMA: BAGAN STRUKTUR --}}
    <section class="py-20 bg-gray-50 relative">
        <div class="max-w-7xl mx-auto px-4 md:px-6">

            {{-- JUDUL BAGAN (DIMODIFIKASI) --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-block bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-12 py-5 rounded-3xl shadow-xl border-4 border-white">
                    <h2 class="text-2xl md:text-3xl font-bold uppercase tracking-wide leading-tight">
                        STRUKTUR ORGANISASI <br>
                        <span class="text-yellow-300">TK SWASTA ISLAM TERPADU KHAIRUL IMAM</span>
                    </h2>
                </div>
            </div>

            {{-- CONTAINER UTAMA --}}
            <div class="flex flex-col items-center gap-10 relative z-10">

                {{-- LEVEL 1: KETUA YAYASAN --}}
                <div class="w-full flex justify-center relative" data-aos="fade-up">
                    <div class="bg-white p-6 rounded-2xl shadow-xl border-t-8 border-orange-400 w-full max-w-sm text-center transform hover:scale-105 transition duration-300 relative z-20">
                         <img src="{{ asset('images/profil-foto/khairul.jpg') }}" 
                              onclick="openModal(this.src, 'H. Khairul Imam', 'Ketua Yayasan Khairul Imam')"
                              onerror="this.style.display='none'" 
                              class="w-32 h-32 mx-auto rounded-full border-4 border-orange-100 shadow-lg object-cover cursor-pointer mb-4">
                        
                        <h3 class="text-xl font-bold text-gray-800">H. Khairul Imam</h3>
                        <div class="mt-2 inline-block bg-orange-100 text-orange-800 px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wide">
                            Ketua Yayasan Khairul Imam
                        </div>
                    </div>
                    {{-- Garis Utama Turun --}}
                    <div class="absolute left-1/2 -translate-x-1/2 -bottom-12 w-1 h-12 bg-gray-400 z-0"></div>
                </div>

                {{-- GARIS PENGHUBUNG LEVEL 1 KE LEVEL 2 (Bercabang ke Heny & Miftah) --}}
                <div class="relative w-full max-w-3xl h-8 -mt-6 mb-2 hidden md:block">
                    {{-- Garis Horizontal --}}
                    <div class="absolute top-0 left-1/4 right-1/4 h-1 bg-gray-400 rounded-full"></div>
                    {{-- Garis Turun Kiri (Heny) --}}
                    <div class="absolute top-0 left-1/4 w-1 h-8 bg-gray-400"></div>
                    {{-- Garis Turun Kanan (Miftah) --}}
                    <div class="absolute top-0 right-1/4 w-1 h-8 bg-gray-400"></div>
                    {{-- Garis Turun Tengah (Untuk lanjut ke bawah) --}}
                    <div class="absolute top-0 left-1/2 w-1 h-full bg-gray-400"></div>
                </div>

                {{-- LEVEL 2: KEPALA SEKOLAH & PENGAWAS UMUM --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 w-full max-w-4xl relative">
                    
                    {{-- 1. Heny Hanifah (Kiri) --}}
                    <div class="flex justify-center md:justify-end" data-aos="fade-right" data-aos-delay="100">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border-t-8 border-orange-400 w-full max-w-sm text-center transform hover:scale-105 transition duration-300 relative z-10">
                            <img src="{{ asset('images/profil-foto/heny.jpg') }}" 
                                 onclick="openModal(this.src, 'Heny Hanifah, S.Pd.I', 'Kepala Sekolah')"
                                 class="w-32 h-32 mx-auto rounded-full border-4 border-orange-100 shadow-lg object-cover cursor-pointer mb-4">
                            
                            <h3 class="text-xl font-bold text-gray-800">Heny Hanifah, S.Pd.I</h3>
                            <div class="mt-2 inline-block bg-orange-100 text-orange-800 px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wide">
                                Kepala Sekolah
                            </div>
                        </div>
                    </div>

                    {{-- 2. Miftah (Kanan) --}}
                    <div class="flex justify-center md:justify-start" data-aos="fade-left" data-aos-delay="150">
                        <div class="bg-white p-6 rounded-2xl shadow-xl border-t-8 border-orange-400 w-full max-w-sm text-center transform hover:scale-105 transition duration-300 relative z-10">
                            {{-- Asumsi nama file foto: miftah.jpg --}}
                            <img src="{{ asset('images/profil-foto/miftah.jpg') }}" 
                                 onclick="openModal(this.src, 'Miftah', 'Pengawas Umum')"
                                 onerror="this.style.display='none'"
                                 class="w-32 h-32 mx-auto rounded-full border-4 border-orange-100 shadow-lg object-cover cursor-pointer mb-4">
                            
                            <h3 class="text-xl font-bold text-gray-800">Miftah</h3>
                            <div class="mt-2 inline-block bg-orange-100 text-orange-800 px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wide">
                                Pengawas Umum
                            </div>
                        </div>
                    </div>

                </div>

                {{-- GARIS PENGHUBUNG LEVEL 2 ke LEVEL 3 --}}
                {{-- Diambil dari tengah-tengah antara Heny dan Miftah --}}
                <div class="relative w-full max-w-5xl h-8 -mt-4 mb-4 hidden md:block">
                     {{-- Garis Vertikal dari Level 2 ke Connector Horizontal Level 3 --}}
                     <div class="absolute left-1/2 -top-10 w-1 h-16 bg-gray-400"></div>
                     
                     {{-- Garis Horizontal Panjang untuk 3 Guru --}}
                     <div class="absolute bottom-0 left-[16.6%] right-[16.6%] h-1 bg-gray-400"></div>
                     
                     {{-- 3 Kaki Turun ke Guru --}}
                     <div class="absolute bottom-0 left-[16.6%] w-1 h-8 bg-gray-400"></div> {{-- Kiri --}}
                     <div class="absolute bottom-0 left-1/2 w-1 h-8 bg-gray-400"></div> {{-- Tengah --}}
                     <div class="absolute bottom-0 right-[16.6%] w-1 h-8 bg-gray-400"></div> {{-- Kanan --}}
                </div>

                {{-- LEVEL 3: BARIS GURU PERTAMA (Devi - Sri - Lia) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-6xl">
                    
                    {{-- 1. Devi Herna Ningsih --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/devi.jpg') }}" 
                                     onclick="openModal(this.src, 'Devi Herna Ningsih, S.Pd', 'Guru Kelas TK-A')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Guru Kelas TK-A</div>
                                <p class="text-lg font-bold text-gray-800">Devi Herna Ningsih, S.Pd</p>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Sri Rahayu --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="250">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/sri.jpg') }}" 
                                     onclick="openModal(this.src, 'Sri Rahayu, S.Pd', 'Guru Kelas TK-B')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Guru Kelas TK-B</div>
                                <p class="text-lg font-bold text-gray-800">Sri Rahayu, S.Pd</p>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Lia Faramita --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/lia.jpg') }}" 
                                     onclick="openModal(this.src, 'Lia Faramita, S.Pd', 'Guru Kelas TK-B')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Guru Kelas TK-B</div>
                                <p class="text-lg font-bold text-gray-800">Lia Faramita, S.Pd</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GARIS PENGHUBUNG LEVEL 3 ke LEVEL 4 --}}
                <div class="relative w-full max-w-6xl hidden md:block h-8 -my-6">
                    <div class="grid grid-cols-3 h-full">
                        <div class="flex justify-center"><div class="w-1 h-full bg-gray-400"></div></div>
                        <div class="flex justify-center"><div class="w-1 h-full bg-gray-400"></div></div>
                        <div class="flex justify-center"><div class="w-1 h-full bg-gray-400"></div></div>
                    </div>
                </div>

                {{-- LEVEL 4: BARIS GURU KEDUA (Anggita - Trisna - Lara) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-6xl mt-4">
                    
                    {{-- 4. Anggita Azzahra --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="350">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/anggita.jpg') }}" 
                                     onclick="openModal(this.src, 'Anggita Azzahra Sihotang, S.IP', 'Guru Kelas TK-A')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Guru Kelas TK-A</div>
                                <p class="text-lg font-bold text-gray-800">Anggita Azzahra Sihotang, S.IP</p>
                            </div>
                        </div>
                    </div>

                    {{-- 5. Trisna Maya --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="400">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/trisna.jpg') }}" 
                                     onclick="openModal(this.src, 'Trisna Maya Nindita, S.Pd.I', 'Guru Kelas TK-B')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Guru Kelas TK-B</div>
                                <p class="text-lg font-bold text-gray-800">Trisna Maya Nindita, S.Pd.I</p>
                            </div>
                        </div>
                    </div>

                    {{-- 6. Lara Mauriza --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="450">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/lara.jpg') }}" 
                                     onclick="openModal(this.src, 'Lara Mauriza, S.Pd', 'Guru Bahasa Inggris')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Guru Bahasa Inggris</div>
                                <p class="text-lg font-bold text-gray-800">Lara Mauriza, S.Pd</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GARIS PENGHUBUNG LEVEL 4 ke LEVEL 5 --}}
                <div class="relative w-full max-w-5xl h-8 -mt-2 mb-4 hidden md:block">
                     {{-- Garis dari Tengah Level 4 (Trisna) --}}
                     <div class="absolute left-1/2 -top-4 w-1 h-8 bg-gray-400"></div>
                     
                     {{-- Garis Horizontal --}}
                     <div class="absolute top-4 left-[16.6%] right-[16.6%] h-1 bg-gray-400"></div>
                     
                     {{-- Kaki Turun ke Staff --}}
                     <div class="absolute top-4 left-[16.6%] w-1 h-8 bg-gray-400"></div>
                     <div class="absolute top-4 left-1/2 w-1 h-8 bg-gray-400"></div>
                     <div class="absolute top-4 right-[16.6%] w-1 h-8 bg-gray-400"></div>
                </div>

                {{-- LEVEL 5: STAFF & SECURITY (Afrizal - Mutia - Rizky) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-6xl">
                    
                    {{-- 7. Afrizal --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="500">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/afrizal.jpg') }}" 
                                     onclick="openModal(this.src, 'Afrizal, S.Kom.,Gr', 'Operator Sekolah')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Operator Sekolah</div>
                                <p class="text-lg font-bold text-gray-800">Afrizal, S.Kom.,Gr</p>
                            </div>
                        </div>
                    </div>

                    {{-- 8. Mutia Dewi --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="550">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/mutia.jpg') }}" 
                                     onclick="openModal(this.src, 'Mutia Dewi, S.Kom', 'Administrasi TK')"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Administrasi TK</div>
                                <p class="text-lg font-bold text-gray-800">Mutia Dewi, S.Kom</p>
                            </div>
                        </div>
                    </div>

                    {{-- 9. Muhammad Rizky --}}
                    <div class="flex justify-center" data-aos="fade-up" data-aos-delay="600">
                        <div class="bg-white p-5 rounded-xl shadow-lg border-l-4 border-yellow-400 w-full max-w-xs hover:shadow-2xl transition duration-300">
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/profil-foto/rizky.jpg') }}" 
                                     onclick="openModal(this.src, 'Muhammad Rizky', 'Keamanan / Satpam')"
                                     onerror="this.style.display='none'"
                                     class="w-24 h-24 rounded-full border-4 border-yellow-50 object-cover cursor-pointer hover:scale-110 transition-transform mb-3">
                                <div class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded mb-2 inline-block uppercase">Keamanan / Satpam</div>
                                <p class="text-lg font-bold text-gray-800">Muhammad Rizky</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- MODAL (TIDAK BERUBAH) --}}
    <div id="photoModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full">
                <div class="absolute top-3 right-3 z-10">
                    <button type="button" onclick="closeModal()" class="bg-black/50 text-white rounded-full p-2 hover:bg-black/70 transition focus:outline-none shadow-lg">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="bg-gray-100 flex justify-center p-8">
                    <img id="modalImage" src="" alt="Foto Profil" class="w-64 h-64 rounded-full object-cover border-4 border-white shadow-xl ring-4 ring-emerald-500/20">
                </div>
                <div class="bg-white px-6 pt-5 pb-8 sm:p-8 text-center">
                    <h3 class="text-2xl leading-tight font-bold text-gray-900 mb-2" id="modalName">Nama Guru</h3>
                    <p class="text-sm font-bold text-emerald-600 uppercase tracking-widest bg-emerald-50 inline-block px-4 py-1 rounded-full border border-emerald-100" id="modalTitle">Jabatan</p>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')

    <script>
        function openModal(imageSrc, name, title) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('modalName').innerText = name;
            document.getElementById('modalTitle').innerText = title;
            const modal = document.getElementById('photoModal');
            modal.classList.remove('hidden');
            const content = modal.querySelector('div.transform');
            content.classList.add('scale-100', 'opacity-100');
            content.classList.remove('scale-95', 'opacity-0');
        }
        function closeModal() {
            const modal = document.getElementById('photoModal');
            modal.classList.add('hidden');
        }
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") closeModal();
        });
    </script>

@endsection