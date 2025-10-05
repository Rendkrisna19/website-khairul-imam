<section id="headmaster" class="py-16 md:py-20">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-10 lg:gap-14 items-center">
      {{-- FOTO + BADGE NAMA --}}
      <div>
        <div class="relative rounded-2xl overflow-hidden border border-green-100 shadow-sm">
          <img
            src="{{ asset('images/images3.png') }}"
            alt="Gedung Khairul Imam"
            class="w-full h-full object-cover">
          {{-- badge nama kepala sekolah --}}
          <div
            class="absolute left-4 md:left-6 bottom-4 md:bottom-6
                   bg-brand-green text-white font-semibold
                   rounded-lg px-4 py-2 md:px-5 md:py-2.5
                   shadow ring-1 ring-white/10">
            <span class="block leading-tight text-sm md:text-base">
              Sigit Ari Wibowo, S.Pd.
            </span>
            <span class="block text-xs md:text-sm font-normal opacity-90 -mt-0.5">
              Kepala Sekolah
            </span>
          </div>
        </div>
      </div>

      {{-- TEKS SAMBUTAN --}}
      <div>
        <p class="text-xs tracking-widest font-semibold uppercase text-brand-green">
          Selamat Datang di Khairul Imam
        </p>
        <h2 class="mt-2 text-3xl md:text-4xl font-bold text-brand-black">
          Sambutan Kepala Sekolah
        </h2>

        <p class="mt-5 text-brand-black/70 font-semibold">
          Bismillahirrahmanirrahim
        </p>
        <p class="mt-2 text-brand-black/70 font-semibold">
          Assalamu’alaikum Warahmatullahi Wabarakatuh,
        </p>

        <div class="mt-4 space-y-3 text-[15px] leading-7 text-gray-600">
          <p>
            Pertama-tama, marilah kita panjatkan puji syukur atas limpahan rahmat Allah
            Subhanahu wa Ta’ala sehingga kita dapat terus berikhtiar menghadirkan
            pendidikan yang lurus akidah, benar ibadah, dan unggul prestasi.
          </p>
          <p>
            Semoga shalawat serta salam tercurah kepada Nabi Muhammad Shallallahu
            ‘alaihi wasallam, keluarga, sahabat, dan kita semua yang istiqamah
            meneladani sunnah beliau.
          </p>
        </div>

        <div class="mt-7">
          <a href="{{ url('/profil/kepala-sekolah') }}"
             class="inline-flex items-center gap-2 bg-brand-black text-white
                    px-6 py-3 rounded-full font-semibold shadow
                    hover:opacity-95 focus:outline-none">
            SELENGKAPNYA
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 7l5 5-5 5M6 12h12"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
