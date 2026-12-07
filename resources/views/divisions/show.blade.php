<x-layout.app :title="$division->name" :description="$division->short_description">
@php
    $shortName = trim(str_ireplace('Divisi ', '', $division->name));
    $heroImg = $division->image_path ? asset($division->image_path) : asset('images/foto-bersama.jpg');
    // Lebar kartu anggota per jumlah orang, agar baris selalu penuh / rata tengah (tanpa kartu yatim di kiri)
    $personWidth = match (true) {
        $personnel->count() === 5 => 'lg:w-[calc(20%-1.2rem)]',
        $personnel->count() === 4 => 'lg:w-[calc(25%-1.125rem)]',
        default => 'lg:w-[calc(33.333%-1rem)]',
    };
@endphp

{{-- ============ 1. HERO ============ --}}
{{-- -mt-20: banner naik ke belakang navbar transparan --}}
<section class="relative -mt-20 overflow-hidden bg-black text-white">
    <img decoding="async" fetchpriority="high" src="{{ $heroImg }}" alt="Dokumentasi {{ $division->name }}"
         data-hero-zoom class="absolute inset-0 h-full w-full object-cover object-[50%_40%]">
    {{-- Overlay solid --}}
    <div class="absolute inset-0" style="background-color: rgba(15,20,30,0.62);"></div>
    <div class="absolute inset-0 bg-grid opacity-60" aria-hidden="true"></div>
    <div class="absolute -right-40 -top-40 h-[28rem] w-[28rem] glow text-primary/50" aria-hidden="true"></div>

    {{-- Nama divisi raksasa sebagai dekorasi, bergeser mengikuti scroll --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-6 select-none overflow-hidden whitespace-nowrap" aria-hidden="true">
        <div data-scroll-x="-15" class="text-outline font-display text-[18vw] font-bold uppercase leading-none text-white/15">
            {{ $shortName }} &middot; {{ $shortName }}
        </div>
    </div>

    <div data-hero-fade class="relative mx-auto w-full max-w-6xl px-6 pb-36 pt-32 md:pb-44 md:pt-40">
        <a href="{{ route('divisions.index') }}"
           class="reveal reveal-left nudge-link group mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-1.5 text-xs font-semibold tracking-wide text-white/85 backdrop-blur transition hover:border-white/50 hover:text-white">
            <svg class="h-4 w-4 transition-transform duration-300 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Kembali ke Divisi
        </a>

        <div class="reveal reveal-up d-1 flex items-center gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-primary shadow-lg shadow-primary/40">
                <x-division-icon :name="$division->icon" class="h-6 w-6" />
            </span>
            <span class="font-display text-sm font-bold uppercase tracking-[0.3em] text-white/70">Divisi Internal APTRG</span>
        </div>

        <h1 data-split="0.15" class="mt-5 max-w-4xl text-4xl font-bold leading-[1.02] sm:text-6xl lg:text-7xl">{{ $division->name }}</h1>
        <div class="reveal reveal-up d-2 my-6 h-1.5 w-24 rounded-full bg-primary"></div>
        <p class="reveal reveal-up d-3 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">{{ $division->short_description }}</p>

    </div>
</section>

{{-- ============ 2. SPOTLIGHT KOORDINATOR (menimpa hero) ============ --}}
@if ($coordinator)
<section class="relative z-10 mx-auto max-w-6xl px-6">
    <div class="reveal reveal-up lift relative -mt-24 overflow-hidden rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-black/5 md:p-8">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 glow text-primary/15" aria-hidden="true"></div>
        <div class="relative flex flex-col items-center gap-6 text-center md:flex-row md:text-left">
            {{-- Foto dengan cincin gradien berputar --}}
            <div class="relative shrink-0">
                <div class="ring-spin absolute -inset-1.5 rounded-full" aria-hidden="true"></div>
                <img loading="lazy" decoding="async"
                     src="{{ $coordinator->photo_path ? asset($coordinator->photo_path) : asset('images/avatar-placeholder.svg') }}"
                     alt="{{ $coordinator->name }}"
                     class="relative h-32 w-32 rounded-full border-4 border-surface object-cover object-center md:h-40 md:w-40">
                <span class="absolute bottom-1 right-1 grid h-10 w-10 place-items-center rounded-full border-4 border-surface bg-primary text-white shadow-lg">
                    <x-division-icon :name="$division->icon" class="h-4 w-4" />
                </span>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-primary">Koordinator Divisi</span>
                <h2 class="mt-2 text-2xl font-bold text-ink md:text-4xl">{{ $coordinator->name }}</h2>
                <p class="mt-1 font-semibold text-primary">{{ $coordinator->position }}</p>
                <p class="mt-1 text-sm text-body">{{ $coordinator->study_program }} · Angkatan {{ $coordinator->batch }}</p>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============ 3. TENTANG ============ --}}
<section class="relative mx-auto max-w-6xl px-6 pt-20">
    <div class="grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary"><span class="h-px w-8 bg-primary"></span>Tentang</span>
            <h2 data-split class="mt-3 text-3xl font-bold text-ink sm:text-4xl">Apa yang kami kerjakan</h2>
        </div>
        <p data-highlight class="text-lg leading-relaxed text-ink sm:text-2xl sm:leading-snug lg:col-span-8">{{ $division->description }}</p>
    </div>
</section>

{{-- ============ 4. TANGGUNG JAWAB: kartu bernomor ============ --}}
<section class="relative mx-auto max-w-6xl px-6 pt-20">
    <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary"><span class="h-px w-8 bg-primary"></span>Tanggung Jawab</span>
    <h2 data-split class="mt-3 text-3xl font-bold text-ink sm:text-4xl">Fokus kerja divisi</h2>

    <div class="mt-10 grid gap-4 sm:grid-cols-2 {{ count($responsibilities) % 3 === 0 ? 'lg:grid-cols-3' : '' }}">
        @foreach ($responsibilities as $item)
            <div class="reveal reveal-up d-{{ min($loop->iteration, 6) }} lift group relative flex items-center gap-4 overflow-hidden rounded-2xl border border-line bg-surface p-5 hover:border-primary">
                <span class="relative grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-primary/10 text-primary transition-all duration-500 group-hover:rotate-6 group-hover:scale-110 group-hover:bg-primary group-hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                </span>
                <p class="relative font-semibold leading-snug text-ink">{{ $item }}</p>
                <span class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-primary transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></span>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ 5. ANGGOTA (diambil dari roster tim lomba) ============ --}}
@if ($personnel->isNotEmpty())
<section class="relative mx-auto max-w-6xl px-6 pt-20">
    <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary"><span class="h-px w-8 bg-primary"></span>Anggota</span>
    <h2 data-split class="mt-3 text-3xl font-bold text-ink sm:text-4xl">Personel divisi</h2>

    <div class="mt-10 flex flex-wrap justify-center gap-x-4 gap-y-10 sm:gap-x-6">
        @foreach ($personnel as $person)
            <article class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group w-[calc(50%-0.5rem)] sm:w-[calc(50%-0.75rem)] {{ $personWidth }}">
                <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-[#1a0306] shadow-lg shadow-black/5 ring-1 ring-black/5 transition-shadow duration-500 group-hover:shadow-[0_24px_50px_-20px_rgba(193,18,31,.55)]">
                    <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" loading="lazy" decoding="async" width="600" height="750"
                         class="absolute inset-0 h-full w-full object-cover object-top saturate-[.85] transition duration-700 group-hover:scale-105 group-hover:saturate-100">
                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/70 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/50 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                    <div class="absolute bottom-3 left-3 right-3 flex flex-wrap gap-1.5">
                        @foreach ($person['teams'] as $t)
                            <a href="{{ route('teams.show', $t['slug']) }}"
                               class="rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[.12em] text-primary backdrop-blur transition hover:bg-primary hover:text-white">{{ $t['name'] }}</a>
                        @endforeach
                    </div>
                </div>
                <p class="mt-4 text-[11px] font-bold uppercase tracking-[.15em] text-primary">{{ $person['is_coordinator'] ? 'Koordinator Divisi' : ($person['role'] ?? 'Anggota Tim') }}</p>
                <h3 class="mt-1 font-display text-base font-bold leading-snug text-ink sm:text-lg">{{ $person['name'] }}</h3>
                <p class="mt-1 text-xs text-body sm:text-sm">{{ $person['study_program'] }} &middot; {{ $person['batch'] }}</p>
                <span class="mt-3 block h-0.5 w-6 rounded-full bg-primary transition-[width] duration-500 ease-out group-hover:w-14" aria-hidden="true"></span>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- ============ 6. GALERI ============ --}}
<section class="relative mx-auto max-w-6xl px-6 py-20">
    <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary"><span class="h-px w-8 bg-primary"></span>Dokumentasi</span>
    <h2 data-split class="mt-3 text-3xl font-bold text-ink sm:text-4xl">Dokumentasi &amp; Kegiatan</h2>
    <p class="reveal reveal-up d-1 mt-3 text-body">Potret aktivitas riset, perancangan, dan eksperimen {{ $division->name }}.</p>

    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3 md:grid-rows-2">
        <figure class="reveal reveal-clip group relative h-72 overflow-hidden rounded-2xl md:col-span-2 md:row-span-2 md:h-[30rem]">
            <img loading="lazy" decoding="async" src="{{ $heroImg }}" alt="Dokumentasi utama {{ $division->name }}"
                 class="h-full w-full object-cover duration-[1.2s] group-hover:scale-105">
            <figcaption class="absolute inset-x-0 bottom-0 p-5" style="background-color: rgba(15,20,30,0.55);">
                <span class="text-sm font-semibold text-white">Aktivitas Riset &amp; Pengembangan</span>
            </figcaption>
        </figure>
        <figure class="reveal reveal-clip d-2 group relative h-56 overflow-hidden rounded-2xl md:h-auto">
            <img loading="lazy" decoding="async" src="{{ asset('images/foto-bersama.jpg') }}" alt="Kegiatan {{ $division->name }} 1"
                 class="h-full w-full object-cover duration-[1.2s] group-hover:scale-110">
        </figure>
        <figure class="reveal reveal-clip d-3 group relative h-56 overflow-hidden rounded-2xl md:h-auto">
            <img loading="lazy" decoding="async" src="{{ asset('images/foto-balikpapan.jpg') }}" alt="Kegiatan {{ $division->name }} 2"
                 class="h-full w-full object-cover duration-[1.2s] group-hover:scale-110">
        </figure>
    </div>
</section>

{{-- ============ 7. DIVISI BERIKUTNYA + DIVISI LAIN ============ --}}
<section class="relative overflow-hidden bg-[#0f141e] text-white">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="absolute -bottom-40 -left-40 h-[30rem] w-[30rem] glow text-primary/40" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-6xl px-6 py-20">
        <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-white/60"><span class="h-px w-8 bg-primary"></span>Divisi Berikutnya</span>
        <a href="{{ route('divisions.show', $next->slug) }}" class="group mt-4 flex flex-wrap items-center justify-between gap-6">
            <h2 data-split class="text-4xl font-bold transition-colors duration-500 group-hover:text-primary sm:text-6xl lg:text-7xl">{{ $next->name }}</h2>
            <span data-magnetic="0.4" class="shrink-0">
                <span class="shine grid h-20 w-20 place-items-center rounded-full bg-primary text-white shadow-xl shadow-primary/40 transition-transform duration-500 group-hover:rotate-[-45deg] sm:h-24 sm:w-24">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </span>
            </span>
        </a>

        <div class="mt-14 grid gap-4 sm:grid-cols-3">
            @foreach ($others as $o)
                <a href="{{ route('divisions.show', $o->slug) }}"
                   class="reveal reveal-up d-{{ min($loop->iteration, 6) }} tap group relative block h-44 overflow-hidden rounded-2xl border border-white/10">
                    <img loading="lazy" decoding="async" src="{{ asset($o->image_path ?: 'images/foto-bersama.jpg') }}" alt=""
                         class="absolute inset-0 h-full w-full object-cover opacity-50 transition duration-700 group-hover:scale-110 group-hover:opacity-70">
                    <div class="absolute inset-0 bg-black/45 transition-colors duration-500 group-hover:bg-primary/60"></div>
                    <div class="relative flex h-full flex-col justify-between p-5">
                        <x-division-icon :name="$o->icon" class="h-7 w-7 text-white/90" />
                        <div class="flex items-end justify-between gap-3">
                            <span class="font-display text-lg font-bold leading-tight">{{ $o->name }}</span>
                            <span class="nudge text-xl">&rarr;</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

</x-layout.app>
