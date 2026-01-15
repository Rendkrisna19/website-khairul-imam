@extends('layouts.admin')

@php
    $header_title = 'Dashboard Overview'; // Judul Header
@endphp

@section('content')

    {{-- Welcome Card --}}
    <div class="bg-gradient-to-r from-[#064E2E] to-[#0B7A42] rounded-2xl p-6 text-white shadow-lg mb-8 relative overflow-hidden">
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-green-100 text-sm">Ini adalah panel kontrol utama untuk mengelola website sekolah.</p>
            </div>
            <div class="hidden md:block">
                <span class="bg-white/20 px-4 py-2 rounded-lg text-sm font-mono backdrop-blur-sm">
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </div>
        {{-- Dekorasi Background --}}
        <div class="absolute right-0 top-0 h-full w-1/3 bg-white/5 skew-x-12"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-yellow-400/20 rounded-full blur-3xl"></div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        {{-- Card 1: Artikel --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-newspaper"></i>
                </div>
                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">+2 Baru</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Total Artikel</h3>
            <p class="text-3xl font-bold text-gray-800 mt-1">12</p>
            <a href="#" class="text-blue-600 text-sm font-semibold mt-4 inline-block hover:underline">Kelola Artikel &rarr;</a>
        </div>

        {{-- Card 2: Pendaftar --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-users"></i>
                </div>
                <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded">Segera Cek</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Pendaftar Baru</h3>
            <p class="text-3xl font-bold text-gray-800 mt-1">45</p>
            <a href="#" class="text-orange-600 text-sm font-semibold mt-4 inline-block hover:underline">Lihat Data &rarr;</a>
        </div>

        {{-- Card 3: Galeri --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-images"></i>
                </div>
            </div>
            <h3 class="text-gray-500 text-sm font-medium">Total Foto/Video</h3>
            <p class="text-3xl font-bold text-gray-800 mt-1">128</p>
            <a href="#" class="text-purple-600 text-sm font-semibold mt-4 inline-block hover:underline">Atur Galeri &rarr;</a>
        </div>

    </div>

    {{-- Recent Activity / Table Placeholder --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Pendaftar Terbaru</h3>
            <button class="text-sm text-green-600 font-semibold hover:underline">Lihat Semua</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">Nama Siswa</th>
                        <th class="px-6 py-3">Unit</th>
                        <th class="px-6 py-3">Tanggal Daftar</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Dummy Data Row --}}
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">Ahmad Fulan</td>
                        <td class="px-6 py-4">SMA IT</td>
                        <td class="px-6 py-4">24 Des 2025</td>
                        <td class="px-6 py-4"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-bold">Pending</span></td>
                        <td class="px-6 py-4 text-center">
                            <a href="#" class="text-blue-600 hover:text-blue-900"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">Siti Aminah</td>
                        <td class="px-6 py-4">SD IT</td>
                        <td class="px-6 py-4">23 Des 2025</td>
                        <td class="px-6 py-4"><span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-bold">Terverifikasi</span></td>
                        <td class="px-6 py-4 text-center">
                            <a href="#" class="text-blue-600 hover:text-blue-900"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection