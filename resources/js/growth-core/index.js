/**
 * Growth Core
 *
 * Phase 1 ships a static/accessible placeholder only.
 * Phase 3 adds the interactive Three.js experience with:
 * - lazy loading
 * - device-aware particle counts
 * - reduced-motion fallback
 * - states: idle, hover, scroll, audit, success, loading
 *
 * Do not put WebGL setup in Blade. Keep it in this module.
 */

export const GROWTH_CORE_STATES = ['idle', 'hover', 'scroll', 'audit', 'success', 'loading'];

export function mountGrowthCore(root) {
    if (!root) {
        return;
    }

    root.dataset.state = 'idle';
    root.setAttribute('aria-hidden', 'true');
}
