@extends('layouts.app')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-cover bg-center" style="background-image: url('{{ asset('images/images2.png') }}');">
        <div class="absolute inset-0 bg-[#064E2E]/80"></div>
        <div class="relative max-w-5xl mx-auto px-6 py-24 text-center text-white">
            <p class="text-xs uppercase tracking-widest opacity-90 mb-2">Blog & Artikel</p>
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Baca Berita Terbaru Kami</h1>
            <p class="text-sm uppercase tracking-widest text-brand-yellow font-semibold">
                Beranda > Berita
            </p>
        </div>
    </section>

    {{-- Konten Berita --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            {{-- Optional: kategori / filter sederhana --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-brand-green">Blog & Artikel</h2>
                <div class="flex items-center gap-2">
                    <button class="px-4 py-2 rounded-lg bg-brand-green text-white text-sm hover:bg-brand-dark transition">
                        Semua
                    </button>
                    {{-- Kategori dummy (bisa dikembangkan nanti) --}}
                    <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green text-sm hover:bg-green-100 transition">
                        Berita
                    </button>
                    <button class="px-4 py-2 rounded-lg bg-green-50 text-brand-green text-sm hover:bg-green-100 transition">
                        Kegiatan
                    </button>
                </div>
            </div>

            {{-- Grid Berita --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                
                @forelse ($posts as $post)
                    <article class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden border border-green-50 flex flex-col h-full">
                        <div class="relative h-56 flex-shrink-0">
                            {{-- Gambar Artikel --}}
                            <img
                                src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/default-news.jpg') }}"
                                alt="{{ $post->title }}"
                                class="w-full h-full object-cover"
                                onerror="this.src='{{ asset('images/images2.png') }}'" {{-- Fallback image --}}
                            />
                            
                            {{-- Tag Dummy (Bisa diganti jika ada kolom kategori) --}}
                            <span class="absolute top-3 right-3 inline-block rounded-full bg-brand-green text-white text-[11px] font-semibold px-3 py-1 shadow">
                                BERITA
                            </span>
                        </div>

                        <div class="p-5 flex flex-col flex-grow">
                            <a href="#" {{-- Nanti diganti route detail --}}
                               class="block text-lg font-semibold text-brand-black hover:text-brand-green transition line-clamp-2 mb-3">
                                {{ $post->title }}
                            </a>
                            
                            {{-- Excerpt (Cuplikan) --}}
                            <p class="text-sm text-gray-600 leading-relaxed line-clamp-3 mb-auto">
                                {{ Str::limit(strip_tags($post->content), 120) }}
                            </p>

                            <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-4 h-4 text-brand-green"></i> 
                                    {{ $post->published_at->format('d M Y') }}
                                </span>
                                <a href="#" {{-- Nanti diganti route detail --}}
                                   class="inline-flex items-center gap-1 text-brand-green font-medium hover:underline group">
                                    Baca selengkapnya
                                    <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="inline-block p-4 rounded-full bg-green-50 mb-4">
                            <i data-lucide="file-x" class="w-10 h-10 text-brand-green"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Belum ada berita</h3>
                        <p class="text-gray-500 mt-2">Nantikan informasi terbaru dari kami segera.</p>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="mt-10 flex justify-center">
                {{ $posts->links('pagination::tailwind') }}
            </div>
        </div>
    </section>

    @include('components.footer')
@endsection