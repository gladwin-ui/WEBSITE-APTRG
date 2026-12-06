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

    {{-- MAIN DETAIL SECTION --}}
    <section class="py-16 bg-canvas border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                {{-- Deskripsi & Tema Misi --}}
                <div class="lg:col-span-7 space-y-8">
                    <x-card class="p-8">
                        <x-section-heading title="Deskripsi Tim" />
                        <p class="text-body leading-relaxed text-base mb-6">
                            {{ $team->description }}
                        </p>
                        @if ($team->tagline)
                            <div class="bg-primary-light border-l-4 border-primary p-4 rounded-r text-sm font-bold text-primary">
                                &ldquo;{{ $team->tagline }}&rdquo;
                            </div>
                        @endif
                    </x-card>

                    <x-card class="p-8">
                        <x-section-heading title="Tema & Misi Divisi KRTI" />
                        <p class="text-body leading-relaxed text-base">
                            {{ $team->mission_theme }}
                        </p>
                    </x-card>

                    {{-- Prestasi Tim Ini --}}
                    <x-card class="p-8">
                        <x-section-heading title="Prestasi Tim {{ $team->team_name }}" />
                        @if ($team->achievements->isNotEmpty())
                            <ol class="relative space-y-3 before:absolute before:left-5 before:top-2 before:bottom-2 before:w-px before:bg-line">
                                @foreach ($team->achievements as $ach)
                                    <li class="group relative flex items-center gap-4 rounded-xl border border-line bg-surface p-3 pr-4 transition-colors hover:border-primary hover:bg-primary-light/40">
                                        <x-achievement-medal :rank="$ach->rank" size="sm" class="z-10" />
                                        <div class="min-w-0 flex-1">
                                            <h4 class="font-bold text-ink leading-snug">{{ $ach->title }}</h4>
                                            <p class="mt-0.5 text-xs font-semibold text-body">{{ $ach->competition }} &bull; {{ $ach->teamName() }}</p>
                                        </div>
                                        <span class="flex-shrink-0 rounded-full bg-ink px-3 py-1 font-display text-sm font-bold text-white">{{ $ach->year }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="text-sm text-body">Belum ada data prestasi khusus yang tercatat untuk tim ini.</p>
                        @endif
                    </x-card>
                </div>

                {{-- Spesifikasi & Ilustrasi --}}
                <div class="lg:col-span-5 space-y-8">
                    <x-card class="p-8">
                        <x-section-heading title="Spesifikasi Teknis Wahana" />
                        <table class="w-full text-sm text-left border-collapse">
                            <tbody>
                                @foreach ($team->specs as $key => $value)
                                    <tr class="border-b border-line last:border-0">
                                        <th class="py-3 pr-4 font-bold text-ink w-1/2">{{ $key }}</th>
                                        <td class="py-3 text-body font-medium">{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </x-card>

                    {{-- Placeholder UAV Image --}}
                    <x-card class="p-4 text-center">
                        <img loading="lazy" decoding="async" src="{{ asset($team->image_path ?: 'images/placeholder-uav.svg') }}"
                             alt="{{ $team->team_name }} Aircraft"
                             loading="lazy" decoding="async"
                             class="w-full rounded">
                        <p class="text-xs font-semibold text-body mt-3">Ilustrasi Platform Wahana Terbang {{ $team->team_name }}</p>
                    </x-card>
                </div>
            </div>
        </div>
    </section>

    {{-- ANGGOTA TIM: grid foto potret rata, info di panel kaca bawah --}}
    @if (! empty($team->roster))
        @php
            // Singkatan divisi KRTI, mis. "Long Endurance Low Altitude" -> "LELA"
            $code = collect(explode(' ', $team->krti_division))->filter()->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
        @endphp
        <section class="relative overflow-hidden bg-[#0d0203] py-20 sm:py-28 text-white">
            <div class="absolute inset-0 bg-grid opacity-60" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -top-40 left-1/2 h-[32rem] w-[52rem] -translate-x-1/2 rounded-full bg-primary/25 blur-[120px]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 top-10 overflow-hidden whitespace-nowrap" aria-hidden="true">
                <div data-scroll-x="-25" class="text-outline font-display text-[7rem] sm:text-[11rem] font-bold leading-none text-white/[.07]">{{ $team->krti_division }} &bull; {{ $code }} &bull; {{ $team->krti_division }}</div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="reveal reveal-up inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[.25em] text-primary">
                            <span class="h-px w-8 bg-primary"></span> Divisi {{ $team->krti_division }}
                        </span>
                        <h2 data-split="0.08" class="mt-4 text-4xl sm:text-6xl font-bold leading-none">Anggota Tim <span class="text-primary">{{ $code }}</span></h2>
                        <p class="reveal reveal-up d-1 mt-4 max-w-xl text-white/60">Orang-orang di balik setiap penerbangan {{ $team->team_name }}.</p>
                    </div>
                    <div class="reveal reveal-up d-2 flex items-baseline gap-3 rounded-2xl border border-white/15 bg-white/5 px-5 py-3 backdrop-blur">
                        <span class="font-display text-4xl font-bold" data-count="{{ count($team->roster) }}">{{ count($team->roster) }}</span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-white/60">Personel</span>
                    </div>
                </div>

                {{-- flex + justify-center: baris terakhir yang tidak penuh tetap di tengah --}}
                <div class="mt-14 flex flex-wrap justify-center gap-5 sm:gap-6">
                    @foreach ($team->roster as $i => $person)
                        @php $isLead = ! empty($person['role']); @endphp
                        <div class="reveal reveal-up d-{{ ($i % 3) + 1 }} w-full sm:w-[calc(50%-.75rem)] lg:w-[calc(33.333%-1rem)]">
                        <article class="group relative mx-auto aspect-[4/5] w-full max-w-sm overflow-hidden rounded-[1.75rem] bg-[#1a0306] shadow-[0_20px_50px_-25px_rgba(0,0,0,.9)] ring-1 transition-shadow duration-700 ease-[cubic-bezier(.16,1,.3,1)] sm:max-w-none hover:shadow-[0_30px_80px_-30px_rgba(193,18,31,.7)] {{ $isLead ? 'ring-primary/70' : 'ring-white/10 hover:ring-white/25' }}">
                            <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" loading="lazy" decoding="async" width="600" height="800"
                                 class="absolute inset-0 h-full w-full object-cover object-top scale-[1.01] transition-transform duration-[1.6s] ease-[cubic-bezier(.16,1,.3,1)] group-hover:scale-[1.06]">
                            {{-- Bayangan lembut dari bawah agar teks terbaca tanpa menutupi wajah --}}
                            <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(0,0,0,.85)_0%,rgba(0,0,0,.35)_30%,transparent_60%)]"></div>

                            {{-- Divisi: chip kaca di pojok kanan atas --}}
                            <span class="absolute right-4 top-4 rounded-full bg-black/30 px-3 py-1 text-[11px] font-semibold tracking-wide text-white ring-1 ring-white/20 backdrop-blur-md">{{ $person['division'] }}</span>

                            {{-- Info: panel kaca melayang --}}
                            <div class="absolute inset-x-3 bottom-3 rounded-2xl bg-white/[.08] p-4 ring-1 ring-white/15 backdrop-blur-xl transition-colors duration-700 group-hover:bg-white/[.12] sm:p-5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $isLead ? 'bg-primary text-white shadow-[0_0_20px_-2px_rgba(193,18,31,.8)]' : 'bg-white/15 text-white/90' }}">
                                    @if ($isLead)
                                        <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5z"/></svg>
                                    @endif
                                    {{ $person['role'] ?? 'Anggota Tim ' . $code }}
                                </span>
                                <h3 class="mt-2.5 font-display text-lg font-bold leading-snug text-white">{{ $person['name'] }}</h3>
                                <p class="mt-1 text-xs text-white/65">{{ $person['study_program'] }} &middot; Angkatan {{ $person['batch'] }}</p>
                            </div>
                        </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout.app>
