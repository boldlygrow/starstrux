{{--
    <x-strux::toast.script> — Registers the `struxToasts` Alpine component that
    <x-strux::toast.container> uses. The container includes it, and registering
    twice is harmless: the guard keeps it to one.
--}}
<script @cspNonce>
    (() => {
        const STATUSES = ['success', 'info', 'warning', 'danger'];
        const DEFAULT_DURATION = 6000;
        const MAX_TOASTS = 5;

        const registerToasts = () => {
            if (window.__struxToasts) {
                return;
            }
            window.__struxToasts = true;
            window.Alpine.data('struxToasts', () => ({
                toasts: [],
                nextId: 1,

                init() {
                    let flashed = [];
                    try {
                        flashed = JSON.parse(this.$el.dataset.toasts || '[]');
                    } catch (e) {
                        flashed = [];
                    }
                    flashed.forEach((toast) => this.add(toast));
                },

                add(detail) {
                    // Livewire's dispatch() sends named arguments as the detail object; a
                    // positional array arrives wrapped in a list.
                    const raw = Array.isArray(detail) ? detail[0] : detail;
                    if (!raw || !raw.title) {
                        return;
                    }
                    const status = raw.status === 'error' ? 'danger' : (STATUSES.includes(raw.status) ? raw.status : 'success');

                    if (this.$el.dataset.forward === 'filament' && window.FilamentNotification) {
                        const notification = new window.FilamentNotification().title(raw.title);
                        if (raw.body) {
                            notification.body(raw.body);
                        }
                        notification[status]();
                        if (raw.persistent) {
                            notification.persistent();
                        } else if (raw.duration) {
                            notification.duration(raw.duration);
                        }
                        notification.send();
                        return;
                    }

                    const toast = {
                        id: this.nextId++,
                        status: status,
                        title: String(raw.title),
                        body: raw.body ? String(raw.body) : '',
                        hasBody: Boolean(raw.body),
                        isSuccess: status === 'success',
                        isInfo: status === 'info',
                        isWarning: status === 'warning',
                        isDanger: status === 'danger',
                    };
                    this.toasts.push(toast);
                    if (this.toasts.length > MAX_TOASTS) {
                        this.toasts.shift();
                    }
                    if (!raw.persistent) {
                        setTimeout(() => this.dismiss(toast.id), raw.duration || DEFAULT_DURATION);
                    }
                },

                dismiss(id) {
                    this.toasts = this.toasts.filter((toast) => toast.id !== id);
                },
            }));
        };

        // Register on the hard boot (alpine:init), and immediately when Alpine is
        // already running, since a wire:navigate swap never re-fires alpine:init.
        if (window.Alpine) {
            registerToasts();
        } else {
            document.addEventListener('alpine:init', registerToasts);
        }
    })();
</script>
