/**
 * Motion architecture
 *
 * REVEAL     — content appears (600–1000ms)
 * TRANSFORM  — layout or state change (300–500ms)
 * RESPONSE   — hover, focus, press (150–250ms)
 * Cinematic  — up to ~2s only when a later phase justifies it
 *
 * Keep timelines here. Do not put GSAP in Blade.
 * If CSS or Alpine can do it, use those first.
 */

import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { prefersReducedMotion } from '../support/motion-preference';

gsap.registerPlugin(ScrollTrigger);

export { prefersReducedMotion };

let ctx = null;

export function destroyMotion() {
    ctx?.revert();
    ctx = null;
}

export function bootMotion() {
    destroyMotion();

    if (prefersReducedMotion()) {
        document.documentElement.classList.add('reduced-motion');
        document.documentElement.classList.remove('motion-ready');

        return;
    }

    document.documentElement.classList.add('motion-ready');

    ctx = gsap.context(() => {
        gsap.utils.toArray('[data-reveal]').forEach((element) => {
            gsap.from(element, {
                opacity: 0,
                y: 16,
                duration: 0.7,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: element,
                    start: 'top 88%',
                },
            });
        });

        bootRadar();
        bootResultReveal();
    });
}

function bootRadar() {
    const radars = document.querySelectorAll('[data-radar]');

    radars.forEach((radar) => {
        const polygon = radar.querySelector('[data-radar-polygon]');
        const labels = radar.querySelectorAll('[data-radar-label]');
        const axes = radar.querySelectorAll('[data-radar-axis]');

        if (polygon) {
            gsap.from(polygon, {
                scale: 0.12,
                transformOrigin: '50% 50%',
                opacity: 0,
                duration: 0.75,
                ease: 'power2.out',
            });
        }

        if (axes.length) {
            gsap.from(axes, {
                opacity: 0,
                duration: 0.4,
                stagger: 0.04,
                ease: 'power1.out',
            });
        }

        if (labels.length) {
            gsap.from(labels, {
                opacity: 0,
                duration: 0.35,
                delay: 0.2,
                stagger: 0.05,
                ease: 'power1.out',
            });
        }
    });
}

function bootResultReveal() {
    const root = document.querySelector('[data-result-reveal]');

    if (! root) {
        return;
    }

    const steps = root.querySelectorAll('[data-result-step]');

    if (! steps.length) {
        return;
    }

    gsap.set(steps, { opacity: 0, y: 14 });
    gsap.to(steps, {
        opacity: 1,
        y: 0,
        duration: 0.4,
        stagger: 0.18,
        ease: 'power2.out',
    });
}
