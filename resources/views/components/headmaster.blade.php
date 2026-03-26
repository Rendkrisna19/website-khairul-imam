<section id="headmaster" class="py-16 md:py-20">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-10 lg:gap-14 items-center">
      {{-- FOTO + BADGE NAMA --}}
      <div
        data-aos="fade-up"
        data-aos-duration="800"
        data-aos-easing="ease-out-cubic"
      >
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
                   shadow ring-1 ring-white/10"
            data-aos="zoom-in"
            data-aos-delay="200"
            data-aos-duration="600"
          >
            <span class="block leading-tight text-sm md:text-base">
              H. KHAIRUL IMAM, S.IKOM, M.IKOM
            </span>
            <span class="block text-xs md:text-sm font-normal opacity-90 -mt-0.5">
              Kepala Sekolah
            </span>
          </div>
        </div>
      </div>

      {{-- TEKS SAMBUTAN --}}
      <div
        data-aos="fade-up"
        data-aos-delay="150"
        data-aos-duration="800"
        data-aos-easing="ease-out-cubic"
      >
        <p
          class="text-xs tracking-widest font-semibold uppercase text-brand-green"
          data-aos="fade-right"
          data-aos-delay="200"
          data-aos-duration="600"
        >
          Selamat Datang di Khairul Imam
        </p>

        <h2
          class="mt-2 text-3xl md:text-4xl font-bold text-brand-black"
          data-aos="fade-right"
          data-aos-delay="260"
          data-aos-duration="700"
        >
          Sambutan Kepala Sekolah
        </h2>

        <p
          class="mt-5 text-brand-black/70 font-semibold"
          data-aos="fade-up"
          data-aos-delay="320"
          data-aos-duration="600"
        >
          Bismillahirrahmanirrahim
        </p>
        <p
          class="mt-2 text-brand-black/70 font-semibold"
          data-aos="fade-up"
          data-aos-delay="380"
          data-aos-duration="600"
        >
          Assalamu’alaikum Warahmatullahi Wabarakatuh,
        </p>

        <div class="mt-4 space-y-3 text-[15px] leading-7 text-gray-600">
          <p
            data-aos="fade-up"
            data-aos-delay="440"
            data-aos-duration="700"
          >
            Pertama-tama, marilah kita panjatkan puji syukur atas limpahan rahmat Allah
            Subhanahu wa Ta’ala sehingga kita dapat terus berikhtiar menghadirkan
            pendidikan yang lurus akidah, benar ibadah, dan unggul prestasi.
          </p>
          <p
            data-aos="fade-up"
            data-aos-delay="520"
            data-aos-duration="700"
          >
            Semoga shalawat serta salam tercurah kepada Nabi Muhammad Shallallahu
            ‘alaihi wasallam, keluarga, sahabat, dan kita semua yang istiqamah
            meneladani sunnah beliau.
          </p>
        </div>

        <div
          class="mt-7"
          data-aos="fade-up"
          data-aos-delay="600"
          data-aos-duration="700"
        >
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
