{{--
    <x-strux::drawer-tools.script> — Registers the `copyLink` Alpine component
    that <x-strux::drawer-tools> and <x-strux::card.menu> use. It copies the
    absolute address of the nearest `data-url`, and raises a toast titled by
    that element's `data-copied`, if it has one. Loaded by
    <x-strux::layouts.app> on every page, since drawers arrive in Livewire
    updates, and once by each component itself for other layouts. Registering twice is harmless: the guard keeps it
    to one.
--}}
<script @cspNonce>
    (() => {
        // Register on alpine:init and also right away when Alpine is already
        // running (a wire:navigate swap never fires alpine:init again).
        const registerCopyLink = () => {
            if (window.__struxCopyLink) {
                return;
            }
            window.__struxCopyLink = true;
            window.Alpine.data('copyLink', () => ({
                copied: false,
                copy() {
                    // The page's absolute address, so a pasted link works anywhere
                    const source = this.$el.closest('[data-url]');
                    const text = new URL(source.dataset.url, window.location.href).href;

                    // A copy from a menu that closes on the click (a card menu's link
                    // item) says so in a toast, named by `data-copied`.
                    const flash = () => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
                        if (source.dataset.copied) {
                            window.dispatchEvent(new CustomEvent('strux-toast', { detail: { status: 'success', title: source.dataset.copied } }));
                        }
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(flash).catch(() => this.fallbackCopy(text) && flash());
                        return;
                    }

                    if (this.fallbackCopy(text)) {
                        flash();
                    }
                },
                fallbackCopy(text) {
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    textarea.setAttribute('readonly', '');
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();

                    let ok = false;
                    try {
                        ok = document.execCommand('copy');
                    } catch (e) {
                        ok = false;
                    }

                    document.body.removeChild(textarea);
                    return ok;
                },
            }));
        };

        if (window.Alpine) {
            registerCopyLink();
        } else {
            document.addEventListener('alpine:init', registerCopyLink);
        }
    })();
</script>
