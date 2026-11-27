import Alpine from 'alpinejs';

const DESKTOP = 1080;

const ymd = (d) => [d.getFullYear(), String(d.getMonth() + 1).padStart(2, '0'), String(d.getDate()).padStart(2, '0')].join('-');

/** Leere Formulare je Modal-Typ */
const blankForms = {
    todo: () => ({ id: null, title: '', start_date: '', start_time: '', due_date: '', due_time: '', completed: '0' }),
    item: () => ({ id: null, title: '', store_id: '', quantity: '', price: '', completed: '0' }),
    tx: () => ({ id: null, type: 'expense', title: '', amount: '', booked_at: ymd(new Date()), category: 'Lebensmittel', store_id: '' }),
    store: () => ({ id: null, name: '', color: '245' }),
    book: () => ({ item_ids: [], amount: '', title: 'Einkauf', store_id: '', category: 'Lebensmittel', booked_at: ymd(new Date()) }),
    stores: () => ({}),
    confirm: () => ({}),
};

/**
 * Wurzel-Komponente der App: Modals, Bestätigungen, Toast und Hell/Dunkel.
 * Der Zustand bleibt lokal in dieser x-data-Komponente (kein globaler Store).
 */
Alpine.data('tageskram', (config = {}) => ({
    modal: null,
    back: null,
    form: {},
    confirm: { title: '', body: '', action: '' },
    toast: null,
    toastTimer: null,
    dark: document.documentElement.classList.contains('dark'),
    fallbackStore: config.fallbackStore ?? '',

    init() {
        if (config.toast) {
            this.showToast(config.toast);
        }

        // Nach Validierungsfehler das betroffene Modal mit den alten Eingaben wieder öffnen
        if (config.reopen && config.reopen.modal && blankForms[config.reopen.modal]) {
            const { modal, back, ...data } = config.reopen;
            this.open(modal, data, back || null, false);
        }

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.modal) {
                this.close();
            }
        });
    },

    get isDesktop() {
        return window.innerWidth >= DESKTOP;
    },

    open(type, data = {}, back = null, focus = true) {
        const base = blankForms[type] ? blankForms[type]() : {};

        if (type === 'item' && !data.id && !('store_id' in data)) {
            base.store_id = this.fallbackStore;
        }

        if (type === 'tx' && data.type === 'income' && !data.category) {
            base.category = 'Gehalt';
        }

        this.form = { ...base, ...data };
        this.back = back;
        this.modal = type;
        document.body.classList.add('overflow-hidden');

        if (focus && this.isDesktop) {
            this.$nextTick(() => {
                const el = document.querySelector(`[data-modal="${type}"] [data-autofocus]`);
                if (el) el.focus();
            });
        }
    },

    close() {
        if (this.back === 'stores' && this.modal !== 'stores') {
            this.back = null;
            this.modal = 'stores';
            return;
        }

        this.modal = null;
        this.back = null;
        document.body.classList.remove('overflow-hidden');
    },

    askDelete(action, title, body, back = null) {
        this.confirm = { title, body, action };
        this.back = back;
        this.modal = 'confirm';
        document.body.classList.add('overflow-hidden');
    },

    setTxType(type) {
        this.form.type = type;
        const list = type === 'income' ? config.categories?.income : config.categories?.expense;
        if (list && !list.includes(this.form.category)) {
            this.form.category = list[0];
        }
        if (type === 'income') {
            this.form.store_id = '';
        }
    },

    /**
     * Fälligkeitsdatum für einen Schnellchip.
     * Woche = Montag bis Sonntag (AT); „diese/nächste Woche“ = Sonntag der Woche,
     * „dieses Monat“ = letzter Tag des Monats.
     */
    dueDateFor(preset) {
        const d = new Date();
        const toSunday = (7 - d.getDay()) % 7;

        switch (preset) {
            case 'today':
                break;
            case 'tomorrow':
                d.setDate(d.getDate() + 1);
                break;
            case 'thisWeek':
                d.setDate(d.getDate() + toSunday);
                break;
            case 'nextWeek':
                d.setDate(d.getDate() + toSunday + 7);
                break;
            case 'thisMonth':
                return ymd(new Date(d.getFullYear(), d.getMonth() + 1, 0));
            default:
                return '';
        }

        return ymd(d);
    },

    setDue(preset) {
        this.form.due_date = this.dueDateFor(preset);
        if (!this.form.due_date) {
            this.form.due_time = '';
        }
    },

    dueIs(preset) {
        return (this.form.due_date || '') === this.dueDateFor(preset);
    },

    showToast(t) {
        clearTimeout(this.toastTimer);
        this.toast = t;
        this.toastTimer = setTimeout(() => (this.toast = null), 4500);
    },

    toggleDark() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try {
            localStorage.setItem('tk-theme', this.dark ? 'dark' : 'light');
        } catch (e) {
            /* Speicher nicht verfügbar – Modus gilt nur für diese Sitzung */
        }
    },
}));

/**
 * „App installieren“ (Konto-Seite): Android/Chrome/Edge bieten einen echten
 * Installations-Dialog an, iPhone/iPad nur über „Teilen → Zum Home-Bildschirm“.
 */
let deferredInstallPrompt = null;

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredInstallPrompt = event;
    window.dispatchEvent(new CustomEvent('tk-installable'));
});

Alpine.data('pwaInstall', () => ({
    installed: false,
    canPrompt: false,
    ios: false,

    init() {
        const nav = window.navigator;
        this.installed = window.matchMedia('(display-mode: standalone)').matches || nav.standalone === true;
        this.ios = /iphone|ipad|ipod/i.test(nav.userAgent) || (nav.platform === 'MacIntel' && nav.maxTouchPoints > 1);
        this.canPrompt = deferredInstallPrompt !== null;
        window.addEventListener('tk-installable', () => (this.canPrompt = true));
        window.addEventListener('appinstalled', () => {
            this.installed = true;
            this.canPrompt = false;
        });
    },

    async install() {
        if (!deferredInstallPrompt) {
            return;
        }
        deferredInstallPrompt.prompt();
        const { outcome } = await deferredInstallPrompt.userChoice;
        deferredInstallPrompt = null;
        this.canPrompt = false;
        this.installed = outcome === 'accepted';
    },
}));

if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            /* Ohne Service Worker läuft die Seite normal weiter */
        });
    });
}

window.Alpine = Alpine;
Alpine.start();
