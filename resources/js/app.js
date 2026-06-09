import './bootstrap';
import Alpine from 'alpinejs';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import Chart from 'chart.js/auto';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Chart = Chart;
window.FullCalendar = { Calendar, dayGridPlugin, timeGridPlugin, interactionPlugin };
window.Swal = Swal.mixin({
    confirmButtonColor: '#4f46e5',
    cancelButtonColor: '#64748b',
});

Alpine.data('themeToggle', () => ({
    dark: localStorage.getItem('theme') === 'dark'
        || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
    init() {
        this.apply();
    },
    toggle() {
        this.dark = !this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        this.apply();
    },
    apply() {
        document.documentElement.classList.toggle('dark', this.dark);
    },
}));

Alpine.data('noopCrud', () => ({
    error() {
        return '';
    },
}));

Alpine.data('crudManager', (config) => ({
    modalName: config.modalName,
    storeUrl: config.storeUrl,
    updateUrlTemplate: config.updateUrlTemplate,
    createTitle: config.createTitle,
    editTitle: config.editTitle,
    title: config.createTitle,
    action: config.storeUrl,
    submitting: false,
    errors: {},

    formElement() {
        return document.querySelector(`[data-modal-name="${this.modalName}"] form`);
    },

    openCreate() {
        this.action = this.storeUrl;
        this.title = this.createTitle;
        this.errors = {};
        this.resetForm();
        window.dispatchEvent(new CustomEvent('open-modal', { detail: this.modalName }));
    },

    openWithAction(url, data, title) {
        this.action = url;
        this.title = title;
        this.errors = {};
        this.resetForm();
        if (data) {
            this.populateForm(data);
        }
        window.dispatchEvent(new CustomEvent('open-modal', { detail: this.modalName }));
    },

    openEdit(data) {
        this.action = this.updateUrlTemplate.replace('__ID__', data.id);
        this.title = this.editTitle;
        this.errors = {};
        this.resetForm();
        this.populateForm(data);
        window.dispatchEvent(new CustomEvent('open-modal', { detail: this.modalName }));
    },

    resetForm() {
        const form = this.formElement();
        if (!form) {
            return;
        }
        form.reset();
        form.querySelectorAll('select[multiple]').forEach((select) => {
            Array.from(select.options).forEach((option) => {
                option.selected = false;
            });
        });
        form.querySelectorAll('input[type="checkbox"]').forEach((input) => {
            input.checked = input.dataset.defaultChecked === 'true';
        });
    },

    populateForm(data) {
        const form = this.formElement();
        if (!form) {
            return;
        }

        Object.entries(data).forEach(([key, value]) => {
            if (key === 'id') {
                return;
            }

            const fields = form.querySelectorAll(`[name="${key}"], [name="${key}[]"]`);
            if (!fields.length) {
                return;
            }

            fields.forEach((field) => {
                if (field.type === 'checkbox') {
                    field.checked = Boolean(value);
                    return;
                }

                if (field.multiple && Array.isArray(value)) {
                    Array.from(field.options).forEach((option) => {
                        option.selected = value.map(String).includes(option.value);
                    });
                    return;
                }

                if (field.tagName === 'SELECT' && field.multiple === false) {
                    field.value = value ?? '';
                    return;
                }

                field.value = value ?? '';
            });
        });
    },

    error(field) {
        return this.errors[field]?.[0] ?? '';
    },

    closeModal() {
        window.dispatchEvent(new CustomEvent('close-modal', { detail: this.modalName }));
    },

    async submit() {
        const form = this.$refs.form;
        if (!form) {
            return;
        }

        this.submitting = true;
        this.errors = {};

        const formData = new FormData(form);
        const isUpdate = this.action !== this.storeUrl;
        if (isUpdate && !formData.has('_method')) {
            formData.append('_method', 'PATCH');
        }

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            if (response.status === 422) {
                const payload = await response.json();
                this.errors = payload.errors ?? {};
                return;
            }

            if (!response.ok) {
                throw new Error('Request failed');
            }

            const payload = await response.json();
            this.closeModal();
            await Swal.fire({
                icon: 'success',
                title: payload.message ?? 'Enregistré',
                toast: true,
                position: 'top-end',
                timer: 2500,
                showConfirmButton: false,
            });
            window.location.reload();
        } catch {
            Swal.fire({
                icon: 'error',
                title: 'Une erreur est survenue',
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false,
            });
        } finally {
            this.submitting = false;
        }
    },
}));

Alpine.data('globalSearch', () => ({
    query: '',
    open: false,
    results: [],
    async search() {
        if (this.query.length < 2) {
            this.results = [];
            return;
        }
        const res = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (res.ok) {
            this.results = await res.json();
            this.open = true;
        }
    },
}));

document.addEventListener('DOMContentLoaded', () => {
    // ── Flash messages ──
    const flash = document.getElementById('flash-success');
    if (flash?.dataset.message) {
        Swal.fire({ icon: 'success', title: flash.dataset.message, toast: true, position: 'top-end', timer: 3000, showConfirmButton: false });
    }
    const flashError = document.getElementById('flash-error');
    if (flashError?.dataset.message) {
        Swal.fire({ icon: 'error', title: flashError.dataset.message, toast: true, position: 'top-end', timer: 4000, showConfirmButton: false });
    }

    // ── Scroll-reveal (Intersection Observer) ──
    const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
    if (revealEls.length) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.10, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(el => io.observe(el));
    }

    // ── Page sections fade-in ──
    document.querySelectorAll('.page-section, .space-y-6 > div, .space-y-4 > div').forEach((el, i) => {
        if (!el.style.animationDelay) {
            el.style.animationDelay = `${i * 0.04}s`;
            el.classList.add('anim-fade-up');
        }
    });

    // ── Replace emoji with inline SVG icons (professional) ──
    const emojiMap = {
        '🎓': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>`,
        '💼': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>`,
        '📚': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>`,
        '📅': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`,
        '📊': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>`,
        '📝': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>`,
        '📁': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>`,
        '⚠️': `<svg class="inline-block w-4 h-4 align-middle text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>`,
        '✅': `<svg class="inline-block w-4 h-4 align-middle text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
        '❌': `<svg class="inline-block w-4 h-4 align-middle text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
        '🔴': `<span class="inline-block w-3 h-3 rounded-full bg-red-500 align-middle"></span>`,
        '🟡': `<span class="inline-block w-3 h-3 rounded-full bg-amber-400 align-middle"></span>`,
        '🟢': `<span class="inline-block w-3 h-3 rounded-full bg-emerald-500 align-middle"></span>`,
        '💡': `<svg class="inline-block w-4 h-4 align-middle text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>`,
        '🔗': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>`,
        '🗓️': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>`,
        '📌': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>`,
        '🎯': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>`,
        '👋': ``,
        '🎉': `<svg class="inline-block w-4 h-4 align-middle text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>`,
        '📖': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg>`,
        '📓': `<svg class="inline-block w-4 h-4 align-middle" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>`,
    };

    // Walk all text nodes and replace emoji
    const walker = document.createTreeWalker(
        document.body,
        NodeFilter.SHOW_TEXT,
        {
            acceptNode(node) {
                // skip scripts, styles, inputs
                const tag = node.parentElement?.tagName;
                if (['SCRIPT','STYLE','INPUT','TEXTAREA','CODE','PRE'].includes(tag)) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        }
    );

    const emojiRegex = /[\u{1F300}-\u{1FFFF}]|[\u{2600}-\u{27FF}]|[\u{2300}-\u{23FF}]|⚠️|✅|❌/gu;
    const toReplace = [];

    while (walker.nextNode()) {
        const node = walker.currentNode;
        if (emojiRegex.test(node.textContent)) {
            toReplace.push(node);
        }
        emojiRegex.lastIndex = 0;
    }

    toReplace.forEach(node => {
        let html = node.textContent;
        let replaced = false;
        Object.entries(emojiMap).forEach(([emoji, svg]) => {
            if (html.includes(emoji)) {
                html = html.split(emoji).join(svg);
                replaced = true;
            }
        });
        if (replaced) {
            const span = document.createElement('span');
            span.innerHTML = html;
            node.parentNode?.replaceChild(span, node);
        }
    });

    // ── Smooth page transition on link click ──
    document.querySelectorAll('a[href]:not([href^="#"]):not([href^="javascript"]):not([target])').forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('http') && !href.includes(window.location.hostname)) return;
            // Light fade-out before navigation
            document.body.style.transition = 'opacity .15s ease';
            document.body.style.opacity = '0.7';
        });
    });

    // Fade-in on page load
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity .25s ease';
    requestAnimationFrame(() => {
        document.body.style.opacity = '1';
    });
});

Alpine.start();
