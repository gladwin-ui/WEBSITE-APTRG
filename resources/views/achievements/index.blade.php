<x-layout.app title="Prestasi Laboratorium" description="Daftar prestasi APTRG Telkom University sejak 2013 di Kontes Robot Terbang Indonesia (KRTI), KOMURINDO, dan KOMBAT.">
    <x-page-hero title="Prestasi Laboratorium"
                 subtitle="Jejak penghargaan dan pencapaian kebanggaan APTRG di tingkat nasional sejak 2013."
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
                                @php $left = $loop->odd; @endphp
                                <div data-ach data-year="{{ $y }}" data-comp="{{ $ach->competition }}"
                                     x-show="show('{{ $y }}', @js($ach->competition))" x-transition.duration.300ms
                                     class="relative pl-14 md:pl-0 {{ $left ? 'md:col-start-1' : 'md:col-start-2 md:mt-16' }}">
                                    {{-- Titik pada garis (mobile: kiri; desktop: di garis tengah) --}}
                                    <span class="absolute left-5 top-9 -translate-x-1/2 {{ $left ? 'md:left-auto md:-right-8 md:translate-x-1/2' : 'md:-left-8' }} h-4 w-4 rounded-full bg-surface border-4 border-primary z-10" aria-hidden="true"></span>

                                    <article class="reveal {{ $left ? 'reveal-left' : 'reveal-right' }} group lift relative overflow-hidden rounded-2xl border border-line bg-surface hover:border-primary">
                                        {{-- Garis aksen & angka tahun samar sebagai latar --}}
                                        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary via-primary/60 to-transparent" aria-hidden="true"></span>
                                        <span class="pointer-events-none absolute -right-2 -top-5 font-display text-7xl font-black text-ink/[0.04] transition-colors duration-500 group-hover:text-primary/10" aria-hidden="true">{{ $y }}</span>

                                        <div class="relative p-6">
                                            <div class="flex items-start gap-4">
                                                <x-achievement-medal :rank="$ach->rank" class="transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110" />
                                                <div class="min-w-0 pt-0.5">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="rounded-md bg-ink px-2 py-0.5 text-[11px] font-bold uppercase tracking-wide text-white">{{ $ach->competition }}</span>
                                                        <span class="text-[11px] font-bold uppercase tracking-wider text-primary">{{ $ach->rank }}</span>
                                                    </div>
                                                    <h3 class="mt-2 text-lg font-extrabold text-ink leading-snug">{{ $ach->title }}</h3>
                                                </div>
                                            </div>
                                            @if ($ach->description)
                                                <p class="mt-4 text-sm text-body leading-relaxed">{{ $ach->description }}</p>
                                            @endif

                                            <div class="mt-5 border-t border-dashed border-line pt-4">
                                                <x-achievement-team :achievement="$ach" />
                                            </div>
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
