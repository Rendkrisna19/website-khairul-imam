@extends('layouts.admin')

@php $header_title = "Kelola Artikel"; @endphp

@section('content')
    
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 text-lg">Daftar Artikel</h3>
            <a href="{{ route('admin.articles.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-[#064E2E] font-bold py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Artikel
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3">Gambar</th>
                        <th class="px-6 py-3">Judul & Slug</th>
                        <th class="px-6 py-3">Tanggal Post</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" class="w-16 h-16 object-cover rounded-lg border border-gray-200">
                                @else
                                    <span class="text-gray-400 text-xs">No Image</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800 text-base">{{ $article->title }}</p>
                                <p class="text-xs text-blue-500 mt-1">/{{ $article->slug }}</p>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ Str::limit($article->content, 50) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <i class="far fa-calendar-alt text-green-600"></i>
                                    {{ $article->published_at->format('d M Y, H:i') }} WIB
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="bg-blue-50 text-blue-600 p-2 rounded-lg hover:bg-blue-100 transition">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 text-red-600 p-2 rounded-lg hover:bg-red-100 transition">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Belum ada artikel yang diposting.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        <div class="p-4">
            {{ $articles->links() }}
        </div>
    </div>
@endsection