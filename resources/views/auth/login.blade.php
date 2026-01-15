@extends('layouts.app') {{-- Pastikan Anda punya layout guest, atau ganti dengan layout HTML biasa --}}

@section('content')
<div class="min-h-screen flex items-center justify-center relative overflow-hidden">

    {{-- 1. BACKGROUND IMAGE --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/images2.png') }}" alt="Background Sekolah" 
             class="w-full h-full object-cover animate-pulse-slow">
    </div>

    {{-- 2. OVERLAY GRADIENT (HIJAU KHAS) --}}
    {{-- Memberikan efek gelap agar teks terbaca jelas --}}
    <div class="absolute inset-0 z-0 bg-gradient-to-br from-[#064E2E]/95 via-[#0B7A42]/85 to-[#064E2E]/90"></div>

    {{-- 3. DEKORASI VISUAL (Lingkaran & Partikel) --}}
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-yellow-400/20 rounded-full blur-3xl animate-blob"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-green-400/10 rounded-full blur-3xl animate-blob animation-delay-2000"></div>

    {{-- 4. KARTU LOGIN (GLASSMORPHISM) --}}
    <div class="relative z-10 w-full max-w-md p-8 mx-4">
        
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl shadow-2xl overflow-hidden relative">
            
            {{-- Hiasan Atas Kartu --}}
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-green-400 via-yellow-400 to-green-600"></div>

            <div class="p-8">
                
                {{-- LOGO & JUDUL --}}
                <div class="text-center mb-8">
                    <div class="inline-block p-3 rounded-full bg-white/10 border border-white/20 shadow-inner mb-4">
                        <img src="{{ asset('logo.png') }}" alt="Logo Khairul Imam" 
                             class="w-20 h-20 object-contain drop-shadow-md transform hover:scale-110 transition-transform duration-300">
                    </div>
                    <h2 class="text-3xl font-bold text-white tracking-wide">Selamat Datang</h2>
                    <p class="text-green-100 text-sm mt-2 font-light">Sistem Informasi Akademik & Administrasi</p>
                </div>

                {{-- FORM LOGIN --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Input Email --}}
                    <div class="group">
                        <label for="email" class="block text-xs font-bold text-yellow-300 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-green-200 group-focus-within:text-yellow-400 transition-colors"></i>
                            </div>
                            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                                class="w-full pl-11 pr-4 py-3 bg-black/20 border border-white/10 rounded-xl text-white placeholder-green-200/50 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:bg-black/30 transition-all duration-300"
                                placeholder="Masukkan email anda...">
                        </div>
                        @error('email')
                            <span class="text-red-300 text-xs mt-1 ml-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Input Password --}}
                    <div class="group">
                        <label for="password" class="block text-xs font-bold text-yellow-300 uppercase tracking-widest mb-2 ml-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-green-200 group-focus-within:text-yellow-400 transition-colors"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-11 pr-4 py-3 bg-black/20 border border-white/10 rounded-xl text-white placeholder-green-200/50 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:bg-black/30 transition-all duration-300"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <span class="text-red-300 text-xs mt-1 ml-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Remember Me & Forgot Password --}}
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center text-green-100 hover:text-white cursor-pointer transition-colors">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-yellow-400 shadow-sm focus:border-yellow-300 focus:ring focus:ring-yellow-200 focus:ring-opacity-50 mr-2">
                            <span>Ingat Saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-yellow-300 hover:text-yellow-200 font-semibold transition-colors hover:underline">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    {{-- Tombol Login --}}
                    <button type="submit" class="w-full group relative overflow-hidden bg-yellow-400 hover:bg-yellow-300 text-[#064E2E] font-bold py-3.5 px-4 rounded-xl shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                        <div class="absolute inset-0 w-full h-full bg-white/30 group-hover:w-0 transition-all duration-500"></div>
                        <span class="relative flex items-center justify-center gap-2">
                            MASUK SEKARANG <i class="fas fa-arrow-right"></i>
                        </span>
                    </button>

                </form>
            </div>
            
            {{-- Footer Kartu --}}
            <div class="bg-black/20 p-4 text-center border-t border-white/10">
                <p class="text-green-200 text-xs">
                    &copy; {{ date('Y') }} Yayasan Pendidikan Islam Khairul Imam.
                </p>
            </div>
        </div>
        
        {{-- Link Kembali --}}
        <div class="text-center mt-6">
            <a href="/" class="inline-flex items-center gap-2 text-white/70 hover:text-white transition-colors text-sm font-medium">
                <i class="fas fa-chevron-left"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

{{-- Tambahan CSS Custom untuk Animasi Blob --}}
<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animate-pulse-slow {
        animation: pulse 10s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>
@endsection