<x-layout.app>

<div id="home-root" class="overflow-x-hidden" style="background-color:#000000;">

    {{-- ===== SECTION 1: VIDEO HERO ===== --}}
    <section data-bg="#000000" class="relative h-[100svh] min-h-[34rem] w-full overflow-hidden text-white flex items-center bg-black">
        <!-- Background Video -->
        <video data-hero-zoom class="absolute inset-0 h-full w-full object-cover"
               data-src="{{ asset('videos/aptrg-hero.mp4') }}" poster="{{ asset('images/foto-bersama.jpg') }}" preload="none" muted loop playsinline></video>
        <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/55 to-black/20"></div>
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-black to-transparent"></div>

        <!-- Video Hero Text -->
        <div data-hero-fade class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 pt-20 w-full text-left">
            <div class="max-w-3xl">
                <span class="reveal reveal-up inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.25em] text-white/90">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary animate-pulse"></span> Telkom University &middot; Sejak {{ $profile?->founded_year ?? 2013 }}
                </span>
                <h1 data-split="0.15" class="mt-6 text-4xl sm:text-5xl lg:text-7xl font-bold text-white leading-[1.02]">
                    Aeromodelling &amp; Payload Telemetry Research Group
                </h1>
                <p class="reveal reveal-up d-3 mt-7 text-lg sm:text-xl font-medium text-white">
                    <span class="text-primary">&ldquo;</span>{{ $profile?->tagline ?? 'Fight Together, Win Together, Yes We Can' }}<span class="text-primary">&rdquo;</span>
                </p>
                <p class="reveal reveal-up d-4 mt-4 max-w-2xl text-sm sm:text-base text-white/70 leading-relaxed">
                    Pusat inovasi dan pengembangan teknologi pesawat tanpa awak (UAV), aeromodelling, sistem telemetri muatan, aerial robotics, dan sistem kendali otonom di bawah naungan Fakultas Teknik Elektro, Telkom University.
                </p>
                <div class="reveal reveal-up d-5 mt-9 flex flex-wrap items-center gap-4">
                    <a href="{{ route('profile') }}" class="group inline-flex items-center gap-2 px-7 py-3.5 bg-primary text-white font-semibold rounded-full hover:bg-primary-dark transition-all duration-300 shadow-lg shadow-primary/30 hover:shadow-primary/50 hover:gap-3">
                        Profil Lab <span class="nudge">&rarr;</span>
                    </a>
                    <a href="#about" class="inline-flex items-center px-7 py-3.5 bg-white/15 hover:bg-white hover:text-ink border border-white/25 text-white font-semibold rounded-full transition-all duration-300">
                        Kegiatan Lab
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-6 sm:bottom-10 left-1/2 -translate-x-1/2 z-10 hidden [@media(min-height:640px)]:flex flex-col items-center pointer-events-none text-white/60">
            <span class="reveal reveal-up text-xs uppercase tracking-widest font-bold mb-2">Scroll</span>
            <svg class="reveal reveal-up d-1 h-6 w-6 animate-bounce" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
            </svg>
        </div>
    </section>

    {{-- ===== SECTION 2: TENTANG (putih) ===== --}}
    <section id="about" data-bg="#ffffff" class="relative w-full flex lg:min-h-screen items-center pt-24 pb-48 sm:pb-64 text-ink bg-white overflow-hidden">
        <!-- Tulisan outline raksasa yang bergeser mengikuti scroll -->
        <div class="pointer-events-none absolute bottom-6 left-0 whitespace-nowrap select-none" aria-hidden="true">
            <div data-scroll-x="-30" class="text-outline text-[8rem] sm:text-[12rem] font-display font-bold leading-none text-primary/20">
                FIGHT TOGETHER &middot; WIN TOGETHER &middot; YES WE CAN &middot;
            </div>
        </div>

        <div class="relative mx-auto max-w-7xl px-6 sm:px-8 w-full grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">
            <!-- Teks -->
            <div>
                <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-semibold tracking-[0.25em] text-primary uppercase">
                    <span class="h-px w-8 bg-primary"></span> Tentang Kami
                </span>
                <h2 data-split class="mt-4 text-5xl sm:text-6xl lg:text-7xl font-bold leading-[0.95]">Tentang APTRG</h2>
                <p class="reveal reveal-up d-2 mt-8 text-lg leading-relaxed text-ink/80">
                    {{ Str::before($profile?->about ?? '', "\n\n") }}
                </p>

                <!-- Angka besar -->
                <div class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-y-6 border-t border-line pt-8">
                    @foreach ([
                        ['v' => now()->year - $stats['established_year'], 's' => '+', 'l' => 'Tahun'],
                        ['v' => $stats['divisions_count'], 's' => '', 'l' => 'Divisi'],
                        ['v' => $stats['teams_count'], 's' => '', 'l' => 'Tim Lomba'],
                        ['v' => $stats['achievements_count'], 's' => '+', 'l' => 'Prestasi'],
                    ] as $s)
                        <div class="reveal reveal-up d-{{ $loop->iteration + 2 }} {{ $loop->first ? '' : 'sm:border-l sm:border-line sm:pl-6' }}">
                            <div class="font-display text-5xl font-bold text-ink"><span data-count="{{ $s['v'] }}">{{ $s['v'] }}</span><span class="text-primary">{{ $s['s'] }}</span></div>
                            <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-body">{{ $s['l'] }}</div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('profile') }}" class="reveal reveal-up d-6 group mt-10 inline-flex items-center gap-3 rounded-full bg-ink pl-6 pr-2 py-2 text-sm font-semibold text-white transition-colors hover:bg-primary">
                    Kenali Kami Lebih Dekat
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-white text-ink transition-transform duration-300 group-hover:rotate-[-45deg]">&rarr;</span>
                </a>
            </div>

            <!-- Foto besar + elemen melayang -->
            <div class="relative reveal reveal-zoom d-1">
                <div class="relative aspect-[4/5] overflow-hidden rounded-[2rem] shadow-2xl">
                    <img loading="lazy" decoding="async" data-parallax="8" src="{{ asset('images/foto-balikpapan.jpg') }}" alt="Anggota APTRG" class="absolute inset-x-0 -top-[10%] h-[120%] w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <p class="absolute bottom-6 left-6 right-6 font-display text-2xl sm:text-3xl font-bold leading-tight text-white">
                        Fight Together,<br>Win Together,<br><span class="text-primary">Yes We Can.</span>
                    </p>
                </div>
                <div class="float-y absolute -left-6 top-10 grid h-24 w-24 sm:h-28 sm:w-28 place-items-center rounded-full bg-white shadow-2xl ring-8 ring-white/60">
                    <img loading="lazy" decoding="async" src="{{ asset('images/logo-aptrg.svg') }}" alt="Logo APTRG" class="h-4/5 w-4/5 object-contain">
                </div>
                <div class="float-y absolute -right-4 top-1/3 rounded-2xl bg-primary px-5 py-4 text-white shadow-2xl" style="animation-delay:-3s">
                    <div class="font-display text-3xl font-bold">{{ $stats['established_year'] }}</div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-white/80">Tahun berdiri</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== SECTION 3: DIVISI + TIM (merah, kartu putih agar terbaca jelas) ===== --}}
    <section data-bg="#C1121F" class="relative w-full py-24 sm:py-32 text-white overflow-hidden" style="background-color: #C1121F;">
        <div class="absolute inset-0 bg-grid opacity-40"></div>
        <div class="relative mx-auto grid max-w-7xl gap-14 px-4 sm:px-8 grid-cols-1 lg:grid-cols-2 w-full">
            <!-- Divisi -->
            <div>
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 data-split class="text-4xl sm:text-5xl font-bold leading-none">Divisi</h2>
                    <a href="{{ route('divisions.index') }}" class="reveal reveal-up nudge-link text-sm font-semibold text-white/85 hover:text-white">Lihat semua <span class="nudge">&rarr;</span></a>
                </div>
                <div class="space-y-4">
                    @foreach ($divisions as $d)
                        <a href="{{ route('divisions.show', $d->slug) }}"
                           class="reveal reveal-up d-{{ $loop->iteration }} group lift flex items-center gap-5 rounded-2xl bg-white p-5 text-ink shadow-lg shadow-black/10">
                            <span class="grid h-14 w-14 flex-shrink-0 place-items-center rounded-2xl bg-primary-light text-primary transition-all duration-500 group-hover:bg-primary group-hover:text-white group-hover:rotate-6">
                                <x-division-icon :name="$d->icon" class="h-7 w-7" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-display text-lg font-bold">{{ $d->name }}</span>
                                <span class="mt-0.5 block text-sm text-body leading-snug">{{ $d->short_description }}</span>
                            </span>
                            <span class="grid h-10 w-10 flex-shrink-0 place-items-center rounded-full border border-line text-ink transition-all duration-300 group-hover:border-primary group-hover:bg-primary group-hover:text-white group-hover:-rotate-45">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Tim Lomba -->
            <div>
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 data-split="0.1" class="text-4xl sm:text-5xl font-bold leading-none">Tim Lomba</h2>
                    <a href="{{ route('teams.index') }}" class="reveal reveal-up nudge-link text-sm font-semibold text-white/85 hover:text-white">Lihat semua <span class="nudge">&rarr;</span></a>
                </div>
                <div class="space-y-4">
                    @foreach ($teams as $t)
                        <a href="{{ route('teams.show', $t->slug) }}"
                           class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group lift flex items-center gap-5 rounded-2xl bg-white p-5 text-ink shadow-lg shadow-black/10">
                            <span class="grid h-14 w-14 flex-shrink-0 place-items-center overflow-hidden rounded-2xl bg-canvas transition-transform duration-500 group-hover:scale-110 group-hover:-rotate-6">
                                <img loading="lazy" decoding="async" src="{{ asset($t->logo_path) }}" alt="" class="h-11 w-11 object-contain">
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="font-display text-lg font-bold">{{ $t->team_name }}</span>
                                    <span class="rounded-full bg-primary px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">{{ $t->krti_division }}</span>
                                </span>
                                <span class="mt-0.5 block text-sm text-body leading-snug italic">&ldquo;{{ $t->tagline }}&rdquo;</span>
                            </span>
                            <span class="grid h-10 w-10 flex-shrink-0 place-items-center rounded-full border border-line text-ink transition-all duration-300 group-hover:border-primary group-hover:bg-primary group-hover:text-white group-hover:-rotate-45">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===== SECTION 3b: PRESTASI TERBARU (gelap) ===== --}}
    <section data-bg="#F7F7F7" class="relative w-full py-24 text-ink overflow-hidden bg-canvas">
        <x-light-decor />
        <!-- Pita berjalan -->
        <div class="absolute top-0 inset-x-0 bg-primary py-2 text-white overflow-hidden" aria-hidden="true">
            <div class="marquee whitespace-nowrap text-xs font-bold uppercase tracking-[0.3em]">
                @for ($i = 0; $i < 2; $i++)
                    @foreach (['Fight Together', 'Win Together', 'Yes We Can', 'KRTI', 'TEKNOFEST', 'KOMURINDO'] as $w)
                        <span class="mx-6">{{ $w }}</span><span class="text-white/50">&#9670;</span>
                    @endforeach
                @endfor
            </div>
        </div>

        <div class="mx-auto max-w-6xl px-4 sm:px-8 pt-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div class="reveal reveal-left">
                    <span class="text-xs font-bold tracking-widest text-primary uppercase">Hall of Fame</span>
                    <h2 data-split class="mt-1 text-3xl sm:text-5xl font-bold">Prestasi Terbaru</h2>
                </div>
                <a href="{{ route('achievements.index') }}" class="reveal reveal-right nudge-link inline-flex items-center gap-1 text-sm font-bold text-primary hover:text-primary-dark">
                    Lihat semua prestasi <span class="nudge">&rarr;</span>
                </a>
            </div>

            {{-- HP: geser horizontal (snap); desktop: grid 3 kolom --}}
            <div class="snap-row no-scrollbar -mx-4 flex gap-4 overflow-x-auto px-4 scroll-px-4 pb-2 md:mx-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:px-0 md:pb-0">
                @foreach ($latestAchievements as $a)
                    <a href="{{ route('achievements.index') }}"
                       class="reveal reveal-up d-{{ $loop->iteration }} group lift relative w-[82%] flex-shrink-0 md:w-auto overflow-hidden rounded-2xl border border-line bg-surface p-6 shadow-sm hover:border-primary">
                        <span class="absolute -right-3 -top-6 text-8xl font-black text-ink/5 transition-colors group-hover:text-primary/15">{{ $a->year }}</span>
                        <span class="relative inline-block rounded-md bg-primary px-2 py-0.5 text-[11px] font-bold text-white">{{ $a->competition }} {{ $a->year }}</span>
                        <h3 class="relative mt-4 text-lg font-extrabold leading-snug">{{ $a->title }}</h3>
                        <p class="relative mt-2 text-sm text-body leading-relaxed">{{ Str::limit($a->description, 100) }}</p>
                        <p class="relative mt-4 text-xs font-bold text-primary">{{ $a->competitionTeam?->team_name ? 'Tim ' . $a->competitionTeam->team_name : 'Tim APTRG' }} &bull; {{ $a->level }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== SECTION 4: SOROTAN TIM ===== --}}
    <section data-bg="#0B0B0B" class="relative w-full flex min-h-[80svh] lg:min-h-screen items-center overflow-hidden text-white py-24" style="background-color: #0B0B0B;">
        <!-- Background Team Photo -->
        <img loading="lazy" decoding="async" data-parallax="4" src="{{ asset('images/foto-bersama.jpg') }}" alt="" aria-hidden="true" class="absolute inset-x-0 -top-[5%] h-[110%] w-full object-cover object-top">
        <!-- Subtle dark overlay so text is readable -->
        <div class="absolute inset-0" style="background-color: rgba(0,0,0,0.45);"></div>

        <!-- CTA Text — no card/box background, floating directly over photo -->
        <div class="relative z-10 mx-auto max-w-3xl px-6 sm:px-8 w-full text-center">
            <h2 data-split class="text-3xl sm:text-5xl md:text-6xl font-bold leading-[1.05] drop-shadow-[0_2px_16px_rgba(0,0,0,0.9)]">Fight Together, Win Together, Yes We Can</h2>
            <p class="reveal reveal-up d-1 mx-auto mt-6 max-w-2xl text-white/90 text-sm sm:text-base leading-relaxed drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]">
                Dari riset di laboratorium hingga arena Kontes Robot Terbang Indonesia.
            </p>
            <a href="{{ route('achievements.index') }}" class="reveal reveal-up d-2 nudge-link mt-9 inline-flex items-center gap-2 rounded-full bg-primary hover:bg-primary-dark transition-all duration-300 px-8 py-4 text-base font-semibold text-white shadow-xl shadow-primary/40 hover:scale-105">
                Lihat Prestasi Kami <span class="nudge">&rarr;</span>
            </a>
        </div>
    </section>

    {{-- ===== FOOTER (hitam) ===== --}}
    <x-layout.footer data-bg="#000000" />



</div>
</x-layout.app>
