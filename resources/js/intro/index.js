/**
 * First-load paper intro. Locks the four layers, then clips away.
 * Once per session. Reduced motion and missing markup skip immediately.
 * Hero letter-split waits on this promise so it is not spent behind the overlay.
 */

import { prefersReducedMotion } from '../support/motion-preference';

const STORAGE_KEY = 'agency-intro';
const LOCK_MS = 780;
const EXIT_MS = 260;

function markSeen() {
    try {
        sessionStorage.setItem(STORAGE_KEY, '1');
    } catch {
        // Private mode can block storage.
    }
}

function settle() {
    document.documentElement.classList.add('intro-done');
    document.documentElement.classList.remove('intro-busy');
    document.documentElement.removeAttribute('aria-busy');
    markSeen();
    document.querySelector('[data-intro]')?.remove();
}

export function bootIntro(holdUntil = Promise.resolve()) {
    return new Promise((resolve) => {
        const finish = () => {
            Promise.resolve(holdUntil).finally(() => {
                settle();
                resolve();
            });
        };

        const root = document.querySelector('[data-intro]');

        if (! root || document.documentElement.classList.contains('intro-done') || prefersReducedMotion()) {
            finish();

            return;
        }

        document.documentElement.setAttribute('aria-busy', 'true');
        root.classList.add('is-locking');

        const percent = root.querySelector('[data-intro-percent]');
        const layers = [...root.querySelectorAll('[data-intro-layer]')];
        const started = performance.now();

        const tick = (now) => {
            const progress = Math.min(1, (now - started) / LOCK_MS);
            const value = Math.round(progress * 100);

            if (percent) {
                percent.textContent = String(value).padStart(2, '0');
            }

            const active = Math.min(layers.length - 1, Math.floor(progress * layers.length));

            layers.forEach((layer, index) => {
                layer.classList.toggle('is-active', index <= active);
            });

            if (progress < 1) {
                requestAnimationFrame(tick);

                return;
            }

            root.classList.remove('is-locking');
            root.classList.add('is-exiting');

            window.setTimeout(finish, EXIT_MS);
        };

        requestAnimationFrame(tick);
    });
}
