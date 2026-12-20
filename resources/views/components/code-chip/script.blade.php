{{--
    <x-strux::code-chip.script> — Registers the `copyText` Alpine component that
    <x-strux::code-chip> uses: it copies the nearest [data-copy-text] value.
    Loaded by <x-strux::layouts.app> on every page, since chips arrive in
    Livewire updates, and once by the component itself for other layouts.
    Registering twice is harmless: the guard keeps it to one.
--}}
<script @cspNonce>
    (() => {
        // Register on alpine:init and also right away when Alpine is already
        // running (a wire:navigate swap never fires alpine:init again).
        const registerCopyText = () => {
            if (window.__struxCopyText) {
                return;
            }
            window.__struxCopyText = true;
            window.Alpine.data('copyText', () => ({
                copied: false,
                copy() {
                    const text = this.$el.closest('[data-copy-text]').dataset.copyText;

                    const flash = () => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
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
            registerCopyText();
        } else {
            document.addEventListener('alpine:init', registerCopyText);
        }
    })();
</script>
