<x-layout.app title="Divisi Laboratorium" description="Divisi riset APTRG Telkom University: Mekanik, Sistem, Ground Control Station, dan Non-Technical — tempat wahana UAV dirancang, dirakit, dan diterbangkan.">

{{-- Oswald hanya dipakai scene kartu desktop; HP tidak mengunduhnya --}}
@push('head')
    <link rel="stylesheet" media="(min-width: 768px)" href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600&display=swap">
@endpush

{{-- ====== DESKTOP: TIMED CARDS (GSAP, klik-saja) ====== --}}
<div class="tc-scene">
    <div id="demo"></div>
    <div class="tc-overlay"></div>

    {{-- dua panel detail (bergantian even/odd saat transisi) --}}
    @foreach (['even', 'odd'] as $p)
    <div class="details" id="details-{{ $p }}">
        <div class="place-box"><div class="text">&mdash;</div></div>
        <div class="title-box-1"><div class="title-1">&mdash;</div></div>
        <div class="title-box-2"><div class="title-2">&mdash;</div></div>
        <div class="desc">&mdash;</div>
        <div class="cta">
            <button class="discover">Lihat Detail Divisi</button>
        </div>
    </div>
    @endforeach

    <div class="pagination" id="pagination">
        <div class="arrow arrow-left" aria-label="Sebelumnya">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        </div>
        <div class="arrow arrow-right" aria-label="Berikutnya">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </div>
    </div>

    <div class="cover"></div>
</div>

{{-- ====== MOBILE: LAYOUT SEDERHANA ====== --}}
<div class="tc-mobile -mt-20 bg-[#1a1a1a] px-6 pt-28 pb-10">
    <h1 class="mb-6 text-2xl font-bold text-white">Divisi Laboratorium</h1>
    <div class="space-y-4">
        @foreach ($divisions as $d)
            @php $item = $divisionsData[$loop->index]; @endphp
            {{-- Meniru panel detail desktop: penanda, judul dua baris, deskripsi, tombol --}}
            <a href="{{ $item['href'] }}" class="tap relative block h-80 overflow-hidden rounded-xl">
                <img src="{{ $item['image'] }}" alt="{{ $d->name }}" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/50 to-black/20"></div>
                <div class="relative flex h-full flex-col justify-end p-5 text-white">
                    <span class="h-1 w-8 rounded-full bg-white"></span>
                    <span class="mt-2 text-sm font-medium">{{ $item['place'] }}</span>
                    <span class="mt-1 text-3xl font-bold uppercase leading-none tracking-wide">{{ $item['title'] }}</span>
                    <span class="text-3xl font-bold uppercase leading-none tracking-wide">{{ $item['title2'] }}</span>
                    <span class="mt-3 text-sm text-white/85 line-clamp-2">{{ $item['description'] }}</span>
                    <span class="mt-4 inline-flex h-9 w-fit items-center rounded-full border border-white px-5 text-xs uppercase">Lihat Detail Divisi</span>
                </div>
            </a>
        @endforeach
    </div>
</div>

{{-- data untuk JS --}}
<script>window.TC_ITEMS = @json($divisionsData);</script>

</x-layout.app>
