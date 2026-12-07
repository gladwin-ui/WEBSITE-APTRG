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

{{-- ============ 2. KOORDINATOR: kartu sorotan besar (menimpa hero) ============ --}}
@if ($coordinator)
<section class="relative z-10 mx-auto max-w-6xl px-6">
    <article class="reveal reveal-up group relative -mt-20 grid overflow-hidden rounded-[2rem] bg-[#140304] text-white shadow-2xl shadow-black/30 ring-1 ring-white/10 md:grid-cols-12">
        {{-- Foto potret besar --}}
        <div class="relative aspect-[4/5] overflow-hidden md:col-span-5 md:aspect-auto md:min-h-[32rem]">
            <img loading="lazy" decoding="async" src="{{ $coordinatorPhoto ? asset($coordinatorPhoto) : asset('images/avatar-placeholder.svg') }}" alt="{{ $coordinator->name }}"
                 class="absolute inset-0 h-full w-full object-cover object-top transition duration-[1.4s] group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-[#140304] via-transparent to-transparent md:bg-gradient-to-r md:from-transparent md:via-transparent md:to-[#140304]"></div>
            <span class="absolute left-5 top-5 inline-flex items-center gap-1.5 rounded-full bg-primary px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[.18em] shadow-lg shadow-primary/50">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"/></svg>
                Koordinator
            </span>
        </div>

        {{-- Panel identitas --}}
        <div class="relative flex flex-col justify-center overflow-hidden p-8 sm:p-12 md:col-span-7 lg:px-16">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 glow text-primary/40" aria-hidden="true"></div>
            <x-division-icon :name="$division->icon" class="pointer-events-none absolute -bottom-10 -right-10 h-64 w-64 text-white/[0.04] transition-transform duration-[1.4s] group-hover:-rotate-12" />
            <span class="pointer-events-none absolute -left-2 bottom-2 select-none whitespace-nowrap font-display text-7xl font-bold uppercase leading-none text-outline text-white/[0.07] lg:text-8xl" aria-hidden="true">Koordinator</span>

            <span class="relative inline-flex items-center gap-3 text-[11px] font-bold uppercase tracking-[.25em] text-primary-light/80">
                <span class="h-px w-8 bg-primary"></span> Koordinator {{ $shortName }}
            </span>
            <h2 data-split="0.1" class="relative mt-5 font-display text-4xl font-bold leading-[1.02] sm:text-5xl lg:text-6xl">{{ $coordinator->name }}</h2>
            <p class="relative mt-4 max-w-md text-white/70">Memimpin dan mengarahkan seluruh anggota {{ $division->name }}.</p>

            <dl class="relative mt-10 grid grid-cols-2 divide-x divide-white/10 border-t border-white/10 pt-6">
                <div class="pr-4">
                    <dt class="text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">Program Studi</dt>
                    <dd class="mt-1.5 text-sm font-semibold sm:text-base">{{ \Illuminate\Support\Str::after($coordinator->study_program, 'S1 ') }}</dd>
                </div>
                <div class="pl-4">
                    <dt class="text-[10px] font-semibold uppercase tracking-[.2em] text-white/45">Angkatan</dt>
                    <dd class="mt-1.5 text-sm font-semibold sm:text-base">{{ $coordinator->batch }}</dd>
                </div>
            </dl>
        </div>
    </article>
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

{{-- ============ 4. TANGGUNG JAWAB ============ --}}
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

{{-- ============ 5. ANGGOTA DIVISI (dari roster tim lomba, tanpa info tim) ============ --}}
@if ($personnel->isNotEmpty())
<section class="relative mx-auto max-w-6xl px-6 pt-20">
    <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary"><span class="h-px w-8 bg-primary"></span>Anggota</span>
    <h2 data-split class="mt-3 text-3xl font-bold text-ink sm:text-4xl">Anggota divisi</h2>

    <div class="mt-10 flex flex-wrap justify-center gap-x-4 gap-y-10 sm:gap-x-6">
        @foreach ($personnel as $person)
            <article class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group w-[calc(50%-0.5rem)] sm:w-[calc(50%-0.75rem)] {{ $personWidth }}">
                <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-[#1a0306] shadow-lg shadow-black/5 ring-1 ring-black/5 transition-shadow duration-500 group-hover:shadow-[0_24px_50px_-20px_rgba(193,18,31,.55)]">
                    <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" loading="lazy" decoding="async" width="600" height="750"
                         class="absolute inset-0 h-full w-full object-cover object-top saturate-[.85] transition duration-700 group-hover:scale-105 group-hover:saturate-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/50 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                </div>
                <h3 class="mt-4 font-display text-base font-bold leading-snug text-ink sm:text-lg">{{ $person['name'] }}</h3>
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
