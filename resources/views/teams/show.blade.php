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
</x-layout.app>
