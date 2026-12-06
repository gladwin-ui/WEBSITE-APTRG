@props(['rank', 'size' => 'md'])

@php
    // Juara 1–3: emas/perak/perunggu berangka; Juara 4: gelap berangka;
    // penghargaan khusus: bintang/hati merah; finalis: bendera gelap.
    $place = preg_match('/^Juara (\d)/', $rank, $m) ? (int) $m[1] : null;
    $tone = match (true) {
        $place === 1 => 'bg-gradient-to-br from-amber-300 via-amber-400 to-amber-600 text-amber-950 ring-amber-200',
        $place === 2 => 'bg-gradient-to-br from-slate-100 via-slate-300 to-slate-500 text-slate-900 ring-slate-200',
        $place === 3 => 'bg-gradient-to-br from-orange-400 via-orange-600 to-orange-800 text-white ring-orange-200',
        $place !== null => 'bg-gradient-to-br from-neutral-600 to-ink text-white ring-neutral-200',
        str_starts_with($rank, 'Finalis') => 'bg-gradient-to-br from-neutral-700 to-ink text-white ring-neutral-200',
        default => 'bg-gradient-to-br from-primary to-primary-dark text-white ring-primary-light',
    };
    $icon = match (true) {
        $place !== null => null,
        str_starts_with($rank, 'Finalis') => 'flag',
        str_starts_with($rank, 'Tim Favorit') => 'heart',
        default => 'star',
    };
    [$box, $num, $svg] = $size === 'sm' ? ['h-10 w-10 ring-2', 'text-base', 'h-5 w-5'] : ['h-14 w-14 ring-4', 'text-2xl', 'h-7 w-7'];
@endphp

<span {{ $attributes->merge(['class' => "relative flex-shrink-0 grid place-items-center rounded-full shadow-md $box $tone"]) }} title="{{ $rank }}">
    @if ($place !== null)
        <span class="font-display font-black leading-none {{ $num }}">{{ $place }}</span>
    @elseif ($icon === 'flag')
        <svg class="{{ $svg }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M3 2.25a.75.75 0 0 1 .75.75v.54l1.838-.46a9.75 9.75 0 0 1 6.725.738l.108.054A8.25 8.25 0 0 0 18 4.524l3.11-.732a.75.75 0 0 1 .917.81 47.784 47.784 0 0 0 .005 10.337.75.75 0 0 1-.574.812l-3.114.733a9.75 9.75 0 0 1-6.594-.77l-.108-.054a8.25 8.25 0 0 0-5.69-.625l-2.202.55V21a.75.75 0 0 1-1.5 0V3A.75.75 0 0 1 3 2.25Z" clip-rule="evenodd"/></svg>
    @elseif ($icon === 'heart')
        <svg class="{{ $svg }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z"/></svg>
    @else
        <svg class="{{ $svg }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd"/></svg>
    @endif
</span>
