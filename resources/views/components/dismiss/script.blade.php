{{--
    <x-strux::dismiss.script> — Registers `struxDismiss`, the Alpine component
    behind the close buttons of <x-strux::card-alert>, <x-strux::alert.alt>,
    <x-strux::badge>, <x-strux::form-media.item> and <x-strux::form-save-bar>,
    under the strict CSP.

        root     x-data="struxDismiss" data-strux-dismiss
                 x-bind:hidden="dismissHidden" (for a fade, transition-discrete
                 and [&[hidden]]: classes)
        button   x-on:click="dismissHide"

    Its members are named dismiss…, so a widget around it can't answer for
    them in Alpine's merged scope.

    Dismissing hides the element with the `hidden` attribute (bound, so a
    Livewire morph keeps it hidden, and a caller's own x-show on the root
    still works) and, when focus was inside it, moves focus to the next control
    on the page, or the previous one at the end, never to the body. A
    wire:click on the same button still runs: nothing stops the click.
    Loaded by <x-strux::layouts.app> on every page, and once by each
    component that uses it for other layouts; the guard keeps it to one.
--}}
<script @cspNonce>
    (() => {
        const register = () => {
            if (window.__struxDismiss) {
                return;
            }
            window.__struxDismiss = true;

            const focusable = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), summary, [tabindex]:not([tabindex="-1"])';

            // The control after `gone` in the page (the one before it at the end), outside it and visible
            const neighbour = (gone) => {
                const visible = Array.from(document.querySelectorAll(focusable))
                    .filter((el) => ! gone.contains(el) && el.getClientRects().length > 0);
                const after = visible.find((el) => gone.compareDocumentPosition(el) & Node.DOCUMENT_POSITION_FOLLOWING);
                const before = visible.filter((el) => gone.compareDocumentPosition(el) & Node.DOCUMENT_POSITION_PRECEDING).pop();
                if (after || before) {
                    return after || before;
                }
                // Nothing else to focus: the page's main region (or the element's parent) takes it
                const region = gone.parentElement.closest('main, [role="main"]') || gone.parentElement;
                if (! region.hasAttribute('tabindex')) {
                    region.setAttribute('tabindex', '-1');
                }
                return region;
            };

            window.Alpine.data('struxDismiss', () => ({
                dismissHidden: false,

                dismissHide(event) {
                    const root = event.currentTarget.closest('[data-strux-dismiss]');
                    if (root && root.contains(document.activeElement)) {
                        neighbour(root).focus();
                    }
                    this.dismissHidden = true;
                },
            }));
        };

        if (window.Alpine) {
            register();
        } else {
            document.addEventListener('alpine:init', register);
        }
    })();
</script>
