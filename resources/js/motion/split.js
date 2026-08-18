/**
 * Unseen-style letter reveals: clip each character and rise it into place.
 * Restore original text on destroy so Livewire navigation stays clean.
 */

const splitNodes = new Set();

function wrapLine(element) {
    const original = element.dataset.splitOriginal || element.textContent || '';

    element.dataset.splitOriginal = original;
    element.textContent = '';
    element.setAttribute('aria-hidden', 'true');

    original.split(/(\s+)/).forEach((chunk) => {
        if (chunk.trim() === '') {
            element.append(chunk);

            return;
        }

        const word = document.createElement('span');
        word.className = 'split-word';

        [...chunk].forEach((character) => {
            const clip = document.createElement('span');
            clip.className = 'split-clip';
            const inner = document.createElement('span');
            inner.className = 'split-char';
            inner.textContent = character;
            clip.append(inner);
            word.append(clip);
        });

        element.append(word);
    });

    splitNodes.add(element);
}

export function restoreSplit() {
    splitNodes.forEach((element) => {
        if (element.dataset.splitOriginal !== undefined) {
            element.textContent = element.dataset.splitOriginal;
            element.removeAttribute('aria-hidden');
        }
    });
    splitNodes.clear();
}

export function bootSplit(gsap) {
    restoreSplit();

    document.querySelectorAll('[data-split]').forEach((element) => {
        wrapLine(element);

        const chars = element.querySelectorAll('.split-char');

        if (! chars.length) {
            return;
        }

        gsap.from(chars, {
            yPercent: 118,
            rotate: 8,
            duration: 1.15,
            ease: 'power4.out',
            stagger: 0.028,
        });
    });
}
