@extends('layouts.app')

@php
    $title = 'Visi & Misi - SMP Khairul Imam';
@endphp

@section('content')

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        {{-- Overlay gelap --}}
        <div class="absolute inset-0 bg-brand-dark/80"></div>

        {{-- Teks Hero --}}
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4 capitalize" data-aos="fade-up">
                Visi & Misi (SMP)
            </h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold" data-aos="fade-up" data-aos-delay="100">
                Beranda > Profil > SMP > Visi Misi
            </p>
        </div>
    </section>

    {{-- 1. Bagian Visi (Full-width, centered) --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6 md:px-10 text-center" data-aos="fade-up">
            
            {{-- Paragraf Pengantar Visi --}}
            <p class="text-lg text-gray-700 leading-relaxed mb-10">
                SMP Islam Terpadu Khairul Imam merumuskan Rencana Kerja Jangka Menengah mensinergikan antara visi, misi dan tujuan yang akan dicapai... Visi ini menjiwai warga sekolah, untuk selalu mewujudkannya setiap saat dan berkelanjutan dalam mencapai tujuan sekolah.
            </p>

            <div class="flex justify-center items-center gap-3 mb-5">
                <i data-lucide="eye" class="w-10 h-10 text-brand-green"></i>
                <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Visi</h2>
            </div>
            
            {{-- Visi --}}
            <blockquote class="text-2xl md:text-3xl font-medium text-gray-700 italic leading-relaxed">
                “Melahirkan Generasi Robbani yang Beriman dan Bertaqwa, Unggul dalam Ilmu Pengetahuan dan Teknologi”
            </blockquote>
        </div>
    </section>

    {{-- 2. Bagian Misi (Layout List Detail) --}}
    <section class="py-20 bg-gray-50"> {{-- Latar abu-abu --}}
        <div class="max-w-5xl mx-auto px-6 md:px-10">
            {{-- Judul Bagian --}}
            <div class="text-center mb-16">
                <div class="flex justify-center items-center gap-3 mb-5" data-aos="fade-up">
                    <i data-lucide="target" class="w-10 h-10 text-brand-green"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Misi</h2>
                </div>
                {{-- Paragraf Pengantar Misi --}}
                <p class="text-lg text-gray-700 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                    Untuk mencapai visi tersebut, perlu dilakukan suatu misi yang merupakan kegiatan jangka panjang dengan arah yang jelas. Berikut ini misi yang dirumuskan berdasarkan visi di atas:
                </p>
            </div>

            @php
                // Data Misi (14 Poin)
                $misiData = [
                    'Menanamkan pemahaman akidah yang kuat dan praktik ibadah yang benar serta konsisten (seperti shalat wajib, sunnah, dan puasa) sebagai bekal moral dan spiritual remaja.',
                    'Membentuk karakter akhlakul karimah (akhlak mulia) melalui pembiasaan adab Islami (sopan santun, kejujuran, disiplin, birrul walidain) dalam kehidupan sehari-hari.',
                    'Meningkatkan kemampuan membaca, menghafal, dan memahami kandungan Al-Qur\'an serta Hadis sebagai pedoman hidup.',
                    'Mengoptimalkan sekolah yang berwawasan lingkungan yang sehat, bersih dan bijak.',
                    'Menyelenggarakan Pendidikan yang berorientasi mutu, baik intelektual maupun spiritual dalam bingkai islam.',
                    'Penguatan belajar mengajar dengan pembelajaran mendalam dan menyenangkan serta memperhatikan sosial emosional anak.',
                    'Membangun kepercayaan dan komitmen dengan orang tua, 8 Profil Lulusan dan masyarakat sekitar.',
                    'Mempersiapkan peserta didik agar memiliki keterampilan abad ke-21 (kritis, kreatif, kolaboratif, komunikatif) yang berlandaskan pada etika moral dan spiritual Islam.',
                    'Menciptakan lingkungan pendidikan yang kondusif, islami, dan inspiratif untuk menumbuhkan kecintaan terhadap nilai-nilai keislaman dan menjadikannya sebagai landasan hidup.',
                    'Menyelenggarakan pendidikan agama Islam yang mendalam dan komprehensif untuk membentuk akidah yang lurus, ibadah yang benar, dan akhlakul karimah (akhlak mulia).',
                    'Menciptakan kader pemimpin masa depan dengan membiasakan siswa aktif dalam kegiatan organisasi yang menjunjung tinggi nilai persatuan, musyawarah, dan tanggung jawab',
                    'Mengintegrasikan nilai-nilai Islam ke dalam proses pembelajaran untuk menumbuhkan kesadaran bahwa ilmu adalah sarana mendekatkan diri kepada Allah (tafaqquh fiddin)',
                    'Mendorong eksplorasi dan penyaluran minat bakat siswa dalam bidang Sains, Teknologi, Seni, dan Olahraga melalui klub, ekstrakurikuler, serta proyek berbasis riset sederhana.',
                    'Membekali siswa dengan literasi digital dan keterampilan dasar teknologi (seperti coding dasar, penggunaan aplikasi produktif, dan etika berinternet) untuk menghadapi tantangan masa depan.'
                ];
            @endphp

            {{-- Wrapper List Misi (Satu Kolom agar rapi) --}}
            <div class="space-y-6">
                @foreach ($misiData as $misi)
                    {{-- Kartu Misi --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 flex items-start gap-5" 
                         data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        
                        {{-- Nomor --}}
                        <div class="flex-shrink-0 w-12 h-12 bg-brand-green/10 rounded-full flex items-center justify-center text-brand-green font-bold text-2xl">
                            {{ $loop->iteration }}
                        </div>
                        {{-- Teks Misi --}}
                        <p class="text-gray-700 leading-relaxed pt-2">
                            {{ $misi }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    {{-- 3. Bagian Nilai-Nilai Penting (Desain "Keren") --}}
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-6 md:px-10">
             {{-- Judul Bagian --}}
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="flex justify-center items-center gap-3 mb-5">
                    <i data-lucide="sparkles" class="w-10 h-10 text-brand-yellow"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-brand-dark uppercase">Nilai-Nilai Penting</h2>
                </div>
                {{-- Paragraf Pengantar Nilai --}}
                <p class="text-lg text-gray-700 max-w-3xl mx-auto">
                    Untuk menerapkan Misi, kami memegang beberapa nilai penting dalam menjalankan misi sekolah kami dari berbagai aspek yang dapat membentuk karakter siswa dan lingkungan belajar yang positif.
                </p>
            </div>

            @php
                // Data Nilai dari paragraf Anda
                $nilaiList = [
                    'Beriman dan bertaqwa kepada Allah SWT',
                    'Berakhlak mulia',
                    'Disiplin',
                    'Gotong royong',
                    'Integritas',
                    'Tanggung jawab',
                    'Semangat belajar yang tinggi',
                    'Kreativitas',
                    'Berpikir kritis',
                    'Kemandirian',
                    'Kepedulian terhadap lingkungan'
                ];
            @endphp

            {{-- Kartu Callout untuk Tag Cloud --}}
            <div class="bg-gray-50 border border-gray-200 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="100">
                {{-- Tag Cloud --}}
                <div class="flex flex-wrap gap-3 justify-center">
                    @foreach ($nilaiList as $nilai)
                        <span class-"text-sm font-medium bg-brand-green/20 text-brand-dark px-4 py-2 rounded-full"
                              data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}">
                            {{ $nilai }}
                        </span>
                    @endforeach
                </div>

                 {{-- Paragraf Penutup Nilai --}}
                <p class="text-gray-700 italic text-center mt-8 pt-8 border-t border-gray-200">
                    Berdasarkan nilai tersebut kami percaya misi yang telah kami rancang akan lebih efektif untuk dilaksanakan dan dapat mewujudkan profil lulusan yang ditetapkan oleh pemerintah.
                </p>
            </div>
            
        </div>
    </section>

    {{-- Footer --}}
    @include('components.footer')

@endsection