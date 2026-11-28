/**
 * Letter objects: lines clip, then chars rise with a delayed rotateX cascade.
 * After they land, the timeline stops. Original text is restored on destroy
 * so Livewire navigation can rebuild cleanly.
 */

const splitNodes = new Set();

function wrapWords(host, original) {
    const words = original.trim() === '' ? [] : original.trim().split(/\s+/);

    words.forEach((text, index) => {
        const word = document.createElement('span');
        word.className = 'split-word';

        [...text].forEach((character) => {
            const inner = document.createElement('span');
            inner.className = 'split-char';
            inner.textContent = character;
            word.append(inner);
        });

        host.append(word);

        if (index < words.length - 1) {
            const space = document.createElement('span');
            space.className = 'split-space';
            space.setAttribute('aria-hidden', 'true');
            space.textContent = '\u00A0';
            host.append(space);
        }
    });
}

function wrapLines(host) {
    const words = [...host.querySelectorAll('.split-word')];

    if (! words.length) {
        return;
    }

    const groups = [];

    const nodes = [...host.childNodes].filter((node) => node.nodeType === Node.ELEMENT_NODE);

    nodes.forEach((node) => {
        const top = node.offsetTop;
        const last = groups[groups.length - 1];

        if (! last || Math.abs(top - last.top) > 4) {
            groups.push({ top, nodes: [node] });

            return;
        }

        last.nodes.push(node);
    });

    groups.forEach((group) => {
        const line = document.createElement('span');
        line.className = 'split-line';
        host.insertBefore(line, group.nodes[0]);
        group.nodes.forEach((node) => line.append(node));
    });
}

function wrapSplit(element) {
    const original = element.dataset.splitOriginal || element.textContent || '';
    const height = element.offsetHeight;

    element.dataset.splitOriginal = original;

    if (height > 0) {
        element.style.minHeight = `${height}px`;
    }

    element.textContent = '';

    const host = document.createElement('span');
    host.className = 'split-root';
    host.setAttribute('aria-hidden', 'true');
    host.style.visibility = 'hidden';
    element.append(host);

    wrapWords(host, original);
    wrapLines(host);
    splitNodes.add(element);

    return host;
}

export function restoreSplit() {
    splitNodes.forEach((element) => {
        if (element.dataset.splitOriginal !== undefined) {
            element.textContent = element.dataset.splitOriginal;
            element.style.minHeight = '';
        }
    });
    splitNodes.clear();
}

export function bootSplit(gsap) {
    restoreSplit();

    if (window.matchMedia('(pointer: coarse)').matches || window.innerWidth < 768) {
        return;
    }

    document.querySelectorAll('[data-split]').forEach((element) => {
        const host = wrapSplit(element);
        const chars = element.querySelectorAll('.split-char');

        if (! chars.length) {
            host.style.visibility = '';

            return;
        }

        const stage = element.closest('h1') ?? element;

        gsap.set(stage, { perspective: 900 });
        gsap.set(chars, { yPercent: 118, rotateX: -72, transformOrigin: '50% 100%' });
        host.style.visibility = '';
        gsap.to(chars, {
            yPercent: 0,
            rotateX: 0,
            duration: 1.4,
            delay: 0.2,
            ease: 'power4.out',
            stagger: { each: 0.02, from: 'start' },
            onComplete() {
                host.querySelectorAll('.split-line').forEach((line) => {
                    line.style.overflow = 'visible';
                });
                chars.forEach((char) => {
                    char.style.willChange = 'auto';
                });
            },
        });
    });
}
