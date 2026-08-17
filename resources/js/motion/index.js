/**
 * Motion architecture
 *
 * REVEAL  — section/content appears (600–1000ms, cinematic up to ~2s)
 * TRANSFORM — layout or state change (300–500ms)
 * RESPONSE — hover, focus, press (150–250ms)
 *
 * GSAP and ScrollTrigger are prepared here. Complex timelines belong in
 * dedicated modules, not Blade templates. Three.js / Growth Core is Phase 3.
 *
 * If CSS or Alpine can do the job, use those first.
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
            duration: 0.6,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 88%',
            },
        });
    });
}
