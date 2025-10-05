@extends('layouts.app')

@section('content')
    {{-- Navbar --}}

    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Sambutan Kepala Sekolah</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                Beranda > Sambutan Kepala Sekolah
            </p>
        </div>
    </section>

    {{-- Konten Sambutan --}}
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6 md:px-10 flex flex-col md:flex-row gap-10 items-center">
            {{-- Foto Kepala Sekolah --}}
            <div class="flex-shrink-0 w-full md:w-1/3">
                <img src="{{ asset('images/images2.png') }}" alt="Kepala Sekolah"
                     class="rounded-xl shadow-lg w-full object-cover">
            </div>

            {{-- Sambutan --}}
            <div class="md:w-2/3">
                <h2 class="text-2xl font-bold text-brand-green mb-4">
                    Assalamu’alaikum Warahmatullahi Wabarakatuh
                </h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Puji syukur kita panjatkan ke hadirat Allah SWT atas limpahan rahmat dan karunia-Nya sehingga
                    website Khairul Imam Islamic School ini dapat hadir sebagai media informasi dan komunikasi bagi
                    masyarakat luas.
                </p>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Kami berharap kehadiran website ini dapat menjadi sarana transparansi dan keterbukaan informasi
                    sekolah, baik dalam bidang akademik maupun kegiatan siswa yang menunjang pengembangan karakter
                    dan prestasi.
                </p>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Semoga Allah SWT senantiasa memberikan keberkahan dan kemudahan bagi kita semua dalam
                    melaksanakan amanah pendidikan ini. Aamiin.
                </p>

                <div class="mt-8">
                    <p class="font-semibold text-brand-green">Kepala Sekolah,</p>
                    <p class="text-brand-dark font-bold text-lg">Ustadz Ahmad Syafii, M.Pd</p>
                </div>
            </div>
        </div>
    </section>

    @include('components.footer')
@endsection
