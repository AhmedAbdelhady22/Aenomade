/**
 * Site-wide paper field — Immersive Garden structure, our palette.
 *
 * A fixed full-viewport color field behind every public page.
 * Not 3D meshes. WebGL is a 2D material; CSS blobs cover mobile.
 */

import { prefersReducedMotion } from '../support/motion-preference';

let fieldApi = null;
let bootedRoot = null;
let loadToken = 0;

export function fieldQuality() {
    if (prefersReducedMotion()) {
        return 'none';
    }

    if (! window.WebGLRenderingContext) {
        return 'none';
    }

    const width = window.innerWidth;
    const coarse = window.matchMedia('(pointer: coarse)').matches;

    if (width < 768 || coarse) {
        return 'none';
    }

    if (width < 1024) {
        return 'medium';
    }

    return 'high';
}

export function destroyStudioField() {
    loadToken += 1;
    fieldApi?.destroy();
    fieldApi = null;

    if (bootedRoot) {
        bootedRoot.dataset.booted = 'false';
        bootedRoot = null;
    }
}

export function bootStudioField() {
    destroyStudioField();

    const root = document.querySelector('[data-studio-field]');

    if (! root) {
        return;
    }

    const quality = fieldQuality();
    root.dataset.quality = quality;

    if (quality === 'none') {
        return;
    }

    root.dataset.booted = 'true';
    bootedRoot = root;

    const token = loadToken;
    let started = false;

    const start = () => {
        if (started || token !== loadToken) {
            return;
        }

        started = true;

        import('./field.js')
            .then((mod) => {
                if (token !== loadToken || ! root.isConnected || bootedRoot !== root) {
                    root.dataset.booted = 'false';

                    return;
                }

                try {
                    fieldApi = mod.mountField(root, quality);
                } catch {
                    root.dataset.booted = 'false';
                    bootedRoot = null;
                }
            })
            .catch(() => {
                if (token !== loadToken) {
                    return;
                }

                root.dataset.booted = 'false';
                bootedRoot = null;
            });
    };

    window.addEventListener('pointermove', start, { once: true, passive: true });

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(start, { timeout: 1800 });
    } else {
        window.setTimeout(start, 700);
    }
}
