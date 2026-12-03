<x-layout.app title="Struktur Kepengurusan">
    <x-page-hero eyebrow="Kepengurusan" title="Struktur Organisasi"
                 subtitle="Orang-orang di balik setiap penerbangan APTRG."
                 image="images/bg-tim-lomba.webp">
        <div class="flex flex-wrap gap-4">
            @foreach ($stats as $s)
                <div class="rounded-2xl border border-white/15 bg-white/10 px-5 py-3 flex items-baseline gap-3">
                    <span class="font-display text-3xl font-bold" data-count="{{ $s['value'] }}">{{ $s['value'] }}</span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-white/70">{{ $s['label'] }}</span>
                </div>
            @endforeach
        </div>
    </x-page-hero>

    <section class="relative bg-canvas py-20 sm:py-28 text-ink overflow-hidden">
        <x-light-decor glow="center" />

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ===== TINGKAT 1: PIMPINAN ===== --}}
            @if ($leader)
                @php $hasPhoto = $leader->photo_path && ! str_contains($leader->photo_path, 'avatar-placeholder'); @endphp
                <div class="reveal reveal-up flex items-center gap-4 mb-6">
                    <span class="font-display text-sm font-semibold text-primary">01</span>
                    <h3 class="text-2xl sm:text-3xl font-bold">Pimpinan</h3>
                    <span class="h-px flex-1 bg-line"></span>
                </div>

                <article class="reveal reveal-up d-1 group relative grid overflow-hidden rounded-[2rem] bg-surface shadow-xl shadow-black/5 ring-1 ring-line md:grid-cols-5 hover:ring-primary transition-shadow duration-500 hover:shadow-[0_30px_80px_-30px_rgba(193,18,31,.8)]">
                    <div class="relative aspect-[4/3] md:aspect-auto md:col-span-2 md:min-h-[26rem] overflow-hidden bg-gradient-to-br from-primary via-[#5c0810] to-[#120203]">
                        @if ($hasPhoto)
                            <img loading="lazy" decoding="async" src="{{ asset($leader->photo_path) }}" alt="{{ $leader->name }}" class="absolute inset-0 h-full w-full object-cover object-top transition-transform duration-[1.2s] group-hover:scale-105">
                        @else
                            <div class="absolute inset-0 bg-grid opacity-40"></div>
                            <span class="absolute inset-0 grid place-items-center font-display text-[10rem] sm:text-[13rem] font-bold leading-none text-white/15 transition-transform duration-700 group-hover:scale-110" aria-hidden="true">{{ $leader->initials }}</span>
                        @endif
                    </div>
                    <div class="relative md:col-span-3 flex flex-col justify-center bg-surface p-8 sm:p-12">
                        <span class="text-outline pointer-events-none absolute right-6 top-4 font-display text-7xl font-bold text-primary/20" aria-hidden="true">01</span>
                        <span class="inline-flex w-max rounded-full bg-primary px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">{{ $leader->position }}</span>
                        <h2 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.02]">{{ $leader->name }}</h2>
                        <p class="mt-4 text-body">{{ $leader->study_program }} &bull; Angkatan {{ $leader->batch }}</p>
                        <p class="mt-8 font-display text-lg font-semibold text-ink/80">Fight Together, Win Together, <span class="text-primary">Yes We Can.</span></p>
                    </div>
                </article>
            @endif

            {{-- ===== TINGKAT BERIKUTNYA ===== --}}
            @foreach ($tiers as $tier)
                <!-- Penghubung antar tingkat -->
                <div class="reveal reveal-up mx-auto my-8 flex flex-col items-center" aria-hidden="true">
                    <span class="h-14 w-px bg-gradient-to-b from-primary/0 via-primary to-primary"></span>
                    <span class="h-3 w-3 rounded-full bg-primary shadow-[0_0_16px_4px_rgba(193,18,31,.6)]"></span>
                </div>

                <div class="reveal reveal-up flex flex-wrap items-center gap-x-4 gap-y-3 mb-6">
                    <h3 class="text-2xl sm:text-3xl font-bold">{{ $tier['label'] }}</h3>
                    <span class="hidden sm:block h-px flex-1 bg-line"></span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3.5 py-1.5 text-xs text-body shadow-sm">
                        <svg class="h-3.5 w-3.5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" /></svg>
                        Di bawah <strong class="font-semibold text-ink">{{ $tier['reportsTo']->position }}</strong>
                    </span>
                </div>

                {{-- Panel foto: grid di HP, "akordion" melebar saat hover di desktop --}}
                <div class="grid grid-cols-2 gap-3 md:flex md:h-[30rem] {{ $tier['members']->count() <= 2 ? 'lg:h-[34rem]' : '' }}">
                    @foreach ($tier['members'] as $m)
                        <div class="aspect-[3/4] md:aspect-auto md:h-full md:flex-1 md:hover:flex-[2] transition-[flex-grow] duration-700 ease-[cubic-bezier(.16,1,.3,1)]">
                            <x-member-card :member="$m" class="reveal reveal-up d-{{ min($loop->iteration, 6) }} h-full w-full" />
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    <!-- AJAKAN -->
    <section class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 flex flex-col md:flex-row items-center justify-between gap-6">
            <h2 data-split class="text-3xl sm:text-4xl font-bold">Siap terbang bersama kami?</h2>
            <a href="{{ route('divisions.index') }}" class="reveal reveal-up group inline-flex items-center gap-3 rounded-full bg-white pl-6 pr-2 py-2 font-semibold text-primary shadow-lg">
                Jelajahi Divisi
                <span class="grid h-9 w-9 place-items-center rounded-full bg-primary text-white transition-transform duration-300 group-hover:-rotate-45">&rarr;</span>
            </a>
        </div>
    </section>
</x-layout.app>
