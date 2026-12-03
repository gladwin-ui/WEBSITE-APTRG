@props(['glow' => 'right'])

{{-- Dekorasi latar section terang: grid halus yang memudar + cahaya merah lembut. Taruh di dalam section `relative overflow-hidden`. --}}
<div class="pointer-events-none absolute inset-x-0 top-0 h-[48rem] bg-grid-light [mask-image:radial-gradient(ellipse_at_top,black,transparent_70%)]" aria-hidden="true"></div>
<div class="pointer-events-none absolute hidden md:block -top-56 {{ $glow === 'left' ? '-left-56' : ($glow === 'center' ? 'left-1/2 -translate-x-1/2' : '-right-56') }} h-[38rem] w-[38rem] glow text-primary/10" aria-hidden="true"></div>
