<x-layout.app title="Struktur Kepengurusan" description="Struktur kepengurusan APTRG Telkom University: kapten, wakil, sekretaris, bendahara, dan koordinator divisi.">
    <x-page-hero title="Struktur Organisasi"
                 subtitle="Orang-orang di balik setiap penerbangan APTRG."
                 image="images/bg-tim-lomba.webp" />

    <section class="relative bg-canvas py-20 sm:py-28 text-ink">

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ===== TINGKAT 1: PIMPINAN ===== --}}
            @if ($leader)
                @php $hasPhoto = $leader->photo_path && ! str_contains($leader->photo_path, 'avatar-placeholder'); @endphp
                <div class="reveal reveal-up flex items-center gap-4 mb-6">
                    <h3 class="text-2xl sm:text-3xl font-bold">Kapten</h3>
                    <span class="h-px flex-1 bg-line"></span>
                </div>

                <article class="reveal reveal-up d-1 relative isolate grid overflow-hidden rounded-[2rem] bg-surface shadow-xl shadow-black/5 ring-1 ring-line md:grid-cols-5">
                    <div class="relative aspect-[4/3] md:aspect-auto md:col-span-2 md:min-h-[26rem] overflow-hidden bg-gradient-to-br from-primary via-[#5c0810] to-[#120203]">
                        @if ($hasPhoto)
                            <img loading="lazy" decoding="async" src="{{ asset($leader->photo_path) }}" alt="{{ $leader->name }}" class="absolute inset-0 h-full w-full object-cover object-top">
                        @else
                            <span class="absolute inset-0 grid place-items-center font-display text-[10rem] sm:text-[13rem] font-bold leading-none text-white/15" aria-hidden="true">{{ $leader->initials }}</span>
                        @endif
                    </div>
                    <div class="relative md:col-span-3 flex flex-col justify-center bg-surface p-8 sm:p-12">
                        <span class="inline-flex w-max rounded-full bg-primary px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">{{ $leader->position }}</span>
                        <h2 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.02]">{{ $leader->name }}</h2>
                        <p class="mt-4 text-body">{{ $leader->study_program }} &bull; Angkatan {{ $leader->batch }}</p>
                    </div>
                </article>
            @endif

            {{-- ===== TINGKAT BERIKUTNYA ===== --}}
            @foreach ($tiers as $tier)
                <div class="reveal reveal-up mt-16 flex items-center gap-4 mb-6">
                    <h3 class="text-2xl sm:text-3xl font-bold">{{ $tier['label'] }}</h3>
                    <span class="h-px flex-1 bg-line"></span>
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

    {{-- AJAKAN --}}
    <section class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 flex flex-col md:flex-row items-center justify-between gap-6">
            <h2 class="reveal reveal-up text-3xl sm:text-4xl font-bold">Siap terbang bersama kami?</h2>
            <a href="{{ route('divisions.index') }}" class="reveal reveal-up d-1 group inline-flex items-center gap-3 rounded-full bg-white pl-6 pr-2 py-2 font-semibold text-primary">
                Jelajahi Divisi
                <span class="grid h-9 w-9 place-items-center rounded-full bg-primary text-white"><span class="nudge">&rarr;</span></span>
            </a>
        </div>
    </section>
</x-layout.app>
