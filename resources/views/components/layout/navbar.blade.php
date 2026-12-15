@php
    $links = [
        ['name' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['name' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
        ['name' => 'Divisi', 'route' => 'divisions.index', 'active' => request()->routeIs('divisions.*')],
        ['name' => 'Tim Lomba', 'route' => 'teams.index', 'active' => request()->routeIs('teams.*')],
        ['name' => 'Prestasi', 'route' => 'achievements.index', 'active' => request()->routeIs('achievements.*')],
        ['name' => 'Struktur', 'route' => 'structure', 'active' => request()->routeIs('structure')],
        ['name' => 'Layanan', 'route' => 'services', 'active' => request()->routeIs('services')],
    ];
@endphp

{{-- Navbar kapsul melayang; menggelap saat halaman di-scroll, menyingkir saat scroll ke bawah & kembali saat scroll ke atas --}}
<nav x-data="{
        open: false, scrolled: window.scrollY > 40, hidden: false, lastY: window.scrollY,
        onScroll() {
            const y = window.scrollY;
            this.scrolled = y > 40;
            if (Math.abs(y - this.lastY) < 8) return;
            this.hidden = !this.open && y > 160 && y > this.lastY;
            this.lastY = y;
        },
     }"
     x-init="$watch('open', v => { document.documentElement.style.overflow = v ? 'hidden' : ''; v ? window.lenis?.stop() : window.lenis?.start() })"
     @scroll.window.throttle.100ms="onScroll()"
     @focusin="hidden = false"
     @resize.window.debounce.200ms="if (window.innerWidth >= 1024) open = false"
     @keydown.escape.window="open = false"
     :class="hidden && '-translate-y-[130%]'"
     class="fixed inset-x-0 top-0 z-50 px-3 sm:px-6 pt-3 sm:pt-4 transition-transform duration-500 ease-[cubic-bezier(.22,1,.36,1)] motion-reduce:transition-none">
    <div class="mx-auto flex h-14 max-w-6xl items-center justify-between rounded-full border pl-3 pr-2 transition-[background-color,border-color,box-shadow] duration-300"
         :class="scrolled || open
            ? 'bg-black/90 border-white/10 shadow-[0_10px_30px_-12px_rgba(0,0,0,.6)]'
            : 'bg-black/40 border-white/15'">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 pl-1 pr-3">
            <img decoding="async" src="{{ asset('images/logo-telkom-putih.png') }}" alt="Telkom University" width="131" height="160" class="h-7 sm:h-10 w-auto">
            <span class="h-5 sm:h-7 w-px bg-white/25" aria-hidden="true"></span>
            <img decoding="async" src="{{ asset('images/logo-aptrg-tulisan.png') }}" alt="APTRG" width="532" height="120" class="h-6 sm:h-9 w-auto">
        </a>

        {{-- Tautan desktop --}}
        <div class="hidden lg:flex items-center gap-1">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @if ($link['active']) aria-current="page" @endif
                   class="relative rounded-full px-4 py-2 text-sm font-medium transition-colors duration-200 {{ $link['active'] ? 'bg-white text-ink shadow-sm' : 'text-white/75 hover:text-white hover:bg-white/10' }}">
                    {{ $link['name'] }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <a href="#kontak"
               class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-primary-dark">
                Hubungi Kami
            </a>

            {{-- Tombol menu (mobile/tablet) --}}
            <button type="button" @click="open = !open" :aria-expanded="open" :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    class="lg:hidden grid h-11 w-11 place-items-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 active:scale-90">
                <span class="relative block h-3.5 w-5">
                    <span class="absolute left-0 top-0 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'top-1.5 rotate-45'"></span>
                    <span class="absolute left-0 top-1.5 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'opacity-0'"></span>
                    <span class="absolute left-0 top-3 h-0.5 w-5 rounded bg-current transition-all duration-300" :class="open && 'top-1.5 -rotate-45'"></span>
                </span>
            </button>
        </div>
    </div>

    {{-- Menu layar penuh (mobile/tablet) --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="lg:hidden mx-auto mt-3 max-w-5xl max-h-[calc(100svh-6rem)] overflow-y-auto overscroll-contain rounded-3xl border border-white/10 bg-black/95 p-4">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @click="open = false"
               class="tap block rounded-2xl px-4 py-3.5 font-display text-2xl font-semibold transition-colors {{ $link['active'] ? 'bg-white text-ink' : 'text-white hover:bg-white/10' }}">
                {{ $link['name'] }}
            </a>
        @endforeach
        <a href="#kontak" @click="open = false"
           class="mt-3 flex items-center justify-center gap-2 rounded-2xl bg-primary px-4 py-3.5 font-semibold text-white">
            Hubungi Kami
        </a>
    </div>
</nav>
