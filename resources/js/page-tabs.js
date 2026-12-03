/**
 * Tab halaman ala browser untuk panel admin.
 *
 * Setiap halaman yang dibuka didaftarkan sebagai tab (kunci = path URL),
 * disimpan di localStorage per user, dan dirender di atas konten. Navigasi
 * tetap memakai link biasa, jadi semua route, middleware, dan permission
 * Laravel berjalan normal; tab hanya mengingat halaman yang sedang dibuka.
 *
 * Form dengan atribut data-tab-close-on-success (misalnya form tambah/edit)
 * otomatis menutup tab-nya setelah tersimpan dan berpindah halaman.
 */

const CLOSE_AFTER_SUBMIT_KEY = 'page-tabs:close-after-submit';

function readStorage(storage, key, fallback) {
    try {
        const raw = storage.getItem(key);
        return raw === null ? fallback : JSON.parse(raw);
    } catch {
        return fallback;
    }
}

function writeStorage(storage, key, value) {
    try {
        if (value === null) {
            storage.removeItem(key);
        } else {
            storage.setItem(key, JSON.stringify(value));
        }
    } catch {
        // Storage bisa diblokir (mode privat); tab tetap jalan tanpa disimpan.
    }
}

export default function pageTabs({ storageKey, max, current, home }) {
    return {
        tabs: [],
        current,
        home,
        menu: { open: false, x: 0, y: 0, key: null },

        init() {
            const saved = readStorage(window.localStorage, storageKey, []);
            this.tabs = Array.isArray(saved) ? saved.filter((tab) => tab && tab.key && tab.url) : [];

            this.closeTabSubmittedOnPreviousPage();
            this.upsert(this.home, false);
            this.upsert(this.current, true);
            this.trim();
            this.persist();

            document.addEventListener('submit', (event) => {
                if (event.target.closest('[data-tab-close-on-success]')) {
                    writeStorage(window.sessionStorage, CLOSE_AFTER_SUBMIT_KEY, this.current.key);
                }
            });

            this.$nextTick(() => this.scrollToActive());
        },

        /**
         * Jika halaman sebelumnya adalah form yang di-submit dan sekarang kita
         * sudah di halaman lain (berarti tersimpan), tutup tab form tersebut.
         * Kalau validasi gagal, Laravel kembali ke path yang sama sehingga
         * tab form tetap terbuka.
         */
        closeTabSubmittedOnPreviousPage() {
            const submittedKey = readStorage(window.sessionStorage, CLOSE_AFTER_SUBMIT_KEY, null);
            writeStorage(window.sessionStorage, CLOSE_AFTER_SUBMIT_KEY, null);

            if (submittedKey && submittedKey !== this.current.key && submittedKey !== this.home.key) {
                this.tabs = this.tabs.filter((tab) => tab.key !== submittedKey);
            }
        },

        upsert(page, visited) {
            const now = Date.now();
            const existing = this.tabs.find((tab) => tab.key === page.key);

            if (existing) {
                existing.url = page.url;
                existing.title = page.title;
                if (visited) existing.visitedAt = now;
                return;
            }

            const tab = { ...page, visitedAt: visited ? now : 0 };

            if (page.key === this.home.key) {
                this.tabs.unshift(tab);
            } else {
                this.tabs.push(tab);
            }
        },

        /** Buang tab paling lama tidak dikunjungi jika melebihi batas. */
        trim() {
            while (this.tabs.length > max) {
                const removable = this.tabs
                    .filter((tab) => !this.isPinned(tab) && !this.isActive(tab))
                    .sort((a, b) => a.visitedAt - b.visitedAt)[0];

                if (!removable) break;
                this.tabs = this.tabs.filter((tab) => tab !== removable);
            }
        },

        persist() {
            writeStorage(window.localStorage, storageKey, this.tabs);
        },

        isActive(tab) {
            return tab.key === this.current.key;
        },

        isPinned(tab) {
            return tab.key === this.home.key;
        },

        go(url) {
            window.location.assign(url);
        },

        close(key) {
            const index = this.tabs.findIndex((tab) => tab.key === key);
            const tab = this.tabs[index];

            if (!tab || this.isPinned(tab)) return;

            this.tabs.splice(index, 1);
            this.persist();

            if (tab.key === this.current.key) {
                const next = this.tabs[index] ?? this.tabs[index - 1] ?? this.home;
                this.go(next.url);
            }
        },

        closeMany(shouldClose) {
            const keepsCurrent = this.tabs.some((tab) => this.isActive(tab) && !shouldClose(tab));

            this.tabs = this.tabs.filter((tab) => this.isPinned(tab) || !shouldClose(tab));
            this.persist();

            if (!keepsCurrent && !this.isPinned(this.current)) {
                this.go((this.tabs[this.tabs.length - 1] ?? this.home).url);
            }
        },

        closeOthers(key) {
            const target = this.tabs.find((tab) => tab.key === key) ?? this.home;

            this.tabs = this.tabs.filter((tab) => this.isPinned(tab) || tab.key === key);
            this.persist();

            if (target.key !== this.current.key) {
                this.go(target.url);
            }
        },

        closeRight(key) {
            const index = this.tabs.findIndex((tab) => tab.key === key);
            const keys = this.tabs.slice(index + 1).map((tab) => tab.key);
            this.closeMany((tab) => keys.includes(tab.key));
        },

        closeAll() {
            this.closeMany(() => true);
        },

        refresh(key) {
            const tab = this.tabs.find((item) => item.key === key);

            if (!tab || this.isActive(tab)) {
                window.location.reload();
            } else {
                this.go(tab.url);
            }
        },

        openMenu(event, key) {
            const menuWidth = 200;
            this.menu = {
                open: true,
                x: Math.min(event.clientX, window.innerWidth - menuWidth - 8),
                y: event.clientY,
                key,
            };
        },

        scroll(direction) {
            this.$refs.strip?.scrollBy({ left: direction * 240, behavior: 'smooth' });
        },

        scrollToActive() {
            this.$refs.strip?.querySelector('[data-active="true"]')?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        },
    };
}
