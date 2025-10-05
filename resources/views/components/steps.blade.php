<section id="steps" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 text-center" data-aos="fade-up" data-aos-duration="800">
    <p class="text-sm uppercase font-semibold text-brand-black tracking-wide">
      Daftarkan Sekarang!
    </p>
    <h2 class="text-3xl md:text-4xl font-bold text-brand-black mt-2" data-aos="fade-up" data-aos-delay="120">
      Langkah – Langkah Daftar <br />
      Di Khairul Imam Islamic School
    </h2>

    {{-- Grid langkah --}}
    <div class="mt-16 grid md:grid-cols-4 gap-10 relative">
      @php
        $steps = [
          [
            'title' => 'Persiapan Dokumen',
            'desc'  => 'Siapkan dokumen-dokumen yang diperlukan.',
            'icon'  => 'file-text',
          ],
          [
            'title' => 'Isi Formulir Pendaftaran',
            'desc'  => 'Isi data calon siswa di sekolah atau melalui web resmi.',
            'icon'  => 'file-signature',
          ],
          [
            'title' => 'Pembayaran Biaya',
            'desc'  => 'Lakukan pembayaran sesuai ketentuan yang berlaku.',
            'icon'  => 'credit-card',
          ],
          [
            'title' => 'Tes dan Wawancara',
            'desc'  => 'Ikuti tes dan wawancara yang dijadwalkan oleh pihak sekolah.',
            'icon'  => 'users',
          ],
        ];
      @endphp

      @foreach ($steps as $index => $step)
      <div
        class="relative text-center group"
        data-aos="fade-up"
        data-aos-delay="{{ 150 * $index }}"
        data-aos-duration="800"
        data-aos-easing="ease-out-cubic"
      >
        {{-- Garis penghubung antar step --}}
        @if ($index < count($steps) - 1)
          <div
            class="hidden md:block absolute top-14 right-[-50%] w-[100%] border-t border-dashed border-gray-300"
            data-aos="fade-left"
            data-aos-delay="{{ 150 * $index + 120 }}"
            data-aos-duration="700"
          ></div>
        @endif

        {{-- Ikon lingkaran --}}
        <div
          class="relative w-28 h-28 mx-auto rounded-full bg-brand-black flex items-center justify-center text-white
                 shadow-lg group-hover:bg-brand-green transition-all duration-300"
          data-aos="zoom-in"
          data-aos-delay="{{ 150 * $index + 80 }}"
          data-aos-duration="600"
        >
          <i data-lucide="{{ $step['icon'] }}" class="text-5xl"></i>
          {{-- Nomor kecil --}}
          <div
            class="absolute -bottom-3 right-2 bg-brand-green text-white font-bold rounded-full w-7 h-7 text-sm flex items-center justify-center
                   group-hover:bg-brand-yellow group-hover:text-brand-black transition-colors duration-300"
            data-aos="zoom-in"
            data-aos-delay="{{ 150 * $index + 180 }}"
            data-aos-duration="500"
          >
            {{ $index + 1 }}
          </div>
        </div>

        {{-- Teks --}}
        <h3 class="mt-6 font-bold text-lg text-brand-black"
            data-aos="fade-up"
            data-aos-delay="{{ 150 * $index + 220 }}"
            data-aos-duration="600">
          {{ $step['title'] }}
        </h3>
        <p class="mt-2 text-gray-600 text-sm leading-relaxed"
           data-aos="fade-up"
           data-aos-delay="{{ 150 * $index + 280 }}"
           data-aos-duration="600">
          {{ $step['desc'] }}
        </p>
      </div>
      @endforeach
    </div>
  </div>
</section>
