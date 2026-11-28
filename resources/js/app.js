import { bootCursor, destroyCursor } from './cursor';
import { bootGrowthCores, destroyGrowthCores } from './growth-core';
import { bootAnalytics } from './analytics';
import { bootStudioField, destroyStudioField } from './studio-field';
import { bootIntro } from './intro';
import { registerPlanBuilder } from './plan-builder';

registerPlanBuilder();

let motionModule = null;
let scrollModule = null;

async function bootMotionWhenNeeded(after = Promise.resolve()) {
    const selector = '[data-reveal], [data-radar], [data-result-reveal], [data-split]';
    const hasMotion = Boolean(document.querySelector(selector));
    const { prefersReducedMotion } = await import('./support/motion-preference');

    if (! hasMotion) {
        await after;
        motionModule?.destroyMotion();

        if (prefersReducedMotion()) {
            document.documentElement.classList.add('reduced-motion');
        }

        return;
    }

    const [mod] = await Promise.all([import('./motion'), after]);
    motionModule = mod;
    motionModule.bootMotion();
}

function canUseSmoothScroll() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return false;
    }

    if (window.innerWidth < 768) {
        return false;
    }

    return ! window.matchMedia('(pointer: coarse)').matches;
}

async function bootScrollWhenNeeded() {
    if (! canUseSmoothScroll()) {
        return;
    }

    scrollModule = await import('./scroll');
    scrollModule.bootScroll();
}

function destroyLoadedScroll() {
    scrollModule?.destroyScroll();
}

function bootPublicFrontend() {
    bootStudioField();
    bootAnalytics();
    bootGrowthCores();

    const introDone = bootIntro();

    bootMotionWhenNeeded(introDone);
    introDone.then(() => {
        bootScrollWhenNeeded();
        bootCursor();
    });
}

function onLivewireNavigated() {
    destroyGrowthCores();
    destroyStudioField();
    destroyCursor();
    motionModule?.destroyMotion();
    destroyLoadedScroll();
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
