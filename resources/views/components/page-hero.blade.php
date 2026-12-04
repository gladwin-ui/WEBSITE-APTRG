@props(['title', 'subtitle' => null, 'image' => 'images/foto-bersama.jpg'])

{{-- Hero gelap untuk halaman dalam; -mt-20 agar berada di belakang navbar transparan --}}
<section class="relative -mt-20 pt-20 overflow-hidden bg-black text-white">
    <img decoding="async" src="{{ asset($image) }}" alt="" aria-hidden="true"
         data-hero-zoom class="absolute inset-0 h-full w-full object-cover opacity-40">
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black"></div>
    <div class="absolute -bottom-36 -right-36 h-96 w-96 glow text-primary/40"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
        <h1 data-split="0.1" class="text-4xl sm:text-5xl lg:text-7xl font-bold leading-[1.02]">{{ $title }}</h1>
        <div class="reveal reveal-up d-2 h-1.5 w-24 bg-primary my-6"></div>
        @if ($subtitle)
            <p class="reveal reveal-up d-2 max-w-2xl text-base sm:text-lg text-white/80 leading-relaxed">{{ $subtitle }}</p>
        @endif

        @if (! $slot->isEmpty())
            <div class="reveal reveal-up d-3 mt-10">{{ $slot }}</div>
        @endif
    </div>
</section>
