import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('heroSlider', (count = 0, interval = 6000) => ({
        current: 0,
        count,
        paused: false,
        timer: null,

        init() {
            this.start();
        },

        destroy() {
            this.stop();
        },

        start() {
            this.stop();

            if (this.count < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            this.timer = window.setInterval(() => {
                if (!this.paused) {
                    this.next();
                }
            }, interval);
        },

        stop() {
            if (this.timer !== null) {
                window.clearInterval(this.timer);
                this.timer = null;
            }
        },

        go(index) {
            this.current = (index + this.count) % this.count;
        },

        next() {
            this.go(this.current + 1);
        },

        prev() {
            this.go(this.current - 1);
        },
    }));

    Alpine.data('testimonialSlider', (count = 0, interval = 7000) => ({
        current: 0,
        count,
        paused: false,
        timer: null,

        init() {
            this.start();
        },

        destroy() {
            this.stop();
        },

        start() {
            this.stop();

            if (this.count < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            this.timer = window.setInterval(() => {
                if (!this.paused) {
                    this.next();
                }
            }, interval);
        },

        stop() {
            if (this.timer !== null) {
                window.clearInterval(this.timer);
                this.timer = null;
            }
        },

        go(index) {
            this.current = (index + this.count) % this.count;
        },

        next() {
            this.go(this.current + 1);
        },

        prev() {
            this.go(this.current - 1);
        },
    }));

    Alpine.data('galleryLightbox', (items = []) => ({
        open: false,
        index: 0,
        items,
        lastFocused: null,

        show(index) {
            if (this.items.length === 0) {
                return;
            }

            if (!this.open) {
                this.lastFocused = document.activeElement;
                document.body.style.overflow = 'hidden';
            }

            this.index = (index + this.items.length) % this.items.length;
            this.open = true;

            this.$nextTick(() => {
                this.$refs.closeButton?.focus();
            });
        },

        close() {
            this.open = false;
            document.body.style.overflow = '';

            if (this.lastFocused instanceof HTMLElement) {
                this.lastFocused.focus();
            }
        },

        next() {
            this.show(this.index + 1);
        },

        prev() {
            this.show(this.index - 1);
        },

        currentItem() {
            return this.items[this.index] ?? {};
        },

        trapFocus(event) {
            if (!this.open || !this.$refs.dialog) {
                return;
            }

            const focusable = Array.from(
                this.$refs.dialog.querySelectorAll('a[href], button:not([disabled])'),
            ).filter((element) => element.offsetParent !== null);

            if (focusable.length === 0) {
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },
    }));
});

window.Alpine = Alpine;

Alpine.start();
