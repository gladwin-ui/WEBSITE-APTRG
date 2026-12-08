import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
// HP: bilah alamat yang muncul/hilang tidak memicu hitung ulang semua ScrollTrigger (penyebab patah-patah)
ScrollTrigger.config({ ignoreMobileResize: true });

window.Alpine = Alpine;
Alpine.start();

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
// Perangkat ber-mouse & layar lebar mendapat efek penuh; HP/tablet sentuh mendapat versi ringan
const isDesktop = window.matchMedia('(min-width: 768px) and (hover: hover) and (pointer: fine)').matches;
const saveData = navigator.connection?.saveData === true || /(^|-)2g$/.test(navigator.connection?.effectiveType || '');
const esc = (t) => t.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

/* ============ SMOOTH SCROLL (Lenis) — desktop saja, tidak di halaman scene layar penuh ============ */
async function initSmoothScroll() {
    if (reduceMotion || !isDesktop || document.querySelector('.tc-scene')) return;

    const { default: Lenis } = await import('lenis');
    const lenis = new Lenis({ lerp: 0.1, anchors: { offset: -80 } });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    window.lenis = lenis;
}

/* Bungkus tiap kata dalam masker; elemen di dalam judul (mis. <span class="text-primary">) tetap utuh */
function splitWords(el) {
    el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());
    const wrap = (node) => {
        [...node.childNodes].forEach((child) => {
            if (child.nodeType === Node.ELEMENT_NODE) { wrap(child); return; }
            if (child.nodeType !== Node.TEXT_NODE) return;
            const frag = document.createDocumentFragment();
            child.textContent.split(/(\s+)/).forEach((part) => {
                if (!part) return;
                if (/^\s+$/.test(part)) { frag.append(' '); return; }
                const outer = document.createElement('span');
                outer.className = 'split-word';
                outer.setAttribute('aria-hidden', 'true');
                outer.append(Object.assign(document.createElement('span'), { textContent: part }));
                frag.append(outer);
            });
            child.replaceWith(frag);
        });
    };
    wrap(el);
    return el.querySelectorAll('.split-word > span');
}

/* ============ EFEK GERAK BERBASIS SCROLL ============ */
function initMotion() {
    if (reduceMotion) return;

    // Judul per kata: <h1 data-split> / <h2 data-split> — kata-kata naik bergantian dari balik masker saat terlihat
    document.querySelectorAll('[data-split]').forEach((el) => {
        gsap.from(splitWords(el), {
            yPercent: 110, duration: 1, ease: 'expo.out', stagger: 0.05,
            delay: Number(el.dataset.split) || 0,
            clearProps: 'transform',
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        });
    });

    // Efek "scrub" di bawah ini dihitung tiap frame scroll — hanya untuk desktop
    if (!isDesktop) return;

    // Parallax halus: <img data-parallax="8"> bergeser yPercent sepanjang section
    document.querySelectorAll('[data-parallax]').forEach((el) => {
        const amount = Number(el.dataset.parallax) || 8;
        gsap.fromTo(el, { yPercent: -amount }, {
            yPercent: amount, ease: 'none',
            scrollTrigger: { trigger: el.closest('section') || el, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // Konten hero memudar & naik saat di-scroll keluar
    document.querySelectorAll('[data-hero-fade]').forEach((el) => {
        gsap.to(el, {
            yPercent: -15, opacity: 0, ease: 'none',
            scrollTrigger: { trigger: el.closest('section'), start: 'top top', end: 'bottom top', scrub: true },
        });
    });

    // Media hero membesar pelan saat di-scroll
    document.querySelectorAll('[data-hero-zoom]').forEach((el) => {
        gsap.to(el, {
            scale: 1.08, ease: 'none',
            scrollTrigger: { trigger: el.closest('section'), start: 'top top', end: 'bottom top', scrub: true },
        });
    });
}

/* ============ REVEAL ON SCROLL (sekali saja, agar tidak berkedip saat scroll balik) ============ */
function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');
    if (reduceMotion || !('IntersectionObserver' in window)) {
        reveals.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            // Carousel geser (HP): semua kartu ikut muncul bersama, agar kartu di luar layar
            // tidak baru memudar/naik di tengah-tengah gesekan jari
            const row = e.target.closest('.snap-row');
            const group = row ? row.querySelectorAll('.reveal') : [e.target];
            group.forEach((el) => { el.classList.add('is-visible'); obs.unobserve(el); });
        });
    }, { threshold: 0, rootMargin: '0px 0px -6% 0px' });
    reveals.forEach((el) => obs.observe(el));
}

/* ============ VIDEO LATAR: <video data-src> ============
   Mode hemat data / kurangi gerakan cukup menampilkan poster. Saat tidak terlihat, video dijeda. */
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

/* ============ GAMBAR LAZY: memudar masuk setelah selesai diunduh ============ */
function initImageFade() {
    if (reduceMotion) return;
    document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
        if (img.complete) return;
        img.addEventListener('load', () => img.classList.add('img-in'), { once: true });
    });
}

/* ============ DIVISI: TIMED CARDS (layar ≥1280px) ============ */
function initTimedCards() {
    const scene = document.querySelector('.tc-scene');
    const data = window.TC_ITEMS || [];
    if (!scene || !data.length) return;
    const mq = window.matchMedia('(min-width: 1280px)');
    if (!mq.matches) {
        // Layar diperbesar ke ukuran desktop setelah dimuat → muat ulang agar scene tersusun benar
        mq.addEventListener('change', (e) => e.matches && window.location.reload(), { once: true });
        return;
    }

    const $ = (s) => scene.querySelector(s);
    const set = gsap.set;
    const ease = 'power3.inOut';
    const cardWidth = 200, cardHeight = 300, gap = 40;
    const n = data.length;

    $('#demo').innerHTML =
        data.map((i, k) => `<div class="card" id="card${k}" data-index="${k}" style="background-image:url('${encodeURI(i.image)}')"></div>`).join('') +
        data.map((i, k) => `<div class="card-content" id="card-content-${k}"><div class="content-start"></div><div class="content-place">${esc(i.place)}</div><div class="content-title-1">${esc(i.title)}</div><div class="content-title-2">${esc(i.title2)}</div></div>`).join('');

    const card = (i) => `#card${i}`;
    const content = (i) => `#card-content-${i}`;
    const leftArrow = $('.arrow-left');
    const rightArrow = $('.arrow-right');

    let order = [...Array(n).keys()];
    let activeIdx = 0;
    let detailsEven = true;
    let pending = 0;          // langkah tersisa dari satu klik (klik kartu jauh = beberapa langkah)
    let offsetTop = 0, offsetLeft = 0;

    const panels = () => (detailsEven ? ['#details-even', '#details-odd'] : ['#details-odd', '#details-even']);
    const queueX = (pos) => offsetLeft + pos * (cardWidth + gap);

    function measure() {
        const { innerHeight: h, innerWidth: w } = window;
        offsetTop = h - 430;
        // Antrean kartu rata kanan dengan margin 60px
        offsetLeft = w - 60 - ((n - 1) * (cardWidth + gap) - gap);
        scene.style.setProperty('--tc-w', `${Math.max(320, offsetLeft - 90)}px`);
    }

    function fillDetails(di) {
        const [a] = panels();
        $(`${a} .place-box .text`).textContent = data[di].place;
        $(`${a} .title-1`).textContent = data[di].title;
        $(`${a} .title-2`).textContent = data[di].title2;
        $(`${a} .desc`).textContent = data[di].description;
        $(`${a} .discover`).onclick = () => { window.location.href = data[di].href; };
    }

    function updateControls() {
        gsap.to($('.tc-bar > span'), { scaleX: (activeIdx + 1) / n, duration: 0.8, ease: 'power3.out' });
        leftArrow.disabled = activeIdx === 0;
        rightArrow.disabled = activeIdx === n - 1;
    }

    function hideInactive(dI) {
        set(dI, { opacity: 0, zIndex: 12 });
        set([`${dI} .text`, `${dI} .title-1`, `${dI} .title-2`], { y: 100 });
        set(`${dI} .desc`, { y: 50 });
        set(`${dI} .cta`, { y: 60 });
    }

    // Susun semua kartu sesuai urutan saat ini tanpa animasi (awal & saat ukuran jendela berubah)
    function layout() {
        measure();
        const [active, ...rest] = order;
        set(card(active), { x: 0, y: 0, width: window.innerWidth, height: window.innerHeight, borderRadius: 0, zIndex: 20, scale: 1 });
        set(content(active), { x: 0, y: offsetTop + cardHeight - 10, opacity: 0 });
        rest.forEach((i, pos) => {
            set(card(i), { x: queueX(pos), y: offsetTop, width: cardWidth, height: cardHeight, borderRadius: 10, zIndex: 30, scale: 1 });
            set(content(i), { x: queueX(pos), y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40 });
        });
        set('#pagination', { top: offsetTop + 330, left: offsetLeft });
    }

    function revealActive(dA) {
        set(dA, { zIndex: 22 });
        gsap.to(dA, { opacity: 1, delay: 0.4, ease });
        gsap.to(`${dA} .text`, { y: 0, delay: 0.1, duration: 0.7, ease });
        gsap.to([`${dA} .title-1`, `${dA} .title-2`], { y: 0, delay: 0.15, duration: 0.7, ease });
        gsap.to(`${dA} .desc`, { y: 0, delay: 0.3, duration: 0.4, ease });
        gsap.to(`${dA} .cta`, { y: 0, delay: 0.35, duration: 0.4, ease });
    }

    function init() {
        const [dA, dI] = panels();
        layout();
        set('#pagination', { y: 200, opacity: 0, zIndex: 60 });
        set(dA, { opacity: 0, zIndex: 22, x: -200 });
        hideInactive(dI);
        // Kartu antrean masuk dari kanan
        order.slice(1).forEach((i, pos) => {
            set([card(i), content(i)], { x: queueX(pos) + 400 });
        });
        fillDetails(order[0]);
        updateControls();

        const d = 0.6;
        gsap.to($('.cover'), { x: window.innerWidth + 400, delay: 0.3, duration: 1.1, ease: 'expo.inOut' });
        order.slice(1).forEach((i, pos) => {
            gsap.to([card(i), content(i)], { x: queueX(pos), ease, delay: d });
        });
        gsap.to('#pagination', { y: 0, opacity: 1, ease, delay: d });
        gsap.to(dA, { opacity: 1, x: 0, ease, delay: d });
    }

    function step(forward) {
        if (forward) order.push(order.shift());
        else order.unshift(order.pop());
        detailsEven = !detailsEven;
        const [dA, dI] = panels();
        fillDetails(order[0]);
        revealActive(dA);
        set(dI, { zIndex: 12 });

        const [active, ...rest] = order;
        // Maju: kartu lama keluar ke ujung antrean. Mundur: kartu lama kembali ke depan antrean.
        const prev = forward ? rest[rest.length - 1] : rest[0];

        set(card(prev), { zIndex: forward ? 10 : 30 });
        set(card(active), { zIndex: 20 });
        if (forward) gsap.to(card(prev), { scale: 1.5, ease });
        gsap.to(content(active), { y: offsetTop + cardHeight - 10, opacity: 0, duration: 0.3, ease });

        gsap.to(card(active), {
            x: 0, y: 0, width: window.innerWidth, height: window.innerHeight, borderRadius: 0, ease,
            onComplete: () => {
                if (forward) {
                    const x = queueX(rest.length - 1);
                    set(card(prev), { x, y: offsetTop, width: cardWidth, height: cardHeight, zIndex: 30, borderRadius: 10, scale: 1 });
                    set(content(prev), { x, y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40 });
                }
                hideInactive(dI);
                pending -= 1;
                if (pending > 0) step(forward);
                else if (needsLayout) { needsLayout = false; layout(); }
            },
        });

        rest.forEach((i, pos) => {
            if (forward && i === prev) return;
            const x = queueX(pos);
            const delay = forward ? 0.1 * (pos + 1) : 0;
            set(card(i), { zIndex: 30 });
            gsap.to(card(i), { x, y: offsetTop, width: cardWidth, height: cardHeight, borderRadius: 10, ease, delay });
            gsap.to(content(i), { x, y: offsetTop + cardHeight - 100, opacity: 1, zIndex: 40, ease, delay });
        });
    }

    function go(target) {
        if (pending > 0 || target === activeIdx || target < 0 || target >= n) return;
        const forward = target > activeIdx;
        pending = Math.abs(target - activeIdx);
        activeIdx = target;
        updateControls();
        step(forward);
    }

    $('#demo').addEventListener('click', (e) => {
        const el = e.target.closest('.card');
        if (!el) return;
        const idx = +el.dataset.index;
        if (idx === activeIdx) window.location.href = data[idx].href;
        else go(idx);
    });
    rightArrow.addEventListener('click', () => go(activeIdx + 1));
    leftArrow.addEventListener('click', () => go(activeIdx - 1));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') go(activeIdx + 1);
        else if (e.key === 'ArrowLeft') go(activeIdx - 1);
    });

    // Ukuran jendela berubah: susun ulang (ditunda bila animasi sedang berjalan)
    let needsLayout = false, resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (!mq.matches) return;
            if (pending > 0) needsLayout = true;
            else layout();
        }, 150);
    });

    // Preload gambar lalu init
    Promise.all(data.map((d) => new Promise((res) => { const im = new Image(); im.onload = im.onerror = res; im.src = d.image; }))).then(init);
}

document.addEventListener('DOMContentLoaded', () => {
    initImageFade();
    initBackgroundVideos();
    initSmoothScroll();
    initScrollReveal();
    initMotion();
    initTimedCards();
});
