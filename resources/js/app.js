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
 * Admin shell — sidebar collapse (desktop) / drawer (mobile)
 * ------------------------------------------------------------------ */
Alpine.store('admin', {
    collapsed: (() => {
        try {
            return localStorage.getItem('kl.admin.collapsed') === '1';
        } catch (e) {
            return false;
        }
    })(),
    mobileOpen: false,
    toggle() {
        if (window.innerWidth <= 900) {
            this.mobileOpen = !this.mobileOpen;
        } else {
            this.collapsed = !this.collapsed;
            try {
                localStorage.setItem('kl.admin.collapsed', this.collapsed ? '1' : '0');
            } catch (e) {
                /* ignore */
            }
        }
    },
    openMobile() {
        this.mobileOpen = true;
    },
    closeMobile() {
        this.mobileOpen = false;
    },
});

/* ------------------------------------------------------------------ *
 * Admin UI helpers — modals, confirmation and popup forms
 * ------------------------------------------------------------------ */
let pendingForm = null;

window.AdminUI = {
    openModal(id) {
        document.getElementById(id)?.classList.add('show');
    },
    closeModal(id) {
        document.getElementById(id)?.classList.remove('show');
    },

    /* Styled delete confirmation for a <form> */
    confirmDelete(text, form) {
        pendingForm = form;
        const t = document.getElementById('confirmText');
        if (t) t.textContent = text;
        this.openModal('confirmModal');
    },
    submitConfirmed() {
        const form = pendingForm;
        pendingForm = null;
        this.closeModal('confirmModal');
        if (!form) return;
        if (document.body?.dataset.app === 'admin') {
            this.runSubmit(form, ['Validating your input', 'Removing the record']);
        } else {
            form.submit();
        }
    },

    /* Drive the full-screen progress overlay, then submit the form for real. */
    runSubmit(form, steps) {
        const store = window.Alpine.store('submitState');
        const list = steps || this.submitSteps(form);
        store.active = true;
        store.progress = 0;
        store.label = list[0];

        let i = 0;
        const timer = setInterval(() => {
            store.progress = Math.min(100, store.progress + 6);
            i = Math.min(Math.floor(store.progress / (100 / list.length)), list.length - 1);
            store.label = list[i];
            if (store.progress >= 100) {
                clearInterval(timer);
                form.submit();
            }
        }, 55);
    },

    /* Drive the overlay for a full page navigation (link / browser request). */
    runNav() {
        const store = window.Alpine.store('submitState');
        if (store.active) return;
        store.active = true;
        store.progress = 0;
        store.label = 'Loading page\u2026';

        const timer = setInterval(() => {
            store.progress = Math.min(90, store.progress + 7);
            if (store.progress >= 90) clearInterval(timer);
        }, 90);
    },

    /* Step messages shown during a submission (validating → upload → saving). */
    submitSteps(form) {
        const method = (form.querySelector('input[name="_method"]')?.value || form.getAttribute('method') || 'POST').toUpperCase();
        const hasFiles = Array.from(form.querySelectorAll('input[type="file"]')).some((i) => i.files && i.files.length);
        const steps = ['Validating your input'];
        if (hasFiles) steps.push('Uploading your files');
        steps.push(method === 'DELETE' ? 'Removing the record' : 'Saving your changes');
        return steps;
    },

    /* Load a create/edit page into the popup form modal */
    openFormModal(url) {
        const host = document.getElementById('formModal');
        const body = document.getElementById('formModalBody');
        const title = document.getElementById('formModalTitle');
        if (!host || !body) {
            window.location.href = url;
            return;
        }
        title.textContent = 'Loading…';
        body.innerHTML = '<div class="modal-loading">Loading form…</div>';
        host.classList.add('show');

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then((r) => r.text())
            .then((html) => {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const wrap = doc.querySelector('.view-wrap');
                if (!wrap) {
                    window.location.href = url;
                    return;
                }
                const heading = wrap.querySelector('.view-head h2');
                title.textContent = heading ? heading.textContent.trim() : 'Form';
                wrap.querySelector('.view-head')?.remove();
                body.innerHTML = wrap.innerHTML;
                body.scrollTop = 0;
                if (window.Alpine && window.Alpine.initTree) {
                    window.Alpine.initTree(body);
                }
            })
            .catch(() => {
                body.innerHTML = '<p class="field-error">Could not load the form. Please refresh and try again.</p>';
            });
    },
};

/* Intercept edit links → open them in the popup modal.
   "New" / create links are NOT intercepted: they open their own full page. */
document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href]');
    if (!link || e.defaultPrevented || link.target === '_blank' || link.hasAttribute('data-no-modal')) {
        return;
    }
    let url;
    try {
        url = new URL(link.getAttribute('href'), window.location.origin);
    } catch (err) {
        return;
    }
    if (url.origin !== window.location.origin) return;
    if (/\/edit$/.test(url.pathname)) {
        e.preventDefault();
        window.AdminUI.openFormModal(url.href);
    }
});

/* Intercept native confirm() delete forms → styled modal */
document.addEventListener(
    'submit',
    (e) => {
        const form = e.target;
        const attr = form.getAttribute('onsubmit') || '';
        if (!/confirm\s*\(/.test(attr)) return;
        e.preventDefault();
        // Prevent the inline onsubmit from running so the native confirm() never shows.
        e.stopPropagation();
        const match = attr.match(/confirm\s*\(\s*(['"])([\s\S]*?)\1/);
        window.AdminUI.confirmDelete(match ? match[2] : 'Are you sure you want to delete this?', form);
    },
    true
);

/* ------------------------------------------------------------------ *
 * Topbar quick search
 * ------------------------------------------------------------------ */
Alpine.data('adminSearch', (items = []) => ({
    q: '',
    open: false,
    items,
    get results() {
        const needle = this.q.trim().toLowerCase();
        if (!needle) return [];
        return this.items.filter((i) => i.label.toLowerCase().includes(needle)).slice(0, 7);
    },
    go(url) {
        window.AdminUI.runNav();
        window.location.href = url;
    },
}));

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
 * Reservation form — autofill guest details from the selected profile
 * ------------------------------------------------------------------ */
Alpine.data('guestAutofill', () => ({
    fill(event) {
        const option = event.target.selectedOptions[0];
        const form = this.$el.closest('form');
        if (!form) {
            return;
        }
        const set = (name, value) => {
            const field = form.querySelector(`[name="${name}"]`);
            if (field) field.value = value || '';
        };
        if (!option || !option.value) {
            set('guest_name', '');
            set('guest_email', '');
            set('guest_phone', '');
            return;
        }
        set('guest_name', option.dataset.name);
        set('guest_email', option.dataset.email);
        set('guest_phone', option.dataset.phone);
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

/* ------------------------------------------------------------------ *
 * Admin — intercept every non-GET form submit and show the progress
 * overlay before the request goes out. Scoped to admin pages only so
 * the public booking/contact forms keep their own submit flow.
 * ------------------------------------------------------------------ */
function initAdminSubmitOverlay() {
    if (document.body?.dataset.app !== 'admin') return;

    document.addEventListener(
        'submit',
        (e) => {
            if (e.defaultPrevented) return;
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') return;
            if (form.hasAttribute('data-no-loader')) return;
            if (!form.checkValidity()) return;

            e.preventDefault();
            window.AdminUI.runSubmit(form);
        },
        true
    );
}

document.addEventListener('DOMContentLoaded', initAdminSubmitOverlay);

/* ------------------------------------------------------------------ *
 * Admin — show the progress overlay while navigating to another page.
 * Links that trigger a download (or that opt out with data-no-loader)
 * are ignored so the overlay never gets stuck.
 * ------------------------------------------------------------------ */
function initAdminNavOverlay() {
    if (document.body?.dataset.app !== 'admin') return;

    // Never leave a stuck overlay when a page is restored from bfcache.
    window.addEventListener('pageshow', (e) => {
        if (!e.persisted) return;
        const store = window.Alpine.store('submitState');
        store.active = false;
        store.progress = 0;
    });

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0) return;
        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download') || link.hasAttribute('data-no-loader')) return;

        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

        let url;
        try {
            url = new URL(href, window.location.origin);
        } catch (err) {
            return;
        }
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;

        window.AdminUI.runNav();
    });
}

document.addEventListener('DOMContentLoaded', initAdminNavOverlay);

Alpine.start();
