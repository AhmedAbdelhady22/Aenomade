/**
 * Public analytics — GA4 + Meta Pixel from config only.
 * Events are allow-listed in config/analytics.php.
 */

const ALLOWED = new Set(
    (typeof window !== 'undefined' && window.__agencyAnalytics?.events) || [],
);

let booted = false;
let livewireBound = false;
let clicksBound = false;

export function track(event, params = {}) {
    if (! ALLOWED.has(event)) {
        return;
    }

    const config = window.__agencyAnalytics;

    if (window.gtag && config?.ga4) {
        window.gtag('event', event, params);
    }

    if (window.fbq && config?.metaPixel) {
        window.fbq('trackCustom', event, params);
    }
}

function loadScript(src) {
    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.async = true;
        script.src = src;
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

async function bootGa4(id) {
    window.dataLayer = window.dataLayer || [];

    window.gtag = function gtag() {
        window.dataLayer.push(arguments);
    };

    window.gtag('js', new Date());
    window.gtag('config', id, { send_page_view: true });

    await loadScript(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(id)}`);
}

async function bootMetaPixel(id) {
    if (window.fbq) {
        return;
    }

    const queue = (window.fbq = function fbq() {
        queue.callMethod ? queue.callMethod.apply(queue, arguments) : queue.queue.push(arguments);
    });

    if (! window._fbq) {
        window._fbq = queue;
    }

    queue.push = queue;
    queue.loaded = true;
    queue.version = '2.0';
    queue.queue = [];

    await loadScript('https://connect.facebook.net/en_US/fbevents.js');
    window.fbq('init', id);
    window.fbq('track', 'PageView');
}

function bindLivewireAnalytics() {
    if (livewireBound) {
        return;
    }

    livewireBound = true;

    const listen = () => {
        if (typeof Livewire === 'undefined') {
            return;
        }

        Livewire.on('agency-analytics', ({ name, label, ...params }) => {
            track(name, { label, ...params });
        });
    };

    if (window.Livewire) {
        listen();

        return;
    }

    document.addEventListener('livewire:init', listen, { once: true });
}

function onDelegatedClick(event) {
    const element = event.target.closest('[data-analytics-event]');

    if (! element) {
        return;
    }

    track(element.dataset.analyticsEvent, {
        label: element.dataset.analyticsLabel || undefined,
        href: element.getAttribute('href') || undefined,
    });
}

function bindClickDelegation() {
    if (clicksBound) {
        return;
    }

    clicksBound = true;
    document.addEventListener('click', onDelegatedClick);
}

export async function bootAnalytics() {
    bindLivewireAnalytics();
    bindClickDelegation();

    if (booted) {
        return;
    }

    booted = true;

    const config = window.__agencyAnalytics;

    if (! config) {
        return;
    }

    await new Promise((resolve) => {
        if ('requestIdleCallback' in window) {
            requestIdleCallback(resolve, { timeout: 2500 });
        } else {
            setTimeout(resolve, 1);
        }
    });

    const tasks = [];

    if (config.ga4) {
        tasks.push(bootGa4(config.ga4));
    }

    if (config.metaPixel) {
        tasks.push(bootMetaPixel(config.metaPixel));
    }

    await Promise.allSettled(tasks);

    if (Array.isArray(window.__agencyPendingAnalytics)) {
        window.__agencyPendingAnalytics.forEach(({ event, label, ...params }) => {
            track(event, { label, ...params });
        });
        delete window.__agencyPendingAnalytics;
    }
}
