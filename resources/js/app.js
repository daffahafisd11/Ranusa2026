import './bootstrap';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import L from 'leaflet';
import Chart from 'chart.js/auto';
import { createIcons, icons } from 'lucide';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import Swal from 'sweetalert2';
import { initHeroGlobe } from './hero-globe';

gsap.registerPlugin(ScrollTrigger);

window.gsap = gsap;
window.L = L;
window.Chart = Chart;
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination, Autoplay };
window.Swal = Swal;

window.initRanusaIcons = () => {
    createIcons({ icons });
};

document.addEventListener('DOMContentLoaded', () => {
    window.initRanusaIcons();
    initHeroGlobe();

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReducedMotion) {
        const heroItems = document.querySelectorAll('[data-gsap="hero"]');
        if (heroItems.length > 0) {
            gsap.from(heroItems, {
                y: 22,
                opacity: 0,
                duration: 0.7,
                stagger: 0.1,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
            });
        }

        // 1. Mouse-following ambient aura on Hero section (desktop fine pointers)
        const heroSection = document.getElementById('hero-section');
        const heroAura = document.getElementById('hero-mouse-aura');
        const isFinePointer = window.matchMedia('(pointer: fine)').matches;

        if (heroSection && heroAura && isFinePointer) {
            const moveAuraX = gsap.quickTo(heroAura, 'x', { duration: 0.45, ease: 'power3.out' });
            const moveAuraY = gsap.quickTo(heroAura, 'y', { duration: 0.45, ease: 'power3.out' });

            heroSection.addEventListener('pointerenter', () => {
                heroAura.style.opacity = '1';
            });
            heroSection.addEventListener('pointerleave', () => {
                heroAura.style.opacity = '0';
            });
            heroSection.addEventListener('pointermove', (e) => {
                const rect = heroSection.getBoundingClientRect();
                moveAuraX(e.clientX - rect.left - heroAura.offsetWidth / 2 + 160);
                moveAuraY(e.clientY - rect.top - heroAura.offsetHeight / 2 + 160);
            });
        }

        // 2. Interactive subtle 3D card tilt following mouse cursor
        if (isFinePointer) {
            document.querySelectorAll('[data-tilt-card]').forEach((card) => {
                card.style.transformPerspective = '900px';
                const tiltX = gsap.quickTo(card, 'rotationX', { duration: 0.3, ease: 'power2.out' });
                const tiltY = gsap.quickTo(card, 'rotationY', { duration: 0.3, ease: 'power2.out' });

                card.addEventListener('pointermove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const px = (e.clientX - rect.left) / Math.max(1, rect.width) - 0.5;
                    const py = (e.clientY - rect.top) / Math.max(1, rect.height) - 0.5;
                    tiltX(-py * 3.5);
                    tiltY(px * 3.5);
                });

                card.addEventListener('pointerleave', () => {
                    tiltX(0);
                    tiltY(0);
                });
            });
        }

        // 3. Floating Silk Ribbon Animation (Unfurls & floats smoothly with scroll + subtle mouse sway)
        const landingRoot = document.getElementById('landing-scroll-root');
        const ribbonSvg = document.getElementById('landing-scroll-ribbon');
        const ribbonPrimary = document.getElementById('ribbon-path-primary');
        const ribbonSecondary = document.getElementById('ribbon-path-secondary');

        if (landingRoot && ribbonSvg && ribbonPrimary && ribbonSecondary) {
            [ribbonPrimary, ribbonSecondary].forEach((path, idx) => {
                const len = path.getTotalLength();
                path.style.strokeDasharray = `${len}`;
                path.style.strokeDashoffset = `${len * (idx === 0 ? 0.72 : 0.78)}`;

                gsap.to(path, {
                    strokeDashoffset: 0,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: landingRoot,
                        start: 'top top',
                        end: 'bottom bottom',
                        scrub: 0.45,
                    },
                });
            });

            gsap.to(ribbonSvg, {
                y: 90,
                ease: 'none',
                scrollTrigger: {
                    trigger: landingRoot,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.6,
                },
            });

            if (isFinePointer) {
                const swayRibbonX = gsap.quickTo(ribbonSvg, 'x', { duration: 0.7, ease: 'power2.out' });
                window.addEventListener('pointermove', (e) => {
                    const normX = (e.clientX / Math.max(1, window.innerWidth) - 0.5) * 2;
                    swayRibbonX(normX * 28);
                });
            }
        }

        // 4. Scroll-linked depth drift on Hero globe & scroll cue
        const heroGlobeScroll = document.getElementById('hero-globe-scroll');
        if (heroSection && heroGlobeScroll) {
            gsap.to(heroGlobeScroll, {
                y: 44,
                scale: 0.95,
                ease: 'none',
                scrollTrigger: {
                    trigger: heroSection,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 0.55,
                },
            });
        }

        const heroScrollCue = document.getElementById('hero-scroll-cue');
        if (heroSection && heroScrollCue) {
            gsap.to(heroScrollCue, {
                y: 16,
                opacity: 0,
                ease: 'none',
                scrollTrigger: {
                    trigger: heroSection,
                    start: 'top top',
                    end: '45% top',
                    scrub: 0.35,
                },
            });
        }

        // 4. Staggered wave entrances for landing grids
        document.querySelectorAll('[data-gsap="stagger"]').forEach((grid) => {
            const items = grid.querySelectorAll('[data-stagger-item]');
            if (items.length === 0) return;

            gsap.from(items, {
                y: 26,
                scale: 0.97,
                opacity: 0,
                duration: 0.55,
                stagger: 0.06,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: grid,
                    start: 'top 86%',
                    once: true,
                },
            });
        });

        // 5. Editorial scale-in for Hidden Gems dark showcase
        document.querySelectorAll('[data-scroll-scale]').forEach((el) => {
            gsap.from(el, {
                scale: 0.96,
                y: 24,
                opacity: 0,
                duration: 0.7,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 86%',
                    once: true,
                },
            });
        });

        // 6. Clean editorial reveal for headings & sections
        document.querySelectorAll('[data-gsap="reveal"]').forEach((el) => {
            gsap.from(el, {
                y: 22,
                opacity: 0,
                duration: 0.6,
                ease: 'power2.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            });
        });

        document.querySelectorAll('[data-counter]').forEach((counter) => {
            const target = parseInt(counter.dataset.counter || '0', 10);
            if (!Number.isFinite(target) || target <= 0) return;

            const state = { value: 0 };
            gsap.to(state, {
                value: target,
                duration: 1.1,
                ease: 'power1.out',
                scrollTrigger: {
                    trigger: counter,
                    start: 'top 90%',
                    once: true,
                },
                onUpdate: () => {
                    counter.textContent = Math.round(state.value).toLocaleString('id-ID');
                },
            });
        });
    }

    // SweetAlert2 confirmation on forms with [data-confirm]
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-confirm]');
        if (!form || form.dataset.confirmed === 'true') return;

        event.preventDefault();
        const message = form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        const title = form.dataset.confirmTitle || 'Konfirmasi Tindakan';

        Swal.fire({
            title,
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#596747',
            cancelButtonColor: '#77776D',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
            background: '#FAF7F0',
            color: '#252820',
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    });

    // Featured Swiper slider
    document.querySelectorAll('[data-swiper="featured"]').forEach((el) => {
        new Swiper(el, {
            modules: [Navigation, Pagination, Autoplay],
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
            },
            navigation: {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    });
});
