import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

document.addEventListener('alpine:init', () => {
    const stored = localStorage.getItem('sahaja_id_dark');

    Alpine.store('theme', {
        // Default to Light Mode; only enable dark when explicitly saved
        dark: stored === 'true',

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

    Alpine.data('clientForm', (initial = {}) => ({
        name: initial.name ?? '',
        urisRaw: initial.urisRaw ?? '',
        scopes: Array.isArray(initial.scopes) ? initial.scopes : ['openid'],
        isPublic: Boolean(initial.isPublic),
        clientId: initial.clientId ?? '{CLIENT_ID}',
        appUrl: (initial.appUrl ?? '').replace(/\/+$/, ''),

        get firstUri() {
            const lines = String(this.urisRaw || '')
                .split(/\r?\n/)
                .map((line) => line.trim())
                .filter(Boolean);
            return lines[0] || 'https://app.sahaja-ai.my.id/auth/sahaja-id/callback';
        },

        get scopeString() {
            const active = Array.isArray(this.scopes) && this.scopes.length > 0
                ? this.scopes
                : ['openid'];
            return active.join(' ');
        },

        get authorizeUrl() {
            return [
                `${this.appUrl}/oauth/authorize`,
                `  ?client_id=${this.clientId}`,
                `  &redirect_uri=${encodeURIComponent(this.firstUri)}`,
                '  &response_type=code',
                `  &scope=${encodeURIComponent(this.scopeString)}`,
                '  &state=RANDOM_STATE',
                '  &code_challenge=PKCE_S256_CHALLENGE',
                '  &code_challenge_method=S256',
            ].join('\n');
        },

        get tokenCurl() {
            const lines = [
                `curl -X POST ${this.appUrl}/oauth/token \\`,
                '  -H "Content-Type: application/x-www-form-urlencoded" \\',
                '  -d "grant_type=authorization_code" \\',
                `  -d "client_id=${this.clientId}" \\`,
            ];

            if (!this.isPublic) {
                lines.push('  -d "client_secret=YOUR_CLIENT_SECRET" \\');
            }

            lines.push(
                `  -d "redirect_uri=${this.firstUri}" \\`,
                '  -d "code=AUTH_CODE" \\',
                '  -d "code_verifier=ORIGINAL_VERIFIER"',
            );

            return lines.join('\n');
        },
    }));

    Alpine.data('accountChooser', (config = {}) => ({
        loading: false,
        statusText: '',
        clientName: config.clientName ?? 'aplikasi',

        selectAccount(url, label = null) {
            if (this.loading || !url) return;
            this.loading = true;
            this.statusText = label || `Mengalihkan ke ${this.clientName}...`;

            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const delay = prefersReduced ? 150 : 700;

            setTimeout(() => {
                window.location.href = url;
            }, delay);
        },
    }));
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
