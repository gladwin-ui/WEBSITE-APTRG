@php
    $links = [
        ['name' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['name' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['name' => 'Divisi', 'route' => 'divisions.index', 'active' => request()->routeIs('divisions.*')],
        ['name' => 'Tim Lomba', 'route' => 'teams.index', 'active' => request()->routeIs('teams.*')],
        ['name' => 'Prestasi', 'route' => 'achievements.index', 'active' => request()->routeIs('achievements.*')],
        ['name' => 'Struktur', 'route' => 'structure', 'active' => request()->routeIs('structure')],
    ];
    $oprecUrl = 'https://oprecaptrg-main-3-zip--raffaadhiyaksa2.replit.app';
@endphp

{{-- Navbar kapsul kaca yang melayang; menyusut & menggelap saat halaman di-scroll --}}
<nav x-data="{ open: false, scrolled: window.scrollY > 40 }"
     x-init="$watch('open', v => { document.documentElement.style.overflow = v ? 'hidden' : ''; v ? window.lenis?.stop() : window.lenis?.start() })"
     @scroll.window.throttle.100ms="scrolled = window.scrollY > 40"
     @resize.window.debounce.200ms="if (window.innerWidth >= 1024) open = false"
     @keydown.escape.window="open = false"
     class="fixed inset-x-0 top-0 z-50 px-3 sm:px-6 pt-3 sm:pt-4">
    <div class="mx-auto flex h-14 items-center justify-between rounded-full border pl-3 pr-2 transition-all duration-500 ease-out"
         :class="scrolled || open
            ? 'max-w-5xl bg-black/85 border-white/10 shadow-[0_10px_40px_-10px_rgba(0,0,0,.6)] backdrop-blur-sm'
            : 'max-w-6xl bg-black/40 border-white/15 backdrop-blur-sm'">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="group flex items-center gap-2.5 pr-3">
            <img decoding="async" src="{{ asset('images/logo-aptrg.svg') }}" alt="" class="h-9 w-9 rounded-full bg-white p-0.5 object-contain transition-transform duration-700 group-hover:rotate-[360deg]">
            <span class="font-display text-lg font-bold tracking-tight text-white">APTRG</span>
        </a>

        <!-- Tautan desktop -->
        <div class="hidden lg:flex items-center gap-1">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @if ($link['active']) aria-current="page" @endif
                   class="relative rounded-full px-4 py-2 text-sm font-medium transition-all duration-300 {{ $link['active'] ? 'bg-white text-ink shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    {{ $link['name'] }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ $oprecUrl }}" target="_blank" rel="noopener"
               class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-primary/30 transition-all duration-300 hover:bg-primary-dark hover:shadow-primary/50">
                Gabung <span aria-hidden="true">&nearr;</span>
            </a>

            <!-- Tombol menu (mobile/tablet) -->
            <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Buka menu navigasi"
                    class="lg:hidden grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 active:scale-90">
                <span class="relative block h-3.5 w-5">
                    <span class="absolute left-0 top-0 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'top-1.5 rotate-45'"></span>
                    <span class="absolute left-0 top-1.5 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'opacity-0'"></span>
                    <span class="absolute left-0 top-3 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'top-1.5 -rotate-45'"></span>
                </span>
            </button>
        </div>
    </div>

    <!-- Menu layar penuh (mobile/tablet) -->
    <div x-show="open" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="lg:hidden mx-auto mt-3 max-w-5xl max-h-[calc(100svh-6rem)] overflow-y-auto overscroll-contain rounded-3xl border border-white/10 bg-black/95 p-4">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @click="open = false"
               class="tap flex items-center justify-between rounded-2xl px-4 py-3.5 font-display text-2xl font-semibold transition-colors {{ $link['active'] ? 'bg-white text-ink' : 'text-white hover:bg-white/10' }}">
                {{ $link['name'] }}
                <span class="text-base {{ $link['active'] ? 'text-primary' : 'text-white/30' }}">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            </a>
        @endforeach
        <a href="{{ $oprecUrl }}" target="_blank" rel="noopener"
           class="mt-3 flex items-center justify-center gap-2 rounded-2xl bg-primary px-4 py-3.5 font-semibold text-white">
            Gabung Open Recruitment <span aria-hidden="true">&nearr;</span>
        </a>
    </div>
</nav>
