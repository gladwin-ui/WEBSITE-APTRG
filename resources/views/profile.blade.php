@php
    // Ikon per fokus riset (urutan mengikuti data seeder; sisanya pakai ikon default)
    $focusIcons = [
        'M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5',
        'M9.348 14.652a3.75 3.75 0 0 1 0-5.304m5.304 0a3.75 3.75 0 0 1 0 5.304m-7.425 2.121a6.75 6.75 0 0 1 0-9.546m9.546 0a6.75 6.75 0 0 1 0 9.546M5.106 18.894c-3.808-3.807-3.808-9.98 0-13.788m13.788 0c3.808 3.807 3.808 9.98 0 13.788M12 12h.008v.008H12V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
        'M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z',
        'M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z',
    ];
    $instagramUrl = 'https://instagram.com/' . ltrim($profile->instagram, '@');
    // Posisi label yang melayang di sekitar logo hero
    $chipPos = ['top-6 -left-4', 'top-1/3 -right-8', 'bottom-16 -left-10', 'bottom-2 right-4'];
    $contacts = [
        ['label' => 'Alamat Laboratorium', 'value' => $profile->address, 'href' => 'https://maps.google.com/?q=' . urlencode($profile->address),
         'icon' => 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z'],
        ['label' => 'Email Resmi', 'value' => $profile->email, 'href' => 'mailto:' . $profile->email,
         'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75'],
        ['label' => 'Instagram Resmi', 'value' => $profile->instagram, 'href' => $instagramUrl,
         'icon' => 'M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z'],
    ];
@endphp

<x-layout.app title="Profil & Visi Misi" description="Profil, sejarah, visi, dan misi Aeromodelling & Payload Telemetry Research Group (APTRG) Telkom University.">

    {{-- ===== HERO: judul besar + logo berorbit ===== --}}
    <section class="relative -mt-20 pt-20 min-h-[92vh] flex items-center overflow-hidden bg-[#0a0a0a] text-white">
        <img decoding="async" data-hero-zoom src="{{ asset('images/foto-bersama.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-top opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0a0a0a] via-[#0a0a0a]/85 to-[#0a0a0a]/40"></div>
        <div class="absolute inset-0 bg-grid [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>
        <div class="absolute hidden md:block -top-64 -right-32 h-[47rem] w-[47rem] glow text-primary/30"></div>

        <div data-hero-fade class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 grid grid-cols-1 lg:grid-cols-12 gap-14 items-center">
            <div class="lg:col-span-7">
                <h1 class="font-bold leading-[0.9]">
                    <span data-split="0.1" class="block text-7xl sm:text-8xl lg:text-[9.5rem] tracking-tighter">{{ $profile->abbreviation }}</span>
                    <span data-split="0.3" class="block mt-2 text-4xl sm:text-5xl lg:text-6xl text-outline text-white">Laboratory</span>
                </h1>
                <p class="reveal reveal-up d-4 mt-8 flex flex-wrap gap-x-3 gap-y-1 font-display text-xl sm:text-2xl font-semibold">
                    @foreach (preg_split('/,\s*/', $profile->tagline) as $part)
                        <span class="{{ $loop->last ? 'text-primary' : 'text-white' }}">{{ $part }}{{ $loop->last ? '.' : ',' }}</span>
                    @endforeach
                </p>

                <div class="reveal reveal-up d-5 mt-10 grid grid-cols-2 sm:grid-cols-4 gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/10">
                    @foreach ($stats as $s)
                        <div class="bg-[#0a0a0a]/80 backdrop-blur px-5 py-5">
                            <div class="font-display text-3xl sm:text-4xl font-bold">
                                <span data-count="{{ $s['value'] }}">{{ $s['value'] }}</span><span class="text-primary">{{ $s['suffix'] }}</span>
                            </div>
                            <div class="mt-1 text-[11px] font-semibold uppercase tracking-wider text-white/55">{{ $s['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Logo dengan cincin orbit --}}
            <div class="lg:col-span-5 reveal reveal-zoom d-2 hidden sm:block">
                <div class="relative mx-auto aspect-square w-full max-w-md">
                    <div class="orbit absolute inset-0 rounded-full border border-dashed border-white/20">
                        <span class="absolute -top-1.5 left-1/2 h-3 w-3 -translate-x-1/2 rounded-full bg-primary shadow-[0_0_20px_4px_rgba(193,18,31,.7)]"></span>
                    </div>
                    <div class="orbit-rev absolute inset-10 rounded-full border border-white/10">
                        <span class="absolute top-1/2 -right-1 h-2 w-2 -translate-y-1/2 rounded-full bg-white"></span>
                    </div>
                    <div class="absolute inset-20 rounded-full bg-white shadow-[0_0_80px_rgba(193,18,31,.45)] grid place-items-center float-y">
                        <img loading="lazy" decoding="async" src="{{ asset($profile->logo_path) }}" alt="Logo {{ $profile->abbreviation }}" class="w-4/5 h-4/5 object-contain">
                    </div>
                    @foreach ($profile->research_focus as $f)
                        <span class="float-y absolute {{ $chipPos[$loop->index % 4] }} rounded-full border border-white/15 bg-white/15 px-3.5 py-1.5 text-xs font-semibold"
                              style="animation-delay: -{{ $loop->index * 1.5 }}s">{{ $f }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===== SEJARAH: teks + kolase foto parallax ===== --}}
    <section id="sejarah" class="relative py-24 sm:py-32 bg-surface overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="reveal reveal-up text-xs font-semibold tracking-[0.25em] text-primary uppercase">Sejak {{ $profile->founded_year }}</span>
                <h2 data-split class="mt-3 text-4xl sm:text-5xl font-bold text-ink leading-[1.05]">Sejarah &amp; Dedikasi APTRG</h2>
                <div class="mt-8 space-y-5">
                    @foreach (explode("\n\n", $profile->about) as $p)
                        <p class="reveal reveal-up d-{{ $loop->iteration }} text-body leading-relaxed sm:text-[1.05rem]">{{ $p }}</p>
                    @endforeach
                </div>
                <dl class="reveal reveal-up d-3 mt-10 grid grid-cols-1 sm:grid-cols-3 gap-6 border-t border-line pt-8">
                    <div><dt class="text-xs uppercase tracking-wider text-body">Fakultas</dt><dd class="mt-1 font-semibold text-ink">Teknik Elektro</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-body">Berdiri</dt><dd class="mt-1 font-semibold text-ink">{{ $profile->founded_year }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wider text-body">Kampus</dt><dd class="mt-1 font-semibold text-ink">Telkom University</dd></div>
                </dl>
            </div>

            <div class="relative h-[28rem] sm:h-[36rem]">
                <div class="reveal reveal-up absolute left-0 top-0 w-[62%] h-[70%] overflow-hidden rounded-3xl shadow-2xl">
                    <img data-parallax="8" src="{{ asset('images/foto-mekanik.webp') }}" alt="Kegiatan divisi mekanik" loading="lazy" class="h-[120%] -mt-[10%] w-full object-cover">
                </div>
                <div class="reveal reveal-up d-2 absolute right-0 top-[18%] w-[46%] h-[48%] overflow-hidden rounded-3xl shadow-2xl ring-8 ring-surface">
                    <img data-parallax="14" src="{{ asset('images/foto-sistem.webp') }}" alt="Kegiatan divisi sistem" loading="lazy" class="h-[130%] -mt-[15%] w-full object-cover">
                </div>
                <div class="reveal reveal-up d-3 absolute left-[22%] bottom-0 w-[50%] h-[38%] overflow-hidden rounded-3xl shadow-2xl ring-8 ring-surface">
                    <img data-parallax="10" src="{{ asset('images/foto-gcs.webp') }}" alt="Kegiatan divisi ground control station" loading="lazy" class="h-[125%] -mt-[12%] w-full object-cover">
                </div>
                <div class="reveal reveal-zoom d-4 absolute right-4 bottom-10 rounded-2xl bg-primary text-white px-5 py-4 shadow-xl float-y">
                    <div class="font-display text-3xl font-bold">{{ now()->year - $profile->founded_year }}+</div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-white/80">Tahun terbang</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== VISI: pernyataan besar yang menyala per kata ===== --}}
    <section id="visi" class="relative py-28 sm:py-40 bg-canvas overflow-hidden">
        <span class="pointer-events-none absolute -top-10 left-4 sm:left-16 font-display text-[16rem] leading-none text-primary/10 select-none" aria-hidden="true">&ldquo;</span>
        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="reveal reveal-up text-xs font-semibold tracking-[0.25em] text-primary uppercase">Visi Kami</span>
            <p data-highlight class="mt-6 font-display text-3xl sm:text-4xl lg:text-5xl font-semibold leading-[1.2] text-ink tracking-tight">
                {{ $profile->vision }}
            </p>
        </div>
    </section>

    {{-- ===== MISI: judul lengket di kiri, kartu di kanan ===== --}}
    <section id="misi" class="py-24 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32">
                    <span class="reveal reveal-up text-xs font-semibold tracking-[0.25em] text-primary uppercase">Misi Kami</span>
                    <h2 data-split class="mt-3 text-4xl sm:text-5xl font-bold text-ink leading-[1.05]">Empat langkah menuju langit.</h2>
                    <p class="reveal reveal-up d-2 mt-5 text-body leading-relaxed">Komitmen yang menjadi pegangan setiap anggota APTRG dalam riset, kompetisi, dan pengabdian.</p>
                </div>
            </div>
            <ol class="lg:col-span-8 space-y-5">
                @foreach ($profile->mission as $misi)
                    <li class="reveal reveal-up group lift relative flex items-start gap-6 overflow-hidden rounded-3xl border border-line bg-canvas p-7 sm:p-8 hover:border-primary hover:bg-surface">
                        <span class="mt-2.5 h-3 w-3 flex-shrink-0 rounded-full bg-primary/30 transition-colors duration-500 group-hover:bg-primary" aria-hidden="true"></span>
                        <span class="text-ink/80 text-base sm:text-lg leading-relaxed pt-1">{{ $misi }}</span>
                        <span class="absolute bottom-0 left-0 h-1 w-0 bg-primary transition-all duration-700 group-hover:w-full"></span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ===== FOKUS RISET ===== --}}
    <section id="riset" class="relative py-24 bg-canvas text-ink overflow-hidden">
        <x-light-decor glow="left" />

        {{-- Pita fokus riset berjalan --}}
        <div class="relative overflow-hidden border-y border-line bg-surface py-5 mb-20" aria-hidden="true">
            <div class="marquee font-display text-4xl sm:text-6xl font-bold whitespace-nowrap">
                @for ($i = 0; $i < 4; $i++)
                    @foreach ($profile->research_focus as $f)
                        <span class="mx-8 {{ $loop->odd ? 'text-ink' : 'text-outline text-primary' }}">{{ $f }}</span><span class="text-primary">&#10022;</span>
                    @endforeach
                @endfor
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <h2 data-split class="text-4xl sm:text-5xl font-bold leading-[1.05]">Fokus Riset Utama</h2>
                <p class="reveal reveal-up max-w-md text-body">Bidang spesialisasi riset multidisiplin yang dikembangkan di Laboratorium APTRG.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($profile->research_focus as $focus)
                    <div class="reveal reveal-up d-{{ $loop->iteration }} group lift relative overflow-hidden rounded-3xl border border-line bg-surface p-7 shadow-sm hover:border-primary">
                        <div class="absolute -right-16 -top-16 h-48 w-48 glow text-primary/15 opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                        <div class="relative grid place-items-center w-14 h-14 rounded-2xl bg-primary text-white transition-transform duration-500 group-hover:rotate-6 group-hover:scale-110">
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $focusIcons[$loop->index] ?? $focusIcons[0] }}" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-xl font-semibold">{{ $focus }}</h3>
                        <div class="mt-4 h-0.5 w-8 bg-primary transition-all duration-500 group-hover:w-full"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== LOKASI & KONTAK ===== --}}
    <section id="kontak" class="py-24 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="reveal reveal-up text-xs font-semibold tracking-[0.25em] text-primary uppercase">Hubungi Kami</span>
            <h2 data-split class="mt-3 text-4xl sm:text-5xl font-bold text-ink leading-[1.05]">Mari berkolaborasi.</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-12">
                @foreach ($contacts as $c)
                    <a href="{{ $c['href'] }}" target="_blank" rel="noopener"
                       class="reveal reveal-up d-{{ $loop->iteration }} group lift flex flex-col rounded-3xl border border-line bg-canvas p-7 hover:border-primary hover:bg-surface">
                        <span class="grid place-items-center w-12 h-12 rounded-2xl bg-primary-light text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['icon'] }}" />
                            </svg>
                        </span>
                        <span class="mt-6 block font-display text-lg font-semibold text-ink">{{ $c['label'] }}</span>
                        <span class="mt-1 block flex-grow text-sm text-body leading-relaxed break-words">{{ $c['value'] }}</span>
                        <span class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-primary">Buka <span class="nudge">&rarr;</span></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layout.app>
