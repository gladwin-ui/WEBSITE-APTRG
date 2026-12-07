import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
// HP: bilah alamat yang muncul/hilang tidak memicu hitung ulang semua ScrollTrigger (penyebab patah-patah)
ScrollTrigger.config({ ignoreMobileResize: true });

// Menonaktifkan GSAP lag smoothing untuk mencegah efek fast-forward/catch-up saat tab kembali aktif
gsap.ticker.lagSmoothing(0);

window.Alpine = Alpine;

Alpine.start();

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
// Perangkat ber-mouse & layar lebar mendapat efek penuh; HP/tablet sentuh mendapat versi ringan
const isDesktop = window.matchMedia('(min-width: 768px) and (hover: hover) and (pointer: fine)').matches;
const saveData = navigator.connection?.saveData === true || /(^|-)2g$/.test(navigator.connection?.effectiveType || '');
const esc = (t) => t.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

/* ============ SMOOTH SCROLL (Lenis) — tidak dipakai di halaman scene GSAP fullscreen ============ */
/* Di HP scroll bawaan sudah halus & lebih hemat baterai, jadi Lenis hanya diunduh untuk desktop */
async function initSmoothScroll() {
    if (reduceMotion || !isDesktop || document.querySelector('.tc-scene')) return;

    const { default: Lenis } = await import('lenis');
    const lenis = new Lenis({ lerp: 0.09, wheelMultiplier: 0.95, anchors: { offset: -80 } });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    window.lenis = lenis;
}

/* ============ EFEK GERAK BERBASIS SCROLL ============ */
function initMotion() {
    if (reduceMotion) return;

    // Judul per kata: <h1 data-split> — kata-kata naik bergantian saat terlihat
    document.querySelectorAll('[data-split]').forEach((el) => {
        const words = el.textContent.trim().split(/\s+/);
        el.setAttribute('aria-label', el.textContent.trim());
        el.innerHTML = words.map((w) => `<span class="split-word" aria-hidden="true"><span>${esc(w)}</span></span>`).join(' ');
        gsap.from(el.querySelectorAll('.split-word > span'), {
            yPercent: 110, rotate: 4, duration: 1.1, ease: 'expo.out', stagger: 0.06,
            delay: Number(el.dataset.split) || 0,
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        });
    });

    // Efek "scrub" di bawah ini menghitung ulang tiap frame scroll — hanya untuk desktop
    if (!isDesktop) return;

    // Highlight kata mengikuti scroll: <p data-highlight> — kata redup menjadi terang
    document.querySelectorAll('[data-highlight]').forEach((el) => {
        const words = el.textContent.trim().split(/\s+/);
        el.innerHTML = words.map((w) => `<span class="hl-word">${esc(w)}</span>`).join(' ');
        gsap.fromTo(el.querySelectorAll('.hl-word'), { opacity: 0.18 }, {
            opacity: 1, stagger: 0.05, ease: 'none',
            scrollTrigger: { trigger: el, start: 'top 80%', end: 'bottom 45%', scrub: 0.6 },
        });
    });

    // Parallax: <img data-parallax="15"> bergeser yPercent sepanjang section
    document.querySelectorAll('[data-parallax]').forEach((el) => {
        const amount = Number(el.dataset.parallax) || 12;
        gsap.fromTo(el, { yPercent: -amount }, {
            yPercent: amount, ease: 'none',
            scrollTrigger: { trigger: el.closest('section') || el, start: 'top bottom', end: 'bottom top', scrub: 0.6 },
        });
    });

    // Konten hero memudar & naik saat di-scroll keluar
    document.querySelectorAll('[data-hero-fade]').forEach((el) => {
        gsap.to(el, {
            yPercent: -25, opacity: 0, ease: 'none',
            scrollTrigger: { trigger: el.closest('section'), start: 'top top', end: 'bottom top', scrub: 0.6 },
        });
    });

    // Media hero membesar pelan saat di-scroll
    document.querySelectorAll('[data-hero-zoom]').forEach((el) => {
        gsap.to(el, {
            scale: 1.15, ease: 'none',
            scrollTrigger: { trigger: el.closest('section'), start: 'top top', end: 'bottom top', scrub: 0.6 },
        });
    });

    // Teks berjalan horizontal mengikuti scroll: <div data-scroll-x="-20">
    document.querySelectorAll('[data-scroll-x]').forEach((el) => {
        gsap.fromTo(el, { xPercent: 0 }, {
            xPercent: Number(el.dataset.scrollX) || -20, ease: 'none',
            scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: 0.6 },
        });
    });
}

function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');

    // --- Reveal on scroll (sekali saja, agar tidak berkedip saat scroll balik) ---
    if (reduceMotion) {
        reveals.forEach((el) => el.classList.add('is-visible'));
    } else {
        const revObs = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    revObs.unobserve(e.target);
                }
            });
        }, {
            // Mulai sedikit sebelum elemen benar-benar masuk layar, agar tidak "meletup" di tepi bawah
            threshold: 0,
            rootMargin: '0px 0px -8% 0px'
        });
        reveals.forEach((el) => revObs.observe(el));
    }

    // --- Warna latar per section (hanya di beranda) ---
    const root = document.getElementById('home-root');
    if (root) {
        const sections = root.querySelectorAll('[data-bg]');
        const bgObs = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    root.style.backgroundColor = e.target.dataset.bg;
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '-10% 0px -10% 0px'
        });
        sections.forEach((s) => bgObs.observe(s));
    }
}

/* ============ VIDEO LATAR: <video data-src> ============
   Video diputar di desktop dan HP; hanya mode hemat data / kurangi gerakan yang cukup menampilkan poster.
   Saat tidak terlihat, video dijeda agar tidak membebani CPU/GPU. */
function initBackgroundVideos() {
    const videos = document.querySelectorAll('video[data-src]');
    if (!videos.length || saveData || reduceMotion) return;
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            const v = e.target;
            if (!e.isIntersecting) { v.pause(); return; }
            if (!v.src) v.src = v.dataset.src;
            v.play().catch(() => {});
        });
    });
    videos.forEach((v) => obs.observe(v));
}

/* ============ INTERAKSI KURSOR (desktop) ============
   - Kartu .lift: sorotan cahaya mengikuti kursor (CSS memakai --mx/--my)
   - [data-magnetic]: tombol sedikit "tertarik" ke kursor lalu memantul kembali */
function initPointerFx() {
    if (reduceMotion || !isDesktop) return;

    document.addEventListener('pointermove', (e) => {
        const card = e.target.closest?.('.lift');
        if (!card) return;
        const r = card.getBoundingClientRect();
        card.style.setProperty('--mx', `${e.clientX - r.left}px`);
        card.style.setProperty('--my', `${e.clientY - r.top}px`);
    }, { passive: true });

    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        const strength = Number(el.dataset.magnetic) || 0.3;
        // Transisi CSS pada transform akan "melawan" GSAP; saat kursor masuk, sisakan transisi warna saja
        // (tidak di awal, agar animasi .reveal elemen ini tetap berjalan)
        el.addEventListener('pointerenter', () => {
            el.style.transitionProperty = 'color, background-color, border-color, box-shadow, gap, opacity';
        }, { once: true });
        const xTo = gsap.quickTo(el, 'x', { duration: 0.6, ease: 'power3.out' });
        const yTo = gsap.quickTo(el, 'y', { duration: 0.6, ease: 'power3.out' });
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            xTo((e.clientX - (r.left + r.width / 2)) * strength);
            yTo((e.clientY - (r.top + r.height / 2)) * strength);
        });
        el.addEventListener('pointerleave', () => {
            gsap.to(el, { x: 0, y: 0, duration: 0.9, ease: 'elastic.out(1, 0.35)', overwrite: true });
        });
    });
}

/* ============ GAMBAR LAZY: memudar masuk setelah selesai diunduh (bukan muncul tiba-tiba) ============ */
function initImageFade() {
    if (reduceMotion) return;
    document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
        if (img.complete) return;
        img.addEventListener('load', () => img.classList.add('img-in'), { once: true });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initImageFade();
    initPointerFx();
    initBackgroundVideos();
    initSmoothScroll();
    initScrollReveal();
    initMotion();
});

/* ============ COUNT-UP: angka naik saat terlihat, <span data-count="11">11</span> ============ */
function initCountUp() {
    const els = document.querySelectorAll('[data-count]');
    if (!els.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const obs = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            obs.unobserve(e.target);
            const target = Number(e.target.dataset.count) || 0;
            const counter = { v: 0 };
            gsap.to(counter, {
                v: target,
                duration: 1.6,
                ease: 'power2.out',
                onUpdate: () => { e.target.textContent = Math.round(counter.v); },
            });
        });
    }, { threshold: 0.4 });

    // Teks awal tetap angka final (untuk no-JS); setel ke 0 sebelum dianimasikan
    els.forEach((el) => { el.textContent = '0'; obs.observe(el); });
}

document.addEventListener('DOMContentLoaded', initCountUp);

/* ============ TIMED CARDS (GSAP, klik-saja) — dipakai halaman Divisi ============ */
function initTimedCards() {
    const scene = document.querySelector('.tc-scene');
    if (!scene) return;                                            // hanya di halaman ber-.tc-scene
    if (!window.matchMedia('(min-width: 768px)').matches) return;  // desktop saja
    const data = window.TC_ITEMS || window.TEAMS || [];
    if (!data.length) return;

    const _ = (id) => document.getElementById(id);
    const set = gsap.set;
    const range = (n) => Array(n).fill(0).map((_, j) => j);

    _('demo').innerHTML =
        data.map((i, index) => `<div class="card" id="card${index}" data-index="${index}" style="background-image:url(${i.image})"></div>`).join('') +
        data.map((i, index) => `<div class="card-content" id="card-content-${index}"><div class="content-start"></div><div class="content-place">${i.place}</div><div class="content-title-1">${i.title}</div><div class="content-title-2">${i.title2}</div></div>`).join('');
    const slideNumbersEl = _('slide-numbers');
    if (slideNumbersEl) {
        slideNumbersEl.innerHTML =
            data.map((_, index) => `<div class="item" id="slide-item-${index}">${index + 1}</div>`).join('');
    }

    const getCard = (i) => `#card${i}`, getCardContent = (i) => `#card-content-${i}`, getSliderItem = (i) => `#slide-item-${i}`;
    let order = range(data.length);
    let activeIdx = 0;
    let detailsEven = true, offsetTop = 200, offsetLeft = 700, clicks = 0;
    const cardWidth = 200, cardHeight = 300, gap = 40, numberSize = 50, ease = 'power3.inOut';

    function fillDetails(di) {
        const a = detailsEven ? '#details-even' : '#details-odd';
        document.querySelector(`${a} .place-box .text`).textContent = data[di].place;
        document.querySelector(`${a} .title-1`).textContent = data[di].title;
        document.querySelector(`${a} .title-2`).textContent = data[di].title2;
        document.querySelector(`${a} .desc`).textContent = data[di].description;
        document.querySelector(`${a} .discover`).onclick = () => { window.location.href = data[di].href; };
    }

    function updateProgress() {
        const bar = document.querySelector('.tc-bar > span');
        if (bar) gsap.to(bar, { scaleX: (activeIdx + 1) / data.length, duration: 0.8, ease: 'power3.out' });
    }

    function updateArrows() {
        updateProgress();
        const leftArrow = document.querySelector('.arrow-left');
        const rightArrow = document.querySelector('.arrow-right');
        if (leftArrow) {
            if (activeIdx === 0) {
                leftArrow.classList.add('opacity-30', 'pointer-events-none');
            } else {
                leftArrow.classList.remove('opacity-30', 'pointer-events-none');
            }
        }
        if (rightArrow) {
            if (activeIdx === data.length - 1) {
                rightArrow.classList.add('opacity-30', 'pointer-events-none');
            } else {
                rightArrow.classList.remove('opacity-30', 'pointer-events-none');
            }
        }
    }

    function init() {
        const [active, ...rest] = order;
        const dA = detailsEven ? '#details-even' : '#details-odd';
        const dI = detailsEven ? '#details-odd' : '#details-even';
        const { innerHeight: height, innerWidth: width } = window;
        offsetTop = height - 430; offsetLeft = width - 830;

        set('#pagination', { top: offsetTop + 330, left: offsetLeft, y: 200, opacity: 0, zIndex: 60 });
        set(getCard(active), { x: 0, y: 0, width, height });
        set(getCardContent(active), { x: 0, y: 0, opacity: 0 });
        set(dA, { opacity: 0, zIndex: 22, x: -200 });
        set(dI, { opacity: 0, zIndex: 12 });
        ['.text', '.title-1', '.title-2'].forEach((s) => set(`${dI} ${s}`, { y: 100 }));
        set(`${dI} .desc`, { y: 50 }); set(`${dI} .cta`, { y: 60 });
        set('.progress-sub-foreground', { width: 500 * (1 / order.length) * (active + 1) });

        rest.forEach((i, index) => {
            set(getCard(i), { x: offsetLeft + 400 + index * (cardWidth + gap), y: offsetTop, width: cardWidth, height: cardHeight, zIndex: 30, borderRadius: 10 });
            set(getCardContent(i), { x: offsetLeft + 400 + index * (cardWidth + gap), zIndex: 40, y: offsetTop + cardHeight - 100 });
            set(getSliderItem(i), { x: (index + 1) * numberSize });
        });

        fillDetails(active);
        updateArrows();
        const d = 0.6;
        gsap.to('.cover', { x: width + 400, delay: 0.3, duration: 1.1, ease: 'expo.inOut' });
        rest.forEach((i, index) => {
            gsap.to(getCard(i), { x: offsetLeft + index * (cardWidth + gap), zIndex: 30, ease, delay: d });
            gsap.to(getCardContent(i), { x: offsetLeft + index * (cardWidth + gap), zIndex: 40, ease, delay: d });
        });
        gsap.to('#pagination', { y: 0, opacity: 1, ease, delay: d });
        gsap.to(dA, { opacity: 1, x: 0, ease, delay: d });
    }

    function step() {
        order.push(order.shift());
        detailsEven = !detailsEven;
        const dA = detailsEven ? '#details-even' : '#details-odd';
        const dI = detailsEven ? '#details-odd' : '#details-even';
        fillDetails(order[0]);
        updateArrows();

        set(dA, { zIndex: 22 });
        gsap.to(dA, { opacity: 1, delay: 0.4, ease });
        gsap.to(`${dA} .text`, { y: 0, delay: 0.1, duration: 0.7, ease });
        gsap.to(`${dA} .title-1`, { y: 0, delay: 0.15, duration: 0.7, ease });
        gsap.to(`${dA} .title-2`, { y: 0, delay: 0.15, duration: 0.7, ease });
        gsap.to(`${dA} .desc`, { y: 0, delay: 0.3, duration: 0.4, ease });
        gsap.to(`${dA} .cta`, { y: 0, delay: 0.35, duration: 0.4, ease });
        set(dI, { zIndex: 12 });

        const [active, ...rest] = order;
        const prv = rest[rest.length - 1];
        set(getCard(prv), { zIndex: 10 });
        set(getCard(active), { zIndex: 20 });
        gsap.to(getCard(prv), { scale: 1.5, ease });
        gsap.to(getCardContent(active), { y: offsetTop + cardHeight - 10, opacity: 0, duration: 0.3, ease });
        gsap.to(getSliderItem(active), { x: 0, ease });
        gsap.to(getSliderItem(prv), { x: -numberSize, ease });
        gsap.to('.progress-sub-foreground', { width: 500 * (1 / order.length) * (active + 1), ease });

        gsap.to(getCard(active), {
            x: 0, y: 0, ease, width: window.innerWidth, height: window.innerHeight, borderRadius: 0,
            onComplete: () => {
                const xNew = offsetLeft + (rest.length - 1) * (cardWidth + gap);
                set(getCard(prv), { x: xNew, y: offsetTop, width: cardWidth, height: cardHeight, zIndex: 30, borderRadius: 10, scale: 1 });
                set(getCardContent(prv), { x: xNew, y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40 });
                set(getSliderItem(prv), { x: rest.length * numberSize });
                set(dI, { opacity: 0 });
                ['.text', '.title-1', '.title-2'].forEach((s) => set(`${dI} ${s}`, { y: 100 }));
                set(`${dI} .desc`, { y: 50 }); set(`${dI} .cta`, { y: 60 });
                clicks -= 1;
                if (clicks > 0) step();
            },
        });

        rest.forEach((i, index) => {
            if (i !== prv) {
                const xNew = offsetLeft + index * (cardWidth + gap);
                set(getCard(i), { zIndex: 30 });
                gsap.to(getCard(i), { x: xNew, y: offsetTop, width: cardWidth, height: cardHeight, ease, delay: 0.1 * (index + 1) });
                gsap.to(getCardContent(i), { x: xNew, y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40, ease, delay: 0.1 * (index + 1) });
                gsap.to(getSliderItem(i), { x: (index + 1) * numberSize, ease });
            }
        });
    }

    function stepBackward() {
        order.unshift(order.pop());
        detailsEven = !detailsEven;
        const dA = detailsEven ? '#details-even' : '#details-odd';
        const dI = detailsEven ? '#details-odd' : '#details-even';
        fillDetails(order[0]);
        updateArrows();

        set(dA, { zIndex: 22 });
        gsap.to(dA, { opacity: 1, delay: 0.4, ease });
        gsap.to(`${dA} .text`, { y: 0, delay: 0.1, duration: 0.7, ease });
        gsap.to(`${dA} .title-1`, { y: 0, delay: 0.15, duration: 0.7, ease });
        gsap.to(`${dA} .title-2`, { y: 0, delay: 0.15, duration: 0.7, ease });
        gsap.to(`${dA} .desc`, { y: 0, delay: 0.3, duration: 0.4, ease });
        gsap.to(`${dA} .cta`, { y: 0, delay: 0.35, duration: 0.4, ease });
        set(dI, { zIndex: 12 });

        const [active, ...rest] = order;
        const prv = rest[0];
        set(getCard(prv), { zIndex: 20 });
        set(getCard(active), { zIndex: 10 });
        gsap.to(getCardContent(active), { y: offsetTop + cardHeight - 10, opacity: 0, duration: 0.3, ease });
        gsap.to(getSliderItem(active), { x: 0, ease });

        gsap.to(getCard(active), {
            x: 0, y: 0, ease, width: window.innerWidth, height: window.innerHeight, borderRadius: 0, zIndex: 20,
            onComplete: () => {
                set(dI, { opacity: 0 });
                ['.text', '.title-1', '.title-2'].forEach((s) => set(`${dI} ${s}`, { y: 100 }));
                set(`${dI} .desc`, { y: 50 }); set(`${dI} .cta`, { y: 60 });
                clicks -= 1;
                if (clicks > 0) stepBackward();
            },
        });

        gsap.to(getCard(prv), {
            x: offsetLeft, y: offsetTop, width: cardWidth, height: cardHeight, zIndex: 30, borderRadius: 10, ease
        });
        gsap.to(getCardContent(prv), {
            x: offsetLeft, y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40, ease
        });
        gsap.to(getSliderItem(prv), { x: numberSize, ease });
        gsap.to('.progress-sub-foreground', { width: 500 * (1 / order.length) * (active + 1), ease });

        rest.forEach((i, index) => {
            if (i !== prv) {
                const xNew = offsetLeft + index * (cardWidth + gap);
                set(getCard(i), { zIndex: 30 });
                gsap.to(getCard(i), { x: xNew, y: offsetTop, width: cardWidth, height: cardHeight, ease, delay: 0.1 * (index + 1) });
                gsap.to(getCardContent(i), { x: xNew, y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40, ease, delay: 0.1 * (index + 1) });
                gsap.to(getSliderItem(i), { x: (index + 1) * numberSize, ease });
            }
        });
    }

    function advanceForward(steps) {
        if (clicks > 0) return;
        if (steps <= 0) return;
        if (activeIdx + steps >= data.length) return;
        clicks = steps;
        activeIdx += steps;
        step();
    }

    function advanceBackward(steps) {
        if (clicks > 0) return;
        if (steps <= 0) return;
        if (activeIdx - steps < 0) return;
        clicks = steps;
        activeIdx -= steps;
        stepBackward();
    }

    // Klik kartu antrian atau aktif
    _('demo').addEventListener('click', (e) => {
        const card = e.target.closest('.card');
        if (!card) return;
        const idx = +card.dataset.index;
        if (idx === activeIdx) {
            window.location.href = data[idx].href;
        } else {
            if (idx > activeIdx) {
                advanceForward(idx - activeIdx);
            } else {
                advanceBackward(activeIdx - idx);
            }
        }
    });

    // Panah manual
    document.querySelector('.arrow-right')?.addEventListener('click', () => {
        if (activeIdx < data.length - 1) {
            advanceForward(1);
        }
    });
    document.querySelector('.arrow-left')?.addEventListener('click', () => {
        if (activeIdx > 0) {
            advanceBackward(1);
        }
    });

    // Keyboard: panah kiri/kanan
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') advanceForward(1);
        else if (e.key === 'ArrowLeft') advanceBackward(1);
        else if (e.key === 'Enter' && document.activeElement === document.body) window.location.href = data[activeIdx].href;
    });

    // Preload gambar lalu init
    Promise.all(data.map((d) => new Promise((res) => { const im = new Image(); im.onload = im.onerror = res; im.src = d.image; }))).then(init);
}

document.addEventListener('DOMContentLoaded', initTimedCards);
