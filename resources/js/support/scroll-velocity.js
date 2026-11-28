/**
 * Shared scroll velocity for WebGL. Kept tiny so shader modules
 * do not import Lenis or GSAP.
 */

let scrollVelocity = 0;

export function getScrollVelocity() {
    return scrollVelocity;
}

export function setScrollVelocity(value) {
    scrollVelocity = Number.isFinite(value) ? value : 0;
}
