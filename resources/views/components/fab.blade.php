{{-- Floating Buttons: WhatsApp & Scroll To Top --}}
<div x-data="fab()" x-init="init()" class="fixed inset-0 pointer-events-none z-[60]">
  {{-- WhatsApp --}}
  <a  href="https://wa.me/6281234567890"  {{-- ganti nomor --}}
      target="_blank" rel="noopener"
      aria-label="Chat WhatsApp"
      class="pointer-events-auto fixed left-5 bottom-24 md:bottom-8 inline-flex items-center justify-center
             w-14 h-14 rounded-full bg-[#25D366] text-white shadow-xl ring-2 ring-white/50
             hover:scale-105 transition transform">
      {{-- icon WA --}}
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="w-7 h-7 fill-current">
        <path d="M380.9 97.1C339 55.1 283.2 32 224.8 32 106.8 32 10 128.8 10 246.8c0 42.6 11.2 84.3 32.5 120.8L0 480l116.4-42.6c35.7 19.5 76 29.8 117.5 29.8h.1c118 0 214.8-96.8 214.8-214.8 0-58.4-23.1-114.2-65-156.1zM224 426.6h-.1c-36.6 0-72.4-9.8-103.6-28.3l-7.4-4.4-69 25.2 24.6-70.8-4.8-7.5C45.1 313.9 35 280.7 35 246.8 35 144.1 117.1 62 219.8 62c55.9 0 108.5 21.8 148 61.3 39.4 39.5 61.2 92.1 61.2 148 0 102.7-82.1 184.8-184.9 184.8zm101.7-138.2c-5.6-2.8-33.1-16.3-38.2-18.1-5.1-1.9-8.8-2.8-12.5 2.8s-14.3 18.1-17.5 21.9-6.4 4.2-12 1.4c-32.6-16.3-54-29.1-75.4-66.1-5.7-9.8 5.7-9.1 16.3-30.2 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.3-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2s-9.7 1.4-14.8 6.9-19.4 19-19.4 46.4 19.9 53.8 22.6 57.6c2.8 3.7 39.2 59.8 95 83.9 13.3 5.7 23.7 9.1 31.8 11.6 13.3 4.2 25.4 3.6 35 2.2 10.7-1.6 33.1-13.5 37.7-26.6 4.7-13.1 4.7-24.3 3.3-26.7-1.5-2.2-5.6-3.6-11.2-6.5z"/>
      </svg>
      {{-- ping / glow --}}
      <span class="absolute inset-0 rounded-full bg-white/20 animate-ping"></span>
  </a>

  {{-- Scroll To Top --}}
  <button @click="toTop()"
          x-show="showTop"
          x-transition.opacity
          aria-label="Kembali ke atas"
          class="pointer-events-auto fixed right-5 bottom-8 inline-flex items-center justify-center
                 w-12 h-12 rounded-full bg-brand-black text-white shadow-xl border border-white/20
                 hover:bg-brand-green transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
    </svg>
  </button>
</div>

<script>
  function fab(){
    return {
      showTop: false,
      init(){
        const onScroll = () => this.showTop = window.scrollY > 300;
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
      },
      toTop(){
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    }
  }
</script>
