import { bootCursor, destroyCursor } from './cursor';
import { bootGrowthCores, destroyGrowthCores } from './growth-core';
import { bootAnalytics } from './analytics';
import { bootScroll, destroyScroll } from './scroll';

let motionModule = null;

async function bootMotionWhenNeeded() {
    const selector = '[data-reveal], [data-radar], [data-result-reveal], [data-split]';
    const { prefersReducedMotion } = await import('./support/motion-preference');

    if (document.querySelector(selector)) {
        motionModule = await import('./motion');
        motionModule.bootMotion();

        return;
    }

    motionModule?.destroyMotion();

    if (prefersReducedMotion()) {
        document.documentElement.classList.add('reduced-motion');
    }
}

function bootPublicFrontend() {
    bootScroll();
    bootMotionWhenNeeded();
    bootCursor();
    bootGrowthCores();
    bootAnalytics();
}

function onLivewireNavigated() {
    destroyGrowthCores();
    destroyCursor();
    motionModule?.destroyMotion();
    destroyScroll();
    bootPublicFrontend();
}

bootPublicFrontend();

let skipInitialNavigated = true;

document.addEventListener('livewire:navigated', () => {
    // Alpine's navigate plugin fires this once on first load.
    // Skip that tick so GSAP/Three.js are not torn down and rebuilt.
    if (skipInitialNavigated) {
        skipInitialNavigated = false;

        return;
    }

    onLivewireNavigated();
});
