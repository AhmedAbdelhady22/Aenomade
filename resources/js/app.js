import { bootCursor } from './cursor';
import { bootGrowthCores } from './growth-core';
import { bootAnalytics } from './analytics';

async function bootMotionWhenNeeded() {
    const selector = '[data-reveal], [data-radar], [data-result-reveal]';
    const { prefersReducedMotion } = await import('./support/motion-preference');

    if (document.querySelector(selector)) {
        const { bootMotion } = await import('./motion');
        bootMotion();
    } else if (prefersReducedMotion()) {
        document.documentElement.classList.add('reduced-motion');
    }
}

bootMotionWhenNeeded();
bootCursor();
bootGrowthCores();
bootAnalytics();
