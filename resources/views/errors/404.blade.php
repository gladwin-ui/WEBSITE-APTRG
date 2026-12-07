<x-layout.app title="Halaman Tidak Ditemukan">
    <section class="relative -mt-20 pt-20 overflow-hidden bg-black text-white min-h-[80svh] flex items-center">
        <img decoding="async" src="{{ asset('images/foto-bersama.jpg') }}" alt="" aria-hidden="true"
             class="absolute inset-0 h-full w-full object-cover object-top opacity-30">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/60 to-black"></div>

        <div class="relative max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-20">
            <p class="font-display text-7xl sm:text-9xl font-bold leading-none text-primary">404</p>
            <h1 class="mt-6 text-3xl sm:text-5xl font-bold leading-tight">Sinyal hilang di udara.</h1>
            <div class="h-1.5 w-24 bg-primary my-6"></div>
            <p class="max-w-xl text-base sm:text-lg text-white/80 leading-relaxed">
                Halaman yang kamu cari tidak ada atau sudah dipindahkan. Coba kembali ke beranda atau lihat divisi dan tim kami.
            </p>
            <div class="mt-10 flex flex-wrap gap-4">
                <a data-magnetic="0.25" href="{{ route('home') }}" class="shine nudge-link inline-flex items-center gap-2 rounded-full bg-primary px-7 py-3.5 font-semibold text-white transition-colors hover:bg-primary-dark">
                    Kembali ke Beranda <span class="nudge">&rarr;</span>
                </a>
                <a href="{{ route('divisions.index') }}" class="inline-flex items-center rounded-full border border-white/25 bg-white/15 px-7 py-3.5 font-semibold text-white transition-colors hover:bg-white hover:text-ink">
                    Lihat Divisi
                </a>
            </div>
        </div>
    </section>
</x-layout.app>
