@props(['title' => null, 'description' => null, 'fullpage' => false])
@php
    $isFullpage = $fullpage || request()->routeIs('home');
    $pageTitle = $title ? $title . ' | APTRG Telkom University' : 'APTRG Telkom University — Fight Together, Win Together';
    $pageDescription = Str::limit($description ?? 'Aeromodelling & Payload Telemetry Research Group (APTRG) Telkom University: riset UAV, aeromodelling, telemetri muatan, dan tim Kontes Robot Terbang Indonesia (KRTI).', 160);
@endphp

<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <script>document.documentElement.classList.remove('no-js');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#000000">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="APTRG Telkom University">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-aptrg.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('favicon-32.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap">
    {{-- Halaman tujuan dirender lebih dulu saat tautan di-hover → pindah halaman terasa instan (Chrome/Edge) --}}
    <script type="speculationrules">
    {"prerender":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":"/sitemap.xml"}}]},"eagerness":"moderate"}]}
    </script>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="{{ $isFullpage ? 'bg-canvas text-ink font-sans antialiased overflow-x-hidden' : 'min-h-screen flex flex-col bg-canvas text-ink font-sans antialiased' }}">
    <div class="scroll-progress" aria-hidden="true"></div>
    <x-layout.navbar />

    @if ($isFullpage)
        {{ $slot }}
    @else
        <main class="flex-grow pt-20">
            {{ $slot }}
        </main>
        <x-layout.footer />
    @endif

    {{-- Tombol kembali ke atas: muncul setelah scroll jauh (terutama membantu di HP) --}}
    <button type="button" x-data="{ show: false }" @scroll.window.throttle.150ms="show = window.scrollY > 900"
            x-show="show" x-cloak x-transition.opacity.duration.200ms
            @click="window.lenis ? window.lenis.scrollTo(0) : window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Kembali ke atas"
            class="fixed bottom-[max(1rem,env(safe-area-inset-bottom))] right-4 z-40 grid h-12 w-12 place-items-center rounded-full bg-primary text-white shadow-lg shadow-black/30 transition-transform active:scale-90">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5"/></svg>
    </button>

    @stack('scripts')
</body>
</html>

