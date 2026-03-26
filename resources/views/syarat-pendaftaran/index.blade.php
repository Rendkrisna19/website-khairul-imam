{{-- resources/views/pmb/syarat.blade.php --}}
@extends('layouts.app')

@section('title', 'Syarat Pendaftaran — Khairul Imam Islamic School')

@section('content')
<section class="bg-green-50 min-h-screen">
    
    {{-- Hero Section / Header --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/85"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4" data-aos="fade-down">Syarat Pendaftaran</h1>
            <p class="text-sm uppercase tracking-widest text-yellow-400 font-semibold" data-aos="fade-up" data-aos-delay="100">
                BERANDA &rsaquo; SYARAT PENDAFTARAN
            </p>
        </div>
    </section>

    {{-- Konten Utama --}}
    <div class="max-w-7xl mx-auto px-6 py-16 grid lg:grid-cols-2 gap-12 items-start">
        
        {{-- Kolom Kiri: Daftar Syarat --}}
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100" data-aos="fade-right">
            <div class="mb-6 border-l-4 border-[#064E2E] pl-4">
                <h2 class="text-2xl md:text-3xl font-bold text-[#0B0F0E]">Berkas Persyaratan</h2>
                <p class="text-gray-500 text-sm mt-1">Mohon lengkapi dokumen fisik (Hardcopy) berikut:</p>
            </div>

            {{-- List Syarat Sesuai Gambar --}}
            <ul class="space-y-4">
                
                {{-- Item 1: Ijazah --}}
                <li class="flex items-start group">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-[#064E2E] rounded-full flex items-center justify-center mr-4 mt-1 group-hover:bg-[#064E2E] group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium text-lg">Fotocopy Ijazah / SKTL</p>
                        <p class="text-gray-500 text-sm">Surat Keterangan Tanda Lulus (Bisa Menyusul) - <span class="font-bold text-[#064E2E]">2 Lembar</span></p>
                    </div>
                </li>

                {{-- Item 2: NISN --}}
                <li class="flex items-start group">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-[#064E2E] rounded-full flex items-center justify-center mr-4 mt-1 group-hover:bg-[#064E2E] group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium text-lg">Fotocopy NISN</p>
                        <p class="text-gray-500 text-sm">Nomor Induk Siswa Nasional - <span class="font-bold text-[#064E2E]">2 Lembar</span></p>
                    </div>
                </li>

                {{-- Item 3: KK --}}
                <li class="flex items-start group">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-[#064E2E] rounded-full flex items-center justify-center mr-4 mt-1 group-hover:bg-[#064E2E] group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium text-lg">Fotocopy Kartu Keluarga (KK)</p>
                        <p class="text-gray-500 text-sm">Kartu Keluarga Terbaru - <span class="font-bold text-[#064E2E]">2 Lembar</span></p>
                    </div>
                </li>

                {{-- Item 4: Akta --}}
                <li class="flex items-start group">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-[#064E2E] rounded-full flex items-center justify-center mr-4 mt-1 group-hover:bg-[#064E2E] group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium text-lg">Fotocopy Akta Kelahiran</p>
                        <p class="text-gray-500 text-sm">Dokumen resmi kependudukan - <span class="font-bold text-[#064E2E]">2 Lembar</span></p>
                    </div>
                </li>

                {{-- Item 5: Pas Photo --}}
                <li class="flex items-start group">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-[#064E2E] rounded-full flex items-center justify-center mr-4 mt-1 group-hover:bg-[#064E2E] group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium text-lg">Pas Photo 3x4 Berwarna</p>
                        <p class="text-gray-500 text-sm">Latar Merah atau Biru - <span class="font-bold text-[#064E2E]">2 Lembar</span></p>
                    </div>
                </li>

                {{-- Item 6: Materai --}}
                <li class="flex items-start group">
                    <div class="flex-shrink-0 w-8 h-8 bg-green-100 text-[#064E2E] rounded-full flex items-center justify-center mr-4 mt-1 group-hover:bg-[#064E2E] group-hover:text-white transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium text-lg">Materai 10.000</p>
                        <p class="text-gray-500 text-sm">Diserahkan saat pemberkasan - <span class="font-bold text-[#064E2E]">4 Lembar</span></p>
                    </div>
                </li>

            </ul>

            <div class="mt-8 border-t border-gray-100 pt-6">
                <a href="{{ url('/alur-pendaftaran') }}" class="inline-flex items-center justify-center w-full md:w-auto bg-[#064E2E] text-white px-8 py-3 rounded-full hover:bg-yellow-500 hover:text-[#064E2E] transition duration-300 font-bold shadow-lg">
                    Lihat Alur Pendaftaran
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Kolom Kanan: Gambar --}}
        <div class="hidden md:block sticky top-24" data-aos="fade-left">
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition duration-500">
                <img src="{{ asset('images/images2.png') }}" alt="Syarat Pendaftaran Khairul Imam" class="w-full h-auto object-cover">
                
                {{-- Card Info Overlay --}}
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-[#064E2E] to-transparent p-6 pt-20">
                    <p class="text-white font-bold text-lg">Penerimaan Peserta Didik Baru</p>
                    <p class="text-green-100 text-sm">Mari bergabung bersama keluarga besar Khairul Imam Islamic School.</p>
                </div>
            </div>

            {{-- Kotak Kontak Bantuan --}}
            <div class="mt-8 bg-[#064E2E] text-white p-6 rounded-xl shadow-lg">
                <h3 class="font-bold text-xl mb-2">Butuh Bantuan?</h3>
                <p class="text-green-100 text-sm mb-4">Jika ada pertanyaan mengenai berkas persyaratan, silakan hubungi panitia PPDB.</p>
                <a href="https://wa.me/6282274786151" target="_blank" class="flex items-center gap-2 text-yellow-400 font-bold hover:underline">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
        
    </div>
</section>

@include('components.footer')
@endsection