<x-layout.app title="Tim Lomba" description="Tim APTRG Telkom University yang berlaga di Kontes Robot Terbang Indonesia (KRTI) dan kompetisi UAV lainnya.">

<x-page-hero title="Tim Lomba APTRG"
             subtitle="Wahana terbang otonom yang mewakili Telkom University. Arahkan atau klik untuk menjelajahi tiap tim."
             image="images/bg-tim-lomba.webp" />

<section class="relative overflow-hidden bg-canvas text-white">
    <x-light-decor />

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-20">

        {{-- ============ DESKTOP: AKORDION HORIZONTAL (md ke atas) ============ --}}
        <div x-data="{ active: 0 }" x-cloak
             class="reveal reveal-up hidden gap-3 md:flex w-full"
             style="height: 74vh; min-height: 560px;">
            @foreach ($teams as $team)
                @php $i = $loop->index; @endphp
                <div @mouseenter="active = {{ $i }}" @click="active = {{ $i }}" @focusin="active = {{ $i }}"
                     :style="{ flexGrow: active === {{ $i }} ? 7 : 1 }"
                     style="flex-basis: 96px;"
                     class="group relative cursor-pointer overflow-hidden rounded-3xl bg-[#111] ring-1 transition-[flex-grow,box-shadow] duration-700 ease-[cubic-bezier(.16,1,.3,1)]"
                     :class="active === {{ $i }} ? 'ring-primary shadow-[0_30px_80px_-30px_rgba(193,18,31,.6)]' : 'ring-line shadow-lg shadow-black/5 hover:ring-primary/40'">

                    {{-- Panel aktif --}}
                    <div x-show="active === {{ $i }}"
                         x-transition:enter="transition-opacity duration-300 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         class="absolute inset-0">
                        <x-team-panel-body :team="$team" :image="$teamsData[$i]['image']" />
                    </div>

                    {{-- Strip nonaktif: foto redup + logo + nama vertikal --}}
                    <div x-show="active !== {{ $i }}" x-transition.opacity.duration.300ms class="absolute inset-0">
                        <img src="{{ $teamsData[$i]['image'] }}" alt="" aria-hidden="true" decoding="async"
                             class="absolute inset-0 h-full w-full object-cover grayscale opacity-40 transition-[filter,opacity] duration-500 group-hover:grayscale-0 group-hover:opacity-60">
                        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/90"></div>
                        <div class="relative flex h-full flex-col items-center justify-between py-6">
                            <span class="grid h-14 w-14 place-items-center rounded-full bg-white shadow-lg transition-transform duration-500 group-hover:scale-110">
                                <img loading="lazy" decoding="async" src="{{ asset($team->logo_path) }}" alt="Logo {{ $team->team_name }}" class="h-10 w-10 object-contain">
                            </span>
                            <span class="whitespace-nowrap font-display text-2xl font-bold tracking-wide text-white"
                                  style="writing-mode: vertical-rl; transform: rotate(180deg);">{{ $team->team_name }}</span>                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ============ MOBILE: AKORDION VERTIKAL (di bawah md) ============ --}}
        <div x-data="{ active: 0, toggle(i, el) {
                this.active = this.active === i ? -1 : i;
                // Kartu yang baru dibuka digeser ke atas layar agar langsung terlihat
                if (this.active === i) setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'start' }), 320);
             } }"
             x-cloak class="flex flex-col gap-3 md:hidden w-full">
            @foreach ($teams as $team)
                @php $i = $loop->index; @endphp
                <div class="scroll-mt-24 overflow-hidden rounded-3xl ring-1 transition-colors duration-300"
                     :class="active === {{ $i }} ? 'ring-primary bg-surface shadow-xl shadow-primary/10' : 'ring-line bg-surface shadow-sm'">
                    <button type="button" @click="toggle({{ $i }}, $el.parentElement)" :aria-expanded="active === {{ $i }}"
                            class="tap flex w-full items-center gap-4 p-4 text-left">
                        <span class="grid h-12 w-12 flex-shrink-0 place-items-center rounded-full bg-canvas ring-1 ring-line">
                            <img loading="lazy" decoding="async" src="{{ asset($team->logo_path) }}" alt="Logo {{ $team->team_name }}" class="h-9 w-9 object-contain">
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-display text-lg font-bold text-ink">{{ $team->team_name }}</span>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-primary">{{ $team->krti_division }}</span>
                        </span>
                        <svg class="h-5 w-5 text-ink transition-transform duration-300" :class="active === {{ $i }} && 'rotate-180'"
                             fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                    </button>

                    {{-- Tinggi panel mengikuti isi (foto + teks); grid 0fr→1fr menganimasikan tinggi aslinya --}}
                    <div class="grid transition-[grid-template-rows,opacity] duration-500 ease-in-out"
                         :style="active === {{ $i }} ? 'grid-template-rows: 1fr; opacity: 1;' : 'grid-template-rows: 0fr; opacity: 0;'">
                        <div class="min-h-0 overflow-hidden px-2 pb-2">
                            <div class="overflow-hidden rounded-2xl">
                                <x-team-panel-body :team="$team" :image="$teamsData[$i]['image']" />
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

</x-layout.app>
