@php
    // Warna medali menurut peringkat
    $medal = fn (string $rank) => match (true) {
        str_starts_with($rank, 'Juara 1') => ['bg-amber-400 text-amber-950', 'ring-amber-300'],
        str_starts_with($rank, 'Juara 2') => ['bg-slate-300 text-slate-900', 'ring-slate-200'],
        str_starts_with($rank, 'Juara 3') => ['bg-orange-700 text-white', 'ring-orange-400'],
        default => ['bg-primary text-white', 'ring-primary/40'],
    };
@endphp

<x-layout.app title="Prestasi Laboratorium" description="Daftar prestasi APTRG Telkom University di KRTI, TEKNOFEST, KOMURINDO, dan kompetisi UAV nasional maupun internasional.">
    <x-page-hero title="Prestasi Laboratorium"
                 subtitle="Jejak penghargaan dan pencapaian kebanggaan APTRG di tingkat Nasional maupun Internasional."
                 image="images/foto-bersama.jpg">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl">
            @foreach ($stats as $s)
                <div class="rounded-xl border border-white/15 bg-white/10 px-5 py-4">
                    <div class="text-3xl sm:text-4xl font-extrabold" data-count="{{ $s['value'] }}">{{ $s['value'] }}</div>
                    <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-white/70">{{ $s['label'] }}</div>
                </div>
            @endforeach
        </div>
    </x-page-hero>

    <section class="relative overflow-hidden py-16 bg-canvas"
             x-data="{
                 year: 'all',
                 comp: 'all',
                 show(y, c) { return (this.year === 'all' || this.year === y) && (this.comp === 'all' || this.comp === c) },
                 groupVisible(y, comps) { return comps.some(c => this.show(y, c)) },
                 get anyVisible() { return [...this.$root.querySelectorAll('[data-ach]')].some(el => this.show(el.dataset.year, el.dataset.comp)) },
             }">
        <x-light-decor />
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- FILTER CHIPS --}}
            <div class="reveal reveal-up md:sticky md:top-24 z-20 mb-10 sm:mb-14 rounded-2xl border border-line bg-surface p-3 sm:p-5 shadow-sm space-y-2 sm:space-y-3">
                <div class="snap-row no-scrollbar flex items-center gap-2 overflow-x-auto sm:flex-wrap sm:overflow-visible" role="group" aria-label="Filter tahun">
                    <span class="min-w-[4.5rem] flex-shrink-0 pr-1 text-[11px] sm:text-xs font-bold uppercase tracking-wider text-body sm:w-24">Tahun</span>
                    <button type="button" @click="year = 'all'" :aria-pressed="year === 'all'"
                            :class="year === 'all' ? 'bg-primary text-white border-primary' : 'bg-surface text-ink border-line hover:border-primary hover:text-primary'"
                            class="flex-shrink-0 whitespace-nowrap px-3.5 py-2 sm:py-1.5 rounded-full border text-sm font-semibold transition-all active:scale-95">Semua</button>
                    @foreach ($byYear->keys() as $y)
                        <button type="button" @click="year = '{{ $y }}'" :aria-pressed="year === '{{ $y }}'"
                                :class="year === '{{ $y }}' ? 'bg-primary text-white border-primary' : 'bg-surface text-ink border-line hover:border-primary hover:text-primary'"
                                class="flex-shrink-0 whitespace-nowrap px-3.5 py-2 sm:py-1.5 rounded-full border text-sm font-semibold transition-all active:scale-95">{{ $y }}</button>
                    @endforeach
                </div>
                <div class="snap-row no-scrollbar flex items-center gap-2 overflow-x-auto sm:flex-wrap sm:overflow-visible" role="group" aria-label="Filter kompetisi">
                    <span class="min-w-[4.5rem] flex-shrink-0 pr-1 text-[11px] sm:text-xs font-bold uppercase tracking-wider text-body sm:w-24">Kompetisi</span>
                    <button type="button" @click="comp = 'all'" :aria-pressed="comp === 'all'"
                            :class="comp === 'all' ? 'bg-ink text-white border-ink' : 'bg-surface text-ink border-line hover:border-ink'"
                            class="flex-shrink-0 whitespace-nowrap px-3.5 py-2 sm:py-1.5 rounded-full border text-sm font-semibold transition-all active:scale-95">Semua</button>
                    @foreach ($competitions as $c)
                        <button type="button" @click="comp = @js($c)" :aria-pressed="comp === @js($c)"
                                :class="comp === @js($c) ? 'bg-ink text-white border-ink' : 'bg-surface text-ink border-line hover:border-ink'"
                                class="flex-shrink-0 whitespace-nowrap px-3.5 py-2 sm:py-1.5 rounded-full border text-sm font-semibold transition-all active:scale-95">{{ $c }}</button>
                    @endforeach
                    <button type="button" x-show="year !== 'all' || comp !== 'all'" x-cloak x-transition
                            @click="year = 'all'; comp = 'all'"
                            class="ml-auto flex-shrink-0 whitespace-nowrap py-2 text-xs font-bold uppercase tracking-wider text-primary hover:underline">Reset &times;</button>
                </div>
            </div>

            {{-- TIMELINE PER TAHUN --}}
            <div class="relative">
                <div class="absolute left-5 md:left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-primary via-primary/40 to-transparent md:-translate-x-1/2" aria-hidden="true"></div>

                @foreach ($byYear as $y => $items)
                    <div class="relative mb-12" x-show="groupVisible('{{ $y }}', @js($items->pluck('competition')->values()))" x-transition.opacity.duration.300ms>
                        {{-- Penanda tahun --}}
                        <div class="reveal reveal-zoom relative z-10 flex md:justify-center mb-8">
                            <span class="inline-flex items-center rounded-full bg-primary px-5 py-2 text-lg font-extrabold text-white shadow-lg ring-8 ring-canvas">{{ $y }}</span>
                        </div>

                        <div class="flex flex-col gap-8 md:grid md:grid-cols-2 md:gap-x-16">
                            @foreach ($items as $ach)
                                @php [$medalCls, $ringCls] = $medal($ach->rank); $left = $loop->odd; @endphp
                                <div data-ach data-year="{{ $y }}" data-comp="{{ $ach->competition }}"
                                     x-show="show('{{ $y }}', @js($ach->competition))" x-transition.duration.300ms
                                     class="relative pl-14 md:pl-0 {{ $left ? 'md:col-start-1' : 'md:col-start-2 md:mt-16' }}">
                                    {{-- Titik pada garis (mobile: kiri; desktop: di garis tengah) --}}
                                    <span class="absolute left-5 top-7 -translate-x-1/2 {{ $left ? 'md:left-auto md:-right-8 md:translate-x-1/2' : 'md:-left-8' }} h-4 w-4 rounded-full bg-surface border-4 border-primary z-10" aria-hidden="true"></span>

                                    <article class="reveal {{ $left ? 'reveal-left' : 'reveal-right' }} group lift relative rounded-2xl border border-line bg-surface p-6 hover:border-primary">
                                        <div class="flex items-start gap-4">
                                            <span class="flex-shrink-0 grid place-items-center w-12 h-12 rounded-full ring-4 {{ $medalCls }} {{ $ringCls }} transition-transform duration-500 group-hover:rotate-12 group-hover:scale-110" aria-hidden="true">
                                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M5.166 2.621v.858c-1.035.148-2.059.33-3.071.543a.75.75 0 0 0-.584.859 6.753 6.753 0 0 0 6.138 5.6 6.73 6.73 0 0 0 2.743 1.346A6.707 6.707 0 0 1 9.279 15H8.54c-1.036 0-1.875.84-1.875 1.875V19.5h-.75a2.25 2.25 0 0 0-2.25 2.25c0 .414.336.75.75.75h15a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-2.25-2.25h-.75v-2.625c0-1.036-.84-1.875-1.875-1.875h-.739a6.706 6.706 0 0 1-1.112-3.173 6.73 6.73 0 0 0 2.743-1.347 6.753 6.753 0 0 0 6.139-5.6.75.75 0 0 0-.585-.858 47.077 47.077 0 0 0-3.07-.543V2.62a.75.75 0 0 0-.658-.744 49.798 49.798 0 0 0-6.093-.377c-2.063 0-4.096.128-6.093.377a.75.75 0 0 0-.657.744Zm0 2.629c0 1.196.312 2.32.857 3.294A5.266 5.266 0 0 1 3.16 5.337a45.6 45.6 0 0 1 2.006-.343v.256Zm13.5 0v-.256c.674.1 1.343.214 2.006.343a5.265 5.265 0 0 1-2.863 3.207 6.72 6.72 0 0 0 .857-3.294Z" clip-rule="evenodd"/></svg>
                                            </span>
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="rounded-md bg-ink px-2 py-0.5 text-[11px] font-bold text-white">{{ $ach->competition }}</span>
                                                    <span class="rounded-md border border-line px-2 py-0.5 text-[11px] font-bold uppercase {{ $ach->level === 'Internasional' ? 'text-primary border-primary/40' : 'text-body' }}">{{ $ach->level }}</span>
                                                </div>
                                                <h3 class="mt-2 text-lg font-extrabold text-ink leading-snug">{{ $ach->title }}</h3>
                                                <p class="mt-1 text-sm font-semibold text-primary">{{ $ach->rank }} &bull; {{ $ach->category }}</p>
                                            </div>
                                        </div>
                                        <p class="mt-4 text-sm text-body leading-relaxed">{{ $ach->description }}</p>

                                        <div class="mt-5 flex items-center justify-between border-t border-line pt-4">
                                            @if ($ach->competitionTeam)
                                                <a href="{{ route('teams.show', $ach->competitionTeam->slug) }}" class="nudge-link inline-flex items-center gap-2 text-xs font-bold text-ink hover:text-primary">
                                                    <img src="{{ asset($ach->competitionTeam->logo_path) }}" alt="" class="h-7 w-7 rounded object-contain" loading="lazy">
                                                    Tim {{ $ach->competitionTeam->team_name }} <span class="nudge">&rarr;</span>
                                                </a>
                                            @else
                                                <span class="text-xs font-bold text-body">Tim APTRG</span>
                                            @endif
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                {{-- Kosong --}}
                <div x-show="!anyVisible" x-cloak x-transition class="relative z-10 rounded-2xl border border-dashed border-line bg-surface p-10 text-center">
                    <p class="font-bold text-ink">Tidak ada prestasi untuk filter ini.</p>
                    <button type="button" @click="year = 'all'; comp = 'all'" class="mt-3 text-sm font-bold text-primary hover:underline">Tampilkan semua</button>
                </div>
            </div>
        </div>
    </section>
</x-layout.app>
