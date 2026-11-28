/**
 * Growth Core loader
 *
 * Three.js is dynamically imported only when:
 * - a [data-growth-core] node is on the page
 * - it is near the viewport
 * - the device can take the full/medium experience
 *
 * Mobile, coarse pointers, missing WebGL, and reduced-motion
 * keep the SVG fallback. The fallback is the accessible experience.
 */

export const GROWTH_CORE_STATES = ['idle', 'hover', 'scroll', 'audit', 'success', 'loading'];

import { prefersReducedMotion } from '../support/motion-preference';

export { prefersReducedMotion };

let loadObserver = null;
let sceneApi = null;

export function growthCoreQuality() {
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

export function destroyGrowthCores() {
    loadObserver?.disconnect();
    loadObserver = null;
    sceneApi?.destroyAllScenes();

    document.querySelectorAll('[data-growth-core]').forEach((root) => {
        root.dataset.booted = 'false';
    });
}

export function bootGrowthCores() {
    loadObserver?.disconnect();
    loadObserver = null;
    sceneApi?.destroyDisconnectedScenes();

    const roots = document.querySelectorAll('[data-growth-core]');

    if (! roots.length) {
        return;
    }

    const quality = growthCoreQuality();

    roots.forEach((root) => {
        const intended = root.dataset.intendedState || root.dataset.state || 'idle';
        root.dataset.intendedState = intended;
        root.dataset.quality = quality;
        root.dataset.state = intended;
    });

    if (quality === 'none' || document.querySelector('[data-studio-field]')) {
        roots.forEach((root) => {
            root.dataset.quality = 'none';
        });

        return;
    }

    const loadScene = (root) => {
        if (root.dataset.booted === 'true') {
            return;
        }

        root.dataset.booted = 'true';
        const intended = root.dataset.intendedState || 'idle';
        root.dataset.state = 'loading';

        import('./scene.js')
            .then((mod) => {
                sceneApi = mod;

                if (! root.isConnected) {
                    root.dataset.booted = 'false';
                    root.dataset.state = intended;

                    return;
                }

                try {
                    mod.mountScene(root, quality);
                    if (root.dataset.state === 'loading') {
                        root.dataset.state = intended;
                    }
                } catch {
                    root.dataset.booted = 'false';
                    root.dataset.state = intended;
                }
            })
            .catch(() => {
                root.dataset.booted = 'false';
                root.dataset.state = intended;
            });
    };

    if (! ('IntersectionObserver' in window)) {
        roots.forEach(loadScene);

        return;
    }

    loadObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                loadScene(entry.target);
                loadObserver?.unobserve(entry.target);
            }
        });
    }, { rootMargin: '160px' });

    roots.forEach((root) => loadObserver.observe(root));
}
