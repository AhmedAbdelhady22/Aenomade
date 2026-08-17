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

gsap.registerPlugin(ScrollTrigger);

export function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function bootMotion() {
    if (prefersReducedMotion()) {
        document.documentElement.classList.add('reduced-motion');
        return;
    }

    document.documentElement.classList.add('motion-ready');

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
}
