/**
 * Stepped growth-plan form. Initial state is passed on [data-plan].
 */

const labels = {
    1: 'Outcome',
    2: 'Stage',
    3: 'Pace',
    4: 'Range',
    5: 'Shape',
};

function readInitial(element) {
    try {
        return JSON.parse(element.getAttribute('data-plan') || '{}');
    } catch (error) {
        return {};
    }
}

export function registerPlanBuilder() {
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('planBuilder', () => ({
            step: 1,
            total: 5,
            goal: '',
            business_stage: '',
            timeline: '',
            budget_range: '',
            services: [],
            advanceTimer: null,
            labels,
            init() {
                const initial = readInitial(this.$el);

                this.step = Number(initial.step ?? 1);
                this.goal = initial.goal ?? '';
                this.business_stage = initial.business_stage ?? '';
                this.timeline = initial.timeline ?? '';
                this.budget_range = initial.budget_range ?? '';
                this.services = Array.isArray(initial.services) ? initial.services : [];
            },
            prefersReducedMotion() {
                return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            },
            go(next) {
                window.clearTimeout(this.advanceTimer);
                this.step = Math.min(this.total, Math.max(1, next));
                this.$nextTick(() => {
                    this.$el.querySelector(`[data-plan-step="${this.step}"] [data-plan-title]`)?.focus();
                    window.dispatchEvent(new CustomEvent('agency:layout'));
                });
            },
            pick(field, value) {
                this[field] = value;

                if (this.step >= 5) {
                    return;
                }

                const wait = this.prefersReducedMotion() ? 0 : 180;

                window.clearTimeout(this.advanceTimer);
                this.advanceTimer = window.setTimeout(() => this.go(this.step + 1), wait);
            },
            progressWidth() {
                return `${Math.round((this.step / this.total) * 100)}%`;
            },
        }));
    });
}
