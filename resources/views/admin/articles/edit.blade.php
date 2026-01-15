@extends('layouts.admin')

@php $header_title = "Edit Artikel"; @endphp

@section('content')
    <div class="max-w-4xl mx-auto">
        
        <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-green-700 mb-6 font-medium transition-colors">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Judul Artikel</label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}" 
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-green-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Waktu Posting</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at->format('Y-m-d\TH:i')) }}"
                               class="w-full md:w-1/2 px-4 py-3 rounded-xl border border-gray-300 focus:border-green-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Gambar (Opsional)</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition bg-white relative">
                            <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(event)">
                            
                            {{-- Preview Gambar Lama atau Baru --}}
                            <img id="preview-img" src="{{ asset('storage/' . $article->image) }}" class="max-h-48 mx-auto rounded-lg shadow-md">
                            
                            <p class="text-xs text-gray-400 mt-2">Klik area ini untuk mengganti gambar</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi / Isi Artikel</label>
                        <textarea name="content" rows="10" 
                                  class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-green-500 outline-none">{{ old('content', $article->content) }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-[#064E2E] hover:bg-green-800 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if(file){
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-img').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection