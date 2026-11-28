/**
 * Smooth scroll — Lenis + GSAP ScrollTrigger.
 *
 * Desktop / fine pointer only. Touch and reduced-motion keep native scroll.
 * Velocity is exported so the WebGL cluster can shear without importing this
 * module's lifecycle.
 */

import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { prefersReducedMotion } from '../support/motion-preference';
import { getScrollVelocity, setScrollVelocity } from '../support/scroll-velocity';

gsap.registerPlugin(ScrollTrigger);

export { getScrollVelocity };

let lenis = null;
let ticker = null;

function canUseSmoothScroll() {
    if (prefersReducedMotion()) {
        return false;
    }

    if (window.innerWidth < 768) {
        return false;
    }

    return ! window.matchMedia('(pointer: coarse)').matches;
}

export function refreshScroll() {
    lenis?.resize();
    ScrollTrigger.refresh();
}

function onLayoutChange() {
    refreshScroll();
}

export function destroyScroll() {
    window.removeEventListener('agency:layout', onLayoutChange);

    if (ticker) {
        gsap.ticker.remove(ticker);
        ticker = null;
    }

    lenis?.off('scroll', onLenisScroll);
    lenis?.destroy();
    lenis = null;
    setScrollVelocity(0);
    gsap.ticker.lagSmoothing(500, 33);
    document.documentElement.classList.remove('has-smooth-scroll');
}

function onLenisScroll(instance) {
    setScrollVelocity(instance.velocity);
    ScrollTrigger.update();
}

export function bootScroll() {
    destroyScroll();

    if (! canUseSmoothScroll()) {
        requestAnimationFrame(() => {
            ScrollTrigger.refresh();
        });

        return;
    }

    document.documentElement.classList.add('has-smooth-scroll');

    lenis = new Lenis({
        autoRaf: false,
        lerp: 0.09,
        smoothWheel: true,
        syncTouch: false,
    });

    lenis.on('scroll', onLenisScroll);

    ticker = (time) => {
        lenis?.raf(time * 1000);
    };

    gsap.ticker.add(ticker);
    gsap.ticker.lagSmoothing(0);
    window.addEventListener('agency:layout', onLayoutChange);
    requestAnimationFrame(() => {
        refreshScroll();
    });
}
