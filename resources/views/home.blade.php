<x-layout.app>

@push('head')
    <link rel="preload" as="image" href="{{ asset('images/hero-poster.webp') }}" fetchpriority="high">
@endpush

<div class="overflow-x-hidden bg-black">

    {{-- ===== HERO VIDEO ===== --}}
    <section class="relative h-[100svh] min-h-[34rem] w-full overflow-hidden text-white flex items-center bg-black">
        {{-- Video latar; poster = frame pertama video agar tidak ada lompatan gambar saat video mulai --}}
        <video data-hero-zoom class="absolute inset-0 h-full w-full object-cover"
               data-src="{{ asset('videos/aptrg-hero.mp4') }}" poster="{{ asset('images/hero-poster.webp') }}" preload="none" muted loop playsinline aria-hidden="true"></video>
        <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/55 to-black/20"></div>
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-black to-transparent"></div>

        <div data-hero-fade class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 pt-20 w-full text-left">
            <div class="max-w-3xl">
                <h1 data-split="0.15" class="text-4xl sm:text-5xl lg:text-7xl font-bold text-white leading-[1.02]">
                    Aeromodelling &amp; Payload Telemetry Research Group
                </h1>
                <p class="reveal reveal-up d-3 mt-7 text-lg sm:text-xl font-medium text-white">
                    &ldquo;{{ $profile?->tagline ?? 'Fight Together, Win Together, Yes We Can' }}&rdquo;
                </p>
                <p class="reveal reveal-up d-4 mt-4 max-w-2xl text-sm sm:text-base text-white/70 leading-relaxed">
                    Pusat inovasi dan pengembangan teknologi pesawat tanpa awak (UAV), aeromodelling, sistem telemetri muatan, aerial robotics, dan sistem kendali otonom di bawah naungan Fakultas Teknik Elektro, Telkom University.
                </p>
                <div class="reveal reveal-up d-5 mt-9 flex flex-wrap items-center gap-4">
                    <a href="{{ route('profile') }}" class="group inline-flex items-center gap-2 px-7 py-3.5 bg-primary text-white font-semibold rounded-full transition-colors hover:bg-primary-dark">
                        Profil Lab <span class="nudge">&rarr;</span>
                    </a>
                    <a href="#about" class="inline-flex items-center px-7 py-3.5 bg-white/15 hover:bg-white hover:text-ink border border-white/25 text-white font-semibold rounded-full transition-colors">
                        Tentang Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== TENTANG ===== --}}
    <section id="about" class="relative w-full scroll-mt-20 py-24 sm:py-32 text-ink bg-white overflow-hidden">
        <div class="relative mx-auto max-w-7xl px-6 sm:px-8 w-full grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">
            <div>
                <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-semibold tracking-[0.25em] text-primary uppercase">
                    <span class="h-px w-8 bg-primary"></span> Tentang Kami
                </span>
                <h2 class="reveal reveal-up d-1 mt-4 text-5xl sm:text-6xl font-bold leading-[0.95]">Tentang APTRG</h2>
                <p class="reveal reveal-up d-2 mt-8 text-lg leading-relaxed text-ink/80">
                    {{ Str::before($profile?->about ?? '', "\n\n") }}
                </p>

                <a href="{{ route('profile') }}" class="reveal reveal-up d-3 group mt-10 inline-flex items-center gap-3 rounded-full bg-ink pl-6 pr-2 py-2 text-sm font-semibold text-white transition-colors hover:bg-primary">
                    Kenali Kami Lebih Dekat
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-ink"><span class="nudge">&rarr;</span></span>
                </a>
            </div>

            <div class="reveal reveal-up d-1 relative aspect-[4/5] overflow-hidden rounded-[2rem] bg-canvas">
                <img loading="lazy" decoding="async" data-parallax="6" src="{{ asset('images/foto-balikpapan.jpg') }}" alt="Anggota APTRG" class="absolute inset-x-0 -top-[8%] h-[116%] w-full object-cover">
            </div>
        </div>
    </section>

    {{-- ===== DIVISI + TIM ===== --}}
    <section class="relative w-full py-24 sm:py-32 text-white bg-primary">
        <div class="relative mx-auto grid max-w-7xl gap-14 px-4 sm:px-8 grid-cols-1 lg:grid-cols-2 w-full">
            {{-- Divisi --}}
            <div>
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 class="reveal reveal-up text-4xl sm:text-5xl font-bold leading-none">Divisi</h2>
                    <a href="{{ route('divisions.index') }}" class="reveal reveal-up nudge-link text-sm font-semibold text-white/85 hover:text-white">Lihat semua <span class="nudge">&rarr;</span></a>
                </div>
                <div class="space-y-4">
                    @foreach ($divisions as $d)
                        <a href="{{ route('divisions.show', $d->slug) }}"
                           class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group lift flex items-center gap-5 rounded-2xl bg-white p-5 text-ink">
                            <span class="grid h-14 w-14 flex-shrink-0 place-items-center rounded-2xl bg-primary-light text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                                <x-division-icon :name="$d->icon" class="h-7 w-7" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-display text-lg font-bold">{{ $d->name }}</span>
                                <span class="mt-0.5 block text-sm text-body leading-snug">{{ $d->short_description }}</span>
                            </span>
                            <span class="nudge flex-shrink-0 text-xl text-primary" aria-hidden="true">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Tim Lomba --}}
            <div>
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 class="reveal reveal-up text-4xl sm:text-5xl font-bold leading-none">Tim Lomba</h2>
                    <a href="{{ route('teams.index') }}" class="reveal reveal-up nudge-link text-sm font-semibold text-white/85 hover:text-white">Lihat semua <span class="nudge">&rarr;</span></a>
                </div>
                <div class="space-y-4">
                    @foreach ($teams as $t)
                        <a href="{{ route('teams.show', $t->slug) }}"
                           class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group lift flex items-center gap-5 rounded-2xl bg-white p-5 text-ink">
                            <span class="grid h-14 w-14 flex-shrink-0 place-items-center overflow-hidden rounded-2xl bg-canvas">
                                <img loading="lazy" decoding="async" src="{{ asset($t->logo_path) }}" alt="" class="h-11 w-11 object-contain">
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="font-display text-lg font-bold">{{ $t->team_name }}</span>
                                    <span class="rounded-full bg-primary px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">{{ $t->krti_division }}</span>
                                </span>
                                <span class="mt-0.5 block text-sm text-body leading-snug italic">&ldquo;{{ $t->tagline }}&rdquo;</span>
                            </span>
                            <span class="nudge flex-shrink-0 text-xl text-primary" aria-hidden="true">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===== PRESTASI TERBARU ===== --}}
    <section class="relative w-full py-24 text-ink bg-canvas">
        <div class="mx-auto max-w-6xl px-4 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-semibold tracking-[0.25em] text-primary uppercase">
                        <span class="h-px w-8 bg-primary"></span> Prestasi
                    </span>
                    <h2 class="reveal reveal-up d-1 mt-3 text-3xl sm:text-5xl font-bold">Prestasi Terbaru</h2>
                </div>
                <a href="{{ route('achievements.index') }}" class="reveal reveal-up nudge-link inline-flex items-center gap-1 text-sm font-bold text-primary hover:text-primary-dark">
                    Lihat semua prestasi <span class="nudge">&rarr;</span>
                </a>
            </div>

            {{-- HP: geser horizontal (snap); desktop: grid 3 kolom --}}
            <div class="snap-row no-scrollbar -mx-4 flex gap-4 overflow-x-auto px-4 scroll-px-4 pb-2 md:mx-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:px-0 md:pb-0">
                @foreach ($latestAchievements as $a)
                    <a href="{{ route('achievements.index') }}"
                       class="reveal reveal-up d-{{ $loop->iteration }} lift flex w-[82%] flex-shrink-0 flex-col md:w-auto rounded-2xl border border-line bg-surface p-6 hover:border-primary">
                        <span class="inline-block w-fit rounded-md bg-primary px-2 py-0.5 text-[11px] font-bold text-white">{{ $a->competition }} {{ $a->year }}</span>
                        <h3 class="mt-4 text-lg font-bold leading-snug">{{ $a->title }}</h3>
                        @if ($a->description)
                            <p class="mt-2 text-sm text-body leading-relaxed">{{ Str::limit($a->description, 100) }}</p>
                        @endif
                        <p class="mt-auto pt-4 text-xs font-bold text-primary">{{ $a->teamName() }} &bull; {{ $a->level }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== AJAKAN ===== --}}
    <section class="relative w-full flex min-h-[70svh] items-center overflow-hidden text-white py-24 bg-[#0B0B0B]">
        <img loading="lazy" decoding="async" data-parallax="4" src="{{ asset('images/foto-bersama.jpg') }}" alt="" aria-hidden="true" class="absolute inset-x-0 -top-[5%] h-[110%] w-full object-cover object-top">
        <div class="absolute inset-0 bg-black/50"></div>

        <div class="relative z-10 mx-auto max-w-3xl px-6 sm:px-8 w-full text-center">
            <h2 class="reveal reveal-up text-3xl sm:text-5xl md:text-6xl font-bold leading-[1.05]">Fight Together, Win Together, Yes We Can</h2>
            <p class="reveal reveal-up d-1 mx-auto mt-6 max-w-2xl text-white/85 text-sm sm:text-base leading-relaxed">
                Dari riset di laboratorium hingga arena Kontes Robot Terbang Indonesia.
            </p>
            <a href="{{ route('achievements.index') }}" class="reveal reveal-up d-2 nudge-link mt-9 inline-flex items-center gap-2 rounded-full bg-primary px-8 py-4 text-base font-semibold text-white transition-colors hover:bg-primary-dark">
                Lihat Prestasi Kami <span class="nudge">&rarr;</span>
            </a>
        </div>
    </section>

    <x-layout.footer />
</div>
</x-layout.app>
