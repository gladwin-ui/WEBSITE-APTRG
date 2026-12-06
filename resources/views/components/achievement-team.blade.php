@props(['achievement'])

@php
    $team = $achievement->competitionTeam;
    $name = $achievement->teamName();
    // Huruf awal nama tim tanpa awalan "Tim"/"Grup", untuk lencana inisial.
    $initial = mb_strtoupper(mb_substr(preg_replace('/^(Tim|Grup)\s+/i', '', $name), 0, 1));
    $tag = $team ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($team) href="{{ route('teams.show', $team->slug) }}" @endif
    {{ $attributes->merge(['class' => 'group/team inline-flex max-w-full items-center gap-3 rounded-full border border-line bg-canvas py-1.5 pl-1.5 pr-4 transition-colors' . ($team ? ' nudge-link hover:border-primary hover:bg-primary-light' : '')]) }}>
    @if ($team)
        <span class="grid h-9 w-9 flex-shrink-0 place-items-center rounded-full bg-surface ring-1 ring-line">
            <img src="{{ asset($team->logo_path) }}" alt="" class="h-6 w-6 object-contain" loading="lazy" decoding="async">
        </span>
    @else
        <span class="grid h-9 w-9 flex-shrink-0 place-items-center rounded-full bg-gradient-to-br from-ink to-neutral-600 font-display text-sm font-bold text-white" aria-hidden="true">{{ $initial }}</span>
    @endif
    <span class="min-w-0 leading-tight">
        <span class="block truncate text-sm font-bold text-ink {{ $team ? 'group-hover/team:text-primary' : '' }}">{{ $name }}</span>
        <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-body">APTRG</span>
    </span>
    @if ($team)
        <span class="nudge ml-1 text-primary" aria-hidden="true">&rarr;</span>
    @endif
</{{ $tag }}>
