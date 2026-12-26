import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

window.Alpine = Alpine;

Alpine.plugin(collapse);

/* ------------------------------------------------------------------ *
 * Reveal-on-scroll for .fade-up elements
 * ------------------------------------------------------------------ */
function initReveal() {
    const items = document.querySelectorAll('.fade-up');
    if (!items.length || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );

    items.forEach((el) => observer.observe(el));
}

/* ------------------------------------------------------------------ *
 * Toast notifications
 * ------------------------------------------------------------------ */
Alpine.store('toasts', {
    items: [],
    push(message, type = 'success', duration = null) {
        const id = Date.now() + Math.random();
        const ms = duration ?? (type === 'error' || type === 'warning' ? 6000 : 3800);
        this.items.push({ id, message, type });
        setTimeout(() => this.dismiss(id), ms);
    },
    dismiss(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
});

/* ------------------------------------------------------------------ *
 * Mobile navigation drawer
 * ------------------------------------------------------------------ */
Alpine.data('mobileNav', () => ({
    open: false,
    group: null,
    toggle() {
        this.open = !this.open;
        document.documentElement.style.overflow = this.open ? 'hidden' : '';
    },
    toggleGroup(label) {
        this.group = this.group === label ? null : label;
    },
}));

/* ------------------------------------------------------------------ *
 * Gallery lightbox
 * ------------------------------------------------------------------ */
Alpine.data('lightbox', (initial = []) => ({
    open: false,
    index: 0,
    images: initial,
    show(index = 0) {
        this.index = index;
        this.open = true;
        document.documentElement.style.overflow = 'hidden';
    },
    close() {
        this.open = false;
        document.documentElement.style.overflow = '';
    },
    next() {
        this.index = (this.index + 1) % this.images.length;
    },
    prev() {
        this.index = (this.index - 1 + this.images.length) % this.images.length;
    },
}));

/* ------------------------------------------------------------------ *
 * Submit progress store — drives the full-screen submit overlay
 * ------------------------------------------------------------------ */
Alpine.store('submitState', {
    active: false,
    label: '',
    progress: 0,
});

/* ------------------------------------------------------------------ *
 * Booking / contact form — full-screen submit progress
 * ------------------------------------------------------------------ */
Alpine.data('submitForm', () => ({
    submit(event) {
        const form = this.$refs.form;
        if (!form.reportValidity()) {
            return;
        }

        event.preventDefault();

        const steps = ['Validating your details', 'Checking availability', 'Sending your request'];
        const store = Alpine.store('submitState');
        store.active = true;
        store.progress = 0;
        store.label = steps[0];

        let i = 0;
        const timer = setInterval(() => {
            store.progress = Math.min(100, store.progress + 5);
            i = Math.min(Math.floor(store.progress / 34), steps.length - 1);
            store.label = steps[i];
            if (store.progress >= 100) {
                clearInterval(timer);
                form.submit();
            }
        }, 70);
    },
}));

/* ------------------------------------------------------------------ *
 * Success splash (shown after a successful POST redirect)
 * ------------------------------------------------------------------ */
Alpine.data('successSplash', (active = false) => ({
    show: false,
    init() {
        if (!active) {
            return;
        }
        this.show = true;
        document.documentElement.style.overflow = 'hidden';
        setTimeout(() => {
            this.show = false;
            document.documentElement.style.overflow = '';
        }, 2200);
    },
}));

/* ------------------------------------------------------------------ *
 * SEO editor — live Google preview + on-page content analysis
 * ------------------------------------------------------------------ */
Alpine.data('seoEditor', (config = {}) => ({
    title: config.title ?? '',
    slug: config.slug ?? '',
    description: config.description ?? '',
    focus: config.focus ?? '',
    secondary: config.secondary ?? '',
    baseUrl: config.baseUrl ?? '',
    siteName: config.siteName ?? '',

    get displayHost() {
        return this.baseUrl.replace(/^https?:\/\//, '').replace(/\/+$/, '');
    },
    get displayPath() {
        const raw = (this.slug || '').trim().replace(/^\/+|\/+$/g, '');
        return raw ? raw.split('/').join(' \u203A ') : '';
    },
    get previewTitle() {
        return this.title || 'Untitled page';
    },
    get previewDescription() {
        return this.description || 'No meta description set — search engines may generate their own snippet.';
    },
    get titleLength() {
        return (this.title || '').length;
    },
    get descriptionLength() {
        return (this.description || '').length;
    },

    keywordIn(haystack) {
        const needle = (this.focus || '').trim().toLowerCase();
        if (!needle) return false;
        return (haystack || '').toLowerCase().includes(needle);
    },
    get slugClean() {
        const raw = (this.slug || '').trim().replace(/^\/+|\/+$/g, '');
        return raw.length > 0 && raw.length <= 60 && /^[a-z0-9\-\/]+$/.test(raw);
    },
    get checks() {
        const t = this.titleLength;
        const d = this.descriptionLength;
        return [
            { label: 'Focus keyword set', pass: (this.focus || '').trim().length > 0 },
            { label: 'Title is 30–60 characters', pass: t >= 30 && t <= 60 },
            { label: 'Description is 120–160 characters', pass: d >= 120 && d <= 160 },
            { label: 'Focus keyword in SEO title', pass: this.keywordIn(this.title) },
            { label: 'Focus keyword in meta description', pass: this.keywordIn(this.description) },
            { label: 'Focus keyword in URL slug', pass: this.keywordIn(this.slug) },
            { label: 'Slug is clean and under 60 characters', pass: this.slugClean },
        ];
    },
    get passedCount() {
        return this.checks.filter((c) => c.pass).length;
    },
    get scoreClass() {
        const ratio = this.checks.length ? this.passedCount / this.checks.length : 0;
        if (ratio >= 0.8) return 'text-brand';
        if (ratio >= 0.5) return 'text-amber-500';
        return 'text-red-500';
    },

    truncate(value, max) {
        const str = value || '';
        return str.length > max ? str.slice(0, max - 1) + '\u2026' : str;
    },
    lengthClass(len, min, max) {
        if (len === 0) return 'text-ink/40';
        if (len < min) return 'text-amber-500 font-semibold';
        if (len > max) return 'text-red-500 font-semibold';
        return 'text-brand font-semibold';
    },
}));

document.addEventListener('DOMContentLoaded', initReveal);

Alpine.start();
