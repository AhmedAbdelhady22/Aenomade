/**
 * Desktop custom cursor.
 *
 * States: default, link, view, drag, explore
 *
 * Rules:
 * - Pointer/fine hover only. Touch devices keep the native cursor.
 * - Never required for clicking, keyboard, or forms.
 * - Form fields keep a native text cursor.
 * - prefers-reduced-motion disables the custom cursor entirely.
 */

import { prefersReducedMotion } from '../support/motion-preference';

const STATES = ['default', 'link', 'view', 'drag', 'explore'];

let teardown = null;

function canUseCustomCursor() {
    if (prefersReducedMotion()) {
        return false;
    }

    return window.matchMedia('(hover: hover) and (pointer: fine)').matches;
}

function labelForState(state) {
    return {
        default: '',
        link: 'Open',
        view: 'View',
        drag: 'Drag',
        explore: 'Explore',
    }[state] ?? '';
}

export function destroyCursor() {
    teardown?.();
    teardown = null;
}

export function bootCursor() {
    destroyCursor();

    const root = document.querySelector('[data-cursor]');

    if (! root || ! canUseCustomCursor()) {
        document.documentElement.classList.remove('has-custom-cursor');

        return;
    }

    const label = root.querySelector('[data-cursor-label]');
    let currentState = 'default';
    let visible = false;

    document.documentElement.classList.add('has-custom-cursor');
    root.hidden = false;

    const move = (event) => {
        root.style.transform = `translate3d(${event.clientX}px, ${event.clientY}px, 0)`;

        if (! visible) {
            visible = true;
            root.classList.add('is-visible');
        }
    };

    const setState = (state) => {
        const next = STATES.includes(state) ? state : 'default';

        if (next === currentState) {
            return;
        }

        root.classList.remove(`is-${currentState}`);
        root.classList.add(`is-${next}`);
        currentState = next;

        if (label) {
            label.textContent = labelForState(next);
        }
    };

    const stateFromTarget = (target) => {
        const withState = target.closest('[data-cursor-state]');

        if (withState) {
            return withState.getAttribute('data-cursor-state');
        }

        if (target.closest('a, button, [role="button"], summary')) {
            return 'link';
        }

        return 'default';
    };

    const onPointerOver = (event) => {
        setState(stateFromTarget(event.target));
    };

    const onPointerLeave = () => {
        visible = false;
        root.classList.remove('is-visible');
        setState('default');
    };

    document.addEventListener('pointermove', move, { passive: true });
    document.addEventListener('pointerover', onPointerOver);
    document.addEventListener('pointerleave', onPointerLeave);

    teardown = () => {
        document.removeEventListener('pointermove', move);
        document.removeEventListener('pointerover', onPointerOver);
        document.removeEventListener('pointerleave', onPointerLeave);
        root.classList.remove('is-visible');
        document.documentElement.classList.remove('has-custom-cursor');
    };
}
