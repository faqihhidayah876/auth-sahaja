import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

document.addEventListener('alpine:init', () => {
    const stored = localStorage.getItem('sahaja_id_dark');

    Alpine.store('theme', {
        // Default to dark when no preference is stored
        dark: stored === null ? true : stored === 'true',

        init() {
            this.apply();
        },

        toggle() {
            this.dark = !this.dark;
            localStorage.setItem('sahaja_id_dark', this.dark ? 'true' : 'false');
            this.apply();
            window.dispatchEvent(new CustomEvent('theme-changed', {
                detail: { dark: this.dark },
            }));
        },

        apply() {
            document.documentElement.classList.toggle('dark', this.dark);
        },
    });
});

window.copyToClipboard = async function (text, label = 'Disalin ke clipboard') {
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        const el = document.createElement('textarea');
        el.value = text;
        el.setAttribute('readonly', '');
        el.style.position = 'absolute';
        el.style.left = '-9999px';
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
    }

    if (label) {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { message: label, type: 'success' },
        }));
    }
};

Alpine.start();
