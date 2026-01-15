@extends('layouts.app')

@php
    $title = 'Kurikulum & Standar Kompetensi - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
   <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-brand-dark/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
Kurikulum Terpadu           
 <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
Membangun Generasi Cerdas & Berakhlak dari Usia Dini hingga Dewasa            </p>
        </div>
    </section>

    {{-- NAVIGASI 5 BIDANG (TABS) --}}
    <section class="sticky top-0 z-40 bg-white shadow-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            {{-- Scroll horizontal untuk mobile --}}
            <div class="flex overflow-x-auto md:justify-center gap-2 md:gap-4 py-4 px-2 no-scrollbar">
                
                {{-- 1. RA (Raudhatul Athfal) --}}
                <button onclick="openTab('ra')" id="tab-ra" 
                    class="tab-btn whitespace-nowrap px-5 py-2 md:px-6 md:py-3 rounded-full font-bold text-sm md:text-base text-gray-600 transition-all duration-300 border-2 border-transparent hover:bg-gray-50">
                    RA
                </button>

                {{-- 2. TK (Taman Kanak-kanak) --}}
                <button onclick="openTab('tk')" id="tab-tk" 
                    class="tab-btn whitespace-nowrap px-5 py-2 md:px-6 md:py-3 rounded-full font-bold text-sm md:text-base text-gray-600 transition-all duration-300 border-2 border-transparent hover:bg-gray-50">
                    TK ISLAM
                </button>

                {{-- 3. SD (Sekolah Dasar) --}}
                <button onclick="openTab('sd')" id="tab-sd" 
                    class="tab-btn whitespace-nowrap px-5 py-2 md:px-6 md:py-3 rounded-full font-bold text-sm md:text-base text-gray-600 transition-all duration-300 border-2 border-transparent hover:bg-gray-50">
                    SD IT
                </button>

                {{-- 4. SMP (Sekolah Menengah Pertama) --}}
                <button onclick="openTab('smp')" id="tab-smp" 
                    class="tab-btn active-tab whitespace-nowrap px-5 py-2 md:px-6 md:py-3 rounded-full font-bold text-sm md:text-base bg-green-800 text-white border-2 border-green-800 shadow-lg">
                    SMP IT
                </button>

                {{-- 5. SMA (Sekolah Menengah Atas) --}}
                <button onclick="openTab('sma')" id="tab-sma" 
                    class="tab-btn whitespace-nowrap px-5 py-2 md:px-6 md:py-3 rounded-full font-bold text-sm md:text-base text-gray-600 transition-all duration-300 border-2 border-transparent hover:bg-gray-50">
                    SMA IT
                </button>

            </div>
        </div>
    </section>

    {{-- AREA KONTEN --}}
    <section class="py-12 bg-green-50/30 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            {{-- ========================================== --}}
            {{-- 1. KONTEN RA (SK KEPALA RA)                --}}
            {{-- ========================================== --}}
            <div id="content-ra" class="tab-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-green-900 uppercase">Raudhatul Athfal (RA) Khairul Imam</h2>
                    <p class="text-green-700 font-semibold">Penetapan Kurikulum Tahun Pelajaran 2025 - 2026</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border-t-4 border-green-600 max-w-4xl mx-auto">
                    <div class="text-center border-b-2 border-green-100 pb-6 mb-6">
                        <h3 class="text-xl font-bold text-gray-800">SURAT KEPUTUSAN KEPALA RAUDHATUL ATHFAL</h3>
                        <p class="text-gray-500">NOMOR 002/SK-RAKI/KM/VIII/2025</p>
                    </div>

                    <div class="space-y-6 text-sm md:text-base text-gray-700">
                        {{-- Menimbang --}}
                        <div>
                            <h4 class="font-bold text-green-800 mb-2">Menimbang:</h4>
                            <ul class="list-disc ml-5 space-y-2">
                                <li>Perlu dibentuk Tim Pengembang Kurikulum Operasional Madrasah (KOM) dalam rangka pemulihan pembelajaran.</li>
                                <li>Perlu adanya Surat Keputusan Kepala Sekolah untuk menjamin kelancaran tugas Tim Pengembang Kurikulum.</li>
                            </ul>
                        </div>

                        {{-- Mengingat --}}
                        <div>
                            <h4 class="font-bold text-green-800 mb-2">Mengingat:</h4>
                            <ul class="list-disc ml-5 space-y-2">
                                <li>Keputusan Mendikbud Ristek RI Nomor 262/M/2022 tentang Pedoman Penerapan Kurikulum.</li>
                                <li>Kurikulum Operasional Satuan Madrasah (KOM) RA Khairul Imam yang disahkan tanggal 04 Agustus 2025.</li>
                            </ul>
                        </div>

                        {{-- Memutuskan --}}
                        <div class="bg-green-50 p-6 rounded-xl border border-green-200 mt-6">
                            <h4 class="font-bold text-center text-green-900 mb-4 text-lg">MEMUTUSKAN</h4>
                            <ol class="list-decimal ml-5 space-y-3 font-medium text-green-900">
                                <li>Menetapkan Susunan dan Tugas Tim Pengembang Kurikulum Operasional Madrasah (KOM).</li>
                                <li>Menugaskan Tim untuk menyusun Dokumen KOM sesuai Sistematika pada Lampiran II.</li>
                                <li>Tim melaporkan hasil kajian Dokumen KOM kepada Kepala Sekolah.</li>
                                <li>Biaya dibebankan pada anggaran yang sesuai, dan akan direvisi jika terdapat kekeliruan.</li>
                            </ol>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                         <a href="{{ asset('pdf/kurikulum.ra.pdf') }}" class="inline-flex items-center gap-2 text-green-800 font-bold border-b-2 border-green-800 hover:text-yellow-600 hover:border-yellow-600 transition">
                            <i data-lucide="download" class="w-4 h-4"></i> Download SK Lengkap (PDF)
                        </a>
                    </div>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- 2. KONTEN TK (FULL DATA TK)                --}}
            {{-- ========================================== --}}
            <div id="content-tk" class="tab-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-green-900 uppercase">TK Swasta Islam Khairul Imam</h2>
                    <p class="text-green-700 font-semibold">Tahun Ajaran 2025/2026</p>
                </div>

                {{-- Identitas & Pengantar --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm mb-8 border-l-4 border-yellow-400">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-xl font-bold text-green-900 mb-4">Identitas Sekolah</h3>
                            <ul class="space-y-2 text-sm text-gray-700">
                                <li><strong>Kepala Sekolah:</strong> Heny Hanifah, S.Pd.I</li>
                                <li><strong>Alamat:</strong> Jl. Suka Teguh No.1, Kec. Medan Johor</li>
                                <li><strong>Tahun Ajaran:</strong> 2025/2026</li>
                            </ul>
                            <p class="mt-4 text-gray-600 text-sm leading-relaxed">
                                "Kurikulum ini disusun berdasarkan prinsip belajar melalui bermain, berpusat pada anak, serta mengintegrasikan nilai-nilai keimanan dan ketakwaan terhadap Allah SWT."
                            </p>
                        </div>
                        <div class="bg-yellow-50 p-6 rounded-xl">
                            <h4 class="font-bold text-yellow-700 mb-3">Tujuan Kurikulum</h4>
                            <ul class="list-disc ml-5 space-y-2 text-sm text-gray-700">
                                <li>Membentuk anak beriman, bertakwa, & berakhlak mulia.</li>
                                <li>Mengembangkan potensi optimal sesuai fitrah.</li>
                                <li>Menumbuhkan kecintaan Al-Qur’an & ibadah harian.</li>
                                <li>Mengembangkan kemampuan sosial, kognitif, bahasa, motorik & seni.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Struktur & Muatan --}}
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <h3 class="text-lg font-bold text-green-900 mb-4 border-b pb-2">Muatan Keislaman Terpadu</h3>
                        <ul class="space-y-3 text-gray-700 text-sm">
                            <li class="flex items-center gap-2"><i data-lucide="check-circle" class="text-green-600 w-4 h-4"></i> Tahfidz Juz 30 (Surat Pendek)</li>
                            <li class="flex items-center gap-2"><i data-lucide="check-circle" class="text-green-600 w-4 h-4"></i> Doa Harian & Hadis Pendek</li>
                            <li class="flex items-center gap-2"><i data-lucide="check-circle" class="text-green-600 w-4 h-4"></i> Pembiasaan Ibadah (Dhuha, Wudhu)</li>
                            <li class="flex items-center gap-2"><i data-lucide="check-circle" class="text-green-600 w-4 h-4"></i> Kisah Nabi & Teladan Rasulullah</li>
                        </ul>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <h3 class="text-lg font-bold text-green-900 mb-4 border-b pb-2">Tema Pembelajaran Tahunan</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Aku Ciptaan Allah', 'Keluargaku Bahagiaku', 'Tubuhku Amanah', 'Transportasi', 'Profesi', 'Binatang & Tumbuhan', 'Negaraku', 'Ramadhan Ceria'] as $tema)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">{{ $tema }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Pola Kegiatan Harian --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm mb-8">
                    <h3 class="text-xl font-bold text-green-900 mb-6 text-center">Pola Kegiatan Harian</h3>
                    <div class="grid md:grid-cols-3 gap-4 text-sm">
                        <div class="p-4 bg-gray-50 rounded border border-gray-200">
                            <span class="block font-bold text-green-700">07.30 – 08.30</span>
                            Doa pagi, Murojaah, Senam Pagi
                        </div>
                         <div class="p-4 bg-gray-50 rounded border border-gray-200">
                            <span class="block font-bold text-green-700">08.30 – 10.00</span>
                            Kegiatan Inti (Tema) & Snack Time
                        </div>
                         <div class="p-4 bg-gray-50 rounded border border-gray-200">
                            <span class="block font-bold text-green-700">10.00 – 11.00</span>
                            Tahfidz, Seni, Penutup
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <a href="{{ asset('pdf/kurikulum.tk.pdf') }}" class="inline-flex items-center gap-3 bg-green-800 text-white px-8 py-3 rounded-full hover:bg-yellow-500 hover:text-green-900 transition font-bold">
                        <i data-lucide="download" class="w-5 h-5"></i> Download Kurikulum TK PDF
                    </a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- 3. KONTEN SD (Placeholder sesuai permintaan)--}}
            {{-- ========================================== --}}
            <div id="content-sd" class="tab-content hidden animate-fade-in">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-green-900">Kurikulum SD IT</h2>
                    <p class="text-gray-600 mt-2">Fondasi Akademik & Tahfidz Al-Qur'an</p>
                </div>
                <div class="bg-white p-12 rounded-2xl shadow-sm text-center flex flex-col items-center justify-center min-h-[300px]">
                    <i data-lucide="book-open" class="w-16 h-16 text-yellow-400 mb-4"></i>
                    <p class="text-gray-500">Konten Kurikulum SD dapat ditambahkan di sini.</p>
                     <a href="#" class="mt-6 inline-flex items-center gap-2 text-green-800 font-bold border-b-2 border-green-800">
                        Download Silabus SD <i data-lucide="download" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- 4. KONTEN SMP (DATA LENGKAP)               --}}
            {{-- ========================================== --}}
            <div id="content-smp" class="tab-content animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-green-900 uppercase">SMP Islam Terpadu Khairul Imam</h2>
                    <p class="text-green-700 font-semibold">Tahun Pelajaran 2025/2026</p>
                </div>

                {{-- SKL & Profil --}}
                <div class="bg-white rounded-2xl shadow-sm p-8 mb-8 border-t-4 border-green-600">
                    <h3 class="text-xl font-bold text-green-900 mb-4">Standar Kompetensi Lulusan (SKL)</h3>
                    <div class="bg-green-50 p-4 rounded-lg mb-6 border border-green-100">
                        <p class="text-green-900 text-sm leading-relaxed">
                            Mengacu pada Permendikdasmen No. 10 Tahun 2025. Lulusan SMP IT Khairul Imam memiliki profil: Beriman, Berkebinekaan Global, Bernalar Kritis, Kreatif, Gotong Royong, dan Mandiri.
                        </p>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-3">Profil Lulusan:</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach(['Keimanan', 'Kewargaan', 'Bernalar Kritis', 'Kreativitas', 'Kolaborasi', 'Kemandirian', 'Kesehatan', 'Komunikasi'] as $item)
                            <div class="text-center py-2 bg-gray-100 rounded text-sm text-gray-700 font-medium">{{ $item }}</div>
                        @endforeach
                    </div>
                </div>

                {{-- Struktur Kurikulum (Tabel) --}}
                <div class="bg-white rounded-2xl shadow-sm p-8 mb-8">
                    <h3 class="text-xl font-bold text-green-900 mb-6 flex items-center gap-2">
                        <i data-lucide="table" class="w-5 h-5 text-yellow-500"></i> Struktur Kurikulum Merdeka
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="bg-green-800 text-white">
                                <tr>
                                    <th class="px-4 py-3 rounded-tl-lg">Mata Pelajaran</th>
                                    <th class="px-4 py-3 text-center">VII</th>
                                    <th class="px-4 py-3 text-center">VIII</th>
                                    <th class="px-4 py-3 text-center rounded-tr-lg">IX</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-700">
                                <tr class="bg-green-50 font-bold"><td colspan="4" class="px-4 py-2 text-green-800">A. Mata Pelajaran Wajib</td></tr>
                                <tr><td class="px-4 py-2">PAI & Budi Pekerti</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">✓</td></tr>
                                <tr><td class="px-4 py-2">Matematika, IPA, IPS</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">✓</td></tr>
                                <tr><td class="px-4 py-2">B. Inggris & B. Indo</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">✓</td></tr>
                                <tr><td class="px-4 py-2">Informatika</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">✓</td></tr>
                                
                                <tr class="bg-green-50 font-bold"><td colspan="4" class="px-4 py-2 text-green-800">B. Muatan Lokal (Pilihan)</td></tr>
                                <tr><td class="px-4 py-2">Bahasa Arab</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">✓</td></tr>
                                <tr><td class="px-4 py-2">Tahfidz Qur'an</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">✓</td></tr>
                                <tr><td class="px-4 py-2">Koding AI</td><td class="text-center">✓</td><td class="text-center">✓</td><td class="text-center">-</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- KKM & Pengembangan Diri --}}
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <h3 class="font-bold text-green-900 mb-3">Pengembangan Diri Terprogram</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• <strong>Konseling:</strong> Pengembangan pribadi & karir.</li>
                            <li>• <strong>Kokurikuler (P5):</strong> Proyek Profil Pelajar Pancasila.</li>
                            <li>• <strong>Ekstrakurikuler:</strong> Futsal, Basket, Tari, Taekwondo, Lukis, Paskibra.</li>
                        </ul>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm">
                        <h3 class="font-bold text-green-900 mb-3">Kriteria Kenaikan Kelas</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>• Menyelesaikan seluruh program pembelajaran.</li>
                            <li>• Nilai Sikap minimal <strong>Baik (B)</strong>.</li>
                            <li>• Memenuhi target <strong>Tahfidz Juz 30</strong>.</li>
                            <li>• Maksimal 3 Mapel tidak tuntas.</li>
                        </ul>
                    </div>
                </div>
                 <div class="text-center mt-8">
                        <a href="{{ asset('pdf/kurikulum.smp.pdf') }}" class="inline-flex items-center gap-3 bg-green-800 text-white px-8 py-3 rounded-full hover:bg-yellow-500 hover:text-green-900 transition font-bold">
                            <i data-lucide="download" class="w-5 h-5"></i> Download SKL SMP Lengkap
                        </a>
                    </div>
            </div>

            {{-- ========================================== --}}
            {{-- 5. KONTEN SMA (FULL DATA SMA)              --}}
            {{-- ========================================== --}}
            <div id="content-sma" class="tab-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-green-900 uppercase">SMA Swasta Islam Terpadu Khairul Imam</h2>
                    <p class="text-green-700 font-semibold">Standar Kompetensi Lulusan (SKL)</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border-t-4 border-green-600">
                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-green-900 mb-4">Fokus SKL SMA IT</h3>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="bg-green-50 p-4 rounded-lg border border-green-100 text-center">
                                <span class="font-bold text-green-800 block mb-2">1. Spiritual</span>
                                <p class="text-sm text-gray-600">Beriman, bertakwa, & berakhlak mulia.</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg border border-green-100 text-center">
                                <span class="font-bold text-green-800 block mb-2">2. Karakter</span>
                                <p class="text-sm text-gray-600">Sesuai nilai-nilai Pancasila.</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg border border-green-100 text-center">
                                <span class="font-bold text-green-800 block mb-2">3. Kompetensi</span>
                                <p class="text-sm text-gray-600">Pengetahuan untuk hidup mandiri & kuliah.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        {{-- Dimensi Pengetahuan --}}
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                                <span class="bg-yellow-400 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                                Dimensi Pengetahuan
                            </h4>
                            <div class="bg-gray-50 p-5 rounded-xl text-sm text-gray-700 space-y-3">
                                <p>Memiliki pengetahuan faktual, konseptual, prosedural, dan metakognitif.</p>
                                <ul class="list-disc ml-5 space-y-1 text-gray-600">
                                    <li><strong>Faktual:</strong> Pengetahuan teknis, spesifik, & detail.</li>
                                    <li><strong>Konseptual:</strong> Terminologi, klasifikasi, & prinsip.</li>
                                    <li><strong>Prosedural:</strong> Cara melakukan sesuatu/kegiatan.</li>
                                    <li><strong>Metakognitif:</strong> Kekuatan/kelemahan diri sendiri.</li>
                                </ul>
                            </div>
                        </div>

                        {{-- Dimensi Sikap --}}
                        <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                                <span class="bg-yellow-400 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                                Dimensi Sikap
                            </h4>
                            <ul class="grid grid-cols-2 gap-2 text-sm text-gray-700">
                                <li class="flex items-center gap-2"><i data-lucide="check" class="text-green-600 w-4 h-4"></i> Beriman & Bertakwa</li>
                                <li class="flex items-center gap-2"><i data-lucide="check" class="text-green-600 w-4 h-4"></i> Jujur & Peduli</li>
                                <li class="flex items-center gap-2"><i data-lucide="check" class="text-green-600 w-4 h-4"></i> Bertanggungjawab</li>
                                <li class="flex items-center gap-2"><i data-lucide="check" class="text-green-600 w-4 h-4"></i> Pembelajar Sepanjang Hayat</li>
                            </ul>
                        </div>

                         {{-- Dimensi Keterampilan --}}
                         <div>
                            <h4 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                                <span class="bg-yellow-400 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">3</span>
                                Dimensi Keterampilan
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach(['Kreatif', 'Produktif', 'Kritis', 'Mandiri', 'Kolaboratif', 'Komunikatif'] as $skill)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <a href="{{ asset('pdf/kurikulum.sma.pdf') }}" class="inline-flex items-center gap-3 bg-green-800 text-white px-8 py-3 rounded-full hover:bg-yellow-500 hover:text-green-900 transition font-bold">
                            <i data-lucide="download" class="w-5 h-5"></i> Download SKL SMA Lengkap
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('components.footer')

    {{-- SCRIPT LOGIC TAB --}}
    @push('scripts')
    <script>
        function openTab(tabName) {
            // 1. Hide All Content
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(c => c.classList.add('hidden'));

            // 2. Reset Button Styles
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
                btn.classList.add('text-gray-600', 'border-transparent', 'hover:bg-gray-50');
            });

            // 3. Show Selected Content
            const selectedContent = document.getElementById('content-' + tabName);
            if (selectedContent) selectedContent.classList.remove('hidden');

            // 4. Activate Button
            const activeBtn = document.getElementById('tab-' + tabName);
            if (activeBtn) {
                activeBtn.classList.remove('text-gray-600', 'border-transparent', 'hover:bg-gray-50');
                activeBtn.classList.add('bg-green-800', 'text-white', 'shadow-lg', 'border-green-800');
            }
        }

        // Default Tab: SMP
        document.addEventListener('DOMContentLoaded', () => {
            openTab('smp');
        });
    </script>
    <style>
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush

@endsection