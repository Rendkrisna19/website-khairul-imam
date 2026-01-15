{{-- File: resources/views/components/gallery-grid.blade.php --}}
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mt-8">
    <h3 class="font-bold text-green-900 mb-4 flex items-center gap-2 border-b pb-2">
        {{-- Icon Gambar --}}
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
        Dokumentasi Kegiatan {{ strtoupper($level) }}
    </h3>
    
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        {{-- Looping menampilkan 6 gambar --}}
        @for($i=1; $i<=6; $i++)
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden relative group">
                {{-- Perhatikan: nama file gambar akan otomatis menyesuaikan level (ra-1.jpg, sd-1.jpg, dst) --}}
                <img src="{{ asset('images/gallery/'.$level.'-'.$i.'.jpg') }}" 
                     loading="lazy" 
                     alt="Dokumentasi {{ $level }} {{ $i }}" 
                     class="w-full h-full object-cover hover:scale-110 transition duration-500">
            </div>
        @endfor
    </div>
</div>