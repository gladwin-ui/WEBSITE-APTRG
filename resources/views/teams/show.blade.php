<x-layout.app :title="$team->team_name" :description="$team->description">
    {{-- HEADER: banner foto, seragam dengan halaman lain --}}
    <x-page-hero :title="$team->team_name"
                 :subtitle="$team->tagline ? '“' . $team->tagline . '”' : null"
                 image="images/bg-tim-lomba.webp">
        <div class="flex flex-wrap items-center gap-3">
            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white/15 ring-1 ring-white/25 backdrop-blur shadow-lg">
                <img decoding="async" src="{{ asset($team->logo_path) }}" alt="Logo {{ $team->team_name }}" class="h-11 w-11 object-contain">
            </span>
            <span class="rounded-full bg-primary px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">{{ $team->krti_division }} ({{ $team->krti_code }})</span>
            @if ($team->aircraft_type)
                <span class="rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur">{{ $team->aircraft_type }}</span>
            @endif
            <a href="{{ route('teams.index') }}" class="ml-auto text-sm font-semibold text-white/80 hover:text-white">&larr; Semua Tim</a>
        </div>
    </x-page-hero>

    {{-- BODY DUA KOLOM: seragam dengan halaman detail divisi --}}
    <section class="mx-auto max-w-6xl px-6 py-12 sm:py-16">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-3">

            {{-- KIRI: konten utama (2/3) --}}
            <div class="space-y-10 lg:col-span-2">
                <div>
                    <div class="reveal reveal-left">
                        <x-section-heading title="Deskripsi Tim" />
                    </div>
                    <p class="reveal reveal-left d-1 mt-4 leading-relaxed text-body text-base sm:text-lg">{{ $team->description }}</p>
                    @if ($team->tagline)
                        <div class="reveal reveal-left d-2 mt-5 border-l-4 border-primary bg-canvas px-4 py-3 text-sm font-semibold text-ink shadow-sm">
                            &ldquo;{{ $team->tagline }}&rdquo;
                        </div>
                    @endif
                </div>

                <div>
                    <div class="reveal reveal-left">
                        <x-section-heading title="Tema & Misi Divisi KRTI" />
                    </div>
                    <p class="reveal reveal-left d-1 mt-4 leading-relaxed text-body text-base sm:text-lg">{{ $team->mission_theme }}</p>
                </div>

                <div>
                    <div class="reveal reveal-left mb-4">
                        <x-section-heading title="Prestasi Tim {{ $team->team_name }}" />
                    </div>
                    @if ($team->achievements->isNotEmpty())
                        <div class="space-y-2.5">
                            @foreach ($team->achievements as $ach)
                                <div class="reveal reveal-left d-{{ min($loop->iteration, 6) }} flex items-center gap-4 border-l-4 border-primary bg-canvas px-4 py-3 shadow-sm">
                                    <x-achievement-medal :rank="$ach->rank" size="sm" />
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-bold text-ink leading-snug">{{ $ach->title }}</h4>
                                        <p class="mt-0.5 text-xs font-semibold text-body">{{ $ach->competition }} &bull; {{ $ach->teamName() }}</p>
                                    </div>
                                    <span class="flex-shrink-0 font-display text-sm font-bold text-primary">{{ $ach->year }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="reveal reveal-left d-1 border-l-4 border-line bg-canvas px-4 py-3 text-sm text-body">Belum ada data prestasi khusus yang tercatat untuk tim ini.</p>
                    @endif
                </div>
            </div>

            {{-- KANAN: sidebar sticky (1/3) --}}
            <aside class="lg:col-span-1">
                <div class="lg:sticky lg:top-24 space-y-4">
                    <div class="reveal reveal-right rounded-xl border border-line bg-surface p-5 shadow-sm">
                        <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-primary">Spesifikasi Wahana</h3>
                        <dl class="space-y-3 text-sm">
                            @foreach ($team->specs as $key => $value)
                                <div class="flex items-start justify-between gap-4 {{ $loop->last ? '' : 'border-b border-line pb-3' }}">
                                    <dt class="text-body">{{ $key }}</dt>
                                    <dd class="font-semibold text-ink text-right">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div class="reveal reveal-right d-1 overflow-hidden rounded-xl border border-line bg-canvas">
                        <img loading="lazy" decoding="async" src="{{ asset($team->image_path ?: 'images/placeholder-uav.svg') }}"
                             alt="Wahana {{ $team->team_name }}" class="w-full object-cover">
                    </div>
                </div>
            </aside>
        </div>
    </section>

    {{-- ANGGOTA TIM: ketua ditonjolkan ala kartu Kapten (halaman Struktur), anggota pakai kartu foto Struktur --}}
    @if (! empty($team->roster))
        @php
            [$leads, $members] = collect($team->roster)->partition(fn ($p) => ! empty($p['role']));
        @endphp
        <section class="relative bg-canvas py-20 sm:py-28 text-ink overflow-hidden border-t border-line">
            <x-light-decor glow="center" />

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10">
                    <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary">
                        <span class="h-px w-8 bg-primary"></span> {{ count($team->roster) }} Personel
                    </span>
                    <h2 data-split="0.08" class="mt-4 text-4xl sm:text-5xl font-bold leading-none">Anggota Tim <span class="text-primary">{{ $team->krti_division }}</span></h2>
                    <p class="reveal reveal-up d-1 mt-4 max-w-xl text-body">Orang-orang di balik setiap penerbangan {{ $team->team_name }}.</p>
                </div>

                {{-- Ketua: kartu fitur horizontal (foto kiri, panel gelap kanan) --}}
                @foreach ($leads as $lead)
                    <article class="reveal reveal-up d-1 group mb-6 sm:mb-8 grid overflow-hidden rounded-[2rem] bg-[#140304] shadow-2xl shadow-black/15 ring-1 ring-black/5 md:grid-cols-12">
                        <div class="relative aspect-[4/5] md:col-span-5 md:aspect-auto md:min-h-[30rem] overflow-hidden">
                            <img loading="lazy" decoding="async" src="{{ asset($lead['photo']) }}" alt="{{ $lead['name'] }}"
                                 class="absolute inset-0 h-full w-full object-cover object-top">
                            {{-- pudar halus ke panel gelap --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-[#140304] via-transparent to-transparent md:bg-gradient-to-r md:from-transparent md:via-transparent md:to-[#140304]"></div>
                        </div>

                        <div class="relative flex flex-col justify-center p-7 sm:p-12 md:col-span-7 lg:px-16 text-white">
                            {{-- cahaya merah lembut di sudut --}}
                            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-primary/25 blur-3xl" aria-hidden="true"></div>

                            <span class="relative inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[.25em] text-primary-light/80">
                                <span class="h-px w-8 bg-primary"></span> {{ $lead['role'] }}
                            </span>
                            <h3 class="relative mt-5 font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-[1.02]">{{ $lead['name'] }}</h3>

                            <dl class="relative mt-10 grid grid-cols-3 divide-x divide-white/10 border-t border-white/10 pt-6">
                                <div class="pr-4">
                                    <dt class="text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">Divisi</dt>
                                    <dd class="mt-1.5 text-sm sm:text-base font-semibold">{{ $lead['division'] }}</dd>
                                </div>
                                <div class="px-4">
                                    <dt class="text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">Program Studi</dt>
                                    <dd class="mt-1.5 text-sm sm:text-base font-semibold">{{ \Illuminate\Support\Str::after($lead['study_program'], 'S1 ') }}</dd>
                                </div>
                                <div class="pl-4">
                                    <dt class="text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">Angkatan</dt>
                                    <dd class="mt-1.5 text-sm sm:text-base font-semibold">{{ $lead['batch'] }}</dd>
                                </div>
                            </dl>
                        </div>
                    </article>
                @endforeach

                {{-- Anggota: grid rata, foto di atas & keterangan rapi di bawahnya --}}
                <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-6 {{ $members->count() >= 5 ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }}">
                    @foreach ($members as $person)
                        <article class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group">
                            <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-[#1a0306] ring-1 ring-black/5 shadow-lg shadow-black/5 transition-shadow duration-500 group-hover:shadow-[0_24px_50px_-20px_rgba(193,18,31,.55)]">
                                <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" loading="lazy" decoding="async" width="600" height="750"
                                     class="absolute inset-0 h-full w-full object-cover object-top saturate-[.85] transition-[filter] duration-500 group-hover:saturate-100">
                                <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-black/50 to-transparent"></div>
                                <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[.12em] text-primary backdrop-blur">{{ $person['division'] }}</span>
                            </div>
                            <h4 class="mt-4 font-display text-base sm:text-lg font-bold leading-snug text-ink">{{ $person['name'] }}</h4>
                            <p class="mt-1 text-xs sm:text-sm text-body">{{ $person['study_program'] }} &middot; {{ $person['batch'] }}</p>
                            <span class="mt-3 block h-0.5 w-6 rounded-full bg-primary transition-[width] duration-500 ease-out group-hover:w-14" aria-hidden="true"></span>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout.app>
