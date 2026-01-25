@extends('layouts.app')

@php
    $title = 'Program Unggulan SMP IT - Khairul Imam';
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24 md:py-32" style="background-image: url('{{ asset('images/profil-foto/bg-smp.jpg') }}');">
        {{-- Overlay Hijau Gelap --}}
        <div class="absolute inset-0 bg-green-900/90"></div>
        <div class="relative max-w-6xl mx-auto px-6 text-center text-white">
            <span class="inline-block py-1 px-3 rounded-full bg-yellow-500 text-green-900 font-bold text-xs mb-4 tracking-widest uppercase" data-aos="fade-down">
                SMP Islam Terpadu
            </span>
            <h1 class="text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up">
                Program Unggulan Sekolah
            </h1>
            <p class="text-gray-200 max-w-3xl mx-auto text-lg leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                Mencetak generasi yang beriman, berilmu, dan berkarakter pemimpin melalui sinergi kurikulum nasional dan nilai-nilai Islami.
            </p>
        </div>
    </section>

    {{-- VISI & TUJUAN PENDIDIKAN --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                
                {{-- Kolom Kiri: Tujuan Umum (Quote Style) --}}
                <div data-aos="fade-right">
                    <div class="border-l-8 border-yellow-400 pl-6 py-2">
                        <h2 class="text-2xl font-bold text-green-900 mb-4">Landasan Program</h2>
                        <p class="text-gray-600 italic leading-relaxed mb-4">
                            “Menghasilkan manusia yang beriman dan bertakwa kepada Allah SWT, Berbudi pekerti luhur, berkepribadian, mandiri, tangguh, cerdas, kreatif... serta berorientasi masa depan.”
                        </p>
                        <span class="text-sm font-bold text-green-700">— Acuan UUSPN No.20/2003</span>
                    </div>
                </div>

                {{-- Kolom Kanan: Tujuan Khusus (List Style) --}}
                <div data-aos="fade-left">
                    <h3 class="text-xl font-bold text-green-800 mb-6 flex items-center gap-2">
                        <i data-lucide="target" class="text-yellow-500"></i> Tujuan Khusus Pengembangan
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle-2" class="text-green-600 w-5 h-5 mt-1"></i>
                            <span class="text-gray-700">Karakter Islami kuat berpedoman Al-Qur'an & Sunnah.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle-2" class="text-green-600 w-5 h-5 mt-1"></i>
                            <span class="text-gray-700">Kecintaan Al-Qur'an dengan target hafalan terukur.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle-2" class="text-green-600 w-5 h-5 mt-1"></i>
                            <span class="text-gray-700">Wawasan IPTEK yang mendalam dan luas.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle-2" class="text-green-600 w-5 h-5 mt-1"></i>
                            <span class="text-gray-700">Kepekaan sosial, kepemimpinan, dan disiplin tinggi.</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    {{-- DETAIL PROGRAM (GRID CARDS) --}}
    <section class="py-20 bg-green-50/50">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-green-900 mb-4">6 Pilar Program Unggulan</h2>
                <div class="h-1 w-24 bg-yellow-400 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- PROGRAM 1: TAHFIDZ --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 group" data-aos="fade-up">
                    <div class="bg-green-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg">1. Tahfidz Al-Qur’an</h3>
                        <i data-lucide="book-open" class="text-yellow-400"></i>
                    </div>
                    <div class="p-6">
                        <p class="text-green-800 font-semibold mb-3 text-sm">Tujuan: Mencetak Hafizh Mutqin & Berakhlak.</p>
                        <hr class="border-green-100 mb-4">
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Target hafalan <strong>1-2 Juz per tahun</strong>.</li>
                            <li>Setoran hafalan setiap pagi & jam pelajaran.</li>
                            <li><strong>Muroja'ah Mandiri</strong> setelah Dhuha.</li>
                            <li>Kelas Tajwid & Makharijul Huruf bersertifikasi.</li>
                            <li>UTS & UAS khusus Tahfidz.</li>
                        </ul>
                    </div>
                </div>

                {{-- PROGRAM 2: PENDIDIKAN KARAKTER --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-green-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg">2. Pendidikan Karakter</h3>
                        <i data-lucide="heart-handshake" class="text-yellow-400"></i>
                    </div>
                    <div class="p-6">
                        <p class="text-green-800 font-semibold mb-3 text-sm">Tujuan: Pribadi Berintegritas & Disiplin.</p>
                        <hr class="border-green-100 mb-4">
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Shalat Dhuha, Zuhur, Ashar berjamaah.</li>
                            <li><strong>Kultum Siswa</strong> secara bergilir.</li>
                            <li>Program 'Sekolah Peduli Lingkungan'.</li>
                            <li>Penegakan tata tertib persuasif.</li>
                            <li>Materi Pembinaan Akhlak (PKA) di setiap mapel.</li>
                        </ul>
                    </div>
                </div>

                {{-- PROGRAM 3: LEADERSHIP --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-green-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg">3. Leadership</h3>
                        <i data-lucide="users" class="text-yellow-400"></i>
                    </div>
                    <div class="p-6">
                        <p class="text-green-800 font-semibold mb-3 text-sm">Tujuan: Potensi Kepemimpinan & Public Speaking.</p>
                        <hr class="border-green-100 mb-4">
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Aktifasi kegiatan <strong>OSIS</strong>.</li>
                            <li>Proyek Sosial Kelas (Kampanye kebersihan, dll).</li>
                            <li>Presentasi materi & Pidato singkat.</li>
                            <li><strong>Debating Club</strong> untuk melatih komunikasi.</li>
                        </ul>
                    </div>
                </div>

                {{-- PROGRAM 4: BAHASA --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 group" data-aos="fade-up">
                    <div class="bg-green-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg">4. Language Days</h3>
                        <i data-lucide="languages" class="text-yellow-400"></i>
                    </div>
                    <div class="p-6">
                        <p class="text-green-800 font-semibold mb-3 text-sm">Tujuan: Lingkungan Bahasa Kondusif.</p>
                        <hr class="border-green-100 mb-4">
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li><strong>English Days:</strong> Senin & Rabu.</li>
                            <li><strong>Arabic Days:</strong> Selasa & Kamis.</li>
                            <li>Mini poster/flashcard kosakata di area sekolah.</li>
                            <li>Mading 3 Bahasa (Indo, Arab, Inggris).</li>
                        </ul>
                    </div>
                </div>

                {{-- PROGRAM 5: SABTU CERIA --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-green-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg">5. Sabtu Ceria</h3>
                        <i data-lucide="sun" class="text-yellow-400"></i>
                    </div>
                    <div class="p-6">
                        <p class="text-green-800 font-semibold mb-3 text-sm">Tujuan: Menjaga Kesehatan Fisik & Mental.</p>
                        <hr class="border-green-100 mb-4">
                        <ul class="space-y-2 text-sm text-gray-600 list-disc ml-4">
                            <li>Dilaksanakan setiap Sabtu pagi.</li>
                            <li><strong>Senam Bersama</strong> seluruh guru & siswa.</li>
                            <li>Permainan keakraban / Outbound ringan.</li>
                            <li>Jalan santai lingkungan sekitar.</li>
                        </ul>
                    </div>
                </div>

                {{-- PROGRAM 6: EKSTRAKURIKULER --}}
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-green-800 p-4 text-white flex justify-between items-center">
                        <h3 class="font-bold text-lg">6. Minat & Bakat</h3>
                        <i data-lucide="trophy" class="text-yellow-400"></i>
                    </div>
                    <div class="p-6">
                        <p class="text-green-800 font-semibold mb-3 text-sm">Waktu: Jumat, 14.00 – 15.00 WIB</p>
                        <hr class="border-green-100 mb-4">
                        <div class="grid grid-cols-2 gap-2">
                            <span class="bg-green-50 text-green-800 px-2 py-1 rounded text-xs font-bold text-center border border-green-100">Tahfidz & Tahsin</span>
                            <span class="bg-green-50 text-green-800 px-2 py-1 rounded text-xs font-bold text-center border border-green-100">Futsal</span>
                            <span class="bg-green-50 text-green-800 px-2 py-1 rounded text-xs font-bold text-center border border-green-100">Taekwondo</span>
                            <span class="bg-green-50 text-green-800 px-2 py-1 rounded text-xs font-bold text-center border border-green-100">Seni Tari</span>
                            <span class="bg-green-50 text-green-800 px-2 py-1 rounded text-xs font-bold text-center border border-green-100">Melukis</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA / PENUTUP --}}
    <section class="py-16 bg-white border-t border-green-100">
        <div class="max-w-4xl mx-auto text-center px-6" data-aos="zoom-in">
            <h2 class="text-3xl font-bold text-green-900 mb-4">Siap Bergabung Menjadi Bagian Keluarga SMP IT?</h2>
            <p class="text-gray-600 mb-8">
                Mari wujudkan generasi Qur'ani yang cerdas dan berkarakter pemimpin bersama SMP Islam Terpadu Khairul Imam.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="/ppdb" class="inline-flex items-center justify-center gap-2 bg-green-700 text-white px-8 py-4 rounded-full font-bold hover:bg-green-800 transition shadow-lg">
                    Daftar Sekarang
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <a href="#" class="inline-flex items-center justify-center gap-2 bg-yellow-400 text-green-900 px-8 py-4 rounded-full font-bold hover:bg-yellow-500 transition shadow-lg">
                    <i data-lucide="download" class="w-5 h-5"></i>
                    Download Brosur SMP
                </a>
            </div>
        </div>
    </section>

    @include('components.footer')

@endsection