{{--
    <x-strux::code-block.script> — Registers the `codeBlockCopy` Alpine component
    that <x-strux::code-block> uses. Loaded by <x-strux::layouts.app> on every page
    (so code blocks rendered by a Livewire update work) and once by the code
    block itself for other layouts. Registering twice is harmless: the guard
    keeps it to one.
--}}
<script @cspNonce>
    // Wrapped so loading it twice on one page (layout + component) can't
    // redeclare anything.
    (() => {
        // Register on the one hard boot (alpine:init), and ALSO immediately when
        // Alpine is already running. Reaching a code-block page via wire:navigate
        // (an SPA swap) never re-fires alpine:init, so an alpine:init-only
        // registration leaves the copy button dead until a full page reload.
        const registerCodeBlockCopy = () => {
            if (window.__struxCodeBlockCopy) {
                return;
            }
            window.__struxCodeBlockCopy = true;
            window.Alpine.data('codeBlockCopy', () => ({
                copied: false,
                copy() {
                    const text = this.$refs.body.innerText;

                    const flash = () => {
                        this.copied = true;
                        setTimeout(() => this.copied = false, 3000);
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
            registerCodeBlockCopy();
        } else {
            document.addEventListener('alpine:init', registerCodeBlockCopy);
        }
    })();
</script>
