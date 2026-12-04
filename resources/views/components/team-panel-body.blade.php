@props(['team', 'image' => null])
@php
    $specs = is_array($team->specs) ? $team->specs : (json_decode($team->specs, true) ?? []);
    $top = array_slice($specs, 0, 3, true);
@endphp

{{-- HP: foto utuh di atas, teks di bawahnya. Desktop (md+): teks menumpuk di atas foto. --}}
<div class="relative w-full overflow-hidden rounded-[inherit] bg-[#120203] md:h-full">
    {{-- FOTO TIM --}}
    @if ($image)
        <div class="relative aspect-[4/3] w-full md:absolute md:inset-0 md:aspect-auto md:h-full">
            <img decoding="async" src="{{ $image }}" alt="Foto {{ $team->team_name }}"
                 class="absolute inset-0 h-full w-full object-cover">
            {{-- HP: transisi halus dari foto ke area teks --}}
            <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#120203] to-transparent md:hidden"></div>
        </div>
    @endif
    <div class="absolute inset-0 hidden bg-gradient-to-t from-black via-black/60 to-black/10 md:block"></div>
    <div class="absolute inset-x-0 top-0 hidden h-32 bg-gradient-to-b from-black/50 to-transparent md:block"></div>

    <div class="relative flex flex-col p-5 pt-2 text-white md:h-full md:p-9">
        {{-- ATAS: logo (desktop) --}}
        <div class="hidden md:flex items-start">
            <span class="grid h-16 w-16 place-items-center rounded-2xl bg-white shadow-xl">
                <img loading="lazy" decoding="async" src="{{ asset($team->logo_path) }}" alt="Logo {{ $team->team_name }}" class="h-12 w-12 object-contain">
            </span>
        </div>

        {{-- BAWAH: identitas, deskripsi, spesifikasi, tombol --}}
        <div class="md:mt-auto">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-primary px-3 py-1 text-[11px] font-bold uppercase tracking-wider">{{ $team->krti_division }}</span>
                @if ($team->krti_code)
                    <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider backdrop-blur">{{ $team->krti_code }}</span>
                @endif
            </div>
            <h3 class="mt-3 md:mt-4 font-display text-3xl md:text-5xl font-bold leading-none">{{ $team->team_name }}</h3>
            @if ($team->tagline)
                <p class="mt-3 font-display text-base md:text-lg font-medium text-primary-light">&ldquo;{{ $team->tagline }}&rdquo;</p>
            @endif
            <p class="mt-3 max-w-xl text-sm md:text-[15px] leading-relaxed text-white/85 line-clamp-3">{{ $team->description }}</p>

            @if ($top)
                <dl class="mt-5 md:mt-6 grid grid-cols-1 sm:grid-cols-3 gap-2 max-w-2xl">
                    @foreach ($top as $key => $value)
                        <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-2.5 md:py-3 backdrop-blur-md">
                            <dt class="text-[10px] font-semibold uppercase tracking-wider text-white/60">{{ $key }}</dt>
                            <dd class="mt-0.5 text-sm font-semibold">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <a href="{{ route('teams.show', $team->slug) }}"
               class="group/cta mt-7 inline-flex items-center gap-3 rounded-full bg-primary pl-6 pr-2 py-2 text-sm font-semibold text-white shadow-lg shadow-primary/40 transition-colors hover:bg-primary-dark">
                Lihat Misi &amp; Spesifikasi
                <span class="grid h-8 w-8 place-items-center rounded-full bg-white text-primary transition-transform duration-300 group-hover/cta:-rotate-45">&rarr;</span>
            </a>
        </div>
    </div>
</div>
