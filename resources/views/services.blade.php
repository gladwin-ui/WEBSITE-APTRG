@php
    $wa = fn (string $text) => 'https://wa.me/'.config('aptrg.contact_whatsapp').'?text='.rawurlencode($text);

    $services = [
        ['title' => 'Gabung APTRG', 'desc' => 'Isi formulir pendaftaran anggota baru dan jadi bagian dari tim penerbangan kami.',
         'cta' => 'Isi Formulir', 'href' => config('aptrg.join_form_url'),
         'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z'],
        ['title' => 'Daftar Media Partner', 'desc' => 'Ajukan kerja sama publikasi untuk acara atau kegiatanmu. Hubungi '.config('aptrg.contact_name').' di '.config('aptrg.contact_whatsapp_display').'.',
         'cta' => 'Chat WhatsApp', 'href' => $wa('Halo kak '.config('aptrg.contact_name').', saya ingin mengajukan media partner dengan APTRG Laboratory.'),
         'icon' => 'M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46'],
        ['title' => 'Narahubung (CP)', 'desc' => 'Pertanyaan seputar APTRG, kolaborasi, atau kunjungan? Langsung hubungi '.config('aptrg.contact_name').' di '.config('aptrg.contact_whatsapp_display').'.',
         'cta' => 'Chat WhatsApp', 'href' => $wa('Halo kak '.config('aptrg.contact_name').', saya ingin bertanya tentang APTRG Laboratory.'),
         'icon' => 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z'],
        ['title' => 'Ikuti Instagram', 'desc' => 'Update terbaru, pengumuman, dan hasil lomba kami ada di Instagram @aptrg.',
         'cta' => 'Buka Instagram', 'href' => config('aptrg.instagram_url'),
         'icon' => 'M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z'],
    ];
@endphp

<x-layout.app title="Layanan" description="Layanan APTRG Telkom University: pendaftaran anggota, media partner, narahubung, dan Instagram resmi.">
    <x-page-hero title="Layanan Kami"
                 subtitle="Semua yang kamu butuhkan untuk bergabung, berkolaborasi, atau sekadar mengenal APTRG lebih dekat."
                 image="images/bg-tim-lomba.webp" />

    <section class="bg-canvas py-20 sm:py-28 text-ink">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($services as $s)
                    <a href="{{ $s['href'] }}" target="_blank" rel="noopener noreferrer"
                       class="reveal reveal-up d-{{ min($loop->iteration, 6) }} group lift flex flex-col rounded-3xl border border-line bg-surface p-7 hover:border-primary">
                        <span class="grid place-items-center w-12 h-12 rounded-2xl bg-primary-light text-primary transition-colors group-hover:bg-primary group-hover:text-white">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}" />
                            </svg>
                        </span>
                        <h2 class="mt-6 font-display text-xl font-semibold">{{ $s['title'] }}</h2>
                        <p class="mt-2 flex-grow text-sm text-body leading-relaxed">{{ $s['desc'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-primary">{{ $s['cta'] }} <span class="nudge">&rarr;</span></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layout.app>
