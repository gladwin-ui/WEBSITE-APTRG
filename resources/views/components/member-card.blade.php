@props(['member'])

{{-- Kartu foto besar ala Tim Lomba: foto penuh, info di bawah; di desktop panel melebar saat di-hover --}}
@php $hasPhoto = $member->photo_path && ! str_contains($member->photo_path, 'avatar-placeholder'); @endphp

<article {{ $attributes->merge(['class' => 'group relative isolate overflow-hidden rounded-3xl bg-[#1a0306] ring-1 ring-white/10 hover:ring-primary hover:shadow-[0_20px_60px_-20px_rgba(193,18,31,.7)]']) }}>
    @if ($hasPhoto)
        <img src="{{ asset($member->photo_path) }}" alt="{{ $member->name }}" loading="lazy" decoding="async"
             class="absolute inset-0 h-full w-full object-cover object-top">
    @else
        {{-- Tanpa foto: latar merah gelap dengan inisial raksasa --}}
        <div class="absolute inset-0 bg-gradient-to-br from-primary via-[#5c0810] to-[#120203]"></div>
        <div class="absolute inset-0 bg-grid opacity-40"></div>
        <span class="absolute -right-4 top-2 font-display text-[9rem] font-bold leading-none text-white/10 transition-transform duration-700 group-hover:-translate-x-3" aria-hidden="true">{{ $member->initials }}</span>
        <img loading="lazy" decoding="async" src="{{ asset('images/logo-aptrg.svg') }}" alt="" aria-hidden="true" class="absolute left-5 top-5 h-10 w-10 rounded-full bg-white/90 p-0.5 opacity-80">
    @endif

    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-primary/60 via-primary/10 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
        {{-- rounded-md (bukan pil): jabatan panjang bisa turun baris tanpa bentuk aneh/menabrak nama --}}
        <span class="inline-block max-w-full rounded-md bg-primary px-2.5 py-1 text-[10px] font-bold uppercase leading-snug tracking-wider text-white">{{ $member->position }}</span>
        <h4 class="mt-3 font-display text-lg sm:text-xl font-bold leading-tight text-white">{{ $member->name }}</h4>
        <div class="grid grid-rows-[0fr] transition-[grid-template-rows] duration-500 group-hover:grid-rows-[1fr] max-md:grid-rows-[1fr]">
            <div class="overflow-hidden">
                <p class="pt-1.5 text-xs text-white/70">{{ $member->study_program }} &bull; Angkatan {{ $member->batch }}</p>
                @if ($member->division)
                    <a href="{{ route('divisions.show', $member->division->slug) }}" class="nudge-link mt-3 inline-flex items-center gap-1 text-xs font-semibold text-white hover:text-primary">
                        Lihat {{ $member->division->name }} <span class="nudge">&rarr;</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
