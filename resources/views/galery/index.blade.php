@extends('layouts.app')

@php
    // =============================================================
    // 1. DATA DUMMY TERSTRUKTUR PER UNIT
    // =============================================================
    
    // Helper function untuk generate dummy data foto
    function generatePhotos($prefix, $count) {
        $photos = [];
        for ($i = 1; $i <= $count; $i++) {
            $photos[] = "{$prefix}-{$i}.jpg";
        }
        return $photos;
    }

    $gallery_data = [
        'ra' => [
            'label' => 'RA',
            'fotos' => generatePhotos('ra', 6), // ra-1.jpg s/d ra-6.jpg
            'videos' => [] // Kosongkan jika belum ada
        ],
        'tk' => [
            'label' => 'TK',
            'fotos' => generatePhotos('tk', 6),
            'videos' => [
                ['judul' => 'Asmaul-Husna TK', 'id' => '1cPeN8jMf1Frd_-9GbwRedNZBvO1DydaH'],
                ['judul' => 'Hafalan Surah Pendek TK', 'id' => '1UALH8qyfwTf0RMuq-BAdq2mFyEcEFitX'],
                ['judul' => 'Kegiatan Echo Print TK', 'id' => '1WDHDBoywifQjRsoJ3S1jgLMcwU278A4M'],
                ['judul' => 'Kunjungan ke Mesjid TK', 'id' => '1ofyeltrqUGJFCcSPG1vwzSPPMbyqZ_Ka'],
                ['judul' => 'Video TK', 'id' => '10kwo-MUtzc4QAj98MHQhcX3qOza588jB'],
            ]
        ],
        'sd' => [
            'label' => 'SD',
            'fotos' => array_merge(
                generatePhotos('sd', 21),
               
            ),
            'videos' => []
        ],
        'smp' => [
            'label' => 'SMP',
            'fotos' => generatePhotos('smp', 11),
            'videos' => [
                ['judul' => 'Penyeluhan kesehatan gigi', 'id' => '1BdJ5yeRY8qecsjvVhOi4kOUAHi3yLMAm'],
                ['judul' => 'Sosialisasi Narkoba', 'id' => '12vihYSnfvhwCSDRHDEjrSrSMyxt9GTnR'],
                ['judul' => 'Pratikum IPA', 'id' => '1FwOYBxRD4a7DsNvbynXhodpyXcLQXQ-i'],
                ['judul' => 'Belajar Bola Voli Part 1', 'id' => '1F25jbP1gDhulr-0zOd6KqjNGIYMH9zX0'],
                ['judul' => 'Belajar Bola Voli Part 2', 'id' => '1vv_H4uSrMt7QQdjj4phRuMNPGDAXbeDB'],
                ['judul' => 'Belajar Tenis Meja Part 1', 'id' => '1pRHx9BO4tg4HeqGb70Sll2r3Z2Sg6Cwi'],
                ['judul' => 'Belajar Tenis Meja Part 2', 'id' => '1HFQbOGerw-4wObN2qTAmPAyY9rhw6cZz'],
                ['judul' => 'Kegiatan Belajar Dikelas ', 'id' => '174h737B4vWCZC_0B58jde9e5ndyilZ7N'],
                ['judul' => 'Belajar membuat text berita  ', 'id' => '1WaytMBMd1M5c4O2YOV31CpI6LgBu-Zue'],
                ['judul' => 'Pemilu Osis 2026/2027  ', 'id' => '1OVH7eMEy6eihSU9OYT1MbWRAsUIJKy4L'],

            ]
        ],
        'sma' => [
            'label' => 'SMA',
            'fotos' => generatePhotos('sma', 9),
            'videos' => [
                ['judul' => 'Ekstrakulikuler Melukis', 'id' => '1w_CPY7xxZXh6csyC7OnNw-SErvs28_zO'],
                ['judul' => 'Ekstrakulikuler Tahfizh', 'id' => '1RAeznGe7M4dAPOT-3YdtBMaFMNmukNmi'],
                ['judul' => 'Eksktrakulikuler Tahsin', 'id' => '1X_4pGtrxqM0OFF66qi24tXKF_9FZZ7z9'],
                ['judul' => 'Ekstrakulikuler Tari', 'id' => '1LHH1AAuKFLrrV6_2IbI0zZjJ6iQEZJ3I'],
                ['judul' => 'English Challenge', 'id' => '13Z_KPSm_Z6rwaLQf6OQgFToYGDoIm4j8'],
                ['judul' => 'Recap OSIS', 'id' => '1cI9tWF-BwqiHeE5sI7ySaFixmziWzDnb'],
                ['judul' => 'Adzan', 'id' => '1JcZY0PfRESjZCIBTSBfrHKq_ctsbV3Ia'],
                ['judul' => 'Berbagi Ramadhan', 'id' => '1b6O3gVozC-ODEQ-L0m-Qp2nCMHrjO_Se'],
                ['judul' => 'Berbagi Sembako Ramadhan', 'id' => '1JGKDatzjQJyBf_8kADnRJh0qATQBPdBj'],
                ['judul' => 'Gladi Bersih TKA DAY 1', 'id' => '1FxvqSVIpKMeOCt1ZKIMn6oBScjM4bROX'],
                ['judul' => 'Gladi Bersih TKA DAY 2', 'id' => '1La3uwDILhjGFNBfVQAobQbIagZd50PRV'],
                ['judul' => 'LAPORAN PERTANGGUNG JAWABAN LPJ DAY 1', 'id' => '1AAhaMI0L6IOXo_Ati83yKJjkxaxgfn0G'],
                ['judul' => 'LAPORAN PERTANGGUNG JAWABAN LPJ DAY 2', 'id' => '1u9Ljp9w7Eu-TisZQGD2q3GsDEXt0KqCg'],
                ['judul' => 'LITERASI', 'id' => '1ytfGx5HS81HMxE5vCni6-yiOXpvITNgR'],
                ['judul' => 'LITERASI BAHASA INDONESIA ', 'id' => '1mOYyU6AsWBD1AsVhJnvUFdUKtrvEcSZ3'],
                ['judul' => 'LOMBA MEMPERINGATI HARI GURU DAY 2', 'id' => '1ytfGx5HS81HMxE5vCni6-yiOXpvITNgR'],
                ['judul' => 'LOMBA MEMPERINGATI HARI GURU DAY 1', 'id' => '1ytfGx5HS81HMxE5vCni6-yiOXpvITNgR'],
                ['judul' => 'MABID DAY 3', 'id' => '1yEoour_0tGaxGDp-xL7xl7j_M0d5YOLV'],
                ['judul' => 'MANASIK HAJI', 'id' => '1RtEZYc869eaxa-OTTnmxSbMq8OJgw2L1'],
                ['judul' => 'MUFRODAT', 'id' => '1n1ctnEy6bBeTtHJS2U8fYFClqB2tlFXt'],
                ['judul' => 'PELAKSANAAN TKA DAY 1', 'id' => '1p-Hk-xFHt9XH-u9_M7XvpeNm3dH1Z9Qd'],
                ['judul' => 'PELAKSANAAN TKA DAY 2  ', 'id' => '1K9fDGIw2frnMfDDoOJTyPc8TZTNO0QfC'],
                ['judul' => 'PERSIAPAN PASKIB MENYAMBUT HARI KEMERDEKAAN', 'id' => '1L6hUbBqpI3ChDR7ulE20RCLnUfYpwD3g'],
                ['judul' => 'PILIHAN KETUA WAKIL OSIS 2025-2026 ', 'id' => '1_aH_suby-Q3xbcY5cc1DrY3FrXSH2jI7'],
                ['judul' => 'SHOLAT HAJAD', 'id' => '1_aH_suby-Q3xbcY5cc1DrY3FrXSH2jI7'],
                ['judul' => 'SHOLAWAT ', 'id' => '13SsEHGndXCmhnXh780HrFnXrqtl2y12A'],
                ['judul' => 'SIMULASI TKA', 'id' => '1AtB1bCisxdHzSWUA1GndUkoqpZjAWGRc'],
                ['judul' => 'SOSIALIASI STUDY ABOARD', 'id' => '1ZYFMeJbtPb7jmW6rniDrIB58xMHI6eZm'],
                ['judul' => 'UJIAN AKHIR SEKOLAH', 'id' => '1IU2dqFcAz-j9Z_Z3Pcy-o5GaKiItwk_3'],
                ['judul' => 'VOCABULARY', 'id' => '17XwLbJMoBJD2EvWjhaGNpR54TrvrMCO1'],
                ['judul' => 'WEEKLY SPEECH', 'id' => '1OtfGGSTlDBA5xj1bEeb_3aRqFd496S0-'],
                ['judul' => 'WISUDA ANGKATAN XII', 'id' => '1Si15V15BUYz1gibsStFFylNo1xjjdgnW'],
                ['judul' => 'YASINAN KHUSSUSON', 'id' => '1SYClhEA40W5NvjTPf8EJceqpZhjnzh4Z'],

            ]
        ],
        'umum' => [ // Kategori Tambahan untuk Gedung/Fasilitas
            'label' => 'Fasilitas & Kegiatan',
            'fotos' => [
                'gedung 1.jpg', 'gedung 2.jpg', 'gedung 4.jpg', 'ruang lab komputer 2.jpg',
                'MABID.jpg', 'MANASIK 5.jpg', 'MUSEUM SEJARAH AL-QUR’AN.jpg',
                'PRESTASI.jpg', 'TRHOPY PERHARGAAN JUARA LOMBA.jpg',
                'EKSTRAKURIKULER FUTSAL (foto).jpg', 'EKSTRAKURIKULER TAHFIZH (foto).jpg'
            ],
            'videos' => []
        ]
    ];
@endphp

@section('content')

    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-24" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/90"></div>
        <div class="relative max-w-5xl mx-auto px-6 text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Galeri Sekolah</h1>
            <div class="flex items-center justify-center gap-2 text-sm text-yellow-400 font-semibold tracking-widest uppercase">
                <span>Beranda</span><span class="text-white/50">/</span><span>Galeri</span>
            </div>
        </div>
    </section>

    {{-- NAVIGASI UNIT (TABS UTAMA) --}}
    <section class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm overflow-x-auto no-scrollbar">
        <div class="max-w-7xl mx-auto px-4 md:px-6">
            <div class="flex justify-start md:justify-center gap-2 md:gap-4 py-4 min-w-max">
                @foreach($gallery_data as $key => $data)
                    <button onclick="switchUnit('{{ $key }}')" id="tab-unit-{{ $key }}" 
                        class="tab-unit-btn px-6 py-2.5 rounded-full font-bold text-sm md:text-base transition-all duration-300 border-2 
                        {{ $key === 'umum' ? 'bg-[#064E2E] text-white border-[#064E2E]' : 'text-gray-500 border-transparent hover:bg-gray-100' }}">
                        {{ $data['label'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KONTEN UTAMA --}}
    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-[90rem] mx-auto px-4 md:px-8">

            @foreach($gallery_data as $key => $data)
                {{-- Container per Unit --}}
                <div id="content-unit-{{ $key }}" class="content-unit {{ $key === 'umum' ? '' : 'hidden' }} animate-fade-in">
                    
                    {{-- Filter Tipe (Foto / Video) --}}
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 border-l-4 border-[#064E2E] pl-4">Galeri {{ $data['label'] }}</h2>
                            <p class="text-gray-500 text-sm pl-5 mt-1">Dokumentasi kegiatan dan fasilitas.</p>
                        </div>
                        
                        <div class="flex bg-white p-1 rounded-lg border border-gray-200 shadow-sm self-start">
                            <button onclick="filterType('{{ $key }}', 'all')" id="filter-{{ $key }}-all" class="filter-btn-{{ $key }} px-4 py-1.5 rounded-md text-sm font-semibold bg-gray-100 text-gray-800 transition-colors">Semua</button>
                            <button onclick="filterType('{{ $key }}', 'foto')" id="filter-{{ $key }}-foto" class="filter-btn-{{ $key }} px-4 py-1.5 rounded-md text-sm font-semibold text-gray-500 hover:text-gray-800 transition-colors">Foto</button>
                            <button onclick="filterType('{{ $key }}', 'video')" id="filter-{{ $key }}-video" class="filter-btn-{{ $key }} px-4 py-1.5 rounded-md text-sm font-semibold text-gray-500 hover:text-gray-800 transition-colors">Video</button>
                        </div>
                    </div>

                    {{-- Section Foto --}}
                    @if(count($data['fotos']) > 0)
                        <div id="section-{{ $key }}-foto" class="section-type mb-12">
                            <div class="flex items-center gap-2 mb-4 text-green-800 font-bold border-b border-gray-200 pb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                Foto Terbaru
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3 md:gap-4">
                                @foreach($data['fotos'] as $img)
                                    @php $imgSrc = asset('images/' . $img); @endphp
                                    <div onclick="openPhotoModal('{{ $imgSrc }}')" 
                                         class="group relative aspect-square bg-gray-200 rounded-lg overflow-hidden cursor-zoom-in shadow-sm hover:shadow-lg transition-all duration-300">
                                        <img src="{{ $imgSrc }}" loading="lazy" alt="Foto {{ $key }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" onerror="this.src='{{ asset('images/images2.png') }}'">
                                        <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center text-white">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Section Video --}}
                    @if(count($data['videos']) > 0)
                        <div id="section-{{ $key }}-video" class="section-type mb-12">
                            <div class="flex items-center gap-2 mb-4 text-red-700 font-bold border-b border-gray-200 pb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2" ry="2"/></svg>
                                Video Dokumentasi
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                                @foreach($data['videos'] as $video)
                                    @php $thumbUrl = "https://drive.google.com/thumbnail?id=" . $video['id'] . "&sz=w640"; @endphp
                                    <div onclick="playVideo('{{ $video['id'] }}')" class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden cursor-pointer hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                        <div class="relative aspect-video bg-gray-200">
                                            <img src="{{ $thumbUrl }}" loading="lazy" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/images2.png') }}'">
                                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors flex items-center justify-center">
                                                <div class="w-12 h-12 bg-red-600 text-white rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="p-3">
                                            <h3 class="font-bold text-gray-800 text-sm line-clamp-2 group-hover:text-[#064E2E]">{{ $video['judul'] }}</h3>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- State Kosong Jika Tidak Ada Data --}}
                    @if(count($data['fotos']) == 0 && count($data['videos']) == 0)
                        <div class="text-center py-20 bg-white rounded-xl border-2 border-dashed border-gray-300">
                            <p class="text-gray-400">Belum ada dokumentasi untuk unit ini.</p>
                        </div>
                    @endif

                </div>
            @endforeach

        </div>
    </section>

    {{-- MODAL --}}
    <div id="photoModal" class="fixed inset-0 z-[60] hidden bg-black/95 backdrop-blur-sm flex items-center justify-center p-4" onclick="closePhotoModal()">
        <button class="absolute top-6 right-6 text-white hover:text-yellow-400 p-2"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
        <img id="modalImg" src="" class="max-w-full max-h-[90vh] rounded shadow-2xl object-contain" onclick="event.stopPropagation()">
    </div>
    <div id="videoModal" class="fixed inset-0 z-[60] hidden bg-black/95 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative w-full max-w-4xl bg-black rounded-xl overflow-hidden shadow-2xl border border-white/10">
            <button onclick="closeVideoModal()" class="absolute top-4 right-4 z-10 text-white bg-black/50 rounded-full p-2 hover:bg-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>
            <div class="relative pt-[56.25%]"><iframe id="driveIframe" class="absolute top-0 left-0 w-full h-full" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe></div>
        </div>
    </div>

    @include('components.footer')

    @push('scripts')
    <script>
        // LOGIC PINDAH UNIT (TAB UTAMA)
        function switchUnit(unitKey) {
            // Sembunyikan semua konten unit
            document.querySelectorAll('.content-unit').forEach(el => el.classList.add('hidden'));
            
            // Tampilkan konten unit yang dipilih
            const targetContent = document.getElementById('content-unit-' + unitKey);
            if(targetContent) {
                targetContent.classList.remove('hidden');
                // Reset filter ke 'all' setiap pindah unit
                filterType(unitKey, 'all');
            }

            // Update Style Tombol Tab
            document.querySelectorAll('.tab-unit-btn').forEach(btn => {
                btn.classList.remove('bg-[#064E2E]', 'text-white', 'border-[#064E2E]');
                btn.classList.add('text-gray-500', 'border-transparent', 'hover:bg-gray-100');
            });
            
            const activeBtn = document.getElementById('tab-unit-' + unitKey);
            if(activeBtn) {
                activeBtn.classList.remove('text-gray-500', 'border-transparent', 'hover:bg-gray-100');
                activeBtn.classList.add('bg-[#064E2E]', 'text-white', 'border-[#064E2E]');
            }
        }

        // LOGIC FILTER TIPE (FOTO / VIDEO / ALL) DI DALAM UNIT
        function filterType(unitKey, type) {
            const container = document.getElementById('content-unit-' + unitKey);
            const sectionFoto = container.querySelector('[id*="-foto"].section-type'); // Cari elemen section foto
            const sectionVideo = container.querySelector('[id*="-video"].section-type'); // Cari elemen section video

            // Reset Tombol Filter Style
            const btns = container.querySelectorAll(`[id^="filter-${unitKey}"]`);
            btns.forEach(btn => {
                btn.classList.remove('bg-gray-100', 'text-gray-800');
                btn.classList.add('text-gray-500', 'hover:text-gray-800');
            });
            const activeBtn = document.getElementById(`filter-${unitKey}-${type}`);
            if(activeBtn) {
                activeBtn.classList.remove('text-gray-500', 'hover:text-gray-800');
                activeBtn.classList.add('bg-gray-100', 'text-gray-800');
            }

            // Logic Tampilan
            if (type === 'all') {
                if(sectionFoto) sectionFoto.classList.remove('hidden');
                if(sectionVideo) sectionVideo.classList.remove('hidden');
            } else if (type === 'foto') {
                if(sectionFoto) sectionFoto.classList.remove('hidden');
                if(sectionVideo) sectionVideo.classList.add('hidden');
            } else if (type === 'video') {
                if(sectionFoto) sectionFoto.classList.add('hidden');
                if(sectionVideo) sectionVideo.classList.remove('hidden');
            }
        }

        // MODAL LOGIC (SAMA SEPERTI SEBELUMNYA)
        const photoModal = document.getElementById('photoModal'); const modalImg = document.getElementById('modalImg');
        function openPhotoModal(src) { modalImg.src = src; photoModal.classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
        function closePhotoModal() { photoModal.classList.add('hidden'); setTimeout(() => { modalImg.src = ''; }, 200); document.body.style.overflow = 'auto'; }

        const videoModal = document.getElementById('videoModal'); const videoIframe = document.getElementById('driveIframe');
        function playVideo(id) { videoIframe.src = `https://drive.google.com/file/d/${id}/preview`; videoModal.classList.remove('hidden'); }
        function closeVideoModal() { videoModal.classList.add('hidden'); videoIframe.src = ''; }
        
        document.addEventListener('keydown', (e) => { if (e.key === "Escape") { closePhotoModal(); closeVideoModal(); } });

        // Init Default Tab
        document.addEventListener('DOMContentLoaded', () => {
            switchUnit('umum'); // Default tab yang aktif saat pertama kali load
        });
    </script>

    <style>
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @endpush

@endsection