@extends('layouts.admin')

@php $header_title = "Tambah Artikel Baru"; @endphp

@section('content')
    <div class="max-w-4xl mx-auto">
        
        <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-green-700 mb-6 font-medium transition-colors">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    {{-- Judul --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Artikel</label>
                        <input type="text" name="title" value="{{ old('title') }}" 
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all placeholder-gray-300"
                               placeholder="Contoh: Kegiatan Maulid Nabi di Sekolah...">
                        @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tanggal Posting --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Waktu Posting</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full md:w-1/2 px-4 py-3 rounded-xl border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                        @error('published_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Upload Gambar --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Utama</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition bg-white relative">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(event)">
                            <div class="text-gray-500" id="upload-placeholder">
                                <i class="fas fa-cloud-upload-alt text-3xl mb-2 text-green-500"></i>
                                <p class="text-sm">Klik atau seret gambar ke sini</p>
                                <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (Max 2MB)</p>
                            </div>
                            <img id="preview-img" class="hidden max-h-48 mx-auto rounded-lg shadow-md mt-2">
                        </div>
                        @error('image') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Konten Deskripsi --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi / Isi Artikel</label>
                        <textarea name="content" rows="10" 
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all"
                                  placeholder="Tulis isi artikel di sini...">{{ old('content') }}</textarea>
                        @error('content') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-[#064E2E] hover:bg-green-800 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1">
                            <i class="fas fa-paper-plane mr-2"></i> Publikasikan Artikel
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        // Preview Image Script
        function previewImage(event) {
            const file = event.target.files[0];
            if(file){
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-img').src = e.target.result;
                    document.getElementById('preview-img').classList.remove('hidden');
                    document.getElementById('upload-placeholder').classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection