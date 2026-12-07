import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const EASE = 'power3.out';
const CLIP_HIDDEN = 'inset(100% 0% 0% 0%)';
const CLIP_SHOWN = 'inset(0% 0% 0% 0%)';

/* =====================================================
   NAVBAR dan MENU MOBILE
   ===================================================== */
const navbar = document.querySelector('[data-navbar]');
if (navbar) {
    const onScroll = () => navbar.classList.toggle('is-scrolled', window.scrollY > 80);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

const toggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');
if (toggle && menu) {
    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('overflow-hidden', open);
    };
    toggle.addEventListener('click', () => setOpen(menu.classList.contains('hidden')));
    menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
}

/* =====================================================
   PEMBANTU: pecah teks menjadi kata (untuk text reveal)
   Tetap aman untuk teks yang berisi <em>
   ===================================================== */
function splitWords(el) {
    if (el.dataset.split === 'done') {
        return el.querySelectorAll('[data-split-word]');
    }

    const walk = (node) => {
        [...node.childNodes].forEach((child) => {
            if (child.nodeType === Node.TEXT_NODE) {
                const fragment = document.createDocumentFragment();
                child.textContent.split(/(\s+)/).forEach((part) => {
                    if (!part) return;
                    if (/^\s+$/.test(part)) {
                        fragment.appendChild(document.createTextNode(part));
                        return;
                    }
                    const mask = document.createElement('span');
                    mask.className = 'inline-block overflow-hidden align-bottom pb-[0.12em] -mb-[0.12em]';
                    const word = document.createElement('span');
                    word.className = 'inline-block';
                    word.setAttribute('data-split-word', '');
                    word.textContent = part;
                    mask.appendChild(word);
                    fragment.appendChild(mask);
                });
                child.replaceWith(fragment);
            } else if (child.nodeType === Node.ELEMENT_NODE) {
                walk(child);
            }
        });
    };

    walk(el);
    el.dataset.split = 'done';
    return el.querySelectorAll('[data-split-word]');
}

/* =====================================================
   HERO: timeline saat halaman dimuat + parallax
   ===================================================== */
function initHero(tablet) {
    const title = document.querySelector('[data-hero-title]');
    const items = gsap.utils.toArray('[data-hero-item]');
    const image = document.querySelector('[data-hero-image]');
    if (!title || !image) return;

    const words = splitWords(title);
    const picture = image.firstElementChild;

    const tl = gsap.timeline({ defaults: { ease: EASE } });
    tl.fromTo(image, { clipPath: CLIP_HIDDEN }, { clipPath: CLIP_SHOWN, duration: 1.4 }, 0)
        .fromTo(picture, { scale: 1.2 }, { scale: 1.1, duration: 1.6 }, 0)
        .from(words, { yPercent: 110, duration: 1.1, stagger: 0.08 }, 0.25)
        .from(items, { y: 24, autoAlpha: 0, duration: 0.9, stagger: 0.12 }, 0.6);

    // Di ponsel dipercepat agar tidak terasa lambat
    if (!tablet) tl.timeScale(1.4);

    // Parallax halus (tablet ke atas). Foto sudah diperbesar 1.1 sehingga tepinya tidak terbuka.
    if (tablet) {
        gsap.to(picture, {
            yPercent: -4,
            ease: 'none',
            scrollTrigger: {
                trigger: '[data-hero]',
                start: 'top top',
                end: 'bottom top',
                scrub: true,
            },
        });
    }
}

/* =====================================================
   BRAND INTRO: kata menyala mengikuti scroll (scrub)
   ===================================================== */
function initIntro() {
    const text = document.querySelector('[data-intro-text]');
    if (!text) return;

    gsap.fromTo(
        '[data-word]',
        { opacity: 0.2 },
        {
            opacity: 1,
            ease: 'none',
            stagger: 0.1,
            scrollTrigger: {
                trigger: text,
                start: 'top 80%',
                end: 'bottom 50%',
                scrub: 0.5,
            },
        },
    );
}

/* =====================================================
   DIVISI: image reveal (clip-path) + teks naik
   ===================================================== */
function initDivisions() {
    gsap.utils.toArray('[data-division]').forEach((card, index) => {
        const picture = card.firstElementChild;
        const rest = [...card.children].slice(1);

        gsap.timeline({
            delay: index * 0.15,
            defaults: { ease: EASE },
            scrollTrigger: { trigger: card, start: 'top 75%', once: true },
        })
            .fromTo(picture, { clipPath: CLIP_HIDDEN }, { clipPath: CLIP_SHOWN, duration: 1 })
            .from(rest, { y: 24, autoAlpha: 0, duration: 0.8, stagger: 0.1 }, 0.3);
    });
}

/* =====================================================
   ABOUT: foto terbuka + paragraf fade-up
   ===================================================== */
function initAbout() {
    const image = document.querySelector('[data-about-image]');
    if (image) {
        gsap.fromTo(
            image,
            { clipPath: CLIP_HIDDEN },
            {
                clipPath: CLIP_SHOWN,
                duration: 1.2,
                ease: EASE,
                scrollTrigger: { trigger: image, start: 'top 80%', once: true },
            },
        );
    }

    gsap.from('[data-about-item]', {
        y: 24,
        autoAlpha: 0,
        duration: 0.9,
        stagger: 0.12,
        ease: EASE,
        scrollTrigger: { trigger: '#tentang', start: 'top 70%', once: true },
    });
}

/* =====================================================
   FEATURES: enam sel muncul berurutan (stagger)
   ===================================================== */
function initFeatures() {
    gsap.from('[data-feature]', {
        y: 24,
        autoAlpha: 0,
        duration: 0.8,
        stagger: 0.12,
        ease: EASE,
        scrollTrigger: { trigger: '[data-features]', start: 'top 80%', once: true },
    });
}

/* =====================================================
   PRATINJAU DASHBOARD: SATU-SATUNYA PIN (layar besar)
   Tiga langkah: ringkasan, kondisi, perawatan
   ===================================================== */
function initPreview() {
    const stage = document.querySelector('[data-preview-stage]');
    const frame = document.querySelector('[data-preview-frame]');
    const callouts = gsap.utils.toArray('[data-callout]');
    if (!stage || !frame || callouts.length < 3) return;

    const DIM = 0.3;
    const steps = [['stats', 'division'], ['condition'], ['maintenance']];
    const partsFor = (i) =>
        frame.querySelectorAll(steps[i].map((name) => `[data-preview-part="${name}"]`).join(','));
    const allParts = frame.querySelectorAll('[data-preview-part]');

    gsap.set(allParts, { opacity: DIM });
    gsap.set(partsFor(0), { opacity: 1 });
    gsap.set(callouts, { opacity: DIM });
    gsap.set(callouts[0], { opacity: 1 });

    const tl = gsap.timeline({
        defaults: { duration: 0.4, ease: 'none' },
        scrollTrigger: {
            trigger: stage,
            start: 'center center',
            end: '+=150%',
            pin: true,
            scrub: 1,
        },
    });

    [1, 2].forEach((i) => {
        tl.to(callouts[i - 1], { opacity: DIM }, i)
            .to(partsFor(i - 1), { opacity: DIM }, i)
            .to(callouts[i], { opacity: 1 }, i)
            .to(partsFor(i), { opacity: 1 }, i);
    });
    tl.to({}, { duration: 0.5 }); // jeda akhir agar langkah terakhir sempat terbaca
}

/* =====================================================
   CTA: judul terbuka per kata + tombol
   ===================================================== */
function initCta() {
    const title = document.querySelector('[data-cta-title]');
    const button = document.querySelector('#mulai a');
    if (!title) return;

    const words = splitWords(title);
    const tl = gsap.timeline({
        defaults: { ease: EASE },
        scrollTrigger: { trigger: title, start: 'top 80%', once: true },
    });
    tl.from(words, { yPercent: 110, duration: 1, stagger: 0.06 });
    if (button) tl.from(button, { y: 16, autoAlpha: 0, duration: 0.8 }, '-=0.4');
}

/* =====================================================
   PONSEL: hanya fade-up singkat (0,6 detik)
   ===================================================== */
function initMobileFades() {
    const selector = [
        '[data-intro-text]',
        '[data-division]',
        '[data-about-image]',
        '[data-about-item]',
        '[data-feature]',
        '[data-callout]',
        '[data-preview-frame]',
        '[data-cta-title]',
        '#mulai a',
    ].join(',');

    gsap.utils.toArray(selector).forEach((el) => {
        gsap.from(el, {
            y: 20,
            autoAlpha: 0,
            duration: 0.6,
            ease: EASE,
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
        });
    });
}

/* =====================================================
   PENGATUR: kapan animasi aktif
   - prefers-reduced-motion: semua animasi dimatikan
   - tablet (>=768px): reveal, stagger, parallax, scrub
   - desktop (>=1024px): ditambah pin pada pratinjau
   - ponsel: hanya fade-up singkat
   ===================================================== */
const mm = gsap.matchMedia();

mm.add(
    {
        motion: '(prefers-reduced-motion: no-preference)',
        tablet: '(min-width: 768px)',
        desktop: '(min-width: 1024px)',
    },
    (context) => {
        const { motion, tablet, desktop } = context.conditions;
        if (!motion) return;

        initHero(tablet);

        if (tablet) {
            initIntro();
            initDivisions();
            initAbout();
            initFeatures();
            initCta();
        } else {
            initMobileFades();
        }

        if (desktop) initPreview();
    },
);

// Hitung ulang posisi setelah gambar dan font selesai dimuat
window.addEventListener('load', () => ScrollTrigger.refresh());
document.fonts?.ready.then(() => ScrollTrigger.refresh());
