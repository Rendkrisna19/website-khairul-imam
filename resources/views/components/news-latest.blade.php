<section id="news" class="py-16 bg-white" data-aos="fade-up" data-aos-duration="1000">
    <div class="max-w-7xl mx-auto px-4">
        
        {{-- Header Section --}}
        <div class="flex items-center justify-between gap-4 mb-8" data-aos="fade-up" data-aos-delay="100">
            <div>
                <p class="text-sm uppercase tracking-wide text-brand-black/80">Blog & Artikel</p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-brand-black">Artikel Terbaru</h2>
            </div>

            {{-- Tombol Lihat Semua (Desktop) --}}
            <a href="{{ route('berita') }}"
               class="hidden sm:inline-flex items-center gap-2 bg-brand-black text-white font-semibold px-5 py-3 rounded-full hover:opacity-95 transition"
               data-aos="fade-left" data-aos-delay="200">
                Lihat Semua Berita
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- Grid Artikel (Data Real) --}}
        <div class="grid md:grid-cols-3 gap-8">
            
            @forelse ($posts as $index => $p)
                <a href="#" {{-- Nanti bisa diganti route detail: route('berita.show', $p->slug) --}}
                   class="group block border border-green-100 hover:border-green-200 rounded-2xl overflow-hidden bg-white shadow-sm hover:shadow-md transition-all h-full flex flex-col"
                   data-aos="fade-up" data-aos-delay="{{ 150 * $index }}">
                    
                    {{-- Gambar --}}
                    <div class="relative h-64 shrink-0 overflow-hidden">
                        {{-- Logika Gambar: Cek Storage -> Fallback ke Image Default --}}
                        <img src="{{ $p->image ? asset('storage/' . $p->image) : asset('images/images2.png') }}" 
                             alt="{{ $p->title }}"
                             class="w-full h-full object-cover group-hover:brightness-105 group-hover:scale-105 transition duration-500"
                             onerror="this.src='{{ asset('images/images2.png') }}'">
                        
                        {{-- Badge (Statis 'BERITA' atau bisa dinamis jika nanti ada kategori) --}}
                        <span class="absolute top-3 right-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-green text-white shadow">
                            BERITA
                        </span>
                    </div>

                    {{-- Konten --}}
                    <div class="p-5 flex flex-col flex-grow">
                        {{-- Judul --}}
                        <h3 class="text-lg md:text-xl font-extrabold text-brand-black group-hover:text-brand-green transition line-clamp-2 leading-snug">
                            {{ $p->title }}
                        </h3>
                        
                        {{-- Tanggal (Opsional, tambahan agar informatif) --}}
                        <div class="mt-2 text-xs text-gray-400 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $p->published_at ? $p->published_at->format('d M Y') : $p->created_at->format('d M Y') }}
                        </div>

                        {{-- Excerpt / Cuplikan --}}
                        <p class="mt-3 text-sm text-gray-600 line-clamp-3 mb-4 flex-grow leading-relaxed">
                            {{ Str::limit(strip_tags($p->content), 100) }}
                        </p>

                        {{-- Tombol Selengkapnya --}}
                        <div class="mt-auto inline-flex items-center gap-1 text-brand-black font-semibold group-hover:text-brand-green text-sm transition-colors">
                            SELENGKAPNYA
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                {{-- State Kosong --}}
                <div class="col-span-3 text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500 font-medium">Belum ada artikel terbaru yang diterbitkan.</p>
                </div>
            @endforelse

        </div>

        {{-- Tombol Lihat Semua (Mobile) --}}
        <div class="sm:hidden text-center mt-8" data-aos="fade-up" data-aos-delay="300">
            <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 bg-brand-black text-white font-semibold px-5 py-3 rounded-full hover:opacity-95 transition">
                Lihat Semua Berita
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

    </div>
</section>