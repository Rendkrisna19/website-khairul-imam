@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Galeri Sekolah</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                Beranda > Galeri
            </p>
        </div>
    </section>

    {{-- Konten Galeri --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <h2 class="text-3xl font-bold text-brand-green mb-10 text-center">Dokumentasi Kegiatan Sekolah</h2>

            {{-- Grid Galeri --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ([
                    'images2.png',
                    'images2.png',
                    'images2.png',
                    'images2.png',
                    'images2.png',
                    'images2.png',
                    'images2.png',
                    'images2.png',
                    'images2.png'
                ] as $img)
                    <div
                        class="relative group overflow-hidden rounded-xl shadow-md hover:shadow-xl transition-all duration-500"
                    >
                        <img src="{{ asset('images/' . $img) }}"
                             alt="Foto Kegiatan"
                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-[#0B7A42]/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <p class="text-white font-semibold text-lg">Kegiatan Sekolah</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('components.footer')
@endsection
